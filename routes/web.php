<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Member;
use App\Http\Controllers\Owner;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Any logged-in user. Each controller checks what this user may see.
Route::middleware('auth')->group(function () {
    Route::get('/documents/{member}/view/{type}', [Admin\MemberController::class, 'viewFile'])->name('documents.view');
    Route::get('/documents/{member}/download/{type}', [Admin\MemberController::class, 'download'])->name('documents.download');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/house', [ReportController::class, 'house'])->name('reports.house');
    Route::get('/reports/member', [ReportController::class, 'member'])->name('reports.member');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', Admin\DashboardController::class)->name('dashboard');

    Route::get('owners', [Admin\OwnerController::class, 'index'])->name('owners.index');
    Route::post('owners', [Admin\OwnerController::class, 'store'])->name('owners.store');
    Route::put('owners/{owner}', [Admin\OwnerController::class, 'update'])->name('owners.update');
    Route::delete('owners/{owner}', [Admin\OwnerController::class, 'destroy'])->name('owners.destroy');

    Route::get('houses', [Admin\HouseController::class, 'index'])->name('houses.index');
    Route::post('houses', [Admin\HouseController::class, 'store'])->name('houses.store');
    Route::put('houses/{house}', [Admin\HouseController::class, 'update'])->name('houses.update');
    Route::delete('houses/{house}', [Admin\HouseController::class, 'destroy'])->name('houses.destroy');
    Route::post('houses/{house}/rent', [Admin\HouseController::class, 'updateRent'])->name('houses.rent');
    Route::put('rents/{rent}', [Admin\HouseController::class, 'updateRentEntry'])->name('rents.update');
    Route::delete('rents/{rent}', [Admin\HouseController::class, 'destroyRent'])->name('rents.destroy');

    Route::get('members', [Admin\MemberController::class, 'index'])->name('members.index');
    Route::post('members', [Admin\MemberController::class, 'store'])->name('members.store');
    Route::put('members/{member}', [Admin\MemberController::class, 'update'])->name('members.update');
    Route::delete('members/{member}', [Admin\MemberController::class, 'destroy'])->name('members.destroy');

    Route::get('dues', [Admin\DueController::class, 'index'])->name('dues.index');
    Route::post('dues/generate', [Admin\DueController::class, 'generateRent'])->name('dues.generate');
    Route::post('dues/electricity', [Admin\DueController::class, 'saveElectricity'])->name('dues.electricity');
    Route::post('dues/share', [Admin\DueController::class, 'saveShare'])->name('dues.share');
    Route::put('dues/{due}', [Admin\DueController::class, 'update'])->name('dues.update');
    Route::delete('dues/{due}', [Admin\DueController::class, 'destroy'])->name('dues.destroy');
    Route::put('bills/{bill}', [Admin\DueController::class, 'updateBill'])->name('bills.update');
    Route::delete('bills/{bill}', [Admin\DueController::class, 'destroyBill'])->name('bills.destroy');
    Route::delete('shares/{share}', [Admin\DueController::class, 'destroyShare'])->name('shares.destroy');

    Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments', [Admin\PaymentController::class, 'store'])->name('payments.store');
    Route::put('payments/{payment}', [Admin\PaymentController::class, 'update'])->name('payments.update');
    Route::delete('payments/{payment}', [Admin\PaymentController::class, 'destroy'])->name('payments.destroy');
});

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner/dashboard', Owner\DashboardController::class)->name('owner.dashboard');
});

Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    Route::get('dashboard', Member\DashboardController::class)->name('dashboard');
    // Lead member only (checked in the controller)
    Route::get('house', [Member\LeadController::class, 'index'])->name('lead.index');
    Route::post('house/payments', [Member\LeadController::class, 'store'])->name('lead.store');
});
