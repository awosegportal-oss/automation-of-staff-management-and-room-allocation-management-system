<?php

use App\Http\Controllers\Admin\AccommodationCategoryController;
use App\Http\Controllers\Admin\AccommodationRequestController as AdminAccommodationRequestController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\HouseController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff\AccommodationRequestController as StaffAccommodationRequestController;
use App\Http\Controllers\Staff\ComplaintController as StaffComplaintController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:super_admin,admin,sub_admin')
        ->name('dashboard');

    Route::get('/staff/dashboard', [DashboardController::class, 'staff'])
        ->middleware('role:staff')
        ->name('staff.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Staff routes
    Route::middleware('role:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::resource('requests', StaffAccommodationRequestController::class)
            ->only(['index', 'create', 'store', 'show']);
        Route::resource('complaints', StaffComplaintController::class)
            ->only(['index', 'create', 'store', 'show']);
    });

    // Admin routes
    Route::middleware('role:super_admin,admin,sub_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserManagementController::class)
            ->only(['index', 'create', 'store', 'edit', 'update']);
        Route::resource('categories', AccommodationCategoryController::class);
        Route::resource('houses', HouseController::class);
        Route::resource('rooms', RoomController::class);

        Route::get('requests', [AdminAccommodationRequestController::class, 'index'])
            ->name('requests.index');
        Route::get('requests/{request}', [AdminAccommodationRequestController::class, 'show'])
            ->name('requests.show');
        Route::put('requests/{request}/status', [AdminAccommodationRequestController::class, 'updateStatus'])
            ->name('requests.update-status');
        Route::put('requests/{request}/room', [AdminAccommodationRequestController::class, 'changeRoom'])
            ->name('requests.change-room');

        Route::get('complaints', [AdminComplaintController::class, 'index'])
            ->name('complaints.index');
        Route::get('complaints/{complaint}', [AdminComplaintController::class, 'show'])
            ->name('complaints.show');
        Route::put('complaints/{complaint}', [AdminComplaintController::class, 'update'])
            ->name('complaints.update');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/{type}', [ReportController::class, 'generate'])->name('reports.generate');
    });
});

require __DIR__ . '/auth.php';
