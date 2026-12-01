<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Book;
use App\Models\BookIssue;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeLeave;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\InventoryStockIn;
use App\Models\InventoryStockOut;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\LibraryFine;
use App\Models\Payroll;
use App\Models\Purchase;
use App\Models\Student;
use App\Models\Vendor;
use Illuminate\Http\Request;

class OperationsApiController extends Controller
{
    protected function ensureAuth()
    {
        if (!session()->has('school_user_logged_in')) {
            abort(response()->json(['message' => 'Unauthorized'], 401));
        }
    }

    protected function branchId(): int
    {
        return (int) (session('school_user_branch_id') ?: (Branch::first()->id ?? 1));
    }

    protected function sessionId(): ?int
    {
        return session('school_academic_session_id')
            ?: (AcademicSession::where('is_current', 1)->first()->id ?? AcademicSession::first()->id ?? null);
    }

    // ─── HR Setup, Employees, Leaves, Payroll ───────────────────
    public function hrSetup()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'departments' => Department::where('branch_id', $bid)->latest('id')->get(),
            'designations' => Designation::where('branch_id', $bid)->latest('id')->get(),
        ]);
    }

    public function storeHrSetup(Request $request, string $type)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string']);
        $model = $type === 'departments' ? Department::class : Designation::class;
        $item = $model::create(['branch_id' => $this->branchId(), 'name' => $request->name, 'description' => $request->description]);
        return response()->json(['message' => 'Saved successfully.', 'item' => $item], 201);
    }

    public function destroyHrSetup(string $type, int $id)
    {
        $this->ensureAuth();
        $model = $type === 'departments' ? Department::class : Designation::class;
        $model::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully.']);
    }

    public function employees()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'items' => Employee::where('branch_id', $bid)->with(['department', 'designation'])->latest('id')->get(),
            'departments' => Department::where('branch_id', $bid)->get(['id', 'name']),
            'designations' => Designation::where('branch_id', $bid)->get(['id', 'name']),
        ]);
    }

    public function storeEmployee(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['first_name' => 'required|string']);
        $code = $request->employee_code ?: ('EMP-' . str_pad((string) (Employee::max('id') + 1), 4, '0', STR_PAD_LEFT));
        $item = Employee::create($request->all() + [
            'branch_id' => $this->branchId(),
            'employee_code' => $code,
            'status' => $request->status ?? 'active',
        ]);
        return response()->json(['message' => 'Employee created successfully.', 'item' => $item], 201);
    }

    public function updateEmployee(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = Employee::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Employee updated successfully.', 'item' => $item]);
    }

    public function destroyEmployee(int $id)
    {
        $this->ensureAuth();
        Employee::findOrFail($id)->delete();
        return response()->json(['message' => 'Employee deleted.']);
    }

    public function leaves()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'items' => EmployeeLeave::where('branch_id', $bid)->with('employee')->latest('id')->get(),
            'employees' => Employee::where('branch_id', $bid)->where('status', 'active')->get(['id', 'first_name', 'last_name', 'employee_code']),
        ]);
    }

    public function storeLeave(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['employee_id' => 'required|integer', 'start_date' => 'required|date', 'end_date' => 'required|date']);
        $item = EmployeeLeave::create($request->all() + ['branch_id' => $this->branchId(), 'status' => 'pending']);
        return response()->json(['message' => 'Leave request submitted.', 'item' => $item], 201);
    }

    public function updateLeaveStatus(Request $request, int $id)
    {
        $this->ensureAuth();
        $leave = EmployeeLeave::findOrFail($id);
        $leave->update(['status' => $request->status ?? 'approved']);
        return response()->json(['message' => 'Leave status updated.', 'item' => $leave]);
    }

    public function payrolls(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $month = $request->query('month', date('Y-m'));
        return response()->json([
            'items' => Payroll::where('branch_id', $bid)->where('month', $month)->with('employee')->latest('id')->get(),
            'employees' => Employee::where('branch_id', $bid)->where('status', 'active')->get(['id', 'first_name', 'last_name', 'employee_code', 'basic_salary']),
            'month' => $month,
        ]);
    }

    public function generatePayroll(Request $request)
    {
        $this->ensureAuth();
        $month = $request->input('month', date('Y-m'));
        $bid = $this->branchId();
        $employees = Employee::where('branch_id', $bid)->where('status', 'active')->get();
        $count = 0;
        foreach ($employees as $emp) {
            Payroll::firstOrCreate(
                ['branch_id' => $bid, 'employee_id' => $emp->id, 'month' => $month],
                [
                    'basic_salary' => $emp->basic_salary ?? 0,
                    'allowances' => 0,
                    'deductions' => 0,
                    'net_salary' => $emp->basic_salary ?? 0,
                    'status' => 'generated',
                ]
            );
            $count++;
        }
        return response()->json(['message' => "Generated payroll for {$count} employees ({$month})."]);
    }

    public function payPayroll(int $id)
    {
        $this->ensureAuth();
        $p = Payroll::findOrFail($id);
        $p->update(['status' => 'paid', 'payment_date' => date('Y-m-d')]);
        return response()->json(['message' => 'Payroll marked as paid.', 'item' => $p]);
    }

    public function hrReports()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'total_employees' => Employee::where('branch_id', $bid)->count(),
            'active_employees' => Employee::where('branch_id', $bid)->where('status', 'active')->count(),
            'pending_leaves' => EmployeeLeave::where('branch_id', $bid)->where('status', 'pending')->count(),
            'total_payroll_paid' => (float) Payroll::where('branch_id', $bid)->where('status', 'paid')->sum('net_salary'),
        ]);
    }

    // ─── Office Expense ─────────────────────────────────────────
    public function expenseModule(string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return match ($type) {
            'categories' => response()->json(['items' => ExpenseCategory::where('branch_id', $bid)->latest('id')->get()]),
            'vendors' => response()->json(['items' => Vendor::where('branch_id', $bid)->latest('id')->get()]),
            'entries', 'approvals' => response()->json([
                'items' => Expense::where('branch_id', $bid)->with(['category', 'vendor'])->latest('id')->get(),
                'categories' => ExpenseCategory::where('branch_id', $bid)->get(['id', 'name']),
                'vendors' => Vendor::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'reports' => response()->json([
                'total_expense' => (float) Expense::where('branch_id', $bid)->sum('amount'),
                'approved_expense' => (float) Expense::where('branch_id', $bid)->where('status', 'approved')->sum('amount'),
                'pending_count' => Expense::where('branch_id', $bid)->where('status', 'pending')->count(),
                'items' => Expense::where('branch_id', $bid)->with(['category', 'vendor'])->latest('id')->take(100)->get(),
            ]),
            default => abort(404),
        };
    }

    public function storeExpenseModule(Request $request, string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $model = match ($type) {
            'categories' => ExpenseCategory::class,
            'vendors' => Vendor::class,
            'entries' => Expense::class,
            default => abort(404),
        };
        $item = $model::create($request->all() + ['branch_id' => $bid, 'created_by' => session('school_user_id')]);
        return response()->json(['message' => 'Saved successfully.', 'item' => $item], 201);
    }

    public function updateExpenseModule(Request $request, string $type, int $id)
    {
        $this->ensureAuth();
        $model = match ($type) {
            'categories' => ExpenseCategory::class,
            'vendors' => Vendor::class,
            'entries', 'approvals' => Expense::class,
            default => abort(404),
        };
        $item = $model::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Updated successfully.', 'item' => $item]);
    }

    public function destroyExpenseModule(string $type, int $id)
    {
        $this->ensureAuth();
        $model = match ($type) {
            'categories' => ExpenseCategory::class,
            'vendors' => Vendor::class,
            'entries' => Expense::class,
            default => abort(404),
        };
        $model::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully.']);
    }

    // ─── Inventory ──────────────────────────────────────────────
    public function inventoryModule(string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return match ($type) {
            'categories' => response()->json(['items' => ItemCategory::where('branch_id', $bid)->latest('id')->get()]),
            'items' => response()->json([
                'items' => Item::where('branch_id', $bid)->with('category')->latest('id')->get(),
                'categories' => ItemCategory::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'vendors' => response()->json(['items' => Vendor::where('branch_id', $bid)->latest('id')->get()]),
            'purchases' => response()->json([
                'items' => Purchase::where('branch_id', $bid)->with(['item', 'vendor'])->latest('id')->get(),
                'items_list' => Item::where('branch_id', $bid)->get(['id', 'name']),
                'vendors' => Vendor::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'stock-in' => response()->json([
                'items' => InventoryStockIn::where('branch_id', $bid)->with('item')->latest('id')->get(),
                'items_list' => Item::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'stock-out' => response()->json([
                'items' => InventoryStockOut::where('branch_id', $bid)->with('item')->latest('id')->get(),
                'items_list' => Item::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'reports' => response()->json([
                'total_items' => Item::where('branch_id', $bid)->count(),
                'total_purchases' => (float) Purchase::where('branch_id', $bid)->sum('total_amount'),
                'items' => Item::where('branch_id', $bid)->with('category')->get(),
            ]),
            default => abort(404),
        };
    }

    public function storeInventoryModule(Request $request, string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $model = match ($type) {
            'categories' => ItemCategory::class,
            'items' => Item::class,
            'vendors' => Vendor::class,
            'purchases' => Purchase::class,
            'stock-in' => InventoryStockIn::class,
            'stock-out' => InventoryStockOut::class,
            default => abort(404),
        };
        $item = $model::create($request->all() + ['branch_id' => $bid, 'created_by' => session('school_user_id')]);
        return response()->json(['message' => 'Saved successfully.', 'item' => $item], 201);
    }

    public function updateInventoryModule(Request $request, string $type, int $id)
    {
        $this->ensureAuth();
        $model = match ($type) {
            'categories' => ItemCategory::class,
            'items' => Item::class,
            'vendors' => Vendor::class,
            'purchases' => Purchase::class,
            default => abort(404),
        };
        $item = $model::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Updated successfully.', 'item' => $item]);
    }

    public function destroyInventoryModule(string $type, int $id)
    {
        $this->ensureAuth();
        $model = match ($type) {
            'categories' => ItemCategory::class,
            'items' => Item::class,
            'vendors' => Vendor::class,
            'purchases' => Purchase::class,
            'stock-in' => InventoryStockIn::class,
            'stock-out' => InventoryStockOut::class,
            default => abort(404),
        };
        $model::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully.']);
    }

    // ─── Library ────────────────────────────────────────────────
    public function libraryModule(string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return match ($type) {
            'books' => response()->json(['items' => Book::where('branch_id', $bid)->latest('id')->get()]),
            'issues', 'returns' => response()->json([
                'items' => BookIssue::where('branch_id', $bid)->with(['book', 'student'])->latest('id')->get(),
                'books' => Book::where('branch_id', $bid)->get(['id', 'title', 'isbn']),
                'students' => Student::where('branch_id', $bid)->where('status', 'active')->get(['id', 'name', 'admission_no']),
            ]),
            'fines' => response()->json([
                'items' => LibraryFine::where('branch_id', $bid)->with(['bookIssue.book', 'bookIssue.student'])->latest('id')->get(),
            ]),
            'reports' => response()->json([
                'total_books' => Book::where('branch_id', $bid)->count(),
                'issued_books' => BookIssue::where('branch_id', $bid)->where('status', 'issued')->count(),
                'returned_books' => BookIssue::where('branch_id', $bid)->where('status', 'returned')->count(),
                'total_fines' => (float) LibraryFine::where('branch_id', $bid)->sum('amount'),
            ]),
            default => abort(404),
        };
    }

    public function storeLibraryModule(Request $request, string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        if ($type === 'books') {
            $item = Book::create($request->all() + ['branch_id' => $bid]);
            return response()->json(['message' => 'Book saved.', 'item' => $item], 201);
        }
        if ($type === 'issues') {
            $item = BookIssue::create($request->all() + ['branch_id' => $bid, 'status' => 'issued', 'issue_date' => $request->issue_date ?: date('Y-m-d')]);
            return response()->json(['message' => 'Book issued.', 'item' => $item], 201);
        }
        if ($type === 'returns') {
            $issue = BookIssue::findOrFail($request->issue_id);
            $issue->update(['status' => 'returned', 'return_date' => date('Y-m-d')]);
            return response()->json(['message' => 'Book marked returned.', 'item' => $issue]);
        }
        abort(404);
    }

    public function updateLibraryModule(Request $request, string $type, int $id)
    {
        $this->ensureAuth();
        if ($type === 'books') {
            $item = Book::findOrFail($id);
            $item->update($request->all());
            return response()->json(['message' => 'Book updated.', 'item' => $item]);
        }
        if ($type === 'fines') {
            $fine = LibraryFine::findOrFail($id);
            $fine->update(['status' => 'paid', 'paid_date' => date('Y-m-d')]);
            return response()->json(['message' => 'Fine marked paid.', 'item' => $fine]);
        }
        abort(404);
    }

    public function destroyLibraryModule(string $type, int $id)
    {
        $this->ensureAuth();
        if ($type === 'books') {
            Book::findOrFail($id)->delete();
            return response()->json(['message' => 'Book deleted.']);
        }
        abort(404);
    }
}

