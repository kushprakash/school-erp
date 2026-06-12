<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeDiscount;
use App\Models\Student;

class FeeDiscountController extends Controller
{
    protected function getBranchId()
    {
        return 1;
    }

    public function index(Request $request)
    {
        $branchId = $this->getBranchId();
        // type: scholarship, student_discount, sibling_discount
        $type = $request->get('type', 'scholarship'); 
        
        $discounts = FeeDiscount::with('student')
            ->where('branch_id', $branchId)
            ->where('type', $type)
            ->get();
            
        $students = Student::where('branch_id', $branchId)->where('status', 'active')->get();

        return view('school.fees.discounts', compact('discounts', 'type', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|in:scholarship,student_discount,sibling_discount',
            'mode' => 'required|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
            'applicable_month' => 'nullable|integer|min:1|max:12',
            'applicable_year' => 'nullable|integer',
        ]);

        $branchId = $this->getBranchId();

        FeeDiscount::create([
            'branch_id' => $branchId,
            'student_id' => $request->student_id,
            'type' => $request->type,
            'mode' => $request->mode,
            'amount' => $request->amount,
            'applicable_month' => $request->applicable_month,
            'applicable_year' => $request->applicable_year,
        ]);

        return redirect()->route('school.fee.discounts', ['type' => $request->type])
            ->with('success', 'Discount added successfully');
    }

    public function destroy($id)
    {
        $discount = FeeDiscount::findOrFail($id);
        $type = $discount->type;
        $discount->delete();

        return redirect()->route('school.fee.discounts', ['type' => $type])
            ->with('success', 'Discount removed successfully');
    }
}
