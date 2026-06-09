<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Models\FollowUp;
use App\Models\Visitor;
use App\Models\CallLog;
use App\Models\Complaint;
use App\Models\PostalReceive;
use App\Models\PostalDispatch;
use App\Models\GatePass;
use App\Models\Religion;
use App\Models\Caste;
use App\Models\Occupation;
use App\Http\Controllers\AuditLogController;

class FrontOfficeController extends Controller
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

    private function getSessionId()
    {
        $sessionId = session('school_academic_session_id');
        if (!$sessionId) {
            $session = \App\Models\AcademicSession::where('is_current', 1)->first() ?? \App\Models\AcademicSession::first();
            return $session ? $session->id : null;
        }
        return $sessionId;
    }

    public function enquiries()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $enquiries = Enquiry::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.enquiries.index', compact('enquiries'));
    }

    public function storeEnquiry(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'enquiry_date' => 'required|date',
        ]);

        Enquiry::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'enquiry_date' => $request->enquiry_date,
            'next_follow_up_date' => $request->next_follow_up_date,
            'source' => $request->source,
            'class_id' => $request->class_id,
            'status' => $request->status ?? 'active',
            'created_by' => session('school_user_id'),
        ]);

        AuditLogController::log('enquiry', 'create', 'Added new enquiry: ' . $request->name);

        return back()->with('success', 'Enquiry created successfully.');
    }

    public function updateEnquiry(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'enquiry_date' => 'required|date',
        ]);

        $enquiry = Enquiry::findOrFail($id);
        $enquiry->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'enquiry_date' => $request->enquiry_date,
            'next_follow_up_date' => $request->next_follow_up_date,
            'source' => $request->source,
            'status' => $request->status,
            'updated_by' => session('school_user_id'),
        ]);

        AuditLogController::log('enquiry', 'update', 'Updated enquiry: ' . $enquiry->name);

        return back()->with('success', 'Enquiry updated successfully.');
    }

    public function deleteEnquiry($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $enquiry = Enquiry::findOrFail($id);
        $name = $enquiry->name;
        $enquiry->delete();
        AuditLogController::log('enquiry', 'delete', 'Deleted enquiry: ' . $name);
        return back()->with('success', 'Enquiry deleted successfully.');
    }

    public function followups()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $followups = FollowUp::with('enquiry')->where('branch_id', $this->getBranchId())->latest()->get();
        $enquiries = Enquiry::where('branch_id', $this->getBranchId())->where('status', 'active')->get();
        return view('school.front_office.followups.index', compact('followups', 'enquiries'));
    }

    public function storeFollowup(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'enquiry_id' => 'required|exists:tenant.enquiries,id',
            'follow_up_date' => 'required|date',
            'response' => 'required|string',
        ]);

        FollowUp::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'enquiry_id' => $request->enquiry_id,
            'follow_up_date' => $request->follow_up_date,
            'next_follow_up_date' => $request->next_follow_up_date,
            'response' => $request->response,
            'status' => $request->status ?? 'active',
            'created_by' => session('school_user_id'),
        ]);

        // Update the Enquiry's next follow up date and status if provided
        $enquiry = Enquiry::find($request->enquiry_id);
        if ($enquiry) {
            $enquiry->update([
                'next_follow_up_date' => $request->next_follow_up_date,
                'status' => $request->status ?? $enquiry->status,
            ]);
        }

        AuditLogController::log('followup', 'create', 'Added new follow up for enquiry ID: ' . $request->enquiry_id);

        return back()->with('success', 'Follow Up created successfully.');
    }

    public function updateFollowup(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'enquiry_id' => 'required|exists:tenant.enquiries,id',
            'follow_up_date' => 'required|date',
            'response' => 'required|string',
        ]);

        $followup = FollowUp::findOrFail($id);
        $followup->update([
            'enquiry_id' => $request->enquiry_id,
            'follow_up_date' => $request->follow_up_date,
            'next_follow_up_date' => $request->next_follow_up_date,
            'response' => $request->response,
            'status' => $request->status,
            'updated_by' => session('school_user_id'),
        ]);

        // Update the Enquiry's next follow up date and status if provided
        $enquiry = Enquiry::find($request->enquiry_id);
        if ($enquiry) {
            $enquiry->update([
                'next_follow_up_date' => $request->next_follow_up_date,
                'status' => $request->status ?? $enquiry->status,
            ]);
        }

        AuditLogController::log('followup', 'update', 'Updated follow up ID: ' . $id);

        return back()->with('success', 'Follow Up updated successfully.');
    }

    public function deleteFollowup($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $followup = FollowUp::findOrFail($id);
        $followup->delete();
        AuditLogController::log('followup', 'delete', 'Deleted follow up ID: ' . $id);
        return back()->with('success', 'Follow Up deleted successfully.');
    }

    public function callLogs()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $call_logs = CallLog::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.call_logs.index', compact('call_logs'));
    }

    public function postalReceives()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $postal_receives = PostalReceive::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.postal_receives.index', compact('postal_receives'));
    }

    public function postalDispatches()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $postal_dispatches = PostalDispatch::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.postal_dispatches.index', compact('postal_dispatches'));
    }

    public function gatePasses()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $gate_passes = GatePass::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.gate_passes.index', compact('gate_passes'));
    }

    
    public function visitors()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $visitors = Visitor::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.visitors.index', compact('visitors'));
    }

    public function storeVisitor(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'phone' => 'required', 'date' => 'required']);
        
        Visitor::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name, 'phone' => $request->phone, 'id_card' => $request->id_card, 'purpose' => $request->purpose, 'to_meet' => $request->to_meet, 'date' => $request->date, 'in_time' => $request->in_time, 'out_time' => $request->out_time, 'note' => $request->note,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('visitor', 'create', 'Added new visitor: ' . $request->name);
        return back()->with('success', 'Visitor created successfully.');
    }

    public function updateVisitor(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'phone' => 'required', 'date' => 'required']);
        
        $visitor = Visitor::findOrFail($id);
        $visitor->update([
            'name' => $request->name, 'phone' => $request->phone, 'id_card' => $request->id_card, 'purpose' => $request->purpose, 'to_meet' => $request->to_meet, 'date' => $request->date, 'in_time' => $request->in_time, 'out_time' => $request->out_time, 'note' => $request->note,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('visitor', 'update', 'Updated visitor: ' . $visitor->id);
        return back()->with('success', 'Visitor updated successfully.');
    }

    public function deleteVisitor($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $visitor = Visitor::findOrFail($id);
        $visitor->delete();
        AuditLogController::log('visitor', 'delete', 'Deleted visitor: ' . $id);
        return back()->with('success', 'Visitor deleted successfully.');
    }

    
    public function call_logs()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $call_logs = CallLog::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.call_logs.index', compact('call_logs'));
    }

    public function storeCallLog(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'phone' => 'required', 'date' => 'required']);
        
        CallLog::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name, 'phone' => $request->phone, 'date' => $request->date, 'description' => $request->description, 'follow_up_date' => $request->next_follow_up_date, 'duration' => $request->call_duration, 'note' => $request->note, 'call_type' => $request->call_type,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('callLog', 'create', 'Added new callLog: ' . $request->name);
        return back()->with('success', 'CallLog created successfully.');
    }

    public function updateCallLog(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'phone' => 'required', 'date' => 'required']);
        
        $callLog = CallLog::findOrFail($id);
        $callLog->update([
            'name' => $request->name, 'phone' => $request->phone, 'date' => $request->date, 'description' => $request->description, 'follow_up_date' => $request->next_follow_up_date, 'duration' => $request->call_duration, 'note' => $request->note, 'call_type' => $request->call_type,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('callLog', 'update', 'Updated callLog: ' . $callLog->id);
        return back()->with('success', 'CallLog updated successfully.');
    }

    public function deleteCallLog($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $callLog = CallLog::findOrFail($id);
        $callLog->delete();
        AuditLogController::log('callLog', 'delete', 'Deleted callLog: ' . $id);
        return back()->with('success', 'CallLog deleted successfully.');
    }

    
    public function complaints()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $complaints = Complaint::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.complaints.index', compact('complaints'));
    }

    public function storeComplaint(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['complaint_by' => 'required', 'date' => 'required']);
        
        Complaint::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'complaint_type' => $request->complaint_type, 'source' => $request->source, 'complaint_by' => $request->complaint_by, 'phone' => $request->phone, 'date' => $request->date, 'description' => $request->description, 'action_taken' => $request->action_taken, 'assigned_to' => $request->assigned, 'note' => $request->note,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('complaint', 'create', 'Added new complaint: ' . $request->complaint_by);
        return back()->with('success', 'Complaint created successfully.');
    }

    public function updateComplaint(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['complaint_by' => 'required', 'date' => 'required']);
        
        $complaint = Complaint::findOrFail($id);
        $complaint->update([
            'complaint_type' => $request->complaint_type, 'source' => $request->source, 'complaint_by' => $request->complaint_by, 'phone' => $request->phone, 'date' => $request->date, 'description' => $request->description, 'action_taken' => $request->action_taken, 'assigned_to' => $request->assigned, 'note' => $request->note,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('complaint', 'update', 'Updated complaint: ' . $complaint->id);
        return back()->with('success', 'Complaint updated successfully.');
    }

    public function deleteComplaint($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $complaint = Complaint::findOrFail($id);
        $complaint->delete();
        AuditLogController::log('complaint', 'delete', 'Deleted complaint: ' . $id);
        return back()->with('success', 'Complaint deleted successfully.');
    }

    
    public function postal_receives()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $postal_receives = PostalReceive::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.postal_receives.index', compact('postal_receives'));
    }

    public function storePostalReceive(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['from_title' => 'required', 'date' => 'required']);
        
        PostalReceive::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'from_title' => $request->from_title, 'reference_no' => $request->reference_no, 'address' => $request->address, 'note' => $request->note, 'to_title' => $request->to_title, 'date' => $request->date,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('postalReceive', 'create', 'Added new postalReceive: ' . $request->from_title);
        return back()->with('success', 'PostalReceive created successfully.');
    }

    public function updatePostalReceive(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['from_title' => 'required', 'date' => 'required']);
        
        $postalReceive = PostalReceive::findOrFail($id);
        $postalReceive->update([
            'from_title' => $request->from_title, 'reference_no' => $request->reference_no, 'address' => $request->address, 'note' => $request->note, 'to_title' => $request->to_title, 'date' => $request->date,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('postalReceive', 'update', 'Updated postalReceive: ' . $postalReceive->id);
        return back()->with('success', 'PostalReceive updated successfully.');
    }

    public function deletePostalReceive($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $postalReceive = PostalReceive::findOrFail($id);
        $postalReceive->delete();
        AuditLogController::log('postalReceive', 'delete', 'Deleted postalReceive: ' . $id);
        return back()->with('success', 'PostalReceive deleted successfully.');
    }

    
    public function postal_dispatches()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $postal_dispatches = PostalDispatch::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.postal_dispatches.index', compact('postal_dispatches'));
    }

    public function storePostalDispatch(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['to_title' => 'required', 'date' => 'required']);
        
        PostalDispatch::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'to_title' => $request->to_title, 'reference_no' => $request->reference_no, 'address' => $request->address, 'note' => $request->note, 'from_title' => $request->from_title, 'date' => $request->date,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('postalDispatch', 'create', 'Added new postalDispatch: ' . $request->to_title);
        return back()->with('success', 'PostalDispatch created successfully.');
    }

    public function updatePostalDispatch(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['to_title' => 'required', 'date' => 'required']);
        
        $postalDispatch = PostalDispatch::findOrFail($id);
        $postalDispatch->update([
            'to_title' => $request->to_title, 'reference_no' => $request->reference_no, 'address' => $request->address, 'note' => $request->note, 'from_title' => $request->from_title, 'date' => $request->date,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('postalDispatch', 'update', 'Updated postalDispatch: ' . $postalDispatch->id);
        return back()->with('success', 'PostalDispatch updated successfully.');
    }

    public function deletePostalDispatch($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $postalDispatch = PostalDispatch::findOrFail($id);
        $postalDispatch->delete();
        AuditLogController::log('postalDispatch', 'delete', 'Deleted postalDispatch: ' . $id);
        return back()->with('success', 'PostalDispatch deleted successfully.');
    }

    
    public function gate_passes()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $gate_passes = GatePass::where('branch_id', $this->getBranchId())->latest()->get();
        return view('school.front_office.gate_passes.index', compact('gate_passes'));
    }

    public function storeGatePass(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'date' => 'required']);
        
        GatePass::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name, 'type' => $request->user_type, 'phone' => $request->phone, 'reason' => $request->purpose, 'date' => $request->date, 'out_time' => $request->time, 'note' => $request->note,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('gatePass', 'create', 'Added new gatePass: ' . $request->name);
        return back()->with('success', 'GatePass created successfully.');
    }

    public function updateGatePass(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'date' => 'required']);
        
        $gatePass = GatePass::findOrFail($id);
        $gatePass->update([
            'name' => $request->name, 'type' => $request->user_type, 'phone' => $request->phone, 'reason' => $request->purpose, 'date' => $request->date, 'out_time' => $request->time, 'note' => $request->note,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('gatePass', 'update', 'Updated gatePass: ' . $gatePass->id);
        return back()->with('success', 'GatePass updated successfully.');
    }

    public function deleteGatePass($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $gatePass = GatePass::findOrFail($id);
        $gatePass->delete();
        AuditLogController::log('gatePass', 'delete', 'Deleted gatePass: ' . $id);
        return back()->with('success', 'GatePass deleted successfully.');
    }

    public function reports()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        // Summarize data for reports
        $totalEnquiries = Enquiry::where('branch_id', $this->getBranchId())->count();
        $totalVisitors = Visitor::where('branch_id', $this->getBranchId())->count();
        $totalComplaints = Complaint::where('branch_id', $this->getBranchId())->count();
        $totalCallLogs = CallLog::where('branch_id', $this->getBranchId())->count();
        $totalGatePasses = GatePass::where('branch_id', $this->getBranchId())->count();
        $totalPostalReceives = PostalReceive::where('branch_id', $this->getBranchId())->count();
        $totalPostalDispatches = PostalDispatch::where('branch_id', $this->getBranchId())->count();
        return view('school.front_office.reports.index', compact('totalEnquiries', 'totalVisitors', 'totalComplaints', 'totalCallLogs', 'totalGatePasses', 'totalPostalReceives', 'totalPostalDispatches'));
    }

    // SETUP - RELIGIONS
    public function religions()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $religions = Religion::where('branch_id', $this->getBranchId())->get();
        return view('school.front_office.setup.religions.index', compact('religions'));
    }

    public function storeReligion(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        Religion::create([
            'branch_id' => $this->getBranchId(),
            'name' => $request->name
        ]);
        return back()->with('success', 'Religion added successfully.');
    }

    public function updateReligion(Request $request, $id)
    {
        $request->validate(['name' => 'required|string']);
        Religion::where('branch_id', $this->getBranchId())->where('id', $id)->update(['name' => $request->name]);
        return back()->with('success', 'Religion updated successfully.');
    }

    public function deleteReligion($id)
    {
        Religion::where('branch_id', $this->getBranchId())->where('id', $id)->delete();
        return back()->with('success', 'Religion deleted successfully.');
    }

    // SETUP - CASTES
    public function castes()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $castes = Caste::where('branch_id', $this->getBranchId())->with('religion')->get();
        $religions = Religion::where('branch_id', $this->getBranchId())->get();
        return view('school.front_office.setup.castes.index', compact('castes', 'religions'));
    }

    public function storeCaste(Request $request)
    {
        $request->validate(['name' => 'required|string', 'religion_id' => 'required|integer']);
        Caste::create([
            'branch_id' => $this->getBranchId(),
            'religion_id' => $request->religion_id,
            'name' => $request->name
        ]);
        return back()->with('success', 'Caste added successfully.');
    }

    public function updateCaste(Request $request, $id)
    {
        $request->validate(['name' => 'required|string', 'religion_id' => 'required|integer']);
        Caste::where('branch_id', $this->getBranchId())->where('id', $id)->update([
            'name' => $request->name,
            'religion_id' => $request->religion_id
        ]);
        return back()->with('success', 'Caste updated successfully.');
    }

    public function deleteCaste($id)
    {
        Caste::where('branch_id', $this->getBranchId())->where('id', $id)->delete();
        return back()->with('success', 'Caste deleted successfully.');
    }

    // SETUP - OCCUPATIONS
    public function occupations()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $occupations = Occupation::where('branch_id', $this->getBranchId())->get();
        return view('school.front_office.setup.occupations.index', compact('occupations'));
    }

    public function storeOccupation(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        Occupation::create([
            'branch_id' => $this->getBranchId(),
            'name' => $request->name
        ]);
        return back()->with('success', 'Occupation added successfully.');
    }

    public function updateOccupation(Request $request, $id)
    {
        $request->validate(['name' => 'required|string']);
        Occupation::where('branch_id', $this->getBranchId())->where('id', $id)->update(['name' => $request->name]);
        return back()->with('success', 'Occupation updated successfully.');
    }

    public function deleteOccupation($id)
    {
        Occupation::where('branch_id', $this->getBranchId())->where('id', $id)->delete();
        return back()->with('success', 'Occupation deleted successfully.');
    }
}
