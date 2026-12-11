<?php

use App\Enums\UserRole;
use App\Http\Controllers\AcademyPageController;
use App\Http\Controllers\AddOnController;
use App\Http\Controllers\Admin\AcademyController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\CourtPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MatchPageController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ProfileController;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Public/Welcome', [
        'content' => SiteContent::stored(),
    ]);
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/fasilitas', function () {
    return Inertia::render('Public/Facilities', [
        'content' => SiteContent::stored(),
    ]);
})->name('facilities.index');

Route::get('/harga', PricingController::class)->name('pricing.index');

Route::get('/akademi', AcademyPageController::class)->name('academy.index');

Route::get('/tentang', function () {
    return Inertia::render('Public/About', [
        'content' => SiteContent::stored(),
    ]);
})->name('about.index');

Route::get('/event', function () {
    return Inertia::render('Public/Events');
})->name('events.index');

Route::get('/lapangan/{court:slug}', [CourtPageController::class, 'show'])->name('courts.show');

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', function (Request $request) {
            return $request->user()->role === UserRole::FrontDesk
                ? redirect()->route('admin.bookings')
                : Inertia::render('Admin/Dashboard');
        })->name('dashboard');
        Route::get('bookings', fn () => Inertia::render('Admin/Bookings'))->name('bookings');

        Route::middleware('owner')->group(function () {
            Route::get('courts', [CourtController::class, 'index'])->name('courts');
            Route::post('courts', [CourtController::class, 'store'])->name('courts.store');
            Route::put('courts/{court}', [CourtController::class, 'update'])->name('courts.update');
            Route::patch('courts/{court}/status', [CourtController::class, 'status'])->name('courts.status');
            Route::delete('courts/{court}', [CourtController::class, 'destroy'])->name('courts.destroy');

            Route::post('add-ons', [AddOnController::class, 'store'])->name('add-ons.store');
            Route::put('add-ons/{addOn}', [AddOnController::class, 'update'])->name('add-ons.update');
            Route::patch('add-ons/{addOn}/toggle', [AddOnController::class, 'toggle'])->name('add-ons.toggle');
            Route::delete('add-ons/{addOn}', [AddOnController::class, 'destroy'])->name('add-ons.destroy');

            Route::get('cms', [CmsController::class, 'index'])->name('cms');
            Route::put('cms/{section}', [CmsController::class, 'update'])
                ->whereIn('section', ['hero', 'banner', 'facilities', 'rules', 'faqs'])
                ->name('cms.update');

            Route::get('customers', [CustomerController::class, 'index'])->name('customers');
            Route::post('customers/plans', [CustomerController::class, 'storePlan'])->name('customers.plans.store');
            Route::patch('customers/plans/{plan}/toggle', [CustomerController::class, 'togglePlan'])->name('customers.plans.toggle');
            Route::post('customers/promos', [CustomerController::class, 'storePromo'])->name('customers.promos.store');
            Route::patch('customers/promos/{promo}/toggle', [CustomerController::class, 'togglePromo'])->name('customers.promos.toggle');
            Route::patch('customers/{customer}/status', [CustomerController::class, 'toggleStatus'])->name('customers.status');
            Route::patch('customers/{customer}/level', [CustomerController::class, 'updateLevel'])->name('customers.level');
            Route::post('customers/{customer}/top-up', [CustomerController::class, 'topUp'])->name('customers.top-up');
            Route::post('customers/{customer}/membership', [CustomerController::class, 'assignMembership'])->name('customers.membership');

            Route::get('academy', [AcademyController::class, 'index'])->name('academy');

            Route::post('coaches', [AcademyController::class, 'storeCoach'])->name('coaches.store');
            Route::patch('coaches/{coach}', [AcademyController::class, 'updateCoach'])->name('coaches.update');
            Route::delete('coaches/{coach}', [AcademyController::class, 'destroyCoach'])->name('coaches.destroy');

            Route::post('academy-sessions', [AcademyController::class, 'storeSession'])->name('sessions.store');
            Route::patch('academy-sessions/{session}', [AcademyController::class, 'updateSession'])->name('sessions.update');
            Route::delete('academy-sessions/{session}', [AcademyController::class, 'destroySession'])->name('sessions.destroy');
            Route::post('academy-sessions/{session}/players', [AcademyController::class, 'storePlayer'])->name('sessions.players.store');
            Route::delete('academy-sessions/{session}/players/{user}', [AcademyController::class, 'destroyPlayer'])->name('sessions.players.destroy');

            Route::post('tournaments', [AcademyController::class, 'storeTournament'])->name('tournaments.store');
            Route::patch('tournaments/{tournament}', [AcademyController::class, 'updateTournament'])->name('tournaments.update');
            Route::delete('tournaments/{tournament}', [AcademyController::class, 'destroyTournament'])->name('tournaments.destroy');
            Route::post('tournaments/{tournament}/registrations', [AcademyController::class, 'storeRegistration'])->name('tournaments.registrations.store');
            Route::patch('tournaments/{tournament}/registrations/{registration}', [AcademyController::class, 'updateRegistration'])->name('tournaments.registrations.update');
            Route::delete('tournaments/{tournament}/registrations/{registration}', [AcademyController::class, 'destroyRegistration'])->name('tournaments.registrations.destroy');
            Route::post('tournaments/{tournament}/bracket', [AcademyController::class, 'generateBracket'])->name('tournaments.bracket');
            Route::patch('tournaments/{tournament}/scores', [AcademyController::class, 'updateScore'])->name('tournaments.scores');

            Route::get('finance', fn () => Inertia::render('Admin/Finance'))->name('finance');

            Route::get('settings', [SettingController::class, 'index'])->name('settings');
            Route::put('settings/hours', [SettingController::class, 'updateHours'])->name('settings.hours.update');
            Route::post('settings/holidays', [SettingController::class, 'storeHoliday'])->name('settings.holidays.store');
            Route::delete('settings/holidays/{holiday}', [SettingController::class, 'destroyHoliday'])->name('settings.holidays.destroy');
            Route::post('settings/staff', [SettingController::class, 'storeStaff'])->name('settings.staff.store');
            Route::patch('settings/staff/{staff}', [SettingController::class, 'updateStaff'])->name('settings.staff.update');
        });
    });

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/bookings', fn () => Inertia::render('User/Bookings'))->name('bookings.index');

    Route::get('/membership', MembershipController::class)->name('membership.index');

    Route::get('/matches', [MatchPageController::class, 'index'])->name('matches.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/sessions/{sessionId}', [ProfileController::class, 'destroySession'])->name('profile.sessions.destroy');
    Route::delete('/profile/sessions', [ProfileController::class, 'destroyOtherSessions'])->name('profile.sessions.destroy-others');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
