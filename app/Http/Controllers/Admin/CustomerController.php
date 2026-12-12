<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MembershipPlanType;
use App\Enums\PromoDiscountType;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Controllers\MatchPageController;
use App\Models\MembershipPlan;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CustomerController extends Controller
{
    /**
     * @var array<string, string>
     */
    public const LEVEL_LABELS = MatchPageController::LEVEL_LABELS;

    /**
     * Customer directory, membership plans, wallet and promo overview.
     */
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));

        $customers = User::query()
            ->where('role', UserRole::Customer)
            ->when($search !== '', fn ($query) => $query->where(
                fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
            ))
            ->with('membershipPlan')
            ->withCount('walletTransactions')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (User $customer): array => [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'joined_at' => $customer->created_at?->toIso8601String(),
                'level' => $customer->level,
                'is_active' => $customer->is_active,
                'membership_status' => $this->membershipStatus($customer),
                'plan' => $customer->membershipPlan?->only(['id', 'name']),
                'membership_expires_at' => $customer->membership_expires_at?->toDateString(),
                'wallet_balance' => $customer->wallet_balance,
                'transactions_count' => $customer->wallet_transactions_count,
            ]);

        return Inertia::render('Admin/Customers', [
            'customers' => $customers,
            'plans' => MembershipPlan::query()
                ->withCount('customers')
                ->orderByDesc('is_active')
                ->orderBy('price')
                ->get()
                ->map(fn (MembershipPlan $plan): array => [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'type' => $plan->type->value,
                    'type_label' => $plan->type->label(),
                    'price' => $plan->price,
                    'duration_days' => $plan->duration_days,
                    'credit_hours' => $plan->credit_hours,
                    'discount_percent' => $plan->discount_percent,
                    'is_active' => $plan->is_active,
                    'customers_count' => $plan->customers_count,
                ])
                ->all(),
            'promos' => Promo::query()
                ->latest()
                ->get()
                ->map(fn (Promo $promo): array => [
                    'id' => $promo->id,
                    'name' => $promo->name,
                    'code' => $promo->code,
                    'discount_type' => $promo->discount_type->value,
                    'value' => $promo->value,
                    'starts_at' => $promo->starts_at?->toDateString(),
                    'ends_at' => $promo->ends_at?->toDateString(),
                    'max_uses' => $promo->max_uses,
                    'used_count' => $promo->used_count,
                    'is_active' => $promo->is_active,
                    'is_running' => $promo->is_active
                        && ($promo->starts_at === null || $promo->starts_at->isPast())
                        && ($promo->ends_at === null || $promo->ends_at->isFuture()),
                ])
                ->all(),
            'stats' => [
                'total_customers' => User::query()->where('role', UserRole::Customer)->count(),
                'active_members' => User::query()
                    ->where('role', UserRole::Customer)
                    ->whereNotNull('membership_plan_id')
                    ->where(fn ($query) => $query
                        ->whereNull('membership_expires_at')
                        ->orWhere('membership_expires_at', '>', now()))
                    ->count(),
                'wallet_hours' => (float) User::query()
                    ->where('role', UserRole::Customer)
                    ->sum('wallet_balance'),
                'active_promos' => Promo::query()
                    ->where('is_active', true)
                    ->where(fn ($query) => $query
                        ->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now()))
                    ->where(fn ($query) => $query
                        ->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', now()))
                    ->count(),
            ],
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Create a membership or credit plan.
     */
    public function storePlan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::enum(MembershipPlanType::class)],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'duration_days' => ['nullable', 'required_if:type,subscription', 'integer', 'min:1', 'max:365'],
            'credit_hours' => ['nullable', 'required_if:type,credit', 'numeric', 'min:0.5', 'max:500'],
            'discount_percent' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        MembershipPlan::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'price' => $data['price'],
            'duration_days' => $data['type'] === MembershipPlanType::Subscription->value ? $data['duration_days'] : null,
            'credit_hours' => $data['type'] === MembershipPlanType::Credit->value ? $data['credit_hours'] : null,
            'discount_percent' => $data['discount_percent'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Paket membership berhasil dibuat.');
    }

    /**
     * Activate or archive a plan.
     */
    public function togglePlan(MembershipPlan $plan): RedirectResponse
    {
        $plan->update(['is_active' => ! $plan->is_active]);

        return back()->with('success', 'Status paket diperbarui.');
    }

    /**
     * Create a promo code.
     */
    public function storePromo(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:promos,code'],
            'discount_type' => ['required', Rule::enum(PromoDiscountType::class)],
            'value' => [
                'required',
                'integer',
                'min:1',
                $request->input('discount_type') === PromoDiscountType::Percentage->value ? 'max:100' : 'max:10000000',
            ],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => [
                'nullable',
                'date',
                Rule::when($request->filled('starts_at'), ['after_or_equal:starts_at']),
            ],
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ]);

        Promo::create([
            ...$data,
            'used_count' => 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Kode promo berhasil dibuat.');
    }

    /**
     * Activate or pause a promo.
     */
    public function togglePromo(Promo $promo): RedirectResponse
    {
        $promo->update(['is_active' => ! $promo->is_active]);

        return back()->with('success', 'Status promo diperbarui.');
    }

    /**
     * Set a customer's playing level.
     */
    public function updateLevel(Request $request, User $customer): RedirectResponse
    {
        $this->ensureCustomer($customer);

        $data = $request->validate([
            'level' => ['required', Rule::in(array_keys(self::LEVEL_LABELS))],
        ]);

        $customer->update($data);

        return back()->with('success', "Level {$customer->name} diperbarui.");
    }

    /**
     * Activate or suspend a customer account.
     */
    public function toggleStatus(User $customer): RedirectResponse
    {
        $this->ensureCustomer($customer);

        $active = ! $customer->is_active;

        $customer->forceFill([
            'is_active' => $active,
            ...(! $active ? ['remember_token' => Str::random(60)] : []),
        ])->save();

        if (! $active) {
            DB::table('sessions')->where('user_id', $customer->id)->delete();
        }

        return back()->with('success', 'Status akun pelanggan diperbarui.');
    }

    /**
     * Add hours to a customer's wallet.
     */
    public function topUp(Request $request, User $customer): RedirectResponse
    {
        $this->ensureCustomer($customer);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.5', 'max:100'],
            'description' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($customer, $data): void {
            $customer->increment('wallet_balance', $data['amount']);
            $customer->walletTransactions()->create([
                'amount' => $data['amount'],
                'description' => $data['description'] ?: 'Top up saldo jam',
            ]);
        });

        return back()->with('success', "Saldo {$customer->name} ditambah {$data['amount']} jam.");
    }

    /**
     * Assign an active plan to a customer.
     */
    public function assignMembership(Request $request, User $customer): RedirectResponse
    {
        $this->ensureCustomer($customer);

        $data = $request->validate([
            'membership_plan_id' => [
                'required',
                'integer',
                Rule::exists('membership_plans', 'id')->where('is_active', true),
            ],
        ]);

        $plan = MembershipPlan::findOrFail($data['membership_plan_id']);

        DB::transaction(function () use ($customer, $plan): void {
            $customer->update([
                'membership_plan_id' => $plan->id,
                'membership_expires_at' => $plan->type === MembershipPlanType::Subscription
                    ? now()->addDays($plan->duration_days ?? 30)
                    : null,
            ]);

            if ($plan->type === MembershipPlanType::Credit) {
                $customer->increment('wallet_balance', $plan->credit_hours);
                $customer->walletTransactions()->create([
                    'amount' => $plan->credit_hours,
                    'description' => "Aktivasi paket {$plan->name}",
                ]);
            }
        });

        return back()->with('success', "Paket {$plan->name} diberikan ke {$customer->name}.");
    }

    private function membershipStatus(User $customer): string
    {
        if ($customer->membership_plan_id === null) {
            return 'none';
        }

        if ($customer->membership_expires_at?->isPast()) {
            return 'expired';
        }

        return 'active';
    }

    private function ensureCustomer(User $customer): void
    {
        abort_unless($customer->role === UserRole::Customer, 404);
    }
}
