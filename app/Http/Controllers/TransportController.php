<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Branch;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\TransportRoute;
use App\Models\TransportStop;
use App\Models\RouteFeeStructure;
use App\Models\StudentTransport;
use App\Models\TransportAttendance;
use App\Models\StudentFeeDue;
use App\Models\FeeHead;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuditLogController;

class TransportController extends Controller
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
    // ROUTE MASTER
    // ==========================================
    public function routes(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $routes = TransportRoute::where('branch_id', $this->getBranchId())->get();
        return view('school.transport.routes', compact('routes'));
    }

    public function storeRoute(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'route_title' => 'required|string|max:255',
            'start_place' => 'nullable|string|max:255',
            'end_place'   => 'nullable|string|max:255',
        ]);

        TransportRoute::create([
            'branch_id'   => $this->getBranchId(),
            'route_title' => $request->route_title,
            'start_place' => $request->start_place,
            'end_place'   => $request->end_place,
            'status'      => 'active',
            'created_by'  => session('school_user_id')
        ]);

        AuditLogController::log('transport_route', 'create', 'Created Route: ' . $request->route_title);

        return back()->with('success', 'Route created successfully.');
    }

    public function updateRoute(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'route_id'    => 'required|exists:tenant.transport_routes,id',
            'route_title' => 'required|string|max:255',
            'start_place' => 'nullable|string|max:255',
            'end_place'   => 'nullable|string|max:255',
            'status'      => 'required|in:active,inactive'
        ]);

        $route = TransportRoute::findOrFail($request->route_id);
        $route->update([
            'route_title' => $request->route_title,
            'start_place' => $request->start_place,
            'end_place'   => $request->end_place,
            'status'      => $request->status,
            'updated_by'  => session('school_user_id')
        ]);

        AuditLogController::log('transport_route', 'update', 'Updated Route: ' . $request->route_title);

        return back()->with('success', 'Route updated successfully.');
    }

    public function deleteRoute($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $route = TransportRoute::findOrFail($id);
        $route->delete();

        AuditLogController::log('transport_route', 'delete', 'Deleted Route: ' . $route->route_title);

        return back()->with('success', 'Route deleted successfully.');
    }

    // ==========================================
    // STOP MASTER
    // ==========================================
    public function stops(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $stops = TransportStop::where('branch_id', $this->getBranchId())->get();
        return view('school.transport.stops', compact('stops'));
    }

    public function storeStop(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'stop_name' => 'required|string|max:255',
        ]);

        TransportStop::create([
            'branch_id'  => $this->getBranchId(),
            'stop_name'  => $request->stop_name,
            'status'     => 'active',
            'created_by' => session('school_user_id')
        ]);

        AuditLogController::log('transport_stop', 'create', 'Created Stop: ' . $request->stop_name);

        return back()->with('success', 'Stop created successfully.');
    }

    public function updateStop(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'stop_id'   => 'required|exists:tenant.transport_stops,id',
            'stop_name' => 'required|string|max:255',
            'status'    => 'required|in:active,inactive'
        ]);

        $stop = TransportStop::findOrFail($request->stop_id);
        $stop->update([
            'stop_name'  => $request->stop_name,
            'status'     => $request->status,
            'updated_by' => session('school_user_id')
        ]);

        AuditLogController::log('transport_stop', 'update', 'Updated Stop: ' . $request->stop_name);

        return back()->with('success', 'Stop updated successfully.');
    }

    public function deleteStop($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $stop = TransportStop::findOrFail($id);
        $stop->delete();

        AuditLogController::log('transport_stop', 'delete', 'Deleted Stop: ' . $stop->stop_name);

        return back()->with('success', 'Stop deleted successfully.');
    }

    // ==========================================
    // DRIVER MASTER
    // ==========================================
    public function drivers(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $drivers = Driver::where('branch_id', $this->getBranchId())->get();
        return view('school.transport.drivers', compact('drivers'));
    }

    public function storeDriver(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'name'       => 'required|string|max:255',
            'license_no' => 'nullable|string|max:255',
            'phone'      => 'nullable|string|max:255',
            'address'    => 'nullable|string',
        ]);

        Driver::create([
            'branch_id'  => $this->getBranchId(),
            'name'       => $request->name,
            'license_no' => $request->license_no,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'status'     => 'active',
            'created_by' => session('school_user_id')
        ]);

        AuditLogController::log('driver', 'create', 'Created Driver: ' . $request->name);

        return back()->with('success', 'Driver created successfully.');
    }

    public function updateDriver(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'driver_id'  => 'required|exists:tenant.drivers,id',
            'name'       => 'required|string|max:255',
            'license_no' => 'nullable|string|max:255',
            'phone'      => 'nullable|string|max:255',
            'address'    => 'nullable|string',
            'status'     => 'required|in:active,inactive'
        ]);

        $driver = Driver::findOrFail($request->driver_id);
        $driver->update([
            'name'       => $request->name,
            'license_no' => $request->license_no,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'status'     => $request->status,
            'updated_by' => session('school_user_id')
        ]);

        AuditLogController::log('driver', 'update', 'Updated Driver: ' . $request->name);

        return back()->with('success', 'Driver updated successfully.');
    }

    public function deleteDriver($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $driver = Driver::findOrFail($id);
        $driver->delete();

        AuditLogController::log('driver', 'delete', 'Deleted Driver: ' . $driver->name);

        return back()->with('success', 'Driver deleted successfully.');
    }

    // ==========================================
    // VEHICLE MASTER
    // ==========================================
    public function vehicles(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $vehicles = Vehicle::with('driver')->where('branch_id', $this->getBranchId())->get();
        $drivers  = Driver::where('branch_id', $this->getBranchId())->where('status', 'active')->get();

        return view('school.transport.vehicles', compact('vehicles', 'drivers'));
    }

    public function storeVehicle(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'vehicle_no'            => 'required|string|max:255',
            'vehicle_model'         => 'nullable|string|max:255',
            'driver_id'             => 'nullable|exists:tenant.drivers,id',
            'chassis_no'            => 'nullable|string|max:255',
            'registration_no'       => 'nullable|string|max:255',
            'insurance_expiry_date' => 'nullable|date',
        ]);

        Vehicle::create([
            'branch_id'             => $this->getBranchId(),
            'vehicle_no'            => $request->vehicle_no,
            'vehicle_model'         => $request->vehicle_model,
            'driver_id'             => $request->driver_id,
            'chassis_no'            => $request->chassis_no,
            'registration_no'       => $request->registration_no,
            'insurance_expiry_date' => $request->insurance_expiry_date,
            'status'                => 'active',
            'created_by'            => session('school_user_id')
        ]);

        AuditLogController::log('vehicle', 'create', 'Created Vehicle: ' . $request->vehicle_no);

        return back()->with('success', 'Vehicle created successfully.');
    }

    public function updateVehicle(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'vehicle_id'            => 'required|exists:tenant.vehicles,id',
            'vehicle_no'            => 'required|string|max:255',
            'vehicle_model'         => 'nullable|string|max:255',
            'driver_id'             => 'nullable|exists:tenant.drivers,id',
            'chassis_no'            => 'nullable|string|max:255',
            'registration_no'       => 'nullable|string|max:255',
            'insurance_expiry_date' => 'nullable|date',
            'status'                => 'required|in:active,inactive'
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        $vehicle->update([
            'vehicle_no'            => $request->vehicle_no,
            'vehicle_model'         => $request->vehicle_model,
            'driver_id'             => $request->driver_id,
            'chassis_no'            => $request->chassis_no,
            'registration_no'       => $request->registration_no,
            'insurance_expiry_date' => $request->insurance_expiry_date,
            'status'                => $request->status,
            'updated_by'            => session('school_user_id')
        ]);

        AuditLogController::log('vehicle', 'update', 'Updated Vehicle: ' . $request->vehicle_no);

        return back()->with('success', 'Vehicle updated successfully.');
    }

    public function deleteVehicle($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $vehicle = Vehicle::findOrFail($id);
        $vehicle->delete();

        AuditLogController::log('vehicle', 'delete', 'Deleted Vehicle: ' . $vehicle->vehicle_no);

        return back()->with('success', 'Vehicle deleted successfully.');
    }

    // ==========================================
    // ROUTE FEE STRUCTURE
    // ==========================================
    public function feeStructures(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $feeStructures = RouteFeeStructure::with(['route', 'stop'])->where('branch_id', $branchId)->get();
        $routes = TransportRoute::where('branch_id', $branchId)->where('status', 'active')->get();
        $stops  = TransportStop::where('branch_id', $branchId)->where('status', 'active')->get();

        return view('school.transport.fee_structures', compact('feeStructures', 'routes', 'stops'));
    }

    public function storeFeeStructure(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'route_id'    => 'required|exists:tenant.transport_routes,id',
            'stop_id'     => 'required|exists:tenant.transport_stops,id',
            'monthly_fee' => 'required|numeric|min:0',
        ]);

        $branchId = $this->getBranchId();

        // Prevent duplicate route + stop structures
        $exists = RouteFeeStructure::where('branch_id', $branchId)
            ->where('route_id', $request->route_id)
            ->where('stop_id', $request->stop_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['route_id' => 'Fee structure for this Route and Stop already exists.']);
        }

        RouteFeeStructure::create([
            'branch_id'   => $branchId,
            'route_id'    => $request->route_id,
            'stop_id'     => $request->stop_id,
            'monthly_fee' => $request->monthly_fee,
            'status'      => 'active',
            'created_by'  => session('school_user_id')
        ]);

        AuditLogController::log('route_fee_structure', 'create', 'Created Route Fee Structure');

        return back()->with('success', 'Route Fee Structure defined successfully.');
    }

    public function updateFeeStructure(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'structure_id' => 'required|exists:tenant.route_fee_structures,id',
            'route_id'     => 'required|exists:tenant.transport_routes,id',
            'stop_id'      => 'required|exists:tenant.transport_stops,id',
            'monthly_fee'  => 'required|numeric|min:0',
            'status'       => 'required|in:active,inactive'
        ]);

        $branchId = $this->getBranchId();

        // Prevent duplicate route + stop structure for other records
        $exists = RouteFeeStructure::where('branch_id', $branchId)
            ->where('route_id', $request->route_id)
            ->where('stop_id', $request->stop_id)
            ->where('id', '!=', $request->structure_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['route_id' => 'Another Fee structure for this Route and Stop already exists.']);
        }

        $structure = RouteFeeStructure::findOrFail($request->structure_id);
        $structure->update([
            'route_id'    => $request->route_id,
            'stop_id'     => $request->stop_id,
            'monthly_fee' => $request->monthly_fee,
            'status'      => $request->status,
            'updated_by'  => session('school_user_id')
        ]);

        AuditLogController::log('route_fee_structure', 'update', 'Updated Route Fee Structure');

        return back()->with('success', 'Route Fee Structure updated successfully.');
    }

    public function deleteFeeStructure($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $structure = RouteFeeStructure::findOrFail($id);
        $structure->delete();

        AuditLogController::log('route_fee_structure', 'delete', 'Deleted Route Fee Structure');

        return back()->with('success', 'Route Fee Structure deleted successfully.');
    }

    // ==========================================
    // ASSIGN TRANSPORT (with Auto Fee Head + Due Generation)
    // ==========================================
    public function assign(Request $request)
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

        $routes = TransportRoute::where('branch_id', $branchId)->where('status', 'active')->get();
        $stops  = TransportStop::where('branch_id', $branchId)->where('status', 'active')->get();
        $vehicles = Vehicle::where('branch_id', $branchId)->where('status', 'active')->get();

        $assignments = StudentTransport::with([
            'student',
            'student.academics' => function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
            },
            'route',
            'stop',
            'vehicle'
        ])
        ->where('branch_id', $branchId)
        ->where('session_id', $sessionId)
        ->get();

        return view('school.transport.assign', compact('students', 'routes', 'stops', 'vehicles', 'assignments'));
    }

    public function storeAssign(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'student_id' => 'required|exists:tenant.students,id',
            'route_id'   => 'required|exists:tenant.transport_routes,id',
            'stop_id'    => 'required|exists:tenant.transport_stops,id',
            'vehicle_id' => 'nullable|exists:tenant.vehicles,id',
            'start_date' => 'required|date',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        // 1. Detect monthly fee from fee structures
        $feeStructure = RouteFeeStructure::where('branch_id', $branchId)
            ->where('route_id', $request->route_id)
            ->where('stop_id', $request->stop_id)
            ->where('status', 'active')
            ->first();

        if (!$feeStructure) {
            return back()->withErrors(['route_id' => 'Fee structure not defined for selected Route and Stop. Please define Route Fee Structure first.']);
        }

        // Check duplicate assignment in same session
        $exists = StudentTransport::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('student_id', $request->student_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['student_id' => 'This student is already assigned to a transport route in this session.']);
        }

        DB::connection('tenant')->beginTransaction();
        try {
            // 2. Ensure "Transport Fee" Fee Head exists (create if not exists)
            $feeHead = FeeHead::firstOrCreate(
                ['branch_id' => $branchId, 'name' => 'Transport Fee'],
                ['amount' => 0.00, 'status' => 'active']
            );

            // 3. Create Student Transport Assignment
            $assignment = StudentTransport::create([
                'branch_id'   => $branchId,
                'session_id'  => $sessionId,
                'student_id'  => $request->student_id,
                'route_id'    => $request->route_id,
                'stop_id'     => $request->stop_id,
                'vehicle_id'  => $request->vehicle_id,
                'monthly_fee' => $feeStructure->monthly_fee,
                'start_date'  => $request->start_date,
                'status'      => 'active',
                'created_by'  => session('school_user_id'),
            ]);

            // 4. Generate Monthly Fee Due automatically
            StudentFeeDue::create([
                'branch_id'   => $branchId,
                'session_id'  => $sessionId,
                'student_id'  => $request->student_id,
                'fee_head_id' => $feeHead->id,
                'amount'      => $feeStructure->monthly_fee,
                'due_date'    => date('Y-m-t'), // End of current month
                'month_name'  => date('F Y'),     // e.g. "June 2026"
                'status'      => 'unpaid',
                'paid_amount' => 0.00
            ]);

            DB::connection('tenant')->commit();

            AuditLogController::log('student_transport', 'create', 'Assigned transport to Student ID: ' . $request->student_id);

        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->withErrors(['error' => 'Assignment failed: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Transport assigned successfully and monthly fee due generated.');
    }

    public function deleteAssign($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $assignment = StudentTransport::findOrFail($id);
        $assignment->delete();

        AuditLogController::log('student_transport', 'delete', 'Removed transport assignment ID: ' . $id);

        return back()->with('success', 'Transport assignment deleted successfully.');
    }

    // ==========================================
    // GPS TRACKING
    // ==========================================
    public function gps(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $vehicles = Vehicle::with('driver')->where('branch_id', $branchId)->where('status', 'active')->get();

        return view('school.transport.gps', compact('vehicles'));
    }

    // ==========================================
    // TRANSPORT ATTENDANCE
    // ==========================================
    public function attendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $routes   = TransportRoute::where('branch_id', $branchId)->where('status', 'active')->get();
        $stops    = TransportStop::where('branch_id', $branchId)->where('status', 'active')->get();
        $vehicles = Vehicle::where('branch_id', $branchId)->where('status', 'active')->get();

        $route_id = $request->input('route_id');
        $stop_id  = $request->input('stop_id');
        $date     = $request->input('date', date('Y-m-d'));

        $students = [];
        if ($route_id && $stop_id) {
            $students = StudentTransport::with(['student'])
                ->where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('route_id', $route_id)
                ->where('stop_id', $stop_id)
                ->where('status', 'active')
                ->get();
            
            // Check if attendance already recorded
            foreach ($students as $st) {
                $att = TransportAttendance::where('student_id', $st->student_id)
                    ->where('attendance_date', $date)
                    ->first();
                $st->attendance_status = $att ? $att->status : 'present';
                $st->remarks = $att ? $att->remarks : '';
            }
        }

        return view('school.transport.attendance', compact('routes', 'stops', 'vehicles', 'students', 'route_id', 'stop_id', 'date'));
    }

    public function storeAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'route_id'        => 'required|exists:tenant.transport_routes,id',
            'stop_id'         => 'required|exists:tenant.transport_stops,id',
            'attendance_date' => 'required|date',
            'attendance'      => 'required|array',
        ]);

        $branchId = $this->getBranchId();

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->attendance as $student_id => $data) {
                TransportAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'student_id'      => $student_id,
                        'attendance_date' => $request->attendance_date,
                    ],
                    [
                        'route_id'   => $request->route_id,
                        'stop_id'    => $request->stop_id,
                        'vehicle_id' => $request->vehicle_id,
                        'status'     => $data['status'] ?? 'present',
                        'remarks'    => $data['remarks'] ?? null,
                        'created_by' => session('school_user_id')
                    ]
                );
            }
            DB::connection('tenant')->commit();

            AuditLogController::log('transport_attendance', 'create', 'Saved Transport Attendance for date: ' . $request->attendance_date);

        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->withErrors(['error' => 'Failed to save attendance: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Transport attendance saved successfully.');
    }

    // ==========================================
    // TRANSPORT REPORTS
    // ==========================================
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        // 1. Route-wise student count
        $routeReport = TransportRoute::where('branch_id', $branchId)
            ->withCount(['feeStructures as student_count' => function ($q) use ($sessionId) {
                // Count active assigned students via student_transport
                $q->join('student_transport', function ($join) use ($sessionId) {
                    $join->on('student_transport.route_id', '=', 'route_fee_structures.route_id')
                         ->on('student_transport.stop_id', '=', 'route_fee_structures.stop_id')
                         ->where('student_transport.session_id', '=', $sessionId)
                         ->where('student_transport.status', '=', 'active');
                });
            }])->get();

        // 2. Vehicle occupancy report
        $vehicleReport = Vehicle::where('branch_id', $branchId)
            ->withCount(['driver as assigned_students_count' => function ($q) use ($sessionId) {
                // Map assigned students to vehicles
                $q->join('student_transport', 'student_transport.vehicle_id', '=', 'vehicles.id')
                  ->where('student_transport.session_id', $sessionId)
                  ->where('student_transport.status', 'active');
            }])->get();

        // 3. Fee summary
        $totalDues = StudentFeeDue::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->sum('amount');

        $paidDues = StudentFeeDue::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->sum('paid_amount');

        $unpaidDues = $totalDues - $paidDues;

        // 4. Attendance Report Filters & Data
        $routes = TransportRoute::where('branch_id', $branchId)->where('status', 'active')->get();
        
        $attDate  = $request->input('att_date', date('Y-m-d'));
        $attRoute = $request->input('att_route_id');

        $attendanceQuery = TransportAttendance::with([
            'student',
            'student.academics' => function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
            },
            'route',
            'stop'
        ])
        ->where('branch_id', $branchId)
        ->where('attendance_date', $attDate);

        if ($attRoute) {
            $attendanceQuery->where('route_id', $attRoute);
        }

        $attendanceRecords = $attendanceQuery->get();

        // Count metrics
        $totalPresent = $attendanceRecords->where('status', 'present')->count();
        $totalAbsent  = $attendanceRecords->where('status', 'absent')->count();
        $totalLate    = $attendanceRecords->where('status', 'late')->count();
        $totalMarked  = $attendanceRecords->count();

        return view('school.transport.reports', compact(
            'routeReport', 'vehicleReport', 'totalDues', 'paidDues', 'unpaidDues',
            'routes', 'attendanceRecords', 'attDate', 'attRoute',
            'totalPresent', 'totalAbsent', 'totalLate', 'totalMarked'
        ));
    }
}
