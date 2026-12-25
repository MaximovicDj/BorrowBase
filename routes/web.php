<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EquipmentUnitController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::post('/categories/toggle-status/{category}', [CategoryController::class, 'toggleStatus'])
        ->name('categories.toggle.status');

    Route::post('/users/toggle-status/{user}', [UserController::class, 'toggleStatus'])
        ->name('users.toggle.status');

    Route::post('/equipments/toggle-status/{equipment}', [EquipmentController::class, 'toggleStatus'])
        ->name('equipments.toggle.status');

    Route::resources([
        'categories' => CategoryController::class,
        'users' => UserController::class,
        'roles' => RoleController::class,
        'equipments' => EquipmentController::class,
        'equipment_units' => EquipmentUnitController::class,
    ]);
});

require __DIR__.'/settings.php';
