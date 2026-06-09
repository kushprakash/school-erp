<?php
$file = 'app/Http/Controllers/FrontOfficeController.php';
$content = file_get_contents($file);

$modules = [
    [
        'name' => 'Visitor',
        'table' => 'visitors',
        'var' => 'visitor',
        'vars' => 'visitors',
        'fields' => "['name' => 'required', 'phone' => 'required', 'date' => 'required']",
        'fill' => "'name' => \$request->name, 'phone' => \$request->phone, 'id_card' => \$request->id_card, 'purpose' => \$request->purpose, 'to_meet' => \$request->to_meet, 'date' => \$request->date, 'in_time' => \$request->in_time, 'out_time' => \$request->out_time, 'note' => \$request->note",
        'log_name' => '$request->name'
    ],
    [
        'name' => 'CallLog',
        'table' => 'call_logs',
        'var' => 'callLog',
        'vars' => 'call_logs',
        'fields' => "['name' => 'required', 'phone' => 'required', 'date' => 'required']",
        'fill' => "'name' => \$request->name, 'phone' => \$request->phone, 'date' => \$request->date, 'description' => \$request->description, 'next_follow_up_date' => \$request->next_follow_up_date, 'call_duration' => \$request->call_duration, 'note' => \$request->note, 'call_type' => \$request->call_type",
        'log_name' => '$request->name'
    ],
    [
        'name' => 'Complaint',
        'table' => 'complaints',
        'var' => 'complaint',
        'vars' => 'complaints',
        'fields' => "['complaint_by' => 'required', 'date' => 'required']",
        'fill' => "'complaint_type' => \$request->complaint_type, 'source' => \$request->source, 'complaint_by' => \$request->complaint_by, 'phone' => \$request->phone, 'date' => \$request->date, 'description' => \$request->description, 'action_taken' => \$request->action_taken, 'assigned' => \$request->assigned, 'note' => \$request->note",
        'log_name' => '$request->complaint_by'
    ],
    [
        'name' => 'PostalReceive',
        'table' => 'postal_receives',
        'var' => 'postalReceive',
        'vars' => 'postal_receives',
        'fields' => "['from_title' => 'required', 'date' => 'required']",
        'fill' => "'from_title' => \$request->from_title, 'reference_no' => \$request->reference_no, 'address' => \$request->address, 'note' => \$request->note, 'to_title' => \$request->to_title, 'date' => \$request->date",
        'log_name' => '$request->from_title'
    ],
    [
        'name' => 'PostalDispatch',
        'table' => 'postal_dispatches',
        'var' => 'postalDispatch',
        'vars' => 'postal_dispatches',
        'fields' => "['to_title' => 'required', 'date' => 'required']",
        'fill' => "'to_title' => \$request->to_title, 'reference_no' => \$request->reference_no, 'address' => \$request->address, 'note' => \$request->note, 'from_title' => \$request->from_title, 'date' => \$request->date",
        'log_name' => '$request->to_title'
    ],
    [
        'name' => 'GatePass',
        'table' => 'gate_passes',
        'var' => 'gatePass',
        'vars' => 'gate_passes',
        'fields' => "['name' => 'required', 'date' => 'required']",
        'fill' => "'name' => \$request->name, 'user_type' => \$request->user_type, 'phone' => \$request->phone, 'purpose' => \$request->purpose, 'date' => \$request->date, 'time' => \$request->time, 'note' => \$request->note",
        'log_name' => '$request->name'
    ]
];

foreach ($modules as $m) {
    $stub = "
    public function {$m['vars']}()
    {
        if (!\$this->checkAuth()) return redirect()->route('school.login');
        \${$m['vars']} = {$m['name']}::where('branch_id', \$this->getBranchId())->latest()->get();
        return view('school.front_office.{$m['vars']}.index', compact('{$m['vars']}'));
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

    // remove old simple getter
    $content = preg_replace("/\s*public function {$m['vars']}\(\)[\s\S]*?return view\('school.front_office.{$m['vars']}.index', compact\('{$m['vars']}'\)\);\s*}/", "", $content);

    // insert new methods before reports()
    $content = str_replace("public function reports()", $stub . "\n    public function reports()", $content);
}

file_put_contents($file, $content);
echo "CRUD updated in controller.\n";
