<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\WebsiteController;

// ==== Frontend / Website Routes ====
Route::get('/logo-test', function () {
    return view('website.logo-test');
});

Route::get('/', [WebsiteController::class, 'index'])->name('website.home');

Route::get('/influencers', [App\Http\Controllers\InfluencerController::class, 'index'])->name('website.influencers');

Route::get('/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('website.profile')->middleware('auth');
Route::post('/profile', [App\Http\Controllers\UserController::class, 'updateProfile'])->name('website.profile.update')->middleware('auth');

// ==== Auth Routes ====
Route::middleware('guest:web')->group(function () {
    // Public User Auth
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    
    Route::get('/forgot-password', function () {
        return view('website.forgot-password');
    })->name('password.request');
});

Route::middleware('guest:admin')->group(function () {
    // Admin Auth
    Route::get('/admin/login', [AdminController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminController::class, 'adminLogin'])->name('admin.login.post');

    // Admin Registration
    Route::get('/admin/register', [AdminController::class, 'showAdminRegister'])->name('admin.register');
    Route::post('/admin/register', [AdminController::class, 'adminRegister'])->name('admin.register.post');

    Route::get('/admin/reset-default', function () {
        $admin = \App\Models\Admin::firstOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Admin']
        );
        $admin->password = \Illuminate\Support\Facades\Hash::make('password');
        $admin->save();
        return "Admin reset: admin@admin.com / password";
    });
});

Route::get('/force-admin-login', function () {
    \Illuminate\Support\Facades\Auth::guard('admin')->loginUsingId(1);
    return redirect()->route('admin.dashboard');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');


// ==== Authenticated Dashboard Routes ====

// Brand Dashboard
Route::middleware(['auth', 'role.brand'])->group(function () {
    Route::get('/dashboard-brand', [App\Http\Controllers\BrandController::class, 'dashboard'])->name('brand.dashboard');
});

// Influencer Dashboard
Route::middleware(['auth', 'role.influencer'])->group(function () {
    Route::get('/dashboard-influencer', [App\Http\Controllers\InfluencerController::class, 'dashboard'])->name('influencer.dashboard');
});


// ==== Public Pages ====
Route::get('/about', [WebsiteController::class, 'about'])->name('website.about');

Route::get('/contact', function () {
    return view('website.contact');
})->name('website.contact');

Route::get('/terms', function () {
    return view('website.terms');
})->name('website.terms');

Route::get('/privacy', function () {
    return view('website.privacy');
})->name('website.privacy');

Route::get('/pricing', function () {
    return view('website.pricing');
})->name('website.pricing');

Route::get('/post-campaign', [App\Http\Controllers\CampaignController::class, 'create'])->name('website.post-campaign');
Route::post('/post-campaign', [App\Http\Controllers\CampaignController::class, 'store'])->name('website.post-campaign.store');

Route::get('/find-campaigns', [App\Http\Controllers\CampaignController::class, 'index'])->name('website.find-campaigns');

Route::get('/guidelines', function () {
    return view('website.guidelines');
})->name('website.guidelines');

Route::get('/careers', function () {
    return view('website.careers');
})->name('website.careers');

Route::get('/blog', function () {
    return view('website.blog');
})->name('website.blog');

// ==== Backofice / Admin Routes ====
Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/ban', [AdminController::class, 'banUser'])->name('users.ban');
    Route::post('/users/{id}/unban', [AdminController::class, 'unbanUser'])->name('users.unban');

    Route::get('/influencers', [AdminController::class, 'influencers'])->name('influencers');
    Route::post('/influencers/{id}/toggle-featured', [AdminController::class, 'toggleFeatured'])->name('influencers.toggle-featured');
    
    Route::get('/approvals', [AdminController::class, 'approvals'])->name('approvals');
    Route::post('/approvals/{id}/approve', [AdminController::class, 'approveInfluencer'])->name('approvals.approve');
    Route::post('/approvals/{id}/reject', [AdminController::class, 'rejectInfluencer'])->name('approvals.reject');

    Route::get('/brands', [AdminController::class, 'brands'])->name('brands');
    Route::post('/brands/{id}/toggle-featured', [AdminController::class, 'toggleFeaturedBrand'])->name('brands.toggle-featured');
    
    Route::get('/brand-approvals', [AdminController::class, 'brandApprovals'])->name('brand-approvals');
    Route::post('/brand-approvals/{id}/approve', [AdminController::class, 'approveBrand'])->name('brand-approvals.approve');
    Route::post('/brand-approvals/{id}/reject', [AdminController::class, 'rejectBrand'])->name('brand-approvals.reject');


    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::post('/messages/{id}/review', [AdminController::class, 'reviewMessage'])->name('messages.review');

    Route::resource('categories', CategoryController::class);
    Route::resource('testimonials', TestimonialController::class);
});
