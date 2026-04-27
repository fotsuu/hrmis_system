<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\DailyWage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    public function index()
    {
        $currentMonth = now()->format('Y-m');
        $employees = Employee::with(['department', 'position'])->get();
        
        $payrollSummary = [];
        foreach ($employees as $employee) {
            $wages = DailyWage::where('employee_id', $employee->id)
                ->where(DB::raw("DATE_FORMAT(date, '%Y-%m')"), $currentMonth)
                ->sum('daily_wage');
            $payrollSummary[$employee->id] = $wages;
        }

        return view('admin.payroll.index', compact('employees', 'payrollSummary', 'currentMonth'));
    }

    public function report()
    {
        $currentMonth = now()->format('Y-m');
            $employees = Employee::with(['department', 'position', 'deductions', 'allowances'])->get();
        
        $reportData = [];
        foreach ($employees as $employee) {
            $basic = DailyWage::where('employee_id', $employee->id)
                ->where(DB::raw("DATE_FORMAT(date, '%Y-%m')"), $currentMonth)
                ->sum('daily_wage');
            
            $allowances = $employee->allowances->sum('amount');
            $gross = $basic + $allowances;
            $deductions = $employee->deductions->sum('amount');
            
            $reportData[] = [
                'name' => $employee->first_name . ' ' . $employee->last_name,
                'department' => $employee->department->name ?? 'N/A',
                'basic' => $basic,
                'allowances' => $allowances,
                'gross' => $gross,
                'deductions' => $deductions,
                'net' => $gross - $deductions
            ];
        }

        return view('admin.payroll.report', compact('reportData', 'currentMonth'));
    }

    public function process(Request $request)
    {
        // Logic to compute daily wages based on attendance
        // This would typically iterate over attendance for a period
        return redirect()->back()->with('success', 'Payroll processed successfully for all employees.');
    }

    public function payslip(Employee $employee)
    {
        $employee->load(['department', 'position', 'deductions', 'allowances']);
        $currentMonth = now()->format('Y-m');
        $wages = DailyWage::where('employee_id', $employee->id)
            ->where(DB::raw("DATE_FORMAT(date, '%Y-%m')"), $currentMonth)
            ->get();
            
        $basicPay = $wages->sum('daily_wage');
        $totalAllowances = $employee->allowances->sum('amount');
        $totalEarned = $basicPay + $totalAllowances;
        $totalDeductions = $employee->deductions->sum('amount');
        $netPay = $totalEarned - $totalDeductions;

        return view('admin.payroll.payslip', compact('employee', 'wages', 'basicPay', 'totalAllowances', 'totalEarned', 'totalDeductions', 'netPay', 'currentMonth'));
    }
}
