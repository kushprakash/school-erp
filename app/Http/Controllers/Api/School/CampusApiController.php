<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Bed;
use App\Models\Branch;
use App\Models\CertificateTemplate;
use App\Models\Driver;
use App\Models\GeneratedIdCard;
use App\Models\Hostel;
use App\Models\HostelAttendance;
use App\Models\HostelBlock;
use App\Models\HostelFeeStructure;
use App\Models\HostelStudent;
use App\Models\HostelVisitor;
use App\Models\IdCardSetting;
use App\Models\IdCardTemplate;
use App\Models\MessageLog;
use App\Models\MessageTemplate;
use App\Models\Room;
use App\Models\RouteFeeStructure;
use App\Models\Student;
use App\Models\StudentCertificate;
use App\Models\StudentTransport;
use App\Models\TransportAttendance;
use App\Models\TransportRoute;
use App\Models\TransportStop;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class CampusApiController extends Controller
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

    protected function withTenantDefaults(string $modelClass, array $data): array
    {
        $instance = new $modelClass;
        $fillable = $instance->getFillable();
        $data['branch_id'] = $this->branchId();
        if (in_array('session_id', $fillable) && empty($data['session_id'])) {
            $data['session_id'] = $this->sessionId();
        }
        if (in_array('created_by', $fillable) && empty($data['created_by'])) {
            $data['created_by'] = session('school_user_id');
        }
        return $data;
    }

    // ─── Transport ──────────────────────────────────────────────
    public function transportModule(string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return match ($type) {
            'routes' => response()->json(['items' => TransportRoute::where('branch_id', $bid)->latest('id')->get()]),
            'stops' => response()->json([
                'items' => TransportStop::where('branch_id', $bid)->latest('id')->get(),
            ]),
            'vehicles' => response()->json([
                'items' => Vehicle::where('branch_id', $bid)->with('driver')->latest('id')->get(),
                'drivers' => Driver::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'drivers' => response()->json(['items' => Driver::where('branch_id', $bid)->latest('id')->get()]),
            'route-fees' => response()->json([
                'items' => RouteFeeStructure::where('branch_id', $bid)->with(['route', 'stop'])->latest('id')->get(),
                'routes' => TransportRoute::where('branch_id', $bid)->get(['id', 'route_title']),
                'stops' => TransportStop::where('branch_id', $bid)->get(['id', 'stop_name']),
            ]),
            'assign' => response()->json([
                'items' => StudentTransport::where('branch_id', $bid)->with(['student', 'route', 'stop', 'vehicle'])->latest('id')->get(),
                'students' => Student::where('branch_id', $bid)->where('status', 'active')->get(['id', 'name', 'admission_no']),
                'routes' => TransportRoute::where('branch_id', $bid)->get(['id', 'route_title']),
                'stops' => TransportStop::where('branch_id', $bid)->get(['id', 'stop_name']),
                'vehicles' => Vehicle::where('branch_id', $bid)->get(['id', 'vehicle_no']),
                'route_fees' => RouteFeeStructure::where('branch_id', $bid)->get(['id', 'route_id', 'stop_id', 'monthly_fee']),
            ]),
            'attendance' => response()->json([
                'items' => TransportAttendance::where('branch_id', $bid)->with(['student', 'route'])->latest('id')->take(100)->get(),
                'students' => Student::where('branch_id', $bid)->where('status', 'active')->get(['id', 'name', 'admission_no']),
                'routes' => TransportRoute::where('branch_id', $bid)->get(['id', 'route_title']),
            ]),
            'gps' => response()->json([
                'vehicles' => Vehicle::where('branch_id', $bid)->get(),
            ]),
            'reports' => response()->json([
                'total_routes' => TransportRoute::where('branch_id', $bid)->count(),
                'total_vehicles' => Vehicle::where('branch_id', $bid)->count(),
                'total_drivers' => Driver::where('branch_id', $bid)->count(),
                'assigned_students' => StudentTransport::where('branch_id', $bid)->count(),
            ]),
            default => abort(404),
        };
    }

    public function storeTransportModule(Request $request, string $type)
    {
        $this->ensureAuth();
        $model = $this->resolveTransportModel($type);
        $data = $this->withTenantDefaults($model, $request->all());
        if ($type === 'assign') {
            if (!isset($data['monthly_fee']) || $data['monthly_fee'] === '') {
                $fee = RouteFeeStructure::where('branch_id', $this->branchId())
                    ->where('route_id', $data['route_id'] ?? 0)
                    ->when(!empty($data['stop_id']), fn ($q) => $q->where('stop_id', $data['stop_id']))
                    ->value('monthly_fee');
                $data['monthly_fee'] = $fee ?? 0;
            }
            if (empty($data['start_date'])) {
                $data['start_date'] = date('Y-m-d');
            }
            if (empty($data['status'])) {
                $data['status'] = 'active';
            }
        }
        $item = $model::create($data);
        return response()->json(['message' => 'Saved successfully.', 'item' => $item], 201);
    }

    public function updateTransportModule(Request $request, string $type, int $id)
    {
        $this->ensureAuth();
        $model = $this->resolveTransportModel($type);
        $item = $model::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Updated successfully.', 'item' => $item]);
    }

    public function destroyTransportModule(string $type, int $id)
    {
        $this->ensureAuth();
        $model = $this->resolveTransportModel($type);
        $model::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully.']);
    }

    protected function resolveTransportModel(string $type): string
    {
        return match ($type) {
            'routes' => TransportRoute::class,
            'stops' => TransportStop::class,
            'vehicles' => Vehicle::class,
            'drivers' => Driver::class,
            'route-fees' => RouteFeeStructure::class,
            'assign' => StudentTransport::class,
            'attendance' => TransportAttendance::class,
            default => abort(404),
        };
    }

    // ─── Hostel ─────────────────────────────────────────────────
    public function hostelModule(string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return match ($type) {
            'hostels' => response()->json(['items' => Hostel::where('branch_id', $bid)->latest('id')->get()]),
            'blocks' => response()->json([
                'items' => HostelBlock::where('branch_id', $bid)->with('hostel')->latest('id')->get(),
                'hostels' => Hostel::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'rooms' => response()->json([
                'items' => Room::where('branch_id', $bid)->with('hostel')->latest('id')->get(),
                'hostels' => Hostel::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'beds' => response()->json([
                'items' => Bed::where('branch_id', $bid)->with('room')->latest('id')->get(),
                'rooms' => Room::where('branch_id', $bid)->get(['id', 'room_number']),
            ]),
            'fee-structures' => response()->json([
                'items' => HostelFeeStructure::where('branch_id', $bid)->with('hostel')->latest('id')->get(),
                'hostels' => Hostel::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'allocations' => response()->json([
                'items' => HostelStudent::where('branch_id', $bid)->with(['student', 'hostel', 'room', 'bed'])->latest('id')->get(),
                'students' => Student::where('branch_id', $bid)->where('status', 'active')->get(['id', 'name', 'admission_no']),
                'hostels' => Hostel::where('branch_id', $bid)->get(['id', 'name']),
                'rooms' => Room::where('branch_id', $bid)->get(['id', 'room_number', 'hostel_id']),
                'beds' => Bed::where('branch_id', $bid)->get(['id', 'bed_number', 'room_id']),
            ]),
            'attendance' => response()->json([
                'items' => HostelAttendance::where('branch_id', $bid)->with('student')->latest('id')->take(100)->get(),
                'students' => Student::where('branch_id', $bid)->where('status', 'active')->get(['id', 'name', 'admission_no']),
            ]),
            'visitors' => response()->json([
                'items' => HostelVisitor::where('branch_id', $bid)->with('student')->latest('id')->get(),
                'students' => Student::where('branch_id', $bid)->where('status', 'active')->get(['id', 'name', 'admission_no']),
            ]),
            'reports' => response()->json([
                'total_hostels' => Hostel::where('branch_id', $bid)->count(),
                'total_rooms' => Room::where('branch_id', $bid)->count(),
                'total_beds' => Bed::where('branch_id', $bid)->count(),
                'allocated_students' => HostelStudent::where('branch_id', $bid)->count(),
            ]),
            default => abort(404),
        };
    }

    public function storeHostelModule(Request $request, string $type)
    {
        $this->ensureAuth();
        $model = $this->resolveHostelModel($type);
        $item = $model::create($this->withTenantDefaults($model, $request->all()));
        return response()->json(['message' => 'Saved successfully.', 'item' => $item], 201);
    }

    public function updateHostelModule(Request $request, string $type, int $id)
    {
        $this->ensureAuth();
        $model = $this->resolveHostelModel($type);
        $item = $model::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Updated successfully.', 'item' => $item]);
    }

    public function destroyHostelModule(string $type, int $id)
    {
        $this->ensureAuth();
        $model = $this->resolveHostelModel($type);
        $model::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully.']);
    }

    protected function resolveHostelModel(string $type): string
    {
        return match ($type) {
            'hostels' => Hostel::class,
            'blocks' => HostelBlock::class,
            'rooms' => Room::class,
            'beds' => Bed::class,
            'fee-structures' => HostelFeeStructure::class,
            'allocations' => HostelStudent::class,
            'attendance' => HostelAttendance::class,
            'visitors' => HostelVisitor::class,
            default => abort(404),
        };
    }

    // ─── Certificates ───────────────────────────────────────────
    public function certificateTemplates()
    {
        $this->ensureAuth();
        return response()->json(['items' => CertificateTemplate::where('branch_id', $this->branchId())->latest('id')->get()]);
    }

    public function storeCertificateTemplate(Request $request)
    {
        $this->ensureAuth();
        $item = CertificateTemplate::create($request->all() + ['branch_id' => $this->branchId()]);
        return response()->json(['message' => 'Template saved.', 'item' => $item], 201);
    }

    public function updateCertificateTemplate(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = CertificateTemplate::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Template updated.', 'item' => $item]);
    }

    public function destroyCertificateTemplate(int $id)
    {
        $this->ensureAuth();
        CertificateTemplate::findOrFail($id)->delete();
        return response()->json(['message' => 'Template deleted.']);
    }

    public function certificates(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $q = StudentCertificate::where('branch_id', $bid)->with('student');
        if ($type = $request->query('type')) {
            $q->where('certificate_type', $type);
        }
        return response()->json([
            'items' => $q->latest('id')->get(),
            'students' => Student::where('branch_id', $bid)->with(['currentAcademic.schoolClass', 'family'])->get(),
            'templates' => CertificateTemplate::where('branch_id', $bid)->get(['id', 'name', 'type']),
        ]);
    }

    public function issueCertificate(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['student_id' => 'required|integer', 'certificate_type' => 'required|string']);
        $item = StudentCertificate::create($request->all() + [
            'branch_id' => $this->branchId(),
            'certificate_no' => 'CERT-' . date('Y') . '-' . rand(1000, 9999),
            'issue_date' => $request->issue_date ?: date('Y-m-d'),
            'issued_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Certificate issued successfully.', 'item' => $item->load('student')], 201);
    }

    // ─── ID Cards ───────────────────────────────────────────────
    public function idCardSettings()
    {
        $this->ensureAuth();
        return response()->json([
            'settings' => IdCardSetting::where('branch_id', $this->branchId())->first(),
            'templates' => IdCardTemplate::where('branch_id', $this->branchId())->get(),
        ]);
    }

    public function saveIdCardSettings(Request $request)
    {
        $this->ensureAuth();
        $item = IdCardSetting::updateOrCreate(['branch_id' => $this->branchId()], $request->all());
        return response()->json(['message' => 'ID Card settings saved.', 'settings' => $item]);
    }

    public function idCards(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'items' => GeneratedIdCard::where('branch_id', $bid)->latest('id')->get(),
            'students' => Student::where('branch_id', $bid)->where('status', 'active')->with(['currentAcademic.schoolClass', 'currentAcademic.section', 'family'])->get(),
        ]);
    }

    public function issueIdCard(Request $request)
    {
        $this->ensureAuth();
        $item = GeneratedIdCard::create($request->all() + [
            'branch_id' => $this->branchId(),
            'card_number' => 'ID-' . date('Y') . '-' . rand(1000, 9999),
            'issued_date' => date('Y-m-d'),
        ]);
        return response()->json(['message' => 'ID Card generated.', 'item' => $item], 201);
    }

    // ─── Message Center ─────────────────────────────────────────
    public function messageTemplates()
    {
        $this->ensureAuth();
        return response()->json(['items' => MessageTemplate::where('branch_id', $this->branchId())->latest('id')->get()]);
    }

    public function storeMessageTemplate(Request $request)
    {
        $this->ensureAuth();
        $item = MessageTemplate::create($request->all() + ['branch_id' => $this->branchId()]);
        return response()->json(['message' => 'Template saved.', 'item' => $item], 201);
    }

    public function updateMessageTemplate(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = MessageTemplate::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Template updated.', 'item' => $item]);
    }

    public function destroyMessageTemplate(int $id)
    {
        $this->ensureAuth();
        MessageTemplate::findOrFail($id)->delete();
        return response()->json(['message' => 'Template deleted.']);
    }

    public function sendMessageCampaign(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['channel' => 'required|string', 'message' => 'required|string']);
        $log = MessageLog::create([
            'branch_id' => $this->branchId(),
            'channel' => $request->channel,
            'recipient_group' => $request->recipient_group ?? 'All',
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'sent',
            'sent_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => strtoupper($request->channel) . ' campaign dispatched successfully.', 'item' => $log], 201);
    }

    public function messageLogs()
    {
        $this->ensureAuth();
        return response()->json(['items' => MessageLog::where('branch_id', $this->branchId())->latest('id')->take(100)->get()]);
    }
}

