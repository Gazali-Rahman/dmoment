<?php

use App\Http\Controllers\Auth\GoogleSocialiteController;
use App\Livewire\Auth\Login;
use App\Livewire\Client\Home;
use App\Livewire\Client\BookingForm;
use Illuminate\Support\Facades\Route;
Route::get('/', Home::class)->name('home');

Route::get('/login', Login::class)->name('login');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');
Route::get('/auth/google/redirect', [GoogleSocialiteController::class, 'redirect']);
Route::get('/auth/google/callback', [GoogleSocialiteController::class, 'callback']);

use App\Livewire\Client\EditBooking;
use App\Livewire\Client\PhotoSelection;
Route::get('/booking/{package}', BookingForm::class)->middleware('auth')->name('booking.form');
Route::get('/booking/edit/{id}', EditBooking::class)->middleware('auth')->name('booking.edit');
Route::get('/booking/{id}/select-photos', PhotoSelection::class)->middleware('auth')->name('booking.select-photos');

use App\Livewire\Client\Dashboard;
Route::get('/dashboard', Dashboard::class)->middleware('auth')->name('dashboard');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    
    // Invoice
    Route::get('/invoice/{id}', function($id) {
        $booking = \App\Models\Booking::with(['user', 'packages', 'addons', 'bookingPromos.promo', 'payments', 'dpOption'])
            ->findOrFail($id);
            
        $total_paid = $booking->payments->where('status', 'settlement')->sum('amount');
        $remaining = $booking->total_price - $total_paid;
        
        $booking->total_paid = $total_paid;
        $booking->remaining_debt = $remaining;

        return view('admin.invoice', compact('booking'));
    })->name('invoice');

    // Reports & Bookings
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/booking', \App\Livewire\Admin\Reports\BookingReport::class)->name('booking');
        Route::get('/receivable', \App\Livewire\Admin\Reports\ReceivableReport::class)->name('receivable');
    });

    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/assignments', \App\Livewire\Admin\Bookings\AssignmentIndex::class)->name('assignments');
        Route::get('/{id}/handle', \App\Livewire\Admin\Bookings\HandleBooking::class)->name('handle');
    });

    // Master Data
    Route::prefix('packages')->name('packages.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Packages\Index::class)->name('index');
    });
    
    Route::prefix('addons')->name('addons.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Addons\Index::class)->name('index');
    });

    Route::prefix('promos')->name('promos.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Promos\Index::class)->name('index');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Settings\Index::class)->name('index');
    });

    // User & Role Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Users\Index::class)->name('index');
    });

    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Roles\Index::class)->name('index');
    });

    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Permissions\Index::class)->name('index');
    });
});
