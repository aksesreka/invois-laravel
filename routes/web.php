<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SubscriptionController; // <--- FIXED: Added Import
use Illuminate\Support\Facades\Route;
use App\Models\Invoice;

/*
|--------------------------------------------------------------------------
| 1. Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Google Social Login
Route::get('auth/google', [SocialAuthController::class, 'redirect'])->name('google.redirect');
Route::get('auth/google/callback', [SocialAuthController::class, 'callback']);

// Payment Callback (Must be outside auth middleware)
Route::match(['get', 'post'], '/subscription/callback', [SubscriptionController::class, 'callback'])->name('subscription.callback');

/*
|--------------------------------------------------------------------------
| 2. Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('verify-email', [VerificationController::class, 'show'])->name('verification.notice');
    Route::post('verify-email', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.send');

    Route::get('/banned', function () {
        return view('banned');
    })->name('banned');
});

/*
|--------------------------------------------------------------------------
| 3. Verified App Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Business Setup
    Route::get('/business/create', [BusinessController::class, 'create'])->name('business.create');
    Route::post('/business', [BusinessController::class, 'store'])->name('business.store');

    // Subscription Routes
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::post('/subscription/pay', [SubscriptionController::class, 'create'])->name('subscription.pay');
    Route::get('/subscription/return', [SubscriptionController::class, 'returnUrl'])->name('subscription.return');

    /*
    |----------------------------------------------------------------------
    | "Business Complete" Zone
    |----------------------------------------------------------------------
    */
    Route::middleware('business.complete')->group(function () {

        Route::get('/business/settings', [BusinessController::class, 'edit'])->name('business.edit');
        Route::put('/business/settings', [BusinessController::class, 'update'])->name('business.update');

        // Dashboard
        Route::get('/dashboard', function () {
            if (auth()->user()->role === 'super_admin') return redirect()->route('admin.dashboard');

            $businessId = auth()->user()->business_id;

            $counts = [
                'daily' => Invoice::where('business_id', $businessId)->whereDate('created_at', today())->count(),
                'monthly' => Invoice::where('business_id', $businessId)->whereMonth('created_at', now()->month)->count(),
                'annually' => Invoice::where('business_id', $businessId)->whereYear('created_at', now()->year)->count(),
            ];

            // Chart Data (Last 7 Days)
            $labels = [];
            $data = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $labels[] = now()->subDays($i)->format('d M');
                $data[] = Invoice::where('business_id', $businessId)->whereDate('created_at', $date)->sum('total');
            }

            $invoices = Invoice::where('business_id', $businessId)->with('customer')->latest()->take(5)->get();
            $revenue = Invoice::where('business_id', $businessId)->where('status', 'paid')->sum('total');

            return view('dashboard', compact('counts', 'labels', 'data', 'invoices', 'revenue'));
        })->name('dashboard');

        // CRUD Resources
        Route::resource('customers', CustomerController::class);
        Route::resource('products', ProductController::class);
        Route::resource('invoices', InvoiceController::class);

        // Invoice Specific Features (FIXED: Removed duplicates)
        Route::get('invoices/{id}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
        Route::get('invoices/{id}/preview', [InvoiceController::class, 'previewPdf'])->name('invoices.preview');
        Route::get('invoices-export-csv', [InvoiceController::class, 'exportCsv'])->name('invoices.export');
    });

});

/*
|--------------------------------------------------------------------------
| 4. Super Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:super_admin'])->group(function() {
    // Dashboard
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    // Users (FIXED: Consolidated routes)
    Route::get('/admin/users', [AdminController::class, 'usersIndex'])->name('admin.users.index');
    Route::get('/admin/users/{id}', [AdminController::class, 'showUser'])->name('admin.users.show'); // Kept only one
    Route::put('/admin/users/{id}/plan', [AdminController::class, 'updatePlan'])->name('admin.users.updatePlan');
    Route::put('/admin/users/{id}/ban', [AdminController::class, 'toggleBan'])->name('admin.users.ban');
    Route::delete('/admin/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    // Announcements
    Route::get('/admin/announcements', [AdminController::class, 'announcementsIndex'])->name('admin.announcements.index');
    Route::post('/admin/announcement', [AdminController::class, 'storeAnnouncement'])->name('admin.announcement.store');
    Route::delete('/admin/announcement/{id}', [AdminController::class, 'destroyAnnouncement'])->name('admin.announcement.destroy');

    // Search
    Route::get('/admin/search', [AdminController::class, 'search'])->name('admin.search');
});

require __DIR__.'/auth.php';
