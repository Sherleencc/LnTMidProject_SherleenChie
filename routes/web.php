<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\EmployeeController;

Route::resource('employees', EmployeeController::class);
Route::get('/', [EmployeeController::class, 'index']);
Route::get('/create', [EmployeeController::class, 'create']);
Route::post('/store', [EmployeeController::class, 'storeWeb']);
Route::get('/edit/{id}', [EmployeeController::class, 'edit']);
Route::post('/update/{id}', [EmployeeController::class, 'updateWeb']);
Route::post('/delete/{id}', [EmployeeController::class, 'destroyWeb']);
