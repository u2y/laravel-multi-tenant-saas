<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Tenant\AuthController as TenantAuthController;
use App\Http\Controllers\Tenant\TaskController;
use App\Http\Controllers\Tenant\SubmissionController;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/



Route::prefix('tenant/{schema}')
    ->middleware('tenant')
    ->group(function () {

        // Authentication Routes
        Route::get('/register', [TenantAuthController::class, 'register'])
            ->name('tenant.register');

        Route::post('/register', [TenantAuthController::class, 'store'])
            ->name('tenant.store');

        Route::get('/login', [TenantAuthController::class, 'login'])
            ->name('tenant.login');

        Route::post('/login', [TenantAuthController::class, 'authenticate'])
            ->name('tenant.authenticate');

        // Protected Routes
        Route::middleware('tenant.auth')->group(function () {

            Route::get('/dashboard', [TenantAuthController::class, 'dashboard'])
                ->name('tenant.dashboard');

            Route::post('/logout', [TenantAuthController::class, 'logout'])
                ->name('tenant.logout');

            // Task Routes
            Route::get('/tasks', [TaskController::class, 'index'])
                ->name('tenant.tasks.index');
                Route::post('/tasks/{id}/status',
    [TaskController::class, 'changeStatus'])
    ->name('tenant.tasks.status');

            Route::get('/tasks/create', [TaskController::class, 'create'])
                ->name('tenant.tasks.create');

            Route::post('/tasks', [TaskController::class, 'store'])
                ->name('tenant.tasks.store');

            Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])
                ->name('tenant.tasks.edit');

            Route::put('/tasks/{id}', [TaskController::class, 'update'])
                ->name('tenant.tasks.update');

            Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])
                ->name('tenant.tasks.destroy');

            // Submission Routes
            Route::get('/submissions', [SubmissionController::class, 'index'])
                ->name('tenant.submissions.index');

            Route::get('/tasks/{task_id}/submit', [SubmissionController::class, 'create'])
                ->name('tenant.submissions.create');

            Route::post('/submissions', [SubmissionController::class, 'store'])
                ->name('tenant.submissions.store');
        });

    });

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // Guest Routes
    Route::get('/login', [AuthController::class, 'login'])
        ->name('admin.login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('admin.authenticate');

    // Protected Routes
    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', [AuthController::class, 'dashboard'])
            ->name('admin.dashboard');

        // CRUD
        Route::resource('tenants', TenantController::class);

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('admin.logout');
    });

});

/*
|--------------------------------------------------------------------------
| Default Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('admin.login');
});

// Route::view('/dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// Route::view('/profile', 'profile')
//     ->middleware(['auth'])
//     ->name('profile');

require __DIR__.'/auth.php';