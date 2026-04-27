<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeApiController;

Route::post('/login', [EmployeeApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [EmployeeApiController::class, 'getProfile']);
    Route::get('/payroll', [EmployeeApiController::class, 'getPayroll']);
    Route::post('/update-profile', [EmployeeApiController::class, 'updateProfile']);
    Route::get('/download-payslip', [EmployeeApiController::class, 'downloadPayslip']);
});

// Non-auth routes for initial testing if needed (matching the previous vanilla logic which didn't have heavy auth)
Route::get('/public/profile', [EmployeeApiController::class, 'getProfile']);
Route::get('/public/payroll', [EmployeeApiController::class, 'getPayroll']);
Route::post('/public/update-profile', [EmployeeApiController::class, 'updateProfile']);
Route::get('/public/download-payslip', [EmployeeApiController::class, 'downloadPayslip']);
