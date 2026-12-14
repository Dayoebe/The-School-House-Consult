<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminInboxController;
use App\Http\Controllers\AdminProgramController;
use App\Http\Controllers\AdminProgramRegistrationController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminSiteSettingController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SeoController;
use App\Livewire\SitePage;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', SitePage::class)->name('home');
Route::get('/about', SitePage::class)->name('about');
Route::get('/services', SitePage::class)->name('services.index');
Route::get('/services/{service:slug}', SitePage::class)->name('services.show');
Route::get('/programs', SitePage::class)->name('programs.index');
Route::get('/spark-teacher-academy', SitePage::class)->name('programs.academy');
Route::permanentRedirect('/programs/spark-teacher-academy', '/spark-teacher-academy');
Route::get('/programs/{program:slug}', SitePage::class)->name('programs.show');
Route::get('/summer-spark', SitePage::class)->name('summer-spark');
Route::get('/team', SitePage::class)->name('team');
Route::get('/resources', SitePage::class)->name('resources.index');
Route::get('/resources/{article:slug}', SitePage::class)->name('resources.show');
Route::get('/case-studies', SitePage::class)->name('case-studies.index');
Route::get('/case-studies/{caseStudy:slug}', SitePage::class)->name('case-studies.show');
Route::get('/faq', SitePage::class)->name('faq');
Route::get('/contact', SitePage::class)->name('contact');
Route::withoutMiddleware([PreventRequestForgery::class, StartSession::class, ShareErrorsFromSession::class])->group(function (): void {
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
    Route::get('/feed.xml', [SeoController::class, 'feed'])->name('feed');
    Route::get('/llms.txt', [SeoController::class, 'llms'])->name('llms');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::patch('/consultations/{consultation}/status', [AdminInboxController::class, 'updateConsultationStatus'])->name('consultations.status');
        Route::delete('/consultations/{consultation}', [AdminInboxController::class, 'destroyConsultation'])->name('consultations.destroy');
        Route::patch('/messages/{message}/status', [AdminInboxController::class, 'updateMessageStatus'])->name('messages.status');
        Route::post('/services', [AdminServiceController::class, 'store'])->name('services.store');
        Route::patch('/services/{serviceId}', [AdminServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{serviceId}', [AdminServiceController::class, 'destroy'])->name('services.destroy');
        Route::post('/programs', [AdminProgramController::class, 'store'])->name('programs.store');
        Route::patch('/programs/{programId}', [AdminProgramController::class, 'update'])->name('programs.update');
        Route::delete('/programs/{programId}', [AdminProgramController::class, 'destroy'])->name('programs.destroy');
        Route::patch('/program-registrations/{programRegistration}', [AdminProgramRegistrationController::class, 'update'])->name('program-registrations.update');
        Route::get('/program-registrations-export', [AdminProgramRegistrationController::class, 'export'])->name('program-registrations.export');
        Route::patch('/settings', [AdminSiteSettingController::class, 'update'])->name('settings.update');
        Route::get('/{section}', AdminDashboardController::class)->name('section');
    });
});
