<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\AppraisalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group.
|
*/

// Public route - redirect to login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Dashboard route redirects based on user role
Route::get('dashboard', function () {
    $user = auth()->user();
    $role = $user->role;

    $dashboardViews = [
        'employee' => 'dashboards.employee',
        'manager' => 'dashboards.manager',
        'hr' => 'dashboards.hr',
        'ceo' => 'dashboards.ceo',
    ];

    // Log the user login for audit purposes
    \Log::info("User {$user->name} ({$user->email}) accessed {$role} dashboard");

    return view($dashboardViews[$role] ?? 'dashboards.employee');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grouped dashboard views for convenience
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/dashboard/employee', 'dashboards.employee')->name('dashboards.employee');
    Route::view('/dashboard/manager', 'dashboards.manager')->name('dashboards.manager');
    Route::get('/dashboard/hr/{tab?}', function ($tab = 'analytics') {
        return view('dashboards.hr', compact('tab'));
    })->name('dashboards.hr');
    Route::view('/dashboard/ceo', 'dashboards.ceo')->name('dashboards.ceo');
});

// Appraisal routes (all protected by auth)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/appraisals', [AppraisalController::class, 'index'])->name('appraisals.index');
    Route::get('/appraisals/create', [AppraisalController::class, 'create'])->name('appraisals.create');
    Route::post('/appraisals', [AppraisalController::class, 'store'])->name('appraisals.store');
    Route::get('/appraisals/{id}', [AppraisalController::class, 'show'])->name('appraisals.show');
    Route::get('/appraisals/{id}/view', [AppraisalController::class, 'view'])->name('appraisals.view');
    Route::put('/appraisals/{id}', [AppraisalController::class, 'update'])->name('appraisals.update');
    Route::post('/appraisals/{id}/submit', [AppraisalController::class, 'submitForReview'])->name('appraisals.submit');
    Route::post('/appraisals/{id}/manager-approve', [AppraisalController::class, 'managerApprove'])->name('appraisals.managerApprove');
    Route::post('/appraisals/{id}/hr-approve', [AppraisalController::class, 'hrApprove'])->name('appraisals.hrApprove');
    Route::post('/appraisals/{id}/ceo-approve', [AppraisalController::class, 'ceoApprove'])->name('appraisals.ceoApprove');
    
    // Manager review route
    Route::get('/appraisals/{id}/manager-review', function ($id) {
        return view('appraisals.manager-review', compact('id'));
    })->name('appraisals.managerReview');
    
    // HR review route
    Route::get('/appraisals/{id}/hr-review', function ($id) {
        return view('appraisals.hr-review', compact('id'));
    })->name('appraisals.hrReview');
    
    // CEO review route
    Route::get('/appraisals/{id}/ceo-review', function ($id) {
        return view('appraisals.ceo-review', compact('id'));
    })->name('appraisals.ceoReview');
    
    // OKR management routes
    Route::get('/goals/{templateId}/form', function ($templateId) {
        return view('goals.employee-form', compact('templateId'));
    })->name('goals.form');
    
    Route::get('/goals/{templateId}/submissions', function ($templateId) {
        return view('goals.hr-submissions', ['templateId' => $templateId]);
    })->name('goals.submissions');
    
    // Employee Analytics routes (HR only)
    Route::get('/analytics/employee/{employeeId?}', function ($employeeId = null) {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'hr') {
            abort(403, 'Access denied. HR role required.');
        }
        return view('analytics.employee', compact('employeeId'));
    })->name('analytics.employee');
    
    // Drill-down routes for detailed analysis
    Route::get('/analytics/employee/{employeeId}/okr/{quarter}', function ($employeeId, $quarter) {
        if (!auth()->check() || auth()->user()->role !== 'hr') {
            abort(403, 'Access denied. HR role required.');
        }
        return view('analytics.employee-okr-detail', compact('employeeId', 'quarter'));
    })->name('analytics.employee.okr');
    
    Route::get('/analytics/employee/{employeeId}/competency/{quarter}', function ($employeeId, $quarter) {
        if (!auth()->check() || auth()->user()->role !== 'hr') {
            abort(403, 'Access denied. HR role required.');
        }
        return view('analytics.employee-competency-detail', compact('employeeId', 'quarter'));
    })->name('analytics.employee.competency');
});

// Temporary route to log in as any user by ID (for development/testing)
Route::get('/login-as/{id}', function ($id) {
    $user = \App\Models\User::findOrFail($id);
    auth()->login($user);
    return redirect('/dashboard');
})->name('login.as');



// Settings routes (authenticated users only)
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

// Include authentication routes
require __DIR__.'/auth.php';