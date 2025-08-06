<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;

// Registers routes for index, create, store, show, edit, update, destroy
Route::resource('guru', GuruController::class);
