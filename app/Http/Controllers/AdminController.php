<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_employees' => Employee::count(),
            'total_departments' => Department::count(),
            'regular' => Employee::where('status', 'Regular')->count(),
            'probationary' => Employee::where('status', 'Probationary')->count(),
        ];

        // Gender Distribution
        $genderData = Employee::select('gender', DB::raw('count(*) as count'))
            ->groupBy('gender')
            ->get();

        // Attendance Overview (1.2.2)
        $attendanceData = Attendance::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Salary Distribution (1.2.3)
        $salaryData = Employee::select('positions.position_name', DB::raw('AVG(positions.salary_rate) as avg_rate'))
            ->join('positions', 'employees.position_id', '=', 'positions.id')
            ->groupBy('positions.position_name')
            ->get();

        // Prescriptive Analytics
        $disciplinary = Attendance::query()
            ->select('employee_id')
            ->selectRaw("SUM(status = 'Late') as total_late")
            ->selectRaw("SUM(status = 'Absent') as total_absent")
            ->groupBy('employee_id')
            ->having('total_late', '>=', 5)
            ->orHaving('total_absent', '>=', 3)
            ->with('employee')
            ->get();

        $recommendations = Attendance::query()
            ->select('employee_id')
            ->selectRaw("COUNT(*) as total_days")
            ->selectRaw("SUM(status = 'Present') as total_present")
            ->groupBy('employee_id')
            ->havingRaw('total_present = total_days')
            ->whereHas('employee', function($query) {
                $query->where('status', 'Probationary');
            })
            ->with('employee')
            ->get();

        return view('admin.dashboard', compact('stats', 'genderData', 'attendanceData', 'salaryData', 'disciplinary', 'recommendations'));
    }
}
