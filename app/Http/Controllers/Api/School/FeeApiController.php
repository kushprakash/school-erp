<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Branch;
use App\Models\FeeAssignment;
use App\Models\FeeCollection;
use App\Models\FeeCollectionDetail;
use App\Models\FeeDiscount;
use App\Models\FeeGroup;
use App\Models\FeeRefund;
use App\Models\FeeStructure;
use App\Models\FeeType;
use App\Models\FineRule;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Services\FeeCalculationService;
use Illuminate\Http\Request;

class FeeApiController extends Controller
{
    public function __construct(protected FeeCalculationService $feeService) {}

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

    // ─── Fee Types, Groups, Structures, Fine Rules ──────────────
    public function listMaster(string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $extra = [];

        if ($type === 'fee-structures') {
            $items = FeeStructure::where('branch_id', $bid)
                ->with(['schoolClass', 'feeGroup', 'feeTypes'])
                ->latest('id')
                ->get()
                ->map(function ($fs) {
                    $firstType = $fs->feeTypes->first();
                    $fs->fee_type = $firstType ? ['id' => $firstType->id, 'name' => $firstType->name] : null;
                    $fs->fee_type_id = $firstType?->id;
                    $fs->amount = $firstType?->pivot?->amount ?? $fs->total_amount ?? 0;
                    return $fs;
                });
            $extra = [
                'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
                'fee_types' => FeeType::where('branch_id', $bid)->get(['id', 'name']),
                'fee_groups' => FeeGroup::where('branch_id', $bid)->get(['id', 'name']),
            ];
        } elseif ($type === 'fee-assignments') {
            $items = FeeAssignment::where('branch_id', $bid)
                ->with(['student.currentAcademic.schoolClass', 'feeStructure.feeGroup', 'feeStructure.feeTypes', 'feeStructure.schoolClass'])
                ->latest('id')
                ->get()
                ->map(function ($a) {
                    $fs = $a->feeStructure;
                    $firstType = $fs?->feeTypes?->first();
                    $a->fee_group = $fs?->feeGroup;
                    if ($fs) {
                        $fs->fee_type = $firstType ? ['id' => $firstType->id, 'name' => $firstType->name] : null;
                        $fs->amount = $firstType?->pivot?->amount ?? $fs->total_amount ?? 0;
                    }
                    return $a;
                });
            $extra = [
                'students' => Student::where('branch_id', $bid)
                    ->where('status', 'active')
                    ->with('currentAcademic')
                    ->get(['id', 'name', 'admission_no'])
                    ->map(function ($s) {
                        $s->class_id = $s->currentAcademic?->class_id;
                        return $s;
                    }),
                'fee_groups' => FeeGroup::where('branch_id', $bid)->get(['id', 'name']),
                'fee_structures' => FeeStructure::where('branch_id', $bid)
                    ->with(['schoolClass:id,name', 'feeGroup:id,name', 'feeTypes'])
                    ->get()
                    ->map(function ($fs) {
                        $firstType = $fs->feeTypes->first();
                        $fs->fee_type = $firstType ? ['id' => $firstType->id, 'name' => $firstType->name] : null;
                        $fs->fee_type_id = $firstType?->id;
                        $fs->amount = $firstType?->pivot?->amount ?? $fs->total_amount ?? 0;
                        return $fs;
                    }),
            ];
        } elseif ($type === 'fee-refunds') {
            $items = FeeRefund::where('branch_id', $bid)->with(['student'])->latest('id')->get();
            $extra = [
                'students' => Student::where('branch_id', $bid)->get(['id', 'name', 'admission_no']),
            ];
        } elseif ($type === 'fee-discounts') {
            $items = FeeDiscount::where('branch_id', $bid)->with(['student', 'feeType'])->latest('id')->get();
            $extra = [
                'students' => Student::where('branch_id', $bid)->where('status', 'active')->get(['id', 'name', 'admission_no']),
                'fee_types' => FeeType::where('branch_id', $bid)->get(['id', 'name']),
            ];
        } else {
            $model = $this->resolveFeeModel($type);
            $items = $model::where('branch_id', $bid)->latest('id')->get();
        }

        return response()->json(['items' => $items] + $extra);
    }

    public function storeMaster(Request $request, string $type)
    {
        $this->ensureAuth();
        $model = $this->resolveFeeModel($type);
        $data = $request->all();
        $data['branch_id'] = $this->branchId();
        if (in_array($type, ['fee-structures', 'fee-assignments', 'fee-discounts', 'fee-refunds'])) {
            $sid = $this->sessionId();
            if (!$sid) {
                return response()->json([
                    'message' => 'Please create an Academic Session first (Academic Sessions) before creating this record.',
                ], 422);
            }
            $data['session_id'] = $sid;
        }
        $data['created_by'] = session('school_user_id');

        if ($type === 'fee-structures') {
            $amount = (float) ($request->input('amount') ?? $request->input('total_amount') ?? 0);
            $feeTypeId = $request->input('fee_type_id');
            if (empty($data['fee_group_id'])) {
                $data['fee_group_id'] = FeeGroup::where('branch_id', $data['branch_id'])->value('id');
            }
            if (empty($data['name'])) {
                $className = SchoolClass::where('id', $data['class_id'] ?? 0)->value('name') ?? 'Class';
                $feeTypeName = $feeTypeId ? (FeeType::where('id', $feeTypeId)->value('name') ?? 'Fee') : 'Fee Structure';
                $data['name'] = "{$className} - {$feeTypeName}";
            }
            $data['total_amount'] = $amount;
            if ($request->has('applicable_months')) {
                try {
                    if (!\Illuminate\Support\Facades\Schema::connection('tenant')->hasColumn('fee_structures', 'applicable_months')) {
                        \Illuminate\Support\Facades\DB::connection('tenant')->statement('ALTER TABLE `fee_structures` ADD COLUMN `applicable_months` JSON NULL AFTER `total_amount`');
                    }
                } catch (\Throwable $ignored) {}
                $data['applicable_months'] = array_values(array_unique(array_map('intval', (array) $request->input('applicable_months', []))));
            }
            $item = $model::create($data);
            if ($feeTypeId) {
                $item->feeTypes()->sync([(int) $feeTypeId => ['amount' => $amount]]);
            }
            $item->load(['schoolClass', 'feeGroup', 'feeTypes']);
            return response()->json(['message' => 'Saved successfully.', 'item' => $item], 201);
        }

        if ($type === 'fee-assignments') {
            $request->validate([
                'student_id' => 'required|integer',
            ]);
            $studentId = (int) $request->input('student_id');
            $startMonth = (int) ($request->input('start_month') ?: 4);
            $endMonth = (int) ($request->input('end_month') ?: 3);
            $effectiveDate = $request->input('effective_date') ?: now()->toDateString();

            if ($request->has('fee_structure_ids')) {
                $selectedIds = collect($request->input('fee_structure_ids', []))->map(fn ($id) => (int) $id)->unique()->values();
                $feeGroupId = $request->input('fee_group_id');

                $groupStructureQuery = FeeStructure::where('branch_id', $data['branch_id']);
                if ($feeGroupId) {
                    $groupStructureQuery->where('fee_group_id', (int) $feeGroupId);
                }
                $groupStructureIds = $groupStructureQuery->pluck('id');

                FeeAssignment::where('branch_id', $data['branch_id'])
                    ->where('student_id', $studentId)
                    ->whereIn('fee_structure_id', $groupStructureIds)
                    ->whereNotIn('fee_structure_id', $selectedIds)
                    ->delete();

                $created = [];
                foreach ($selectedIds as $fsId) {
                    $created[] = FeeAssignment::firstOrCreate(
                        [
                            'branch_id' => $data['branch_id'],
                            'student_id' => $studentId,
                            'fee_structure_id' => $fsId,
                        ],
                        [
                            'start_month' => $startMonth,
                            'end_month' => $endMonth,
                            'effective_date' => $effectiveDate,
                        ]
                    );
                }

                return response()->json(['message' => 'Fee assignments saved successfully.', 'items' => $created], 201);
            }

            $data['start_month'] = $startMonth;
            $data['end_month'] = $endMonth;
            $data['effective_date'] = $effectiveDate;
            $item = $model::create($data);
            return response()->json(['message' => 'Saved successfully.', 'item' => $item], 201);
        }

        $item = $model::create($data);
        return response()->json(['message' => 'Saved successfully.', 'item' => $item], 201);
    }

    public function updateMaster(Request $request, string $type, int $id)
    {
        $this->ensureAuth();
        $model = $this->resolveFeeModel($type);
        $item = $model::findOrFail($id);

        if ($type === 'fee-structures') {
            $data = $request->all();
            $amount = (float) ($request->input('amount') ?? $request->input('total_amount') ?? $item->total_amount ?? 0);
            $feeTypeId = $request->input('fee_type_id');
            if (empty($data['name'])) {
                $className = SchoolClass::where('id', $data['class_id'] ?? $item->class_id)->value('name') ?? 'Class';
                $feeTypeName = $feeTypeId ? (FeeType::where('id', $feeTypeId)->value('name') ?? 'Fee') : 'Fee Structure';
                $data['name'] = "{$className} - {$feeTypeName}";
            }
            $data['total_amount'] = $amount;
            if ($request->has('applicable_months')) {
                try {
                    if (!\Illuminate\Support\Facades\Schema::connection('tenant')->hasColumn('fee_structures', 'applicable_months')) {
                        \Illuminate\Support\Facades\DB::connection('tenant')->statement('ALTER TABLE `fee_structures` ADD COLUMN `applicable_months` JSON NULL AFTER `total_amount`');
                    }
                } catch (\Throwable $ignored) {}
                $data['applicable_months'] = array_values(array_unique(array_map('intval', (array) $request->input('applicable_months', []))));
            }
            $item->update($data);
            if ($feeTypeId) {
                $item->feeTypes()->sync([(int) $feeTypeId => ['amount' => $amount]]);
            }
            $item->load(['schoolClass', 'feeGroup', 'feeTypes']);
            return response()->json(['message' => 'Updated successfully.', 'item' => $item]);
        }

        $item->update($request->all() + ['updated_by' => session('school_user_id')]);
        return response()->json(['message' => 'Updated successfully.', 'item' => $item]);
    }

    public function destroyMaster(string $type, int $id)
    {
        $this->ensureAuth();
        $model = $this->resolveFeeModel($type);
        $model::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully.']);
    }

    protected function resolveFeeModel(string $type): string
    {
        return match ($type) {
            'fee-types' => FeeType::class,
            'fee-groups' => FeeGroup::class,
            'fee-structures' => FeeStructure::class,
            'fine-rules' => FineRule::class,
            'fee-assignments' => FeeAssignment::class,
            'fee-discounts' => FeeDiscount::class,
            'fee-refunds' => FeeRefund::class,
            default => abort(404, 'Unknown fee module'),
        };
    }

    // ─── Demand Slip ────────────────────────────────────────────
    public function demandSlipStudents(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $classId = $request->query('class_id');
        $sectionId = $request->query('section_id');

        $students = [];
        if ($classId) {
            $q = Student::with(['currentAcademic.schoolClass', 'currentAcademic.section'])
                ->where('branch_id', $bid)
                ->where('status', 'active')
                ->whereHas('currentAcademic', function ($aq) use ($classId, $sectionId) {
                    $aq->where('class_id', $classId);
                    if ($sectionId) $aq->where('section_id', $sectionId);
                });
            $students = $q->get();
        }

        return response()->json([
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'sections' => Section::where('branch_id', $bid)->get(['id', 'name', 'class_id']),
            'students' => $students,
        ]);
    }

    protected function receiptHeaderMeta(): array
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        $branch = Branch::find($this->branchId());
        $settings = $school
            ? \App\Models\Setting::where('school_id', $school->id)->pluck('key_value', 'key_name')
            : collect();
        $session = AcademicSession::find($this->sessionId());

        return [
            'school_name' => $school?->school_name ?: ($branch?->name ?: 'School'),
            'affiliated_code' => $settings['affiliated_school_code'] ?? '',
            'tagline' => $settings['school_tagline'] ?? '',
            'address' => $settings['address'] ?? $branch?->address ?? '',
            'phone' => $settings['contact_phone'] ?? $branch?->mobile ?? '',
            'left_logo' => $settings['school_logo'] ?? $school?->logo ?? '',
            'right_logo' => $settings['right_logo'] ?? '',
            'session_name' => $session?->session_name ?? '',
        ];
    }

    public function generateDemandSlips(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['student_ids' => 'required|array']);
        $sid = $this->sessionId();
        $targetMonth = $request->input('month') ?: date('Y-m');
        $slips = [];
        foreach ($request->student_ids as $studentId) {
            $slip = $this->feeService->buildDemandSlipForMonth((int) $studentId, $sid, $targetMonth);
            if (!empty($slip)) {
                $slips[] = $slip;
            }
        }
        return response()->json(['slips' => $slips, 'month' => $targetMonth, 'meta' => $this->receiptHeaderMeta()]);
    }

    // ─── Dues List ──────────────────────────────────────────────
    public function duesList(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $sid = $this->sessionId();
        $classId = $request->query('class_id');

        $q = Student::with(['currentAcademic.schoolClass', 'currentAcademic.section', 'family'])
            ->where('branch_id', $bid)
            ->where('status', 'active');

        if ($classId) {
            $q->whereHas('currentAcademic', fn ($aq) => $aq->where('class_id', (int) $classId));
        }

        $students = $q->orderBy('name')->get();
        $items = [];
        $totalCurrentDue = 0;
        $studentsWithDues = 0;

        foreach ($students as $student) {
            $ledger = $this->feeService->buildStudentLedger($student->id, $sid);
            $months = collect($ledger['months'] ?? []);
            $dueMonths = $months->where('is_due_now', true);
            $feeUpToCurrent = round((float) $dueMonths->sum('total_fee'), 2);
            $paidUpToCurrent = round((float) $dueMonths->sum('total_paid'), 2);
            $currentDue = round((float) ($ledger['total_due_up_to_current'] ?? 0), 2);
            $sessionDue = round((float) $months->sum('total_due'), 2);

            if ($currentDue > 0) {
                $studentsWithDues++;
                $totalCurrentDue += $currentDue;
            }

            $items[] = [
                'student_id' => $student->id,
                'admission_no' => $student->admission_no,
                'name' => $student->name,
                'father_name' => $student->family?->father_name ?? '',
                'mobile' => $student->student_mobile ?: ($student->family?->primary_contact ?? ''),
                'class_id' => $student->currentAcademic?->class_id,
                'class_name' => $student->currentAcademic?->schoolClass?->name ?? '—',
                'section_name' => $student->currentAcademic?->section?->name ?? '',
                'total_fee_up_to_current' => $feeUpToCurrent,
                'total_paid_up_to_current' => $paidUpToCurrent,
                'current_due' => $currentDue,
                'session_due' => $sessionDue,
            ];
        }

        return response()->json([
            'items' => $items,
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'summary' => [
                'total_students' => count($items),
                'students_with_dues' => $studentsWithDues,
                'total_current_due' => round($totalCurrentDue, 2),
            ],
        ]);
    }

    // ─── Fee Collection ─────────────────────────────────────────
    public function collections(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $studentId = $request->query('student_id');

        $query = FeeCollection::where('branch_id', $bid)
            ->with(['student.family', 'student.currentAcademic.schoolClass', 'student.currentAcademic.section', 'details.feeType'])
            ->latest('id');
        if ($studentId) {
            $query->where('student_id', (int) $studentId);
        }

        return response()->json([
            'items' => $query->take(100)->get(),
            'branch' => Branch::find($bid),
            'meta' => $this->receiptHeaderMeta(),
            'students' => Student::where('branch_id', $bid)->where('status', 'active')->with(['currentAcademic.schoolClass', 'currentAcademic.section'])->get(),
            'totalCollected' => (float) ($studentId
                ? FeeCollection::where('branch_id', $bid)->where('student_id', (int) $studentId)->sum('total_amount')
                : FeeCollection::where('branch_id', $bid)->sum('total_amount')),
        ]);
    }

    public function studentDue(int $studentId)
    {
        $this->ensureAuth();
        $sid = $this->sessionId();
        $ledger = $this->feeService->buildStudentLedger($studentId, $sid);
        return response()->json($ledger);
    }

    public function collectFee(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'student_id' => 'required|integer',
            'total_amount' => 'required|numeric|min:0.01',
            'payment_mode' => 'required|string',
            'items' => 'nullable|array',
        ]);

        $collection = \Illuminate\Support\Facades\DB::connection('tenant')->transaction(function () use ($request) {
            $collection = FeeCollection::create([
                'branch_id' => $this->branchId(),
                'session_id' => $this->sessionId(),
                'student_id' => $request->student_id,
                'receipt_no' => 'RCP-' . date('Ymd') . '-' . rand(1000, 9999),
                'payment_date' => $request->payment_date ?: date('Y-m-d'),
                'total_amount' => $request->total_amount,
                'payment_mode' => strtolower(str_replace(' ', '_', $request->payment_mode)),
                'remarks' => $request->remarks,
                'status' => 'successful',
                'collected_by' => session('school_user_id'),
            ]);

            if ($request->filled('items') && is_array($request->items)) {
                foreach ($request->items as $item) {
                    $amt = (float) ($item['amount'] ?? 0);
                    if ($amt <= 0) continue;
                    $feeTypeId = (int) ($item['fee_type_id'] ?? 0);
                    if ($feeTypeId <= 0) {
                        $feeTypeId = (int) FeeType::firstOrCreate(
                            ['branch_id' => $collection->branch_id, 'name' => 'Transport Fee'],
                            ['code' => 'TRN', 'description' => 'Monthly Transport Fee', 'status' => 'active']
                        )->id;
                    }
                    FeeCollectionDetail::create([
                        'fee_collection_id' => $collection->id,
                        'fee_type_id' => $feeTypeId,
                        'month' => (int) ($item['month'] ?? date('n')),
                        'year' => (int) ($item['year'] ?? date('Y')),
                        'amount' => $amt,
                    ]);
                }
            }

            return $collection;
        });

        return response()->json(['message' => 'Fee collected successfully.', 'item' => $collection->load(['student', 'details'])], 201);
    }

    // ─── Fee Reports ────────────────────────────────────────────
    public function reports()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $totalCollected = (float) FeeCollection::where('branch_id', $bid)->sum('total_amount');
        $totalRefunded = (float) FeeRefund::where('branch_id', $bid)->sum('amount');
        $totalDiscounts = (float) FeeDiscount::where('branch_id', $bid)->sum('amount');
        $collections = FeeCollection::where('branch_id', $bid)->with('student')->latest('id')->take(100)->get();

        return response()->json([
            'summary' => [
                'total_collected' => $totalCollected,
                'total_refunded' => $totalRefunded,
                'total_discounts' => $totalDiscounts,
                'net_collection' => $totalCollected - $totalRefunded,
                'receipt_count' => FeeCollection::where('branch_id', $bid)->count(),
            ],
            'collections' => $collections,
        ]);
    }
}

