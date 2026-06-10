<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\BookIssue;
use App\Models\BookReturn;
use App\Models\LibraryFine;
use App\Models\Student;
use App\Models\Employee;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LibraryController extends Controller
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

    // --- BOOK MASTER CRUD ---
    public function books()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $books = Book::where('branch_id', $branchId)->latest()->get();

        return view('school.library.books', compact('books'));
    }

    public function storeBook(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'rack_no' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
        ]);

        try {
            $branchId = $this->getBranchId();
            
            $book = Book::create([
                'branch_id' => $branchId,
                'title' => $request->title,
                'author' => $request->author,
                'publisher' => $request->publisher,
                'isbn' => $request->isbn,
                'subject' => $request->subject,
                'rack_no' => $request->rack_no,
                'quantity' => $request->quantity,
                'available_quantity' => $request->quantity, // initially all are available
                'price' => $request->price,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('books', 'create', 'Added book to catalog: ' . $book->title);
            return response()->json(['success' => true, 'message' => 'Book added successfully.']);
        } catch (\Exception $e) {
            Log::error('Book Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateBook(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'rack_no' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:0',
            'price' => 'nullable|numeric|min:0',
        ]);

        try {
            $book = Book::findOrFail($id);
            
            // Adjust available quantity based on the change in total quantity
            $diff = $request->quantity - $book->quantity;
            $newAvailable = $book->available_quantity + $diff;

            if ($newAvailable < 0) {
                return response()->json(['success' => false, 'message' => 'Total quantity cannot be reduced below active issued book counts.']);
            }

            $book->update([
                'title' => $request->title,
                'author' => $request->author,
                'publisher' => $request->publisher,
                'isbn' => $request->isbn,
                'subject' => $request->subject,
                'rack_no' => $request->rack_no,
                'quantity' => $request->quantity,
                'available_quantity' => $newAvailable,
                'price' => $request->price,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('books', 'update', 'Updated book catalog: ' . $book->title);
            return response()->json(['success' => true, 'message' => 'Book updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Book Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteBook($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $book = Book::findOrFail($id);
            // Check if there are active issues
            if ($book->issues()->where('status', 'issued')->count() > 0) {
                return response()->json(['success' => false, 'message' => 'Cannot delete book because copies are currently issued.']);
            }
            $book->delete();

            AuditLogController::log('books', 'delete', 'Deleted book: ' . $id);
            return response()->json(['success' => true, 'message' => 'Book deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Book Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- BOOK ISSUES ---
    public function issueList()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $issues = BookIssue::with(['book', 'student', 'employee'])->where('branch_id', $branchId)->latest()->get();
        $books = Book::where('branch_id', $branchId)->where('available_quantity', '>', 0)->orderBy('title')->get();
        $students = Student::with([
            'currentAcademic.schoolClass',
            'currentAcademic.section',
            'academics.schoolClass',
            'academics.section'
        ])->where('branch_id', $branchId)->orderBy('name')->get();
        $employees = Employee::with(['designation', 'department'])->where('branch_id', $branchId)->where('status', 'active')->orderBy('name')->get();

        return view('school.library.issue', compact('issues', 'books', 'students', 'employees'));
    }

    public function returnList()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $issues = BookIssue::with(['book', 'student', 'employee'])->where('branch_id', $branchId)->where('status', 'issued')->latest()->get();

        return view('school.library.return', compact('issues'));
    }

    public function storeIssue(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_type' => 'required|in:student,employee',
            'student_id' => 'required_if:member_type,student|nullable|exists:students,id',
            'employee_id' => 'required_if:member_type,employee|nullable|exists:employees,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
        ]);

        try {
            DB::beginTransaction();

            $book = Book::findOrFail($request->book_id);

            if ($book->available_quantity <= 0) {
                return back()->with('error', 'Book is currently out of stock.')->withInput();
            }

            $branchId = $this->getBranchId();

            $issue = BookIssue::create([
                'branch_id' => $branchId,
                'book_id' => $request->book_id,
                'student_id' => $request->member_type === 'student' ? $request->student_id : null,
                'employee_id' => $request->member_type === 'employee' ? $request->employee_id : null,
                'issue_date' => $request->issue_date,
                'due_date' => $request->due_date,
                'status' => 'issued',
                'created_by' => session('school_user_id'),
            ]);

            // Decrement available quantity
            $book->decrement('available_quantity', 1);

            DB::commit();

            AuditLogController::log('book_issues', 'create', 'Issued book: ' . $book->title . ' to ' . ($request->member_type === 'student' ? 'Student ID ' . $request->student_id : 'Employee ID ' . $request->employee_id));
            return redirect()->route('school.library.issues')->with('success', 'Book issued successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Book Issue Store Error: ' . $e->getMessage());
            return back()->with('error', 'Error issuing book: ' . $e->getMessage())->withInput();
        }
    }

    // --- BOOK RETURNS ---
    public function storeReturn(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'book_issue_id' => 'required|exists:book_issues,id',
            'return_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $issue = BookIssue::with('book')->findOrFail($request->book_issue_id);

            if ($issue->status === 'returned') {
                return back()->with('error', 'Book has already been returned.');
            }

            // Calculate fine
            $dueDate = Carbon::parse($issue->due_date);
            $returnDate = Carbon::parse($request->return_date);
            $fineAmount = 0;

            if ($returnDate->gt($dueDate)) {
                $overdueDays = $returnDate->diffInDays($dueDate);
                // 5 Rupees per day flat fine rate
                $fineAmount = $overdueDays * 5; 
            }

            // Create BookReturn record
            BookReturn::create([
                'book_issue_id' => $issue->id,
                'return_date' => $request->return_date,
                'fine_amount' => $fineAmount,
                'payment_status' => $fineAmount > 0 ? 'unpaid' : 'n/a',
                'notes' => $request->notes,
                'created_by' => session('school_user_id'),
            ]);

            // Create Fine record if applicable
            if ($fineAmount > 0) {
                LibraryFine::create([
                    'branch_id' => $this->getBranchId(),
                    'book_issue_id' => $issue->id,
                    'fine_amount' => $fineAmount,
                    'paid_amount' => 0,
                    'status' => 'unpaid',
                    'created_by' => session('school_user_id'),
                ]);
            }

            // Update BookIssue status
            $issue->update([
                'return_date' => $request->return_date,
                'status' => 'returned',
                'updated_by' => session('school_user_id'),
            ]);

            // Increment book available quantity
            $book = Book::findOrFail($issue->book_id);
            $book->increment('available_quantity', 1);

            DB::commit();

            AuditLogController::log('book_returns', 'create', 'Returned book: ' . $book->title . ' (Fine generated: ₹' . $fineAmount . ')');
            return redirect()->route('school.library.issues')->with('success', 'Book returned successfully.' . ($fineAmount > 0 ? ' Overdue fine calculated: ₹' . $fineAmount : ''));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Book Return Store Error: ' . $e->getMessage());
            return back()->with('error', 'Error returning book: ' . $e->getMessage())->withInput();
        }
    }

    // --- FINES ---
    public function fines()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $fines = LibraryFine::with(['issue.book', 'issue.student', 'issue.employee'])->where('branch_id', $branchId)->latest()->get();

        return view('school.library.fines', compact('fines'));
    }

    public function payFine(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $fine = LibraryFine::findOrFail($id);
            
            $newPaidAmount = $fine->paid_amount + $request->amount;
            
            if ($newPaidAmount > $fine->fine_amount) {
                return back()->with('error', 'Payment amount cannot exceed outstanding fine amount of ₹' . ($fine->fine_amount - $fine->paid_amount))->withInput();
            }

            $status = $newPaidAmount >= $fine->fine_amount ? 'paid' : 'partially_paid';

            $fine->update([
                'paid_amount' => $newPaidAmount,
                'payment_date' => $request->payment_date,
                'payment_method' => $request->payment_method,
                'status' => $status,
                'updated_by' => session('school_user_id'),
            ]);

            // Update associated return status
            $return = BookReturn::where('book_issue_id', $fine->book_issue_id)->first();
            if ($return) {
                $return->update([
                    'payment_status' => $status,
                    'updated_by' => session('school_user_id'),
                ]);
            }

            DB::commit();

            AuditLogController::log('library_fines', 'update', 'Collected fine payment of ₹' . $request->amount . ' for fine #' . $id);
            return redirect()->route('school.library.fines')->with('success', 'Fine payment recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Pay Fine Error: ' . $e->getMessage());
            return back()->with('error', 'Error paying fine: ' . $e->getMessage())->withInput();
        }
    }

    // --- REPORTS ---
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();

        // 1. KPI metrics
        $totalBooksCount = Book::where('branch_id', $branchId)->sum('quantity');
        $activeIssuesCount = BookIssue::where('branch_id', $branchId)->where('status', 'issued')->count();
        $overdueCount = BookIssue::where('branch_id', $branchId)
            ->where('status', 'issued')
            ->whereDate('due_date', '<', Carbon::today())
            ->count();
        $totalFinesCollected = LibraryFine::where('branch_id', $branchId)->sum('paid_amount');

        // 2. Subject distribution for Chart.js
        $subjectDistribution = Book::where('branch_id', $branchId)
            ->select('subject', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('subject')
            ->get();

        // 3. unified ledger log search/filter
        $query = BookIssue::with(['book', 'student', 'employee', 'return'])->where('branch_id', $branchId);

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('issue_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('issue_date', '<=', $request->end_date);
        }

        $ledgerLogs = $query->latest('issue_date')->latest('id')->get();
        $booksList = Book::where('branch_id', $branchId)->orderBy('title')->get();

        return view('school.library.reports', compact(
            'totalBooksCount',
            'activeIssuesCount',
            'overdueCount',
            'totalFinesCollected',
            'subjectDistribution',
            'ledgerLogs',
            'booksList'
        ));
    }
}
