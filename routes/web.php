<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;

// Sekarang route utamamu hanya ini
Route::get('/dosen', [DosenController::class, 'index']);