<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// ==== Frontend / Website Routes ====
Route::get('/logo-test', function () {
    return view('website.logo-test');
});

Route::get('/', function () {
    return view('website.index');
})->name('website.home');

Route::get('/influencers', function () {
    return view('website.influencers');
})->name('website.influencers');

Route::get('/profile', function () {
    return view('website.profile');
})->name('website.profile');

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
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');


// ==== Authenticated Dashboard Routes ====

// Brand Dashboard
Route::middleware(['auth', 'role.brand'])->group(function () {
    Route::get('/dashboard-brand', function () {
        return view('website.dashboard-brand');
    })->name('brand.dashboard');
});

// Influencer Dashboard
Route::middleware(['auth', 'role.influencer'])->group(function () {
    Route::get('/dashboard-influencer', function () {
        return view('website.dashboard-influencer');
    })->name('influencer.dashboard');
});


// ==== Public Pages ====
Route::get('/about', function () {
    return view('website.about');
})->name('website.about');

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

Route::get('/post-campaign', function () {
    return view('website.post-campaign');
})->name('website.post-campaign');

Route::get('/find-campaigns', function () {
    return view('website.find-campaigns');
})->name('website.find-campaigns');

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
    Route::get('/', function () {
        return view('admin.index');
    })->name('dashboard');

    Route::get('/users', function () {
        return view('admin.users');
    })->name('users');

    Route::get('/influencers', function () {
        return view('admin.influencers');
    })->name('influencers');

    Route::get('/approvals', function () {
        return view('admin.approvals');
    })->name('approvals');

    Route::get('/messages', function () {
        return view('admin.messages');
    })->name('messages');
});
