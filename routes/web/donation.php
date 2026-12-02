<?php

use App\Http\Controllers\AdminDonationRequestController;
use App\Http\Controllers\AdminDonationSettingsController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationRequestController;
use App\Http\Middleware\PrivateDonationResponse;
use Illuminate\Support\Facades\Route;

// Donation sahifalari
Route::get("donation", [DonationController::class, "index"])
    ->name("donation.index");

// Temalar showcase — barcha temalar jonli preview
Route::get("donation/temalar", [DonationController::class, "themesShowcase"])
    ->name("donation.themes");

Route::get("donation/{rank}/checkout", [DonationController::class, "showCheckout"])
    ->middleware(["auth", "active", PrivateDonationResponse::class])
    ->name("donation.checkout");

Route::get("donation/checkout/{rank}", [DonationController::class, "showCheckout"])
    ->middleware(["auth", "active", PrivateDonationResponse::class])
    ->name("donation.checkout.alt");

Route::middleware(['auth', 'active', PrivateDonationResponse::class])->group(function () {
    Route::get('donation/requests', [DonationRequestController::class, 'index'])->name('donation.requests.index');
    Route::post('donation/requests', [DonationRequestController::class, 'store'])
        ->middleware('throttle:5,10')->name('donation.requests.store');
    Route::get('donation/requests/{submission}', [DonationRequestController::class, 'show'])
        ->whereNumber('submission')->name('donation.requests.show');
    Route::get('donation/requests/{submission}/receipt', [DonationRequestController::class, 'receipt'])
        ->whereNumber('submission')->name('donation.requests.receipt');
});

// Old bookmarks lead to the receipt flow. There is no key redemption endpoint.
Route::get('donation/activate', fn () => redirect('/donation', 301));

// Admin: donation sozlamalari (narx va chegirmalar)
Route::middleware(["auth", "active", "role:super_admin"])->group(function () {
    Route::get("admin/donation-settings", [AdminDonationSettingsController::class, "index"])
        ->name("admin.donation-settings");
    Route::post("admin/donation-settings", [AdminDonationSettingsController::class, "update"])
        ->name("admin.donation-settings.update");

    Route::get("admin/donors", [AdminDonationSettingsController::class, "donors"])
        ->name("admin.donors.index");
    Route::post("admin/donors/{user}/revoke", [AdminDonationSettingsController::class, "revoke"])
        ->name("admin.donors.revoke");
});

// Admin: private receipt review
Route::middleware(["auth", "active", "role:super_admin,admin", PrivateDonationResponse::class])->group(function () {
    Route::get('admin/donation-requests', [AdminDonationRequestController::class, 'index'])->name('admin.donation-requests.index');
    Route::get('admin/donation-requests/{submission}', [AdminDonationRequestController::class, 'show'])
        ->whereNumber('submission')->name('admin.donation-requests.show');
    Route::post('admin/donation-requests/{submission}/analyze', [AdminDonationRequestController::class, 'analyze'])
        ->whereNumber('submission')->middleware('throttle:10,10')->name('admin.donation-requests.analyze');
    Route::post('admin/donation-requests/{submission}/review', [AdminDonationRequestController::class, 'review'])
        ->whereNumber('submission')->middleware('throttle:30,1')->name('admin.donation-requests.review');
    Route::get('admin/activation-keys', fn () => redirect('/admin/donation-requests', 301));
});
