<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StudentController;

// Route::get('/', function () {
//     return view('home');
// });

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', [RoleController::class, 'index']);
Route::get('/students', [StudentController::class, 'index']);

Route::get('/students/create', [StudentController::class, 'create']);

Route::post('/students/store', [StudentController::class, 'store']);

Route::get('/students/edit/{id}', [StudentController::class, 'edit']);

Route::put('/students/update/{id}', [StudentController::class, 'update']);

Route::delete('/students/delete/{id}', [StudentController::class, 'destroy']);
