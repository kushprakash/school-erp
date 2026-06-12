<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeGroup;

class FeeGroupController extends Controller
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
        
        $feeGroups = FeeGroup::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.fees.fee_groups', compact('feeGroups'));
    }

    public function store(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        FeeGroup::create([
            'branch_id' => $this->getBranchId(),
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Fee Group added successfully.');
    }

    public function update(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'id' => 'required|exists:fee_groups,id',
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $feeGroup = FeeGroup::where('branch_id', $this->getBranchId())->findOrFail($request->id);
        
        $feeGroup->update([
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Fee Group updated successfully.');
    }

    public function destroy($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $feeGroup = FeeGroup::where('branch_id', $this->getBranchId())->findOrFail($id);
        $feeGroup->delete();

        return redirect()->back()->with('success', 'Fee Group deleted successfully.');
    }
}
