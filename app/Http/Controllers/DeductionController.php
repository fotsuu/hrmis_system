<?php

namespace App\Http\Controllers;

use App\Models\Deduction;
use App\Models\Employee;
use Illuminate\Http\Request;

class DeductionController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->has('employee_id')) {
            return redirect()->route('employees.index')->with('error', 'Please select an employee first.');
        }
        $employee = Employee::with(['deductions', 'allowances'])->findOrFail($request->employee_id);
        return view('admin.deductions.index', compact('employee'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required',
            'amount' => 'required|numeric'
        ]);

        Deduction::create($validated);

        return redirect()->back()->with('success', 'Deduction added successfully!');
    }

    public function destroy(Deduction $deduction)
    {
        $deduction->delete();
        return redirect()->back()->with('success', 'Deduction removed successfully!');
    }
}
