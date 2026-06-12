<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeRefund;
use App\Models\FeeCollection;

class FeeRefundController extends Controller
{
    protected function getBranchId()
    {
        return 1;
    }

    public function index()
    {
        $branchId = $this->getBranchId();
        
        $refunds = FeeRefund::with(['feeCollection.student', 'refundedBy'])
            ->where('branch_id', $branchId)
            ->get();
            
        $collections = FeeCollection::with('student')
            ->where('branch_id', $branchId)
            ->get();

        return view('school.fees.refunds', compact('refunds', 'collections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fee_collection_id' => 'required|exists:fee_collections,id',
            'refund_amount' => 'required|numeric|min:1',
            'refund_reason' => 'required|string|max:255',
            'refund_date' => 'required|date',
        ]);

        $branchId = $this->getBranchId();
        $collection = FeeCollection::where('branch_id', $branchId)->findOrFail($request->fee_collection_id);

        if ($request->refund_amount > $collection->total_amount) {
            return back()->with('error', 'Refund amount cannot exceed collected amount.');
        }

        FeeRefund::create([
            'branch_id' => $branchId,
            'fee_collection_id' => $collection->id,
            'refund_amount' => $request->refund_amount,
            'refund_reason' => $request->refund_reason,
            'refund_date' => $request->refund_date,
            'refunded_by' => auth()->id(),
        ]);

        return back()->with('success', 'Refund processed successfully');
    }
}
