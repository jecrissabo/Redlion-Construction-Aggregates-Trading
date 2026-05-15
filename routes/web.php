<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationReplyController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PublicEmailReplyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InquiryController;

// Home
Route::get('/', [ProjectController::class, 'index'])->name('welcome');

// Project create/store (adjust middleware if needed)
Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

// Auth pages (your custom)
Route::get('/login', fn() => view('auth.signin'))->name('login');
Route::get('/signin', fn() => view('auth.signin'))->name('signin');
Route::get('/register', fn() => view('auth.register-custom'))->name('register');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Projects
Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::post('/projects/store', [ProjectController::class, 'store'])->name('projects.store');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// Portfolio
Route::get('/portfolio', [ProjectController::class, 'portfolio'])->name('portfolio');

// About
Route::get('/about', [StaffController::class, 'about'])->name('about');

// ✅ PUBLIC SERVICE PAGES (DB dynamic)
Route::get('/services/residential/design', [ServiceController::class, 'publicDesignPlanning'])
    ->name('services.residential.design');

Route::get('/services/commercial/office', [ServiceController::class, 'publicOfficeBuildings'])
    ->name('services.commercial.office');

Route::get('/services/design/interior', [ServiceController::class, 'publicInteriorDesign'])
    ->name('services.design.interior');

    

// Staff
Route::get('/staff', [StaffController::class, 'staff'])->name('projects.staff');
Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
Route::delete('/staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy');

// ✅ Contact (supports pinned query params)
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');

// Notifications
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.show');

    Route::delete('/notifications/delete-all', [NotificationController::class, 'destroyAll'])->name('notifications.destroyAll');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // ✅ reply route
    Route::post('/notifications/{notification}/reply', [NotificationReplyController::class, 'store'])
        ->name('notifications.reply');

    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
        ->name('notifications.markAllRead');
});

Route::post('/notifications/{notification}/reply', [NotificationReplyController::class, 'store'])
    ->name('notifications.reply');

// update project status
Route::middleware(['auth'])->group(function () {
    Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus'])
        ->name('projects.updateStatus');
});

// ✅ ADMIN SERVICES UPLOAD (AUTH)
Route::middleware(['auth'])->group(function () {
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
});

//user reply back to admin
Route::get('/r/{token}', [PublicEmailReplyController::class, 'show'])
    ->name('public.reply.show');

Route::post('/r/{token}', [PublicEmailReplyController::class, 'send'])
    ->name('public.reply.send');

    Route::get('/r/{token}', [PublicEmailReplyController::class, 'show'])
    ->name('public.reply.show');

Route::post('/r/{token}', [PublicEmailReplyController::class, 'send'])
    ->name('public.reply.send');

 //forget password
 Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
    ->name('password.email');
    
  Route::post('/inquiry/store', [InquiryController::class, 'store'])->name('inquiry.store');

  
require __DIR__ . '/auth.php';