<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SalaryDeduction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SalaryController extends Controller
{
    public function show($id)
    {
        $karyawan = User::with(['salaryDeductions' => function($query) {
            $query->whereMonth('deduction_date', now()->month)
                  ->whereYear('deduction_date', now()->year)
                  ->orderBy('deduction_date', 'desc');
        }])->findOrFail($id);

        $totalDeductions = $karyawan->salaryDeductions->sum('amount');
        $netSalary = $karyawan->salary - $totalDeductions;

        return view('admin.karyawan.salary', compact('karyawan', 'totalDeductions', 'netSalary'));
    }

    public function addDeduction(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
            'deduction_date' => 'required|date',
        ]);

        SalaryDeduction::create([
            'user_id' => $id,
            'amount' => $request->amount,
            'reason' => $request->reason,
            'deduction_date' => $request->deduction_date,
            'status' => 'active',
        ]);

        return redirect()->back()->with('success', 'Potongan gaji berhasil ditambahkan!');
    }

    public function removeDeduction($id)
    {
        $deduction = SalaryDeduction::findOrFail($id);
        $deduction->delete();

        return redirect()->back()->with('success', 'Potongan gaji berhasil dihapus!');
    }
}