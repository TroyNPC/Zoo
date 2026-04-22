<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimalsController;

// INDEX (list all animals)
Route::get('/animals', [AnimalsController::class, 'index']);

// STORE (add new animal)
Route::post('/animals', [AnimalsController::class, 'store']);

// SHOW (view single animal)
Route::get('/animals/{id}', [AnimalsController::class, 'show']);

// EDIT (edit form)
Route::get('/animals/{id}/edit', [AnimalsController::class, 'edit']);

// UPDATE (save edited animal)
Route::put('/animals/{id}', [AnimalsController::class, 'update']);

// DELETE (remove animal)
Route::delete('/animals/{id}', [AnimalsController::class, 'destroy']);