<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicSession;
use App\Models\Branch;

class AcademicSessionController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    public function index()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $sessions = AcademicSession::with('branch')->get();
        $branches = Branch::where('status', 'active')->get();

        return view('school.academic_sessions.index', compact('sessions', 'branches'));
    }

    public function store(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'session_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'branch_id' => 'nullable|exists:tenant.branches,id',
            'is_current' => 'boolean',
        ]);

        if ($request->is_current) {
            AcademicSession::where('is_current', true)->update(['is_current' => false]);
        }

        AcademicSession::create([
            'session_name' => $request->session_name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'branch_id' => $request->branch_id,
            'is_current' => $request->is_current ?? false,
            'status' => 'active',
            'created_by' => session('school_user_id'),
        ]);

        return back()->with('success', 'Academic Session created successfully.');
    }

    public function update(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'session_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'branch_id' => 'nullable|exists:tenant.branches,id',
            'status' => 'required|in:active,inactive',
            'is_current' => 'boolean',
        ]);

        $session = AcademicSession::findOrFail($id);

        if ($request->is_current && !$session->is_current) {
            AcademicSession::where('is_current', true)->update(['is_current' => false]);
        }

        $session->update([
            'session_name' => $request->session_name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'branch_id' => $request->branch_id,
            'is_current' => $request->is_current ?? false,
            'status' => $request->status,
            'updated_by' => session('school_user_id'),
        ]);

        return back()->with('success', 'Academic Session updated successfully.');
    }

    public function destroy($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $session = AcademicSession::findOrFail($id);
        
        if ($session->is_current) {
            return back()->withErrors(['error' => 'Cannot delete the current active academic session.']);
        }

        $session->delete();

        return back()->with('success', 'Academic Session deleted successfully.');
    }
}
