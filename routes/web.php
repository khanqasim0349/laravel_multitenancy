<?php

use App\Http\Controllers\OnboardingController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Grouping onboarding routes
Route::prefix('onboarding')->name('onboarding.')->group(function () {

    // Step 1 - Account Info
    Route::get('step1', [OnboardingController::class, 'step1'])->name('step1');
    Route::post('step1', [OnboardingController::class, 'storeStep1'])->name('step1.store');

    // Step 2 - Password
    Route::get('step2', [OnboardingController::class, 'step2'])->name('step2');
    Route::post('step2', [OnboardingController::class, 'storeStep2'])->name('step2.store');

    // Step 3 - Company
    Route::get('step3', [OnboardingController::class, 'step3'])->name('step3');
    Route::post('step3', [OnboardingController::class, 'storeStep3'])->name('step3.store');

    // Step 4 - Billing
    Route::get('step4', [OnboardingController::class, 'step4'])->name('step4');
    Route::post('step4', [OnboardingController::class, 'storeStep4'])->name('step4.store');

    // Step 5 - Confirm
    Route::get('step5', [OnboardingController::class, 'step5'])->name('step5');
    Route::post('step5', [OnboardingController::class, 'storeStep5'])->name('step5.store');
});
