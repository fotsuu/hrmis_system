<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\DailyWage;
use App\Models\Payslip;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EmployeeApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->role === 'employee') {
                return response()->json([
                    "status" => "success",
                    "message" => "Login successful",
                    "user" => [
                        "id" => $user->id,
                        "employee_id" => $user->employee_id,
                        "username" => $user->username,
                        "role" => $user->role
                    ]
                ]);
            }
            return response()->json(["status" => "error", "message" => "Only employees can log in through the mobile app."], 403);
        }

        return response()->json(["status" => "error", "message" => "Invalid username or password."], 401);
    }

    public function getProfile(Request $request)
    {
        $employeeId = $request->query('employee_id');
        $employee = Employee::with(['department', 'position', 'addresses'])->find($employeeId);

        if ($employee) {
            return response()->json(["status" => "success", "data" => $employee]);
        }

        return response()->json(["status" => "error", "message" => "Employee not found."], 404);
    }

    public function getPayroll(Request $request)
    {
        $employeeId = $request->query('employee_id');
        $currentMonth = now()->format('Y-m');

        $history = DailyWage::where('employee_id', $employeeId)->orderBy('date', 'desc')->get();
        $monthlyTotal = DailyWage::where('employee_id', $employeeId)
            ->where(DB::raw("DATE_FORMAT(date, '%Y-%m')"), $currentMonth)
            ->sum('daily_wage');

        $employee = Employee::with(['position', 'deductions'])->find($employeeId);
        $totalDeductions = $employee ? $employee->deductions->sum('amount') : 0;

        return response()->json([
            "status" => "success",
            "current_month_total" => $monthlyTotal,
            "net_pay" => $monthlyTotal - $totalDeductions,
            "deductions" => $employee ? $employee->deductions : [],
            "base_rates" => $employee ? $employee->position : null,
            "history" => $history
        ]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'email' => 'required|email',
            'phone_number' => 'required',
        ]);

        $employee = Employee::find($request->employee_id);
        if ($employee) {
            $employee->update($request->only(['email', 'phone_number', 'emergency_contact_name', 'emergency_contact_phone']));
            return response()->json(["status" => "success", "message" => "Profile updated successfully."]);
        }

        return response()->json(["status" => "error", "message" => "Failed to update profile."], 404);
    }

    public function downloadPayslip(Request $request)
    {
        $employeeId = $request->query('employee_id');
        $payslip = Payslip::where('employee_id', $employeeId)->orderBy('date_uploaded', 'desc')->first();

        if ($payslip) {
            return response()->json([
                "status" => "success",
                "date_uploaded" => $payslip->date_uploaded,
                "pdf_base64" => base64_encode($payslip->payslip_pdf)
            ]);
        }

        return response()->json(["status" => "error", "message" => "No payslips found for this employee."], 404);
    }
}
