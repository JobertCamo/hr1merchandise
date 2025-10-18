<?php

use App\Models\Profile;
use Livewire\Volt\Volt;
use App\Models\Evaluation;
use App\Models\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\JobPostController;
use App\Http\Controllers\NewhireController;
use App\Http\Controllers\ProfileController;
use Illuminate\Console\Scheduling\Schedule;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ProfileDetailsController;
use App\Http\Controllers\ApplicantDashboardController;

Volt::route('/', 'pages.auth.login')
        ->name('login');

// Route::view('dashboards', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// Route::view('profile', 'profile')
//     ->middleware(['auth'])
//     ->name('profile');


// Evaluation
Route::get('/newhire/evaluation', [EvaluationController::class, 'index']);

Route::middleware('auth')->group(function() {

    Route::view('/dashboard', 'admin.dashboard')->can('view-page')->name('admin-dashboard');
    Route::get('/job-posting', [JobController::class, 'index'])->can('view-page');
    Route::delete('job-posting/delete/{job}', [JobController::class, 'destroy'])->can('view-page');
    Route::get('job-posting/edit/{job}', [JobController::class, 'edit'])->can('view-page');
    Route::put('job-posting/edit/{job}', [JobController::class, 'update'])->can('view-page');
    Route::get('job-posting/view/{job}', [JobController::class, 'show'])->can('view-page');
    // applicant
    Route::get('applicants', [ApplicationController::class, 'index'])->can('view-page')->name('applicants.index');
    Route::delete('applicant/delete/{application}', [ApplicationController::class, 'destroy'])->can('view-page');
    Route::put('applicant/edit/{application}', [ApplicationController::class, 'update'])->can('view-page');
    // Schedule Interview
    Route::get('/applicants/interview', [ScheduleController::class, 'index'])->name('interview.index')->can('view-page');
    Route::get('/applicants/interview/edit/{application}', [ScheduleController::class, 'update'])->can('view-page');
    Route::patch('/applicants/cancel/{application}', [ScheduleController::class, 'edit'])->can('view-page');
    Route::get('/applicants/offer', [OfferController::class, 'index'])->can('view-page');
    // Profile
    Route::get('/applicant/profile/{application}', [ProfileController::class, 'show'])->name('profile.show')->can('view-page');
    Route::get('/applicant/hire/{application}', [ProfileController::class, 'edit'])->can('view-page');
    // Offer
    Route::patch('/applicants/offer/cancel/{application}', [offerController::class, 'update'])->can('view-page');







    // Applicant
    Route::get('/jobs', [JobPostController::class, 'index'])->name('jobpost.index')->can('view-page-applicant');
    Route::get('/myAccount/apply/{job}', [JobPostController::class, 'apply'])->can('view-page-applicant')->name('jobpost.apply');
    Route::post('/myAccount/apply/{job}', [JobPostController::class, 'store'])->can('view-page-applicant')->name('jobpost.store');

    // 
    Route::view('/details', 'applicant.details-form')->name('details-form')->can('view-page-applicant');
    Route::post('/details', [ProfileDetailsController::class, 'store'])->can('view-page-applicant')->name('details.store');
    Route::get('/apply/{job}', [JobPostController::class, 'create'])->can('view-page-applicant');
    Route::post('/apply/{job}', [JobPostController::class, 'store'])->can('view-page-applicant');
    // applicant dashboard
    Route::get('/myAccount', [ApplicantDashboardController::class, 'index'])->can('view-page-applicant')->name('applicant-dashboard');
    Route::get('/myInterviews', [ApplicantDashboardController::class, 'interviews'])->can('view-page-applicant');
    Route::get('/myOffers', [ApplicantDashboardController::class, 'jobOffers'])->can('view-page-applicant');
    Route::patch('/myOffers/{application}', [ApplicantDashboardController::class, 'offerUpdate'])->can('view-page-applicant');
});

require __DIR__.'/auth.php';
