<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ModuleCrudApiController extends Controller
{
    /**
     * Map URL module slug to Tenant Eloquent Model class.
     */
    protected function resolveModel(string $module): ?string
    {
        $map = [
            // Organization & Admin Access
            'branches'          => \App\Models\Branch::class,
            'academic-sessions' => \App\Models\AcademicSession::class,
            'audit-logs'        => \App\Models\AuditLog::class,
            'roles'             => \App\Models\Role::class,
            'permissions'       => \App\Models\Permission::class,
            'users'             => \App\Models\User::class,

            // Front Office
            'enquiries'         => \App\Models\Enquiry::class,
            'followups'         => \App\Models\FollowUp::class,
            'visitors'          => \App\Models\Visitor::class,
            'call-logs'         => \App\Models\CallLog::class,
            'postal-receive'    => \App\Models\PostalReceive::class,
            'postal-dispatch'   => \App\Models\PostalDispatch::class,
            'complaints'        => \App\Models\Complaint::class,

            // Students & Teachers
            'students'          => \App\Models\Student::class,
            'teachers'          => \App\Models\Teacher::class,
            'families'          => \App\Models\Family::class,
            'student-documents' => \App\Models\StudentDocument::class,

            // Academics
            'classes'           => \App\Models\SchoolClass::class,
            'sections'          => \App\Models\Section::class,
            'subjects'          => \App\Models\Subject::class,
            'subject-assign'    => \App\Models\SubjectAssignment::class,
            'class-teachers'    => \App\Models\ClassTeacher::class,
            'periods'           => \App\Models\Period::class,
            'timetables'        => \App\Models\Timetable::class,
            'houses'            => \App\Models\House::class,

            // Fees & Accounting
            'fee-types'         => \App\Models\FeeType::class,
            'fee-groups'        => \App\Models\FeeGroup::class,
            'fee-structures'    => \App\Models\FeeStructure::class,
            'fine-rules'        => \App\Models\FineRule::class,
            'fee-discounts'     => \App\Models\FeeDiscount::class,
            'fee-assignments'   => \App\Models\FeeAssignment::class,
            'fee-collections'   => \App\Models\FeeCollection::class,
            'fee-refunds'       => \App\Models\FeeRefund::class,

            // Attendance
            'student-attendance' => \App\Models\StudentAttendance::class,
            'teacher-attendance' => \App\Models\TeacherAttendance::class,
            'staff-attendance'   => \App\Models\StaffAttendance::class,
            'biometric-logs'     => \App\Models\BiometricLog::class,

            // Exams & Results
            'exams'             => \App\Models\Exam::class,
            'exam-subjects'     => \App\Models\ExamSubject::class,
            'grades'            => \App\Models\Grade::class,
            'marks'             => \App\Models\Mark::class,
            'results'           => \App\Models\Result::class,
            'report-cards'      => \App\Models\ReportCard::class,

            // Online Test & LMS
            'online-tests'      => \App\Models\OnlineTest::class,
            'question-bank'     => \App\Models\QuestionBank::class,
            'homeworks'         => \App\Models\Homework::class,
            'video-categories'  => \App\Models\VideoCategory::class,
            'videos'            => \App\Models\VideoClass::class,
            'video-playlists'   => \App\Models\VideoPlaylist::class,
            'live-classes'      => \App\Models\LiveClass::class,
            'questions'         => \App\Models\Question::class,
            'notices'           => \App\Models\Notice::class,

            // HR & Payroll
            'departments'       => \App\Models\Department::class,
            'designations'      => \App\Models\Designation::class,
            'employees'         => \App\Models\Employee::class,
            'employee-attendance' => \App\Models\EmployeeAttendance::class,
            'leaves'            => \App\Models\EmployeeLeave::class,
            'payrolls'          => \App\Models\Payroll::class,

            // Transport
            'vehicles'          => \App\Models\Vehicle::class,
            'drivers'           => \App\Models\Driver::class,
            'transport-routes'  => \App\Models\TransportRoute::class,
            'transport-stops'   => \App\Models\TransportStop::class,
            'route-fees'        => \App\Models\RouteFeeStructure::class,
            'student-transport' => \App\Models\StudentTransport::class,

            // Hostel
            'hostels'           => \App\Models\Hostel::class,
            'rooms'             => \App\Models\Room::class,
            'beds'              => \App\Models\Bed::class,
            'hostel-fees'       => \App\Models\HostelFeeStructure::class,
            'hostel-students'   => \App\Models\HostelStudent::class,
            'hostel-visitors'   => \App\Models\HostelVisitor::class,

            // Expense, Inventory & Library
            'expense-categories' => \App\Models\ExpenseCategory::class,
            'expenses'           => \App\Models\Expense::class,
            'item-categories'    => \App\Models\ItemCategory::class,
            'items'              => \App\Models\Item::class,
            'vendors'            => \App\Models\Vendor::class,
            'purchases'          => \App\Models\Purchase::class,
            'books'              => \App\Models\Book::class,
            'book-issues'        => \App\Models\BookIssue::class,
            'library-fines'      => \App\Models\LibraryFine::class,

            // Communication, Certificates & ID Cards
            'message-templates'  => \App\Models\MessageTemplate::class,
            'message-logs'       => \App\Models\MessageLog::class,
            'certificate-templates' => \App\Models\CertificateTemplate::class,
            'certificates'       => \App\Models\StudentCertificate::class,
            'id-card-templates'  => \App\Models\IdCardTemplate::class,
            'id-cards'           => \App\Models\GeneratedIdCard::class,
        ];

        return $map[$module] ?? null;
    }

    protected function getEditableColumns(string $modelClass): array
    {
        $instance = new $modelClass;
        $table = $instance->getTable();
        $conn = $instance->getConnectionName() ?: 'tenant';
        $cols = Schema::connection($conn)->getColumnListing($table);

        $excluded = ['id', 'created_at', 'updated_at', 'deleted_at', 'remember_token'];
        return array_values(array_diff($cols, $excluded));
    }

    public function index(Request $request, string $module)
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $modelClass = $this->resolveModel($module);
        if (!$modelClass) {
            return response()->json(['message' => "Unknown module: {$module}"], 404);
        }

        $columns = $this->getEditableColumns($modelClass);
        $query = $modelClass::query();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($columns, $search) {
                foreach (array_slice($columns, 0, 8) as $col) {
                    $q->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        $items = $query->latest('id')->take(100)->get();

        return response()->json([
            'module' => $module,
            'columns' => $columns,
            'items' => $items,
            'total' => $modelClass::count(),
        ]);
    }

    public function store(Request $request, string $module)
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $modelClass = $this->resolveModel($module);
        if (!$modelClass) {
            return response()->json(['message' => "Unknown module: {$module}"], 404);
        }

        $columns = $this->getEditableColumns($modelClass);
        $payload = $request->only($columns);

        if (isset($payload['password']) && $payload['password']) {
            $payload['password'] = bcrypt($payload['password']);
        }
        if (in_array('branch_id', $columns) && empty($payload['branch_id'])) {
            $payload['branch_id'] = session('school_user_branch_id');
        }
        if (in_array('status', $columns) && empty($payload['status'])) {
            $payload['status'] = 'active';
        }

        $item = $modelClass::create($payload);

        return response()->json([
            'message' => 'Record created successfully.',
            'item' => $item,
        ], 201);
    }

    public function update(Request $request, string $module, int $id)
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $modelClass = $this->resolveModel($module);
        if (!$modelClass) {
            return response()->json(['message' => "Unknown module: {$module}"], 404);
        }

        $item = $modelClass::findOrFail($id);
        $columns = $this->getEditableColumns($modelClass);
        $payload = $request->only($columns);

        if (isset($payload['password'])) {
            if ($payload['password']) {
                $payload['password'] = bcrypt($payload['password']);
            } else {
                unset($payload['password']);
            }
        }

        $item->update($payload);

        return response()->json([
            'message' => 'Record updated successfully.',
            'item' => $item,
        ]);
    }

    public function destroy(string $module, int $id)
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $modelClass = $this->resolveModel($module);
        if (!$modelClass) {
            return response()->json(['message' => "Unknown module: {$module}"], 404);
        }

        $item = $modelClass::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Record deleted successfully.']);
    }
}

