<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Resource route for students
Route::resource('students', StudentController::class);
