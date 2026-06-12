<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FineRule;

class FineRuleController extends Controller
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
        
        $fineRules = FineRule::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.fees.fine_rules', compact('fineRules'));
    }

    public function store(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'fine_type' => 'required|in:fixed,daily,monthly',
            'due_date_day' => 'required|integer|min:1|max:31',
            'grace_days' => 'required|integer|min:0',
            'fine_amount' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        // If making this active, maybe deactivate others if school only allows 1 rule
        if ($request->status == 'active') {
            FineRule::where('branch_id', $this->getBranchId())->update(['status' => 'inactive']);
        }

        FineRule::create([
            'branch_id' => $this->getBranchId(),
            'fine_type' => $request->fine_type,
            'due_date_day' => $request->due_date_day,
            'grace_days' => $request->grace_days,
            'fine_amount' => $request->fine_amount,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Fine Rule added successfully.');
    }

    public function update(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'id' => 'required|exists:fine_rules,id',
            'fine_type' => 'required|in:fixed,daily,monthly',
            'due_date_day' => 'required|integer|min:1|max:31',
            'grace_days' => 'required|integer|min:0',
            'fine_amount' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->status == 'active') {
            FineRule::where('branch_id', $this->getBranchId())
                    ->where('id', '!=', $request->id)
                    ->update(['status' => 'inactive']);
        }

        $fineRule = FineRule::where('branch_id', $this->getBranchId())->findOrFail($request->id);
        
        $fineRule->update([
            'fine_type' => $request->fine_type,
            'due_date_day' => $request->due_date_day,
            'grace_days' => $request->grace_days,
            'fine_amount' => $request->fine_amount,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Fine Rule updated successfully.');
    }

    public function destroy($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $fineRule = FineRule::where('branch_id', $this->getBranchId())->findOrFail($id);
        $fineRule->delete();

        return redirect()->back()->with('success', 'Fine Rule deleted successfully.');
    }
}
