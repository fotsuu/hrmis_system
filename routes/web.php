<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DeductionController;
use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\UserController;

Route::middleware(['prevent-back-history'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect('/admin/dashboard');
});

Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Both Super Admin and Admin can see Dashboard/Analytics
    Route::middleware(['role:superadmin,admin'])->group(function() {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
    });

    // Only Admin can manage Employees, Payroll, Attendance, Deductions
    Route::middleware(['role:admin'])->group(function() {
        Route::resource('employees', EmployeeController::class)->names([
            'index' => 'employees.index',
            'create' => 'employees.create',
            'store' => 'employees.store',
            'edit' => 'employees.edit',
            'update' => 'employees.update',
            'destroy' => 'employees.destroy',
        ]);

        Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::get('/payroll/report', [PayrollController::class, 'report'])->name('payroll.report');
        Route::post('/payroll/process', [PayrollController::class, 'process'])->name('payroll.process');
        Route::get('/payroll/{employee}/payslip', [PayrollController::class, 'payslip'])->name('payroll.payslip');

        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

        Route::get('/deductions', [DeductionController::class, 'index'])->name('deductions.index');
        Route::post('/deductions', [DeductionController::class, 'store'])->name('deductions.store');
        Route::delete('/deductions/{deduction}', [DeductionController::class, 'destroy'])->name('deductions.destroy');

        Route::post('/allowances', [AllowanceController::class, 'store'])->name('allowances.store');
        Route::delete('/allowances/{allowance}', [AllowanceController::class, 'destroy'])->name('allowances.destroy');
    });

    // Only Super Admin can manage System Users
    Route::middleware(['role:superadmin'])->group(function() {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    });
});
});
