<?php

$modules = [
    [
        'name' => 'SchoolClass',
        'table' => 'classes',
        'var' => 'class',
        'vars' => 'classes',
        'fields' => "['name' => 'required']",
        'fill' => "'name' => \$request->name",
        'log_name' => '$request->name'
    ],
    [
        'name' => 'Section',
        'table' => 'sections',
        'var' => 'section',
        'vars' => 'sections',
        'fields' => "['name' => 'required', 'class_id' => 'required']",
        'fill' => "'name' => \$request->name, 'class_id' => \$request->class_id",
        'log_name' => '$request->name'
    ],
    [
        'name' => 'Subject',
        'table' => 'subjects',
        'var' => 'subject',
        'vars' => 'subjects',
        'fields' => "['name' => 'required']",
        'fill' => "'name' => \$request->name, 'code' => \$request->code",
        'log_name' => '$request->name'
    ],
    [
        'name' => 'House',
        'table' => 'houses',
        'var' => 'house',
        'vars' => 'houses',
        'fields' => "['name' => 'required']",
        'fill' => "'name' => \$request->name, 'description' => \$request->description",
        'log_name' => '$request->name'
    ],
    [
        'name' => 'Period',
        'table' => 'periods',
        'var' => 'period',
        'vars' => 'periods',
        'fields' => "['name' => 'required', 'start_time' => 'required', 'end_time' => 'required']",
        'fill' => "'name' => \$request->name, 'start_time' => \$request->start_time, 'end_time' => \$request->end_time",
        'log_name' => '$request->name'
    ],
    [
        'name' => 'ClassTeacher',
        'table' => 'class_teachers',
        'var' => 'classTeacher',
        'vars' => 'class_teachers',
        'fields' => "['class_id' => 'required', 'section_id' => 'required', 'teacher_id' => 'required']",
        'fill' => "'class_id' => \$request->class_id, 'section_id' => \$request->section_id, 'teacher_id' => \$request->teacher_id",
        'log_name' => '$request->class_id'
    ],
    [
        'name' => 'SubjectAssignment',
        'table' => 'subject_assignments',
        'var' => 'subjectAssignment',
        'vars' => 'subject_assignments',
        'fields' => "['class_id' => 'required', 'section_id' => 'required', 'subject_id' => 'required']",
        'fill' => "'class_id' => \$request->class_id, 'section_id' => \$request->section_id, 'subject_id' => \$request->subject_id",
        'log_name' => '$request->subject_id'
    ],
    [
        'name' => 'Timetable',
        'table' => 'timetables',
        'var' => 'timetable',
        'vars' => 'timetables',
        'fields' => "['class_id' => 'required', 'section_id' => 'required', 'period_id' => 'required', 'day_of_week' => 'required']",
        'fill' => "'class_id' => \$request->class_id, 'section_id' => \$request->section_id, 'subject_id' => \$request->subject_id, 'teacher_id' => \$request->teacher_id, 'period_id' => \$request->period_id, 'day_of_week' => \$request->day_of_week, 'room_no' => \$request->room_no",
        'log_name' => '$request->period_id'
    ]
];

$content = "<?php\n\nnamespace App\Http\Controllers;\n\nuse Illuminate\Http\Request;\nuse App\Models\SchoolClass;\nuse App\Models\Section;\nuse App\Models\Subject;\nuse App\Models\House;\nuse App\Models\Period;\nuse App\Models\ClassTeacher;\nuse App\Models\SubjectAssignment;\nuse App\Models\Timetable;\nuse App\Models\Teacher;\n\nclass AcademicController extends Controller\n{\n    private function getBranchId() { return session('branch_id'); }\n    private function getSessionId() { return session('session_id'); }\n    private function checkAuth() { return session()->has('school_user_id'); }\n\n";

foreach ($modules as $m) {
    // We add related models for dropdowns
    $relations = "";
    if ($m['name'] == 'Section') {
        $relations = "\$classes = SchoolClass::where('branch_id', \$this->getBranchId())->get();";
        $compact = ", compact('{$m['vars']}', 'classes')";
    } elseif ($m['name'] == 'ClassTeacher') {
        $relations = "\$classes = SchoolClass::where('branch_id', \$this->getBranchId())->get(); \$sections = Section::where('branch_id', \$this->getBranchId())->get(); \$teachers = Teacher::where('branch_id', \$this->getBranchId())->get();";
        $compact = ", compact('{$m['vars']}', 'classes', 'sections', 'teachers')";
    } elseif ($m['name'] == 'SubjectAssignment') {
        $relations = "\$classes = SchoolClass::where('branch_id', \$this->getBranchId())->get(); \$sections = Section::where('branch_id', \$this->getBranchId())->get(); \$subjects = Subject::where('branch_id', \$this->getBranchId())->get();";
        $compact = ", compact('{$m['vars']}', 'classes', 'sections', 'subjects')";
    } elseif ($m['name'] == 'Timetable') {
        $relations = "\$classes = SchoolClass::where('branch_id', \$this->getBranchId())->get(); \$sections = Section::where('branch_id', \$this->getBranchId())->get(); \$subjects = Subject::where('branch_id', \$this->getBranchId())->get(); \$teachers = Teacher::where('branch_id', \$this->getBranchId())->get(); \$periods = Period::where('branch_id', \$this->getBranchId())->get();";
        $compact = ", compact('{$m['vars']}', 'classes', 'sections', 'subjects', 'teachers', 'periods')";
    } else {
        $compact = ", compact('{$m['vars']}')";
    }

    $stub = "
    public function {$m['vars']}()
    {
        if (!\$this->checkAuth()) return redirect()->route('school.login');
        \${$m['vars']} = {$m['name']}::where('branch_id', \$this->getBranchId())->latest()->get();
        {$relations}
        return view('school.academic.{$m['vars']}.index'{$compact});
    }

    public function store{$m['name']}(Request \$request)
    {
        if (!\$this->checkAuth()) return redirect()->route('school.login');
        \$request->validate({$m['fields']});
        
        {$m['name']}::create([
            'branch_id' => \$this->getBranchId(),
            'session_id' => \$this->getSessionId(),
            {$m['fill']},
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('{$m['var']}', 'create', 'Added new {$m['var']}: ' . {$m['log_name']});
        return back()->with('success', '{$m['name']} created successfully.');
    }

    public function update{$m['name']}(Request \$request, \$id)
    {
        if (!\$this->checkAuth()) return redirect()->route('school.login');
        \$request->validate({$m['fields']});
        
        \${$m['var']} = {$m['name']}::findOrFail(\$id);
        \${$m['var']}->update([
            {$m['fill']},
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('{$m['var']}', 'update', 'Updated {$m['var']}: ' . \${$m['var']}->id);
        return back()->with('success', '{$m['name']} updated successfully.');
    }

    public function delete{$m['name']}(\$id)
    {
        if (!\$this->checkAuth()) return redirect()->route('school.login');
        \${$m['var']} = {$m['name']}::findOrFail(\$id);
        \${$m['var']}->delete();
        AuditLogController::log('{$m['var']}', 'delete', 'Deleted {$m['var']}: ' . \$id);
        return back()->with('success', '{$m['name']} deleted successfully.');
    }
";
    $content .= $stub;
}

$content .= "}\n";

file_put_contents('app/Http/Controllers/AcademicController.php', $content);
echo "Generated AcademicController.php\n";
