<?php

use App\Landlord\Controllers\LandlordController;
use Illuminate\Support\Facades\Route;

Route::domain('admin.localhost')->group(function () {
    Route::get('/', [LandlordController::class, 'dashboard'])->name('landlord.dashboard');

    Route::prefix('tenants')->name('landlord.tenants.')->group(function () {
        Route::get('/', [LandlordController::class, 'tenantsIndex'])->name('index');
        Route::post('/', [LandlordController::class, 'tenantsCreate'])->name('create');
    });
});
