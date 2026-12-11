<?php

namespace App\Http\Controllers;

use App\Enums\CourtStatus;
use App\Enums\CourtType;
use App\Models\AddOn;
use App\Models\Court;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Inertia\Inertia;
use Inertia\Response;

class CourtController extends Controller
{
    /**
     * Show the court inventory and pricing console.
     */
    public function index(): Response
    {
        return Inertia::render('Admin/Courts/Index', [
            'courts' => Court::query()->with('rates')->orderBy('sort_order')->get(),
            'addOns' => AddOn::query()->orderBy('category')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new court.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $rates = $data['rates'] ?? [];
        unset($data['rates'], $data['image_file']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request);
        }

        $court = Court::create([
            ...$data,
            'status' => CourtStatus::Available,
        ]);

        $court->rates()->createMany($rates);

        return back()->with('success', 'Lapangan berhasil ditambahkan.');
    }

    /**
     * Update a court profile and its rates.
     */
    public function update(Request $request, Court $court): RedirectResponse
    {
        $data = $this->validated($request, $court);
        $rates = $data['rates'] ?? [];
        unset($data['rates'], $data['image_file']);

        if ($request->hasFile('image_file')) {
            $this->deleteImage($court->image);
            $data['image'] = $this->storeImage($request);
        }

        $court->update($data);
        $court->rates()->delete();
        $court->rates()->createMany($rates);

        return back()->with('success', 'Lapangan dan tarif diperbarui.');
    }

    /**
     * Toggle the maintenance block for a court.
     */
    public function status(Court $court): RedirectResponse
    {
        $court->update([
            'status' => $court->status === CourtStatus::Available
                ? CourtStatus::Maintenance
                : CourtStatus::Available,
        ]);

        return back()->with('success', 'Status lapangan diperbarui.');
    }

    /**
     * Remove a court from the inventory.
     */
    public function destroy(Court $court): RedirectResponse
    {
        $this->deleteImage($court->image);
        $court->delete();

        return back()->with('success', 'Lapangan dihapus.');
    }

    /**
     * Validate a court payload.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Court $court = null): array
    {
        $request->merge([
            'slug' => Str::slug($request->string('slug')->value() ?: $request->string('name')->value()),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:60'],
            'slug' => ['required', 'string', 'max:80', Rule::unique('courts', 'slug')->ignore($court)],
            'type' => ['required', new Enum(CourtType::class)],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_offpeak' => ['required', 'integer', 'min:0', 'max:10000000'],
            'price_peak' => ['required', 'integer', 'min:0', 'max:10000000'],
            'price_weekend' => ['required', 'integer', 'min:0', 'max:10000000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'rates' => ['nullable', 'array', 'max:24'],
            'rates.*.day_type' => ['required', Rule::in(['weekday', 'weekend'])],
            'rates.*.start_time' => ['required', 'date_format:H:i'],
            'rates.*.end_time' => ['required', 'date_format:H:i'],
            'rates.*.price' => ['required', 'integer', 'min:0', 'max:10000000'],
        ]);

        $validator->after(function ($validator) use ($request): void {
            $rates = $request->input('rates');
            $rates = is_array($rates) ? $rates : [];

            foreach ($this->rateErrors($rates) as $key => $message) {
                $validator->errors()->add($key, $message);
            }
        });

        return $validator->validate();
    }

    /**
     * Reject rate rows whose end is not after the start, or that overlap
     * another row on the same day type.
     *
     * @param  array<int, array<string, mixed>>  $rates
     * @return array<string, string>
     */
    private function rateErrors(array $rates): array
    {
        $errors = [];
        $intervals = [];

        foreach ($rates as $index => $rate) {
            if (! is_array($rate)) {
                continue;
            }

            $day = $rate['day_type'] ?? null;
            $start = $rate['start_time'] ?? null;
            $end = $rate['end_time'] ?? null;

            if (! is_string($day) || ! is_string($start) || ! is_string($end)) {
                continue;
            }

            if ($end <= $start) {
                $errors["rates.$index.end_time"] = 'Jam selesai harus setelah jam mulai.';

                continue;
            }

            $intervals[$day][] = ['index' => $index, 'start' => $start, 'end' => $end];
        }

        foreach ($intervals as $rows) {
            usort($rows, fn (array $a, array $b): int => strcmp($a['start'], $b['start']));

            for ($i = 1; $i < count($rows); $i++) {
                if ($rows[$i]['start'] < $rows[$i - 1]['end']) {
                    $errors["rates.{$rows[$i]['index']}.start_time"] = 'Rentang tarif bertumpuk dengan baris lain.';
                }
            }
        }

        return $errors;
    }

    /**
     * Store an uploaded photo on the public disk.
     */
    private function storeImage(Request $request): string
    {
        return '/storage/'.$request->file('image_file')->store('courts', 'public');
    }

    /**
     * Delete a previously uploaded photo, when it lives on the public disk.
     */
    private function deleteImage(?string $image): void
    {
        if ($image && str_starts_with($image, '/storage/courts/')) {
            Storage::disk('public')->delete(Str::after($image, '/storage/'));
        }
    }
}
