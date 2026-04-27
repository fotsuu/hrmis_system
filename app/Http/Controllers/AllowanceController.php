<?php

namespace App\Http\Controllers;

use App\Models\Allowance;
use Illuminate\Http\Request;

class AllowanceController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|string',
            'amount' => 'required|numeric'
        ]);

        Allowance::create($validated);

        return redirect()->back()->with('success', 'Benefit/Allowance added successfully!');
    }

    public function destroy(Allowance $allowance)
    {
        $allowance->delete();
        return redirect()->back()->with('success', 'Benefit/Allowance removed successfully!');
    }
}
