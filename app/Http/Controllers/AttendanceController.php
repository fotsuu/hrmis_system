<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $today = now()->format('Y-m-d');
        $employees = Employee::with(['attendance' => function($query) use ($today) {
            $query->where('date', $today);
        }])->get();

        return view('admin.attendance.index', compact('employees', 'today'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'status' => 'required',
        ]);

        Attendance::updateOrCreate(
            ['employee_id' => $request->employee_id, 'date' => now()->format('Y-m-d')],
            ['status' => $request->status, 'time_in' => now()->format('H:i:s')]
        );

        return redirect()->back()->with('success', 'Attendance marked successfully.');
    }
}
