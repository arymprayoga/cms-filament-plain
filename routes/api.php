<?php

use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\BusinessApplicationController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\EmailSettingController;
use App\Http\Controllers\Api\V1\HeroSlideController;
use App\Http\Controllers\Api\V1\HomeSectionController;
use App\Http\Controllers\Api\V1\HowToGuideController;
use App\Http\Controllers\Api\V1\KolApplicationController;
use App\Http\Controllers\Api\V1\KolController;
use App\Http\Controllers\Api\V1\MilestoneController;
use App\Http\Controllers\Api\V1\PartnerNewsController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\PromotionBannerController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\SocialMediaController;
use App\Http\Controllers\Api\V1\TutorialController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:strict');

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});

// API v1 Routes - domain-scoped via {domain} prefix
Route::prefix('v1/{domainSlug}')->middleware(['set.domain', 'throttle:api'])->group(function (): void {

    // Articles
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
    // Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    // Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    // Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
    // Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    // Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    // Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    // Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    // Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    // Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Milestones
    Route::get('/milestones', [MilestoneController::class, 'index'])->name('milestones.index');
    Route::get('/milestones/{milestone}', [MilestoneController::class, 'show'])->name('milestones.show');
    // Route::post('/milestones', [MilestoneController::class, 'store'])->name('milestones.store');
    // Route::put('/milestones/{milestone}', [MilestoneController::class, 'update'])->name('milestones.update');
    // Route::delete('/milestones/{milestone}', [MilestoneController::class, 'destroy'])->name('milestones.destroy');

    // Hero Slides
    Route::get('/hero-slides', [HeroSlideController::class, 'index'])->name('hero-slides.index');
    Route::get('/hero-slides/{heroSlide}', [HeroSlideController::class, 'show'])->name('hero-slides.show');
    // Route::post('/hero-slides', [HeroSlideController::class, 'store'])->name('hero-slides.store');
    // Route::put('/hero-slides/{heroSlide}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
    // Route::delete('/hero-slides/{heroSlide}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');

    // Promotion Banners
    Route::get('/promotion-banners', [PromotionBannerController::class, 'index'])->name('promotion-banners.index');
    Route::get('/promotion-banners/{promotionBanner}', [PromotionBannerController::class, 'show'])->name('promotion-banners.show');
    // Route::post('/promotion-banners', [PromotionBannerController::class, 'store'])->name('promotion-banners.store');
    // Route::put('/promotion-banners/{promotionBanner}', [PromotionBannerController::class, 'update'])->name('promotion-banners.update');
    // Route::delete('/promotion-banners/{promotionBanner}', [PromotionBannerController::class, 'destroy'])->name('promotion-banners.destroy');

    // Home Sections
    Route::get('/home-sections', [HomeSectionController::class, 'index'])->name('home-sections.index');
    Route::get('/home-sections/{homeSection}', [HomeSectionController::class, 'show'])->name('home-sections.show');
    // Route::post('/home-sections', [HomeSectionController::class, 'store'])->name('home-sections.store');
    // Route::put('/home-sections/{homeSection}', [HomeSectionController::class, 'update'])->name('home-sections.update');
    // Route::delete('/home-sections/{homeSection}', [HomeSectionController::class, 'destroy'])->name('home-sections.destroy');

    // Email Settings
    Route::get('/email-settings', [EmailSettingController::class, 'index'])->name('email-settings.index');
    Route::get('/email-settings/{emailSetting}', [EmailSettingController::class, 'show'])->name('email-settings.show');

    // Contacts
    Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
    // Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    // Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');

    // KOLs
    Route::get('/kols', [KolController::class, 'index'])->name('kols.index');
    Route::get('/kols/{kol}', [KolController::class, 'show'])->name('kols.show');
    // Route::post('/kols', [KolController::class, 'store'])->name('kols.store');
    // Route::put('/kols/{kol}', [KolController::class, 'update'])->name('kols.update');
    // Route::delete('/kols/{kol}', [KolController::class, 'destroy'])->name('kols.destroy');

    // Business Applications
    Route::post('/business-applications', [BusinessApplicationController::class, 'store'])->name('business-applications.store');

    // KOL Applications
    Route::post('/kol-applications', [KolApplicationController::class, 'store'])->name('kol-applications.store');
    // Route::get('/kol-applications', [KolApplicationController::class, 'index'])->name('kol-applications.index');
    // Route::get('/kol-applications/{kolApplication}', [KolApplicationController::class, 'show'])->name('kol-applications.show');

    // How-to Guides
    Route::get('/how-to-guides', [HowToGuideController::class, 'index'])->name('how-to-guides.index');
    Route::get('/how-to-guides/{howToGuide}', [HowToGuideController::class, 'show'])->name('how-to-guides.show');
    // Route::post('/how-to-guides', [HowToGuideController::class, 'store'])->name('how-to-guides.store');
    // Route::put('/how-to-guides/{howToGuide}', [HowToGuideController::class, 'update'])->name('how-to-guides.update');
    // Route::delete('/how-to-guides/{howToGuide}', [HowToGuideController::class, 'destroy'])->name('how-to-guides.destroy');

    // Tutorials
    Route::get('/tutorials', [TutorialController::class, 'index'])->name('tutorials.index');
    Route::get('/tutorials/{tutorial}', [TutorialController::class, 'show'])->name('tutorials.show');
    // Route::post('/tutorials', [TutorialController::class, 'store'])->name('tutorials.store');
    // Route::put('/tutorials/{tutorial}', [TutorialController::class, 'update'])->name('tutorials.update');
    // Route::delete('/tutorials/{tutorial}', [TutorialController::class, 'destroy'])->name('tutorials.destroy');

    // Partner News
    Route::get('/partner-news', [PartnerNewsController::class, 'index'])->name('partner-news.index');
    Route::get('/partner-news/{partnerNews}', [PartnerNewsController::class, 'show'])->name('partner-news.show');

    // Social Media
    Route::get('/social-media', [SocialMediaController::class, 'index'])->name('social-media.index');

    // Search
    Route::get('/search', [SearchController::class, 'search'])->name('search');
});
