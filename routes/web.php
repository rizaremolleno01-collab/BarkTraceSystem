<?php

use App\Http\Controllers\AdoptionRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DogController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ImpoundRecordController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

Route::get('/', [DogController::class, 'welcome'])->name('home');
Route::get('/home', [DashboardController::class, 'home'])->name('user.home');
Route::get('/available-dogs', [DogController::class, 'available'])->name('dogs.available');
Route::get('/available-dogs/{dog}', [DogController::class, 'showAvailable'])->name('dogs.public-show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/process-login', [LoginController::class, 'process_login'])
        ->middleware('throttle:6,1')
        ->name('process_login');
    Route::get('/register', [RegistrationController::class, 'create'])->name('register');
    Route::post('/register', [RegistrationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.home');
    })->name('dashboard');
    Route::middleware('user')->group(function () {
        Route::get('/my-adoption-requests', [AdoptionRequestController::class, 'mine'])
            ->name('adoptions.mine');
        Route::post('/available-dogs/{dog}/adoption-requests', [AdoptionRequestController::class, 'store'])
            ->name('adoptions.store');
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/reports', [DashboardController::class, 'reports'])->name('admin.reports');
        Route::get('/admin/reports/pdf', [DashboardController::class, 'downloadReport'])->name('admin.reports.pdf');

        Route::get('/dogs', [DogController::class, 'index'])->name('dogs.index');
        Route::get('/dogs/create', [DogController::class, 'create'])->name('dogs.create');
        Route::post('/dogs/store', [DogController::class, 'store'])->name('dogs.store');
        Route::get('/dogs/archived', [DogController::class, 'archived'])->name('dogs.archived');
        Route::get('/dogs/{dog}/qr-code', [DogController::class, 'qrCode'])->name('dogs.qr-code');
        Route::get('/dogs/{id}/edit', [DogController::class, 'edit'])->name('dogs.edit');
        Route::post('/dogs/{id}/update', [DogController::class, 'update'])->name('dogs.update');
        Route::delete('/dogs/{id}', [DogController::class, 'destroy'])->name('dogs.destroy');
        Route::post('/dogs/{id}/remove', [DogController::class, 'remove'])->name('dogs.remove');
        Route::post('/dogs/{id}/restore', [DogController::class, 'restore'])->name('dogs.restore');

        Route::get('/impound-records', [ImpoundRecordController::class, 'index'])->name('impounds.index');
        Route::get('/impound-records/create', [ImpoundRecordController::class, 'create'])->name('impounds.create');
        Route::post('/impound-records', [ImpoundRecordController::class, 'store'])->name('impounds.store');
        Route::get('/impound-records/{impoundRecord}/edit', [ImpoundRecordController::class, 'edit'])->name('impounds.edit');
        Route::put('/impound-records/{impoundRecord}', [ImpoundRecordController::class, 'update'])->name('impounds.update');
        Route::delete('/impound-records/{impoundRecord}', [ImpoundRecordController::class, 'destroy'])->name('impounds.destroy');

        Route::get('/adoption-requests', [AdoptionRequestController::class, 'adminIndex'])
            ->name('adoptions.admin.index');
        Route::post('/adoption-requests/{adoptionRequest}/approve', [AdoptionRequestController::class, 'approve'])
            ->name('adoptions.approve');
        Route::post('/adoption-requests/{adoptionRequest}/reject', [AdoptionRequestController::class, 'reject'])
            ->name('adoptions.reject');
        Route::get('/adoption-records', [AdoptionRequestController::class, 'records'])
            ->name('adoptions.records');

        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
        Route::post('/users/store', [UserManagementController::class, 'store'])->name('users.store');
        Route::get('/users/archived', [UserManagementController::class, 'archived'])->name('users.archived');
        Route::get('/users/{userid}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
        Route::post('/users/{userid}/update', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{userid}', [UserManagementController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{userid}/remove', [UserManagementController::class, 'remove'])->name('users.remove');
        Route::post('/users/{userid}/restore', [UserManagementController::class, 'restore'])->name('users.restore');

        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    });
});

Route::get('/storage/{path}', function ($path) {
    $file = storage_path('app/public/' . $path);
    if (!file_exists($file)) {
        abort(404);
    }
    return Response::file($file);
})->where('path', '.*');