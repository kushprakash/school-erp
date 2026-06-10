<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExpenseCategory;
use App\Models\Vendor;
use App\Models\Expense;
use App\Models\ExpenseApproval;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    private function getBranchId()
    {
        $branchId = session('school_user_branch_id');
        if (!$branchId) {
            $branch = \App\Models\Branch::first();
            return $branch ? $branch->id : 1;
        }
        return $branchId;
    }

    // --- EXPENSE CATEGORIES CRUD ---
    public function categories()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $categories = ExpenseCategory::where('branch_id', $branchId)->latest()->get();

        return view('school.expense.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $branchId = $this->getBranchId();
            $category = ExpenseCategory::create([
                'branch_id' => $branchId,
                'name' => $request->name,
                'description' => $request->description,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('expense_categories', 'create', 'Created expense category: ' . $category->name);
            return response()->json(['success' => true, 'message' => 'Category created successfully.']);
        } catch (\Exception $e) {
            Log::error('Expense Category Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateCategory(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $category = ExpenseCategory::findOrFail($id);
            $category->update([
                'name' => $request->name,
                'description' => $request->description,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('expense_categories', 'update', 'Updated expense category: ' . $category->name);
            return response()->json(['success' => true, 'message' => 'Category updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Expense Category Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteCategory($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $category = ExpenseCategory::findOrFail($id);
            $category->delete();

            AuditLogController::log('expense_categories', 'delete', 'Deleted expense category: ' . $id);
            return response()->json(['success' => true, 'message' => 'Category deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Expense Category Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- VENDORS CRUD ---
    public function vendors()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $vendors = Vendor::where('branch_id', $branchId)->latest()->get();

        return view('school.expense.vendors', compact('vendors'));
    }

    public function storeVendor(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        try {
            $branchId = $this->getBranchId();
            $vendor = Vendor::create([
                'branch_id' => $branchId,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('vendors', 'create', 'Created vendor: ' . $vendor->name);
            return response()->json(['success' => true, 'message' => 'Vendor created successfully.']);
        } catch (\Exception $e) {
            Log::error('Vendor Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateVendor(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        try {
            $vendor = Vendor::findOrFail($id);
            $vendor->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('vendors', 'update', 'Updated vendor: ' . $vendor->name);
            return response()->json(['success' => true, 'message' => 'Vendor updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Vendor Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteVendor($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $vendor = Vendor::findOrFail($id);
            $vendor->delete();

            AuditLogController::log('vendors', 'delete', 'Deleted vendor: ' . $id);
            return response()->json(['success' => true, 'message' => 'Vendor deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Vendor Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- EXPENSE ENTRIES CRUD ---
    public function entries()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $expenses = Expense::with(['category', 'vendor'])->where('branch_id', $branchId)->latest()->get();
        $categories = ExpenseCategory::where('branch_id', $branchId)->orderBy('name')->get();
        $vendors = Vendor::where('branch_id', $branchId)->orderBy('name')->get();

        return view('school.expense.entries', compact('expenses', 'categories', 'vendors'));
    }

    public function storeEntry(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'payment_method' => 'required|string',
            'reference_no' => 'nullable|string|max:100',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'description' => 'nullable|string',
        ]);

        try {
            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $school = app('current_school');
                $schoolCode = $school->school_code ?? 'school_' . $school->id;
                
                $branchId = $this->getBranchId();
                $branch = \App\Models\Branch::find($branchId);
                $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
                $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/expenses";

                $bunnyService = new \App\Services\BunnyStorageService();
                if ($bunnyService->isConfigured()) {
                    $uploadResult = $bunnyService->upload($file, $folderPath);
                    if ($uploadResult['success']) {
                        $attachmentPath = $uploadResult['url'];
                    } else {
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('uploads/expenses'), $filename);
                        $attachmentPath = 'uploads/expenses/' . $filename;
                    }
                } else {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/expenses'), $filename);
                    $attachmentPath = 'uploads/expenses/' . $filename;
                }
            }

            Expense::create([
                'branch_id' => $this->getBranchId(),
                'expense_category_id' => $request->expense_category_id,
                'vendor_id' => $request->vendor_id,
                'title' => $request->title,
                'amount' => $request->amount,
                'expense_date' => $request->expense_date,
                'payment_method' => $request->payment_method,
                'reference_no' => $request->reference_no,
                'attachment' => $attachmentPath,
                'description' => $request->description,
                'status' => 'pending',
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('expenses', 'create', 'Logged new expense entry: ' . $request->title);
            return redirect()->route('school.expense.entries')->with('success', 'Expense entry logged successfully. Awaiting administrator approval.');
        } catch (\Exception $e) {
            Log::error('Expense Store Error: ' . $e->getMessage());
            return back()->with('error', 'Error logging expense: ' . $e->getMessage())->withInput();
        }
    }

    public function updateEntry(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'payment_method' => 'required|string',
            'reference_no' => 'nullable|string|max:100',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'description' => 'nullable|string',
        ]);

        try {
            $expense = Expense::findOrFail($id);
            
            // Only allow updates if expense is pending
            if ($expense->status !== 'pending') {
                return back()->with('error', 'Cannot update an expense that has already been processed (approved/rejected).');
            }

            $attachmentPath = $expense->attachment;
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $school = app('current_school');
                $schoolCode = $school->school_code ?? 'school_' . $school->id;
                
                $branchId = $this->getBranchId();
                $branch = \App\Models\Branch::find($branchId);
                $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
                $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/expenses";

                $bunnyService = new \App\Services\BunnyStorageService();
                if ($bunnyService->isConfigured()) {
                    $uploadResult = $bunnyService->upload($file, $folderPath);
                    if ($uploadResult['success']) {
                        $attachmentPath = $uploadResult['url'];
                    } else {
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('uploads/expenses'), $filename);
                        $attachmentPath = 'uploads/expenses/' . $filename;
                    }
                } else {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/expenses'), $filename);
                    $attachmentPath = 'uploads/expenses/' . $filename;
                }
            }

            $expense->update([
                'expense_category_id' => $request->expense_category_id,
                'vendor_id' => $request->vendor_id,
                'title' => $request->title,
                'amount' => $request->amount,
                'expense_date' => $request->expense_date,
                'payment_method' => $request->payment_method,
                'reference_no' => $request->reference_no,
                'attachment' => $attachmentPath,
                'description' => $request->description,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('expenses', 'update', 'Updated expense entry: ' . $expense->title);
            return redirect()->route('school.expense.entries')->with('success', 'Expense entry updated successfully.');
        } catch (\Exception $e) {
            Log::error('Expense Update Error: ' . $e->getMessage());
            return back()->with('error', 'Error updating expense: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteEntry($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $expense = Expense::findOrFail($id);
            if ($expense->status !== 'pending') {
                return response()->json(['success' => false, 'message' => 'Processed expenses cannot be deleted.']);
            }
            
            $expense->delete();

            AuditLogController::log('expenses', 'delete', 'Deleted expense entry: ' . $id);
            return response()->json(['success' => true, 'message' => 'Expense entry deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Expense Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- EXPENSE APPROVALS ---
    public function approvals()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $pendingExpenses = Expense::with(['category', 'vendor'])->where('branch_id', $branchId)->where('status', 'pending')->latest()->get();
        $processedExpenses = Expense::with(['category', 'vendor', 'approvals.approver'])->where('branch_id', $branchId)->whereIn('status', ['approved', 'rejected'])->latest()->get();

        return view('school.expense.approvals', compact('pendingExpenses', 'processedExpenses'));
    }

    public function processApproval(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'remarks' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $expense = Expense::findOrFail($id);
            
            if ($expense->status !== 'pending') {
                return back()->with('error', 'This expense has already been processed.');
            }

            $expense->update([
                'status' => $request->status,
                'updated_by' => session('school_user_id'),
            ]);

            ExpenseApproval::create([
                'expense_id' => $expense->id,
                'approved_by' => session('school_user_id'),
                'status' => $request->status,
                'remarks' => $request->remarks,
                'action_date' => now(),
            ]);

            DB::commit();

            AuditLogController::log('expenses', 'approve', 'Processed expense entry #' . $expense->id . ' as ' . $request->status);
            return redirect()->route('school.expense.approvals')->with('success', 'Expense has been ' . $request->status . ' successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Expense Process Approval Error: ' . $e->getMessage());
            return back()->with('error', 'Error processing approval: ' . $e->getMessage());
        }
    }

    // --- REPORTS ---
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();

        // Total approved expenses
        $totalApproved = Expense::where('branch_id', $branchId)->where('status', 'approved')->sum('amount');
        
        // Pending approvals count
        $pendingCount = Expense::where('branch_id', $branchId)->where('status', 'pending')->count();

        // Category breakdown
        $categoryBreakdown = Expense::where('expenses.branch_id', $branchId)
            ->where('expenses.status', 'approved')
            ->join('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
            ->select('expense_categories.name as category_name', DB::raw('SUM(expenses.amount) as total'))
            ->groupBy('expense_categories.name')
            ->get();

        // Monthly trends
        $monthlyExpenditure = Expense::where('branch_id', $branchId)
            ->where('status', 'approved')
            ->select(
                DB::raw('MONTH(expense_date) as month'),
                DB::raw('YEAR(expense_date) as year'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        // Filters for Detailed Log
        $query = Expense::with(['category', 'vendor'])->where('branch_id', $branchId);

        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->end_date);
        }
        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $expenses = $query->latest('expense_date')->get();
        $categories = ExpenseCategory::where('branch_id', $branchId)->orderBy('name')->get();

        return view('school.expense.reports', compact('totalApproved', 'pendingCount', 'categoryBreakdown', 'monthlyExpenditure', 'expenses', 'categories'));
    }
}
