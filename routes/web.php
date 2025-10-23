<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminHeroSectionController;
use App\Http\Controllers\Admin\AdminAboutSectionController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminProcessStepController;
use App\Http\Controllers\Admin\AdminFunFactController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminBlogCategoryController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminCompanyProfileController;
use App\Http\Controllers\Admin\AdminMenController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogDetailsController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\ContactController;

Route::get('/', [IndexController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/{id}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/services', [ServicesController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.process');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('about/export/pdf', [AdminAboutSectionController::class, 'exportPdf'])->name('about.export.pdf');
    Route::get('blogs/export/pdf', [AdminBLogController::class, 'exportPdf'])->name('blogs.export.pdf');
    Route::get('blog_categories/export/pdf', [AdminBLogCategoryController::class, 'exportPdf'])->name('blog_categories.export.pdf');
    Route::get('company_profiles/export/pdf', [AdminCompanyProfileController::class, 'exportPdf'])->name('company_profiles.export.pdf');
    Route::get('contact/export/pdf', [AdminContactController::class, 'exportPdf'])->name('contact.export.pdf');
    Route::get('fun_facts/export/pdf', [AdminFunFactController::class, 'exportPdf'])->name('fun_facts.export.pdf');
    Route::get('hero_sections/export/pdf', [AdminHeroSectionController::class, 'exportPdf'])->name('hero_sections.export.pdf');
    Route::get('mens/export/pdf', [AdminMenController::class, 'exportPdf'])->name('mens.export.pdf');
    Route::get('/process_steps/export/pdf', [AdminProcessStepController::class, 'exportPdf'])->name('process_steps.export.pdf');
    Route::get('services/export/pdf', [AdminServiceController::class, 'exportPdf'])->name('services.export.pdf');
    Route::get('testimonials/export/pdf', [AdminTestimonialController::class, 'exportPdf'])->name('testimonials.export.pdf');

    Route::resource('about', AdminAboutSectionController::class);
    Route::resource('hero_sections', AdminHeroSectionController::class);
    Route::resource('services', AdminServiceController::class);
    Route::resource('process_steps', AdminProcessStepController::class);
    Route::resource('fun_facts', AdminFunFactController::class);
    Route::resource('testimonials', AdminTestimonialController::class);
    Route::resource('blogs', AdminBlogController::class);
    Route::resource('blog_categories', AdminBlogCategoryController::class);
    Route::resource('contact', AdminContactController::class);
    Route::resource('company_profiles', AdminCompanyProfileController::class);
    Route::resource('mens', AdminMenController::class);
});
