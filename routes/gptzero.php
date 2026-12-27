<?php

use hexa_package_gptzero\Http\Controllers\GptZeroController;
use hexa_package_gptzero\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'locked', 'system_lock', 'two_factor', 'role'])->group(function () {
    Route::get('gptzero/settings', [SettingsController::class, 'index'])->name('gptzero.settings');
    Route::post('gptzero/settings', [SettingsController::class, 'save'])->name('gptzero.settings.save');
    Route::post('gptzero/settings/test', [SettingsController::class, 'test'])->name('gptzero.settings.test');
    Route::post('gptzero/test', [GptZeroController::class, 'testConnection'])->name('gptzero.test');
    Route::get('raw-gptzero', [GptZeroController::class, 'raw'])->name('gptzero.raw');
    Route::post('gptzero/detect', [GptZeroController::class, 'detect'])->name('gptzero.detect');
});
