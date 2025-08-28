<?php

use App\Http\Controllers\StudentsController;
use App\Http\Controllers\TeachersController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "hello";
});


Route::get('students-read', [StudentsController::class, 'read']);
Route::get('students', [StudentsController::class, 'index']);

Route::get('students/add', [StudentsController::class, 'add']);
Route::post('students/create', [StudentsController::class, 'create']);

Route::get('students/edit/{id}', [StudentsController::class, 'edit']);
Route::post('students/update/{id}', [StudentsController::class, 'update']);

Route::delete('students/delete/{id}', [StudentsController::class, 'delete']);