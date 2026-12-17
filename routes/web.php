<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SkillCategoryController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// Public Portfolio Routes
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects.index');
Route::get('/projects/{project:slug}', [PortfolioController::class, 'showProject'])->name('projects.show');
Route::get('/cv/download', [PortfolioController::class, 'downloadCv'])->name('cv.download');

// Contact Submission (CSRF + Honeypot + Throttle)
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// SEO Routes
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');

// Custom Admin Authentication & Dashboard Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.attempt');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Profile, Hero & CV
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/cv', [ProfileController::class, 'uploadCv'])->name('profile.cv.upload');
        Route::delete('/profile/cv', [ProfileController::class, 'deleteCv'])->name('profile.cv.delete');

        // Skills & Categories
        Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
        Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
        Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
        Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');

        Route::post('/skill-categories', [SkillCategoryController::class, 'store'])->name('skill-categories.store');
        Route::put('/skill-categories/{skillCategory}', [SkillCategoryController::class, 'update'])->name('skill-categories.update');
        Route::delete('/skill-categories/{skillCategory}', [SkillCategoryController::class, 'destroy'])->name('skill-categories.destroy');

        // Services
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        // Projects & Screenshots
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{project:slug}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project:slug}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project:slug}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::post('/projects/{project:slug}/images', [ProjectController::class, 'uploadImages'])->name('projects.images.upload');
        Route::delete('/projects/{project:slug}/images/{image}', [ProjectController::class, 'destroyImage'])->name('projects.images.destroy');
        Route::patch('/projects/{project:slug}/images/{image}/primary', [ProjectController::class, 'setPrimaryImage'])->name('projects.images.primary');

        // Experience
        Route::get('/experiences', [ExperienceController::class, 'index'])->name('experiences.index');
        Route::post('/experiences', [ExperienceController::class, 'store'])->name('experiences.store');
        Route::put('/experiences/{experience}', [ExperienceController::class, 'update'])->name('experiences.update');
        Route::delete('/experiences/{experience}', [ExperienceController::class, 'destroy'])->name('experiences.destroy');

        // Education
        Route::get('/educations', [EducationController::class, 'index'])->name('educations.index');
        Route::post('/educations', [EducationController::class, 'store'])->name('educations.store');
        Route::put('/educations/{education}', [EducationController::class, 'update'])->name('educations.update');
        Route::delete('/educations/{education}', [EducationController::class, 'destroy'])->name('educations.destroy');

        // Achievements
        Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
        Route::post('/achievements', [AchievementController::class, 'store'])->name('achievements.store');
        Route::put('/achievements/{achievement}', [AchievementController::class, 'update'])->name('achievements.update');
        Route::delete('/achievements/{achievement}', [AchievementController::class, 'destroy'])->name('achievements.destroy');

        // Social Links
        Route::get('/social-links', [SocialLinkController::class, 'index'])->name('social-links.index');
        Route::post('/social-links', [SocialLinkController::class, 'store'])->name('social-links.store');
        Route::put('/social-links/{socialLink}', [SocialLinkController::class, 'update'])->name('social-links.update');
        Route::delete('/social-links/{socialLink}', [SocialLinkController::class, 'destroy'])->name('social-links.destroy');

        // Contact Messages
        Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
        Route::patch('/messages/{message}/unread', [ContactMessageController::class, 'markAsUnread'])->name('messages.unread');
        Route::put('/messages/{message}/notes', [ContactMessageController::class, 'updateNotes'])->name('messages.notes');
        Route::delete('/messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

        // Website, SEO & Theme Settings
        Route::get('/settings', [WebsiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [WebsiteSettingController::class, 'update'])->name('settings.update');
    });
});
