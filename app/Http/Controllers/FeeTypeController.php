<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeType;

class FeeTypeController extends Controller
{
    private function getBranchId()
    {
        $branchId = session('school_user_branch_id');
        if (!$branchId) {
            $branch = \App\Models\Branch::first();
            return $branch ? $branch->id : 1;
        }
        return $branchId;
    }

    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    public function index()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $feeTypes = FeeType::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.fees.fee_types', compact('feeTypes'));
    }

    public function store(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        FeeType::create([
            'branch_id' => $this->getBranchId(),
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Fee Type added successfully.');
    }

    public function update(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'id' => 'required|exists:fee_types,id',
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $feeType = FeeType::where('branch_id', $this->getBranchId())->findOrFail($request->id);
        
        $feeType->update([
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Fee Type updated successfully.');
    }

    public function destroy($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $feeType = FeeType::where('branch_id', $this->getBranchId())->findOrFail($id);
        $feeType->delete();

        return redirect()->back()->with('success', 'Fee Type deleted successfully.');
    }
}
