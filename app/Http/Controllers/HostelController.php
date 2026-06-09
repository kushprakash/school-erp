<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Hostel;
use App\Models\Block;
use App\Models\Room;
use App\Models\Bed;
use App\Models\HostelFeeStructure;
use App\Models\HostelStudent;
use App\Models\HostelAttendance;
use App\Models\HostelVisitor;
use App\Models\StudentFeeDue;
use App\Models\FeeHead;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuditLogController;

class HostelController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    private function getBranchId()
    {
        return session('school_user_branch_id');
    }

    private function getSessionId()
    {
        return session('school_academic_session_id');
    }

    // ==========================================
    // HOSTEL MASTER
    // ==========================================
    public function hostels(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $hostels = Hostel::where('branch_id', $this->getBranchId())->get();
        return view('school.hostel.hostels', compact('hostels'));
    }

    public function storeHostel(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'name'    => 'required|string|max:255',
            'type'    => 'required|in:Boys,Girls,Co-ed',
            'address' => 'nullable|string',
            'intake'  => 'nullable|integer|min:1',
        ]);

        Hostel::create([
            'branch_id'  => $this->getBranchId(),
            'name'       => $request->name,
            'type'       => $request->type,
            'address'    => $request->address,
            'intake'     => $request->intake,
            'created_by' => session('school_user_id')
        ]);

        AuditLogController::log('hostel', 'create', 'Created Hostel: ' . $request->name);
        return back()->with('success', 'Hostel created successfully.');
    }

    public function updateHostel(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'hostel_id' => 'required|exists:tenant.hostels,id',
            'name'      => 'required|string|max:255',
            'type'      => 'required|in:Boys,Girls,Co-ed',
            'address'   => 'nullable|string',
            'intake'    => 'nullable|integer|min:1',
            'status'    => 'required|in:active,inactive',
        ]);

        $hostel = Hostel::findOrFail($request->hostel_id);
        $hostel->update([
            'name'       => $request->name,
            'type'       => $request->type,
            'address'    => $request->address,
            'intake'     => $request->intake,
            'status'     => $request->status,
            'updated_by' => session('school_user_id')
        ]);

        AuditLogController::log('hostel', 'update', 'Updated Hostel: ' . $request->name);
        return back()->with('success', 'Hostel updated successfully.');
    }

    public function deleteHostel($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $hostel = Hostel::findOrFail($id);
        $hostel->delete();

        AuditLogController::log('hostel', 'delete', 'Deleted Hostel ID: ' . $id);
        return back()->with('success', 'Hostel deleted successfully.');
    }

    // ==========================================
    // BLOCK MASTER
    // ==========================================
    public function blocks(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $hostels = Hostel::where('branch_id', $this->getBranchId())->where('status', 'active')->get();
        $blocks = Block::with('hostel')->where('branch_id', $this->getBranchId())->get();
        return view('school.hostel.blocks', compact('blocks', 'hostels'));
    }

    public function storeBlock(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'hostel_id' => 'required|exists:tenant.hostels,id',
            'name'      => 'required|string|max:255',
        ]);

        Block::create([
            'branch_id' => $this->getBranchId(),
            'hostel_id' => $request->hostel_id,
            'name'      => $request->name,
            'created_by'=> session('school_user_id')
        ]);

        AuditLogController::log('block', 'create', 'Created Block: ' . $request->name);
        return back()->with('success', 'Block created successfully.');
    }

    public function updateBlock(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'block_id'  => 'required|exists:tenant.blocks,id',
            'hostel_id' => 'required|exists:tenant.hostels,id',
            'name'      => 'required|string|max:255',
            'status'    => 'required|in:active,inactive',
        ]);

        $block = Block::findOrFail($request->block_id);
        $block->update([
            'hostel_id'  => $request->hostel_id,
            'name'       => $request->name,
            'status'     => $request->status,
            'updated_by' => session('school_user_id')
        ]);

        AuditLogController::log('block', 'update', 'Updated Block: ' . $request->name);
        return back()->with('success', 'Block updated successfully.');
    }

    public function deleteBlock($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $block = Block::findOrFail($id);
        $block->delete();

        AuditLogController::log('block', 'delete', 'Deleted Block ID: ' . $id);
        return back()->with('success', 'Block deleted successfully.');
    }

    // ==========================================
    // ROOM MASTER
    // ==========================================
    public function rooms(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $hostels = Hostel::where('branch_id', $this->getBranchId())->where('status', 'active')->get();
        $blocks  = Block::where('branch_id', $this->getBranchId())->where('status', 'active')->get();
        $rooms   = Room::with(['hostel', 'block'])->where('branch_id', $this->getBranchId())->get();
        return view('school.hostel.rooms', compact('rooms', 'hostels', 'blocks'));
    }

    public function storeRoom(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'hostel_id' => 'required|exists:tenant.hostels,id',
            'block_id'  => 'required|exists:tenant.blocks,id',
            'room_no'   => 'required|string|max:255',
            'room_type' => 'required|string|max:255',
            'capacity'  => 'required|integer|min:1',
        ]);

        Room::create([
            'branch_id' => $this->getBranchId(),
            'hostel_id' => $request->hostel_id,
            'block_id'  => $request->block_id,
            'room_no'   => $request->room_no,
            'room_type' => $request->room_type,
            'capacity'  => $request->capacity,
            'created_by'=> session('school_user_id')
        ]);

        AuditLogController::log('room', 'create', 'Created Room: ' . $request->room_no);
        return back()->with('success', 'Room created successfully.');
    }

    public function updateRoom(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'room_id'   => 'required|exists:tenant.rooms,id',
            'hostel_id' => 'required|exists:tenant.hostels,id',
            'block_id'  => 'required|exists:tenant.blocks,id',
            'room_no'   => 'required|string|max:255',
            'room_type' => 'required|string|max:255',
            'capacity'  => 'required|integer|min:1',
            'status'    => 'required|in:active,inactive',
        ]);

        $room = Room::findOrFail($request->room_id);
        $room->update([
            'hostel_id'  => $request->hostel_id,
            'block_id'   => $request->block_id,
            'room_no'    => $request->room_no,
            'room_type'  => $request->room_type,
            'capacity'   => $request->capacity,
            'status'     => $request->status,
            'updated_by' => session('school_user_id')
        ]);

        AuditLogController::log('room', 'update', 'Updated Room: ' . $request->room_no);
        return back()->with('success', 'Room updated successfully.');
    }

    public function deleteRoom($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $room = Room::findOrFail($id);
        $room->delete();

        AuditLogController::log('room', 'delete', 'Deleted Room ID: ' . $id);
        return back()->with('success', 'Room deleted successfully.');
    }

    // ==========================================
    // BED MASTER
    // ==========================================
    public function beds(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $rooms = Room::where('branch_id', $this->getBranchId())->where('status', 'active')->get();
        $beds  = Bed::with(['room', 'room.hostel', 'room.block'])->where('branch_id', $this->getBranchId())->get();
        return view('school.hostel.beds', compact('beds', 'rooms'));
    }

    public function storeBed(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'room_id' => 'required|exists:tenant.rooms,id',
            'bed_no'  => 'required|string|max:255',
        ]);

        Bed::create([
            'branch_id' => $this->getBranchId(),
            'room_id'   => $request->room_id,
            'bed_no'    => $request->bed_no,
            'created_by'=> session('school_user_id')
        ]);

        AuditLogController::log('bed', 'create', 'Created Bed: ' . $request->bed_no);
        return back()->with('success', 'Bed created successfully.');
    }

    public function updateBed(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'bed_id'  => 'required|exists:tenant.beds,id',
            'room_id' => 'required|exists:tenant.rooms,id',
            'bed_no'  => 'required|string|max:255',
            'status'  => 'required|in:active,occupied,maintenance',
        ]);

        $bed = Bed::findOrFail($request->bed_id);
        $bed->update([
            'room_id'    => $request->room_id,
            'bed_no'     => $request->bed_no,
            'status'     => $request->status,
            'updated_by' => session('school_user_id')
        ]);

        AuditLogController::log('bed', 'update', 'Updated Bed: ' . $request->bed_no);
        return back()->with('success', 'Bed updated successfully.');
    }

    public function deleteBed($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $bed = Bed::findOrFail($id);
        $bed->delete();

        AuditLogController::log('bed', 'delete', 'Deleted Bed ID: ' . $id);
        return back()->with('success', 'Bed deleted successfully.');
    }

    // ==========================================
    // HOSTEL FEE STRUCTURE
    // ==========================================
    public function feeStructures(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $hostels = Hostel::where('branch_id', $this->getBranchId())->where('status', 'active')->get();
        $feeStructures = HostelFeeStructure::with('hostel')->where('branch_id', $this->getBranchId())->get();
        return view('school.hostel.fee_structures', compact('feeStructures', 'hostels'));
    }

    public function storeFeeStructure(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'hostel_id'   => 'required|exists:tenant.hostels,id',
            'room_type'   => 'required|string|max:255',
            'monthly_fee' => 'required|numeric|min:0',
        ]);

        // Prevent duplicate hostel + room type
        $exists = HostelFeeStructure::where('branch_id', $this->getBranchId())
            ->where('hostel_id', $request->hostel_id)
            ->where('room_type', $request->room_type)
            ->exists();

        if ($exists) {
            return back()->withErrors(['room_type' => 'Fee structure for this Room Type in this Hostel already exists.']);
        }

        HostelFeeStructure::create([
            'branch_id'   => $this->getBranchId(),
            'hostel_id'   => $request->hostel_id,
            'room_type'   => $request->room_type,
            'monthly_fee' => $request->monthly_fee,
            'created_by'  => session('school_user_id')
        ]);

        AuditLogController::log('hostel_fee_structure', 'create', 'Created Hostel Fee Structure');
        return back()->with('success', 'Hostel Fee Structure created successfully.');
    }

    public function updateFeeStructure(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'structure_id' => 'required|exists:tenant.hostel_fee_structures,id',
            'hostel_id'    => 'required|exists:tenant.hostels,id',
            'room_type'    => 'required|string|max:255',
            'monthly_fee'  => 'required|numeric|min:0',
            'status'       => 'required|in:active,inactive',
        ]);

        $exists = HostelFeeStructure::where('branch_id', $this->getBranchId())
            ->where('hostel_id', $request->hostel_id)
            ->where('room_type', $request->room_type)
            ->where('id', '!=', $request->structure_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['room_type' => 'Another Fee structure for this Room Type already exists.']);
        }

        $structure = HostelFeeStructure::findOrFail($request->structure_id);
        $structure->update([
            'hostel_id'   => $request->hostel_id,
            'room_type'   => $request->room_type,
            'monthly_fee' => $request->monthly_fee,
            'status'      => $request->status,
            'updated_by'  => session('school_user_id')
        ]);

        AuditLogController::log('hostel_fee_structure', 'update', 'Updated Hostel Fee Structure');
        return back()->with('success', 'Hostel Fee Structure updated successfully.');
    }

    public function deleteFeeStructure($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $structure = HostelFeeStructure::findOrFail($id);
        $structure->delete();

        AuditLogController::log('hostel_fee_structure', 'delete', 'Deleted Hostel Fee Structure ID: ' . $id);
        return back()->with('success', 'Hostel Fee Structure deleted successfully.');
    }

    // ==========================================
    // STUDENT ALLOCATION (HostelStudent)
    // ==========================================
    public function allocations(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        // Get students studying in current session
        $students = Student::where('branch_id', $branchId)
            ->where('status', 'active')
            ->whereHas('academics', function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId)->where('status', 'studying');
            })
            ->with(['academics' => function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
            }])
            ->orderBy('name', 'asc')
            ->get();

        $hostels = Hostel::where('branch_id', $branchId)->where('status', 'active')->get();
        $blocks  = Block::where('branch_id', $branchId)->where('status', 'active')->get();
        $rooms   = Room::where('branch_id', $branchId)->where('status', 'active')->get();
        $beds    = Bed::where('branch_id', $branchId)->where('status', 'active')->get();

        $allocations = HostelStudent::with([
            'student',
            'student.academics' => function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
            },
            'hostel',
            'block',
            'room',
            'bed'
        ])
        ->where('branch_id', $branchId)
        ->where('session_id', $sessionId)
        ->get();

        return view('school.hostel.allocations', compact('students', 'hostels', 'blocks', 'rooms', 'beds', 'allocations'));
    }

    public function storeAllocation(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'student_id'     => 'required|exists:tenant.students,id',
            'hostel_id'      => 'required|exists:tenant.hostels,id',
            'block_id'       => 'required|exists:tenant.blocks,id',
            'room_id'        => 'required|exists:tenant.rooms,id',
            'bed_id'         => 'nullable|exists:tenant.beds,id',
            'allotment_date' => 'required|date',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        // Check if student already allocated
        $exists = HostelStudent::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('student_id', $request->student_id)
            ->where('status', 'active')
            ->exists();

        if ($exists) {
            return back()->withErrors(['student_id' => 'This student is already allocated to a hostel in this session.']);
        }

        // Get Room Type fee structure
        $room = Room::findOrFail($request->room_id);
        $feeStructure = HostelFeeStructure::where('branch_id', $branchId)
            ->where('hostel_id', $request->hostel_id)
            ->where('room_type', $room->room_type)
            ->where('status', 'active')
            ->first();

        if (!$feeStructure) {
            return back()->withErrors(['room_id' => 'Fee structure not defined for Room Type: ' . $room->room_type . ' in this Hostel. Please define it in Hostel Fee Structure first.']);
        }

        // Check Room Capacity / Bed Status
        $occupiedCount = HostelStudent::where('room_id', $request->room_id)->where('status', 'active')->count();
        if ($occupiedCount >= $room->capacity) {
            return back()->withErrors(['room_id' => 'This room has reached its capacity limit (' . $room->capacity . ').']);
        }

        if ($request->bed_id) {
            $bed = Bed::findOrFail($request->bed_id);
            if ($bed->status === 'occupied') {
                return back()->withErrors(['bed_id' => 'Selected Bed is already occupied.']);
            }
        }

        DB::connection('tenant')->beginTransaction();
        try {
            // Ensure "Hostel Fee" Fee Head exists (create if not exists)
            $feeHead = FeeHead::firstOrCreate(
                ['branch_id' => $branchId, 'name' => 'Hostel Fee'],
                ['amount' => 0.00, 'status' => 'active']
            );

            // Create allocation
            HostelStudent::create([
                'branch_id'      => $branchId,
                'session_id'     => $sessionId,
                'student_id'     => $request->student_id,
                'hostel_id'      => $request->hostel_id,
                'block_id'       => $request->block_id,
                'room_id'        => $request->room_id,
                'bed_id'         => $request->bed_id,
                'monthly_fee'    => $feeStructure->monthly_fee,
                'allotment_date' => $request->allotment_date,
                'status'         => 'active',
                'created_by'     => session('school_user_id'),
            ]);

            // Update Bed status to occupied
            if ($request->bed_id) {
                Bed::where('id', $request->bed_id)->update(['status' => 'occupied']);
            }

            // Generate Monthly Fee Due
            StudentFeeDue::create([
                'branch_id'   => $branchId,
                'session_id'  => $sessionId,
                'student_id'  => $request->student_id,
                'fee_head_id' => $feeHead->id,
                'amount'      => $feeStructure->monthly_fee,
                'due_date'    => date('Y-m-t'),
                'month_name'  => date('F Y'),
                'status'      => 'unpaid',
                'paid_amount' => 0.00
            ]);

            DB::connection('tenant')->commit();
            AuditLogController::log('hostel_student', 'create', 'Allocated Hostel to Student ID: ' . $request->student_id);

        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->withErrors(['error' => 'Allocation failed: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Hostel allocated successfully and monthly fee due generated.');
    }

    public function deleteAllocation($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $allocation = HostelStudent::findOrFail($id);

        DB::connection('tenant')->beginTransaction();
        try {
            // Free the bed
            if ($allocation->bed_id) {
                Bed::where('id', $allocation->bed_id)->update(['status' => 'active']);
            }

            $allocation->delete();
            DB::connection('tenant')->commit();

            AuditLogController::log('hostel_student', 'delete', 'Removed Hostel Allocation ID: ' . $id);
            return back()->with('success', 'Hostel allocation deleted successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->withErrors(['error' => 'Deletion failed: ' . $e->getMessage()]);
        }
    }

    // ==========================================
    // HOSTEL ATTENDANCE
    // ==========================================
    public function attendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $hostels = Hostel::where('branch_id', $branchId)->where('status', 'active')->get();
        $hostel_id = $request->input('hostel_id');
        $date = $request->input('date', date('Y-m-d'));

        $students = [];
        if ($hostel_id) {
            $students = HostelStudent::with(['student'])
                ->where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('hostel_id', $hostel_id)
                ->where('status', 'active')
                ->get();

            foreach ($students as $st) {
                $att = HostelAttendance::where('student_id', $st->student_id)
                    ->where('attendance_date', $date)
                    ->first();
                $st->attendance_status = $att ? $att->status : 'present';
                $st->remarks = $att ? $att->remarks : '';
            }
        }

        return view('school.hostel.attendance', compact('hostels', 'students', 'hostel_id', 'date'));
    }

    public function storeAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'hostel_id'       => 'required|exists:tenant.hostels,id',
            'attendance_date' => 'required|date',
            'attendance'      => 'required|array',
        ]);

        $branchId = $this->getBranchId();

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->attendance as $student_id => $data) {
                HostelAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'student_id'      => $student_id,
                        'attendance_date' => $request->attendance_date,
                    ],
                    [
                        'hostel_id'  => $request->hostel_id,
                        'status'     => $data['status'] ?? 'present',
                        'remarks'    => $data['remarks'] ?? null,
                        'created_by' => session('school_user_id')
                    ]
                );
            }
            DB::connection('tenant')->commit();
            AuditLogController::log('hostel_attendance', 'create', 'Saved Hostel Attendance for date: ' . $request->attendance_date);

        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->withErrors(['error' => 'Failed to save attendance: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Hostel attendance saved successfully.');
    }

    // ==========================================
    // VISITOR REGISTER
    // ==========================================
    public function visitors(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $hostels = Hostel::where('branch_id', $branchId)->where('status', 'active')->get();
        
        $students = Student::where('branch_id', $branchId)
            ->where('status', 'active')
            ->whereHas('academics', function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId)->where('status', 'studying');
            })
            ->orderBy('name', 'asc')
            ->get();

        $visitors = HostelVisitor::with(['hostel', 'student'])
            ->where('branch_id', $branchId)
            ->orderBy('check_in', 'desc')
            ->get();

        return view('school.hostel.visitors', compact('hostels', 'students', 'visitors'));
    }

    public function storeVisitor(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'hostel_id'    => 'required|exists:tenant.hostels,id',
            'visitor_name' => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'relation'     => 'required|string|max:100',
            'student_id'   => 'required|exists:tenant.students,id',
            'check_in'     => 'required|date_format:Y-m-d\TH:i',
            'note'         => 'nullable|string|max:500'
        ]);

        HostelVisitor::create([
            'branch_id'    => $this->getBranchId(),
            'hostel_id'    => $request->hostel_id,
            'visitor_name' => $request->visitor_name,
            'phone'        => $request->phone,
            'relation'     => $request->relation,
            'student_id'   => $request->student_id,
            'check_in'     => $request->check_in,
            'note'         => $request->note,
            'created_by'   => session('school_user_id')
        ]);

        AuditLogController::log('hostel_visitor', 'create', 'Checked in Hostel Visitor: ' . $request->visitor_name);
        return back()->with('success', 'Visitor checked in successfully.');
    }

    public function checkoutVisitor(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $visitor = HostelVisitor::findOrFail($id);
        $visitor->update([
            'check_out'  => now(),
            'updated_by' => session('school_user_id')
        ]);

        AuditLogController::log('hostel_visitor', 'update', 'Checked out Hostel Visitor ID: ' . $id);
        return back()->with('success', 'Visitor checked out successfully.');
    }

    // ==========================================
    // HOSTEL REPORTS
    // ==========================================
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        // 1. Hostel Occupancy (Rooms Allocated vs Capacity)
        $hostelOccupancy = Hostel::where('branch_id', $branchId)
            ->withCount(['rooms as total_rooms'])
            ->get();

        foreach ($hostelOccupancy as $h) {
            $h->total_capacity = Room::where('hostel_id', $h->id)->sum('capacity') ?: 0;
            $h->occupied_beds  = HostelStudent::where('hostel_id', $h->id)->where('session_id', $sessionId)->where('status', 'active')->count();
        }

        // 2. Attendance Summary
        $hostels = Hostel::where('branch_id', $branchId)->where('status', 'active')->get();
        $attDate = $request->input('att_date', date('Y-m-d'));
        $attHostel = $request->input('att_hostel_id');

        $attendanceQuery = HostelAttendance::with([
            'student',
            'student.academics' => function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
            },
            'hostel'
        ])
        ->where('branch_id', $branchId)
        ->where('attendance_date', $attDate);

        if ($attHostel) {
            $attendanceQuery->where('hostel_id', $attHostel);
        }

        $attendanceRecords = $attendanceQuery->get();

        $totalPresent = $attendanceRecords->where('status', 'present')->count();
        $totalAbsent  = $attendanceRecords->where('status', 'absent')->count();
        $totalLeave   = $attendanceRecords->where('status', 'leave')->count();
        $totalMarked  = $attendanceRecords->count();

        // 3. Financial Summary
        $feeHead = FeeHead::where('branch_id', $branchId)->where('name', 'Hostel Fee')->first();
        $totalDues  = 0;
        $paidDues   = 0;
        $unpaidDues = 0;

        if ($feeHead) {
            $totalDues = StudentFeeDue::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('fee_head_id', $feeHead->id)
                ->sum('amount');

            $paidDues = StudentFeeDue::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('fee_head_id', $feeHead->id)
                ->sum('paid_amount');

            $unpaidDues = $totalDues - $paidDues;
        }

        return view('school.hostel.reports', compact(
            'hostelOccupancy', 'attendanceRecords', 'hostels', 'attDate', 'attHostel',
            'totalPresent', 'totalAbsent', 'totalLeave', 'totalMarked',
            'totalDues', 'paidDues', 'unpaidDues'
        ));
    }
}
