<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\PersonnelController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\EmailVerificationController;


Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified'])
    ->group(function () {

        // Administrator Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

     // Personnel Management
Route::prefix('personnel')
    ->name('personnel.')
    ->controller(PersonnelController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::post('/', 'store')->name('store');

        Route::get('/{user}', 'show')->name('show');

        Route::get('/{user}/edit', 'edit')->name('edit');

        Route::put('/{user}', 'update')->name('update');

        Route::patch('/{user}/deactivate', 'deactivate')
            ->name('deactivate');
    });

        // Task Management
        Route::prefix('tasks')
            ->name('tasks.')
            ->group(function () {
                Route::get('/', function () {
                    return view('admin.tasks.index');
                })->name('index');

                Route::get('/create', function () {
                    return view('admin.tasks.create');
                })->name('create');
            });

        // Calendar Management
       
Route::get('/calendar', function () {
    return view('admin.calendar.index');
})->name('calendar.index');

Route::get('/calendar/approvals', function () {
    return view('admin.calendar.approvals');
})->name('calendar.approvals');

// Temporary Administrator Module Pages
Route::get('/notifications', function () {
    return view('admin.placeholder', [
        'title' => 'System Notifications',
        'description' => 'Manage and monitor system notifications.'
    ]);
})->name('notifications.index');

Route::get('/settings', function () {
    return view('admin.placeholder', [
        'title' => 'System Settings',
        'description' => 'Manage system configurations and preferences.'
    ]);
})->name('settings.index');

Route::get('/activity-logs', function () {
    return view('admin.activity-logs.index');
})->name('activity-logs.index');

Route::get('/notifications', function () {
    return view('admin.notifications.index');
})->name('notifications.index');

Route::get('/settings', function () {
    return view('admin.settings');
})->name('settings');

Route::get('/attendance', function () {
    return view('admin.attendance.index');
})->name('attendance.index');

Route::get('/leave', function () {
    return view('admin.leave.index');
})->name('leave.index');

Route::get('/reports', function () {
    return view('admin.reports.index');
})->name('reports.index');

Route::post('/tasks', function () {
    return redirect()
        ->route('admin.dashboard')
        ->with('success', 'Task creation form submitted successfully. Database integration is not yet implemented.');
})->name('tasks.store');

    });


    // Guest Authentication Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');

});

// Authenticated Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');



// Email Verification Routes
Route::middleware('auth')->group(function () {

    // Display verification notice
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');

    // Verify email through signed URL
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Resend verification email
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

});


// Regional Director
Route::prefix('regional-director')
    ->name('regional-director.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('regional-director.dashboard');
        })->name('dashboard');

       // Calendar
        Route::get('/calendar', function () {
            return view('regional-director.calendar.index');
        })->name('calendar.index');

        Route::get('/tasks', function () {
    return view('regional-director.tasks.index');
})->name('tasks.index');

    });

/*
|--------------------------------------------------------------------------
| Default Application Route
|--------------------------------------------------------------------------
*/


Route::get('/welcome', function () {
    return view('welcome');
});



