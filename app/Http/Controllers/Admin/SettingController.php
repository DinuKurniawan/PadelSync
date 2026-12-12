<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\OperatingHour;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const DAY_LABELS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    /**
     * Operating hours, holidays and staff access overview.
     */
    public function index(Request $request): Response
    {
        $hours = OperatingHour::query()->get()->keyBy('day');

        return Inertia::render('Admin/Settings', [
            'hours' => collect(self::DAY_LABELS)
                ->map(fn (string $label, int $day): array => [
                    'day' => $day,
                    'label' => $label,
                    'is_closed' => (bool) ($hours->get($day)?->is_closed ?? false),
                    'opens_at' => substr((string) ($hours->get($day)?->opens_at ?? '07:00'), 0, 5),
                    'closes_at' => substr((string) ($hours->get($day)?->closes_at ?? '22:00'), 0, 5),
                ])
                ->values()
                ->all(),
            'holidays' => Holiday::query()
                ->orderBy('date')
                ->get()
                ->map(fn (Holiday $holiday): array => [
                    'id' => $holiday->id,
                    'date' => $holiday->date->toDateString(),
                    'name' => $holiday->name,
                ])
                ->all(),
            'staff' => User::query()
                ->whereIn('role', [UserRole::Admin, UserRole::FrontDesk])
                ->orderBy('name')
                ->get()
                ->map(fn (User $staff): array => [
                    'id' => $staff->id,
                    'name' => $staff->name,
                    'email' => $staff->email,
                    'role' => $staff->role->value,
                    'role_label' => $staff->role->label(),
                    'is_active' => $staff->is_active,
                    'is_self' => $staff->id === $request->user()->id,
                ])
                ->all(),
            'roles' => [
                ['value' => UserRole::Admin->value, 'label' => UserRole::Admin->label()],
                ['value' => UserRole::FrontDesk->value, 'label' => UserRole::FrontDesk->label()],
            ],
        ]);
    }

    /**
     * Save the weekly operating schedule.
     */
    public function updateHours(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hours' => ['required', 'array', 'size:7'],
            'hours.*.day' => ['required', 'integer', 'between:1,7', 'distinct'],
            'hours.*.is_closed' => ['required', 'boolean'],
            'hours.*.opens_at' => ['nullable', 'date_format:H:i'],
            'hours.*.closes_at' => ['nullable', 'date_format:H:i'],
        ]);

        foreach ($data['hours'] as $hour) {
            $isOpen = ! $hour['is_closed'];

            if ($isOpen && ($hour['opens_at'] === null || $hour['closes_at'] === null)) {
                throw ValidationException::withMessages([
                    'hours' => self::DAY_LABELS[$hour['day']].': isi jam buka dan jam tutup.',
                ]);
            }

            if ($isOpen && $hour['closes_at'] <= $hour['opens_at']) {
                throw ValidationException::withMessages([
                    'hours' => self::DAY_LABELS[$hour['day']].': jam tutup harus setelah jam buka.',
                ]);
            }

            OperatingHour::query()->updateOrCreate(
                ['day' => $hour['day']],
                [
                    'is_closed' => $hour['is_closed'],
                    'opens_at' => $isOpen ? $hour['opens_at'] : null,
                    'closes_at' => $isOpen ? $hour['closes_at'] : null,
                ],
            );
        }

        return back()->with('success', 'Jam operasional disimpan.');
    }

    /**
     * Add a holiday closure.
     */
    public function storeHoliday(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'name' => ['required', 'string', 'max:100'],
        ]);

        if (Holiday::query()->whereDate('date', $data['date'])->exists()) {
            throw ValidationException::withMessages([
                'date' => 'Tanggal tersebut sudah terdaftar sebagai hari libur.',
            ]);
        }

        Holiday::create($data);

        return back()->with('success', 'Hari libur ditambahkan.');
    }

    /**
     * Remove a holiday closure.
     */
    public function destroyHoliday(Holiday $holiday): RedirectResponse
    {
        $holiday->delete();

        return back()->with('success', 'Hari libur dihapus.');
    }

    /**
     * Create a club staff account.
     */
    public function storeStaff(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'role' => ['required', Rule::in($this->staffRoles())],
        ]);

        $staff = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'is_active' => true,
        ]);

        $staff->forceFill(['email_verified_at' => now()])->save();

        return back()->with('success', "Akun {$staff->name} dibuat.");
    }

    /**
     * Change a staff role or activation state.
     */
    public function updateStaff(Request $request, User $staff): RedirectResponse
    {
        abort_unless($staff->role?->managesClub(), 404);

        $data = $request->validate([
            'role' => ['required', Rule::in($this->staffRoles())],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($staff->id === $request->user()->id
            && ($data['role'] !== UserRole::Admin->value || ! $data['is_active'])) {
            throw ValidationException::withMessages([
                'staff' => 'Anda tidak dapat menurunkan atau menonaktifkan akun sendiri.',
            ]);
        }

        $staff->forceFill([
            'role' => $data['role'],
            'is_active' => $data['is_active'],
            ...(! $data['is_active'] ? ['remember_token' => Str::random(60)] : []),
        ])->save();

        if (! $data['is_active']) {
            DB::table('sessions')->where('user_id', $staff->id)->delete();
        }

        return back()->with('success', "Akses {$staff->name} diperbarui.");
    }

    /**
     * @return array<int, string>
     */
    private function staffRoles(): array
    {
        return [UserRole::Admin->value, UserRole::FrontDesk->value];
    }
}
