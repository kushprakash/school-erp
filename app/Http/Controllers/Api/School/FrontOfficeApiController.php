<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Branch;
use App\Models\CallLog;
use App\Models\Caste;
use App\Models\CasteCategory;
use App\Models\Complaint;
use App\Models\Enquiry;
use App\Models\FollowUp;
use App\Models\GatePass;
use App\Models\Occupation;
use App\Models\PostalDispatch;
use App\Models\PostalReceive;
use App\Models\Religion;
use App\Models\SchoolClass;
use App\Models\Visitor;
use Illuminate\Http\Request;

class FrontOfficeApiController extends Controller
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

    // ─── Enquiries ──────────────────────────────────────────────
    public function enquiries()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => Enquiry::where('branch_id', $this->branchId())->latest('id')->get(),
            'classes' => SchoolClass::where('branch_id', $this->branchId())->get(['id', 'name']),
        ]);
    }

    public function storeEnquiry(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'enquiry_date' => 'required|date',
        ]);
        $item = Enquiry::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'enquiry_date' => $request->enquiry_date,
            'next_follow_up_date' => $request->next_follow_up_date,
            'source' => $request->source,
            'class_id' => $request->class_id ?: null,
            'status' => $request->status ?? 'active',
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('enquiry', 'create', 'Added new enquiry: ' . $item->name);
        return response()->json(['message' => 'Enquiry created successfully.', 'item' => $item], 201);
    }

    public function updateEnquiry(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'enquiry_date' => 'required|date',
        ]);
        $item = Enquiry::findOrFail($id);
        $item->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'enquiry_date' => $request->enquiry_date,
            'next_follow_up_date' => $request->next_follow_up_date,
            'source' => $request->source,
            'class_id' => $request->class_id ?: null,
            'status' => $request->status ?? $item->status,
            'updated_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Enquiry updated successfully.', 'item' => $item]);
    }

    public function destroyEnquiry(int $id)
    {
        $this->ensureAuth();
        Enquiry::findOrFail($id)->delete();
        return response()->json(['message' => 'Enquiry deleted successfully.']);
    }

    // ─── Follow Ups ─────────────────────────────────────────────
    public function followups()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => FollowUp::with('enquiry')->where('branch_id', $this->branchId())->latest('id')->get(),
            'enquiries' => Enquiry::where('branch_id', $this->branchId())->where('status', 'active')->get(['id', 'name', 'phone']),
        ]);
    }

    public function storeFollowup(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'enquiry_id' => 'required|integer',
            'follow_up_date' => 'required|date',
            'response' => 'required|string',
        ]);
        $item = FollowUp::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'enquiry_id' => $request->enquiry_id,
            'follow_up_date' => $request->follow_up_date,
            'next_follow_up_date' => $request->next_follow_up_date,
            'response' => $request->response,
            'status' => $request->status ?? 'active',
            'created_by' => session('school_user_id'),
        ]);
        if ($request->filled('next_follow_up_date')) {
            Enquiry::where('id', $request->enquiry_id)->update(['next_follow_up_date' => $request->next_follow_up_date]);
        }
        return response()->json(['message' => 'Follow Up logged successfully.', 'item' => $item->load('enquiry')], 201);
    }

    public function updateFollowup(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = FollowUp::findOrFail($id);
        $item->update($request->only(['enquiry_id', 'follow_up_date', 'next_follow_up_date', 'response', 'status']) + [
            'updated_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Follow Up updated successfully.', 'item' => $item->load('enquiry')]);
    }

    public function destroyFollowup(int $id)
    {
        $this->ensureAuth();
        FollowUp::findOrFail($id)->delete();
        return response()->json(['message' => 'Follow Up deleted successfully.']);
    }

    // ─── Visitors, Call Logs, Complaints, Postal, Gate Pass ─────
    public function genericList(string $type)
    {
        $this->ensureAuth();
        $model = $this->resolveFrontOfficeModel($type);
        return response()->json(['items' => $model::where('branch_id', $this->branchId())->latest('id')->get()]);
    }

    public function genericStore(Request $request, string $type)
    {
        $this->ensureAuth();
        $model = $this->resolveFrontOfficeModel($type);
        $data = $request->all();
        if ($type === 'gate-passes' && $request->has('user_type')) {
            $data['type'] = $request->user_type;
            $data['reason'] = $request->purpose ?? $request->reason;
            $data['out_time'] = $request->time ?? $request->out_time;
        }
        $data['branch_id'] = $this->branchId();
        $data['session_id'] = $this->sessionId();
        $data['created_by'] = session('school_user_id');
        $item = $model::create($data);
        return response()->json(['message' => 'Record saved successfully.', 'item' => $item], 201);
    }

    public function genericUpdate(Request $request, string $type, int $id)
    {
        $this->ensureAuth();
        $model = $this->resolveFrontOfficeModel($type);
        $item = $model::findOrFail($id);
        $data = $request->all();
        if ($type === 'gate-passes' && $request->has('user_type')) {
            $data['type'] = $request->user_type;
            $data['reason'] = $request->purpose ?? $request->reason;
            $data['out_time'] = $request->time ?? $request->out_time;
        }
        $data['updated_by'] = session('school_user_id');
        $item->update($data);
        return response()->json(['message' => 'Record updated successfully.', 'item' => $item]);
    }

    public function genericDestroy(string $type, int $id)
    {
        $this->ensureAuth();
        $model = $this->resolveFrontOfficeModel($type);
        $model::findOrFail($id)->delete();
        return response()->json(['message' => 'Record deleted successfully.']);
    }

    protected function resolveFrontOfficeModel(string $type): string
    {
        return match ($type) {
            'visitors' => Visitor::class,
            'call-logs' => CallLog::class,
            'complaints' => Complaint::class,
            'postal-receive' => PostalReceive::class,
            'postal-dispatch' => PostalDispatch::class,
            'gate-passes' => GatePass::class,
            default => abort(404, 'Unknown front office type'),
        };
    }

    // ─── Front Office Reports ───────────────────────────────────
    public function reports()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'totalEnquiries' => Enquiry::where('branch_id', $bid)->count(),
            'totalVisitors' => Visitor::where('branch_id', $bid)->count(),
            'totalComplaints' => Complaint::where('branch_id', $bid)->count(),
            'totalCallLogs' => CallLog::where('branch_id', $bid)->count(),
            'totalGatePasses' => GatePass::where('branch_id', $bid)->count(),
            'totalPostalReceives' => PostalReceive::where('branch_id', $bid)->count(),
            'totalPostalDispatches' => PostalDispatch::where('branch_id', $bid)->count(),
        ]);
    }

    // ─── Setup: Religions, Castes, Occupations ──────────────────
    public function religions()
    {
        $this->ensureAuth();
        return response()->json(['items' => Religion::where('branch_id', $this->branchId())->get()]);
    }

    public function storeReligion(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string|max:255']);
        $item = Religion::create(['branch_id' => $this->branchId(), 'name' => $request->name]);
        return response()->json(['message' => 'Religion added successfully.', 'item' => $item], 201);
    }

    public function updateReligion(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string|max:255']);
        $item = Religion::where('branch_id', $this->branchId())->findOrFail($id);
        $item->update(['name' => $request->name]);
        return response()->json(['message' => 'Religion updated successfully.', 'item' => $item]);
    }

    public function destroyReligion(int $id)
    {
        $this->ensureAuth();
        Religion::where('branch_id', $this->branchId())->where('id', $id)->delete();
        return response()->json(['message' => 'Religion deleted successfully.']);
    }

    public function categories()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => CasteCategory::where('branch_id', $this->branchId())->with('religion')->get(),
            'religions' => Religion::where('branch_id', $this->branchId())->get(['id', 'name']),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string|max:255', 'religion_id' => 'required|integer']);
        $item = CasteCategory::create([
            'branch_id' => $this->branchId(),
            'religion_id' => $request->religion_id,
            'name' => $request->name,
        ]);
        return response()->json(['message' => 'Category added successfully.', 'item' => $item->load('religion')], 201);
    }

    public function updateCategory(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string|max:255', 'religion_id' => 'required|integer']);
        $item = CasteCategory::where('branch_id', $this->branchId())->findOrFail($id);
        $item->update(['name' => $request->name, 'religion_id' => $request->religion_id]);
        return response()->json(['message' => 'Category updated successfully.', 'item' => $item->load('religion')]);
    }

    public function destroyCategory(int $id)
    {
        $this->ensureAuth();
        CasteCategory::where('branch_id', $this->branchId())->where('id', $id)->delete();
        return response()->json(['message' => 'Category deleted successfully.']);
    }

    public function castes()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => Caste::where('branch_id', $this->branchId())->with(['religion', 'category'])->get(),
            'religions' => Religion::where('branch_id', $this->branchId())->get(['id', 'name']),
            'categories' => CasteCategory::where('branch_id', $this->branchId())->get(['id', 'name', 'religion_id']),
        ]);
    }

    public function storeCaste(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string|max:255', 'religion_id' => 'required|integer', 'category_id' => 'required|integer']);
        $item = Caste::create([
            'branch_id' => $this->branchId(),
            'religion_id' => $request->religion_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
        ]);
        return response()->json(['message' => 'Caste added successfully.', 'item' => $item->load(['religion', 'category'])], 201);
    }

    public function updateCaste(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string|max:255', 'religion_id' => 'required|integer', 'category_id' => 'required|integer']);
        $item = Caste::where('branch_id', $this->branchId())->findOrFail($id);
        $item->update(['name' => $request->name, 'religion_id' => $request->religion_id, 'category_id' => $request->category_id]);
        return response()->json(['message' => 'Caste updated successfully.', 'item' => $item->load(['religion', 'category'])]);
    }

    public function destroyCaste(int $id)
    {
        $this->ensureAuth();
        Caste::where('branch_id', $this->branchId())->where('id', $id)->delete();
        return response()->json(['message' => 'Caste deleted successfully.']);
    }

    public function occupations()
    {
        $this->ensureAuth();
        return response()->json(['items' => Occupation::where('branch_id', $this->branchId())->get()]);
    }

    public function storeOccupation(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string|max:255']);
        $item = Occupation::create(['branch_id' => $this->branchId(), 'name' => $request->name]);
        return response()->json(['message' => 'Occupation added successfully.', 'item' => $item], 201);
    }

    public function updateOccupation(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string|max:255']);
        $item = Occupation::where('branch_id', $this->branchId())->findOrFail($id);
        $item->update(['name' => $request->name]);
        return response()->json(['message' => 'Occupation updated successfully.', 'item' => $item]);
    }

    public function destroyOccupation(int $id)
    {
        $this->ensureAuth();
        Occupation::where('branch_id', $this->branchId())->where('id', $id)->delete();
        return response()->json(['message' => 'Occupation deleted successfully.']);
    }
}

