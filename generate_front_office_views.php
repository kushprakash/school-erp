<?php

$modules = [
    [
        'title' => 'Visitor Book',
        'icon' => 'bi-person-badge',
        'var' => 'visitor',
        'vars' => 'visitors',
        'route' => 'school.front_office.visitors',
        'columns' => ['Name', 'Phone', 'To Meet', 'Date', 'In Time', 'Out Time'],
        'fields' => [
            ['name' => 'name', 'label' => 'Visitor Name', 'type' => 'text', 'req' => true],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text', 'req' => true],
            ['name' => 'id_card', 'label' => 'ID Card No', 'type' => 'text', 'req' => false],
            ['name' => 'to_meet', 'label' => 'To Meet', 'type' => 'text', 'req' => false],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'req' => true],
            ['name' => 'in_time', 'label' => 'In Time', 'type' => 'time', 'req' => false],
            ['name' => 'out_time', 'label' => 'Out Time', 'type' => 'time', 'req' => false],
            ['name' => 'purpose', 'label' => 'Purpose', 'type' => 'text', 'req' => false],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'req' => false, 'col' => 12],
        ],
        'tds' => ['name', 'phone', 'to_meet', 'date', 'in_time', 'out_time']
    ],
    [
        'title' => 'Call Logs',
        'icon' => 'bi-telephone',
        'var' => 'call_log',
        'vars' => 'call_logs',
        'route' => 'school.front_office.call_logs',
        'columns' => ['Name', 'Phone', 'Call Type', 'Date', 'Duration'],
        'fields' => [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'req' => true],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text', 'req' => true],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'req' => true],
            ['name' => 'next_follow_up_date', 'label' => 'Next Follow Up', 'type' => 'date', 'req' => false],
            ['name' => 'call_duration', 'label' => 'Call Duration (Mins)', 'type' => 'text', 'req' => false],
            ['name' => 'call_type', 'label' => 'Call Type', 'type' => 'select', 'req' => false, 'options' => ['Incoming', 'Outgoing']],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'req' => false, 'col' => 12],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'req' => false, 'col' => 12],
        ],
        'tds' => ['name', 'phone', 'call_type', 'date', 'call_duration']
    ],
    [
        'title' => 'Complaints',
        'icon' => 'bi-exclamation-triangle',
        'var' => 'complaint',
        'vars' => 'complaints',
        'route' => 'school.front_office.complaints',
        'columns' => ['Complaint By', 'Phone', 'Type', 'Date', 'Assigned To'],
        'fields' => [
            ['name' => 'complaint_by', 'label' => 'Complaint By', 'type' => 'text', 'req' => true],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text', 'req' => false],
            ['name' => 'complaint_type', 'label' => 'Complaint Type', 'type' => 'text', 'req' => false],
            ['name' => 'source', 'label' => 'Source', 'type' => 'text', 'req' => false],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'req' => true],
            ['name' => 'assigned', 'label' => 'Assigned To', 'type' => 'text', 'req' => false],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'req' => false, 'col' => 12],
            ['name' => 'action_taken', 'label' => 'Action Taken', 'type' => 'textarea', 'req' => false, 'col' => 12],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'req' => false, 'col' => 12],
        ],
        'tds' => ['complaint_by', 'phone', 'complaint_type', 'date', 'assigned']
    ],
    [
        'title' => 'Postal Receive',
        'icon' => 'bi-envelope-paper',
        'var' => 'postal_receive',
        'vars' => 'postal_receives',
        'route' => 'school.front_office.postal_receives',
        'columns' => ['From Title', 'Reference No', 'To Title', 'Date'],
        'fields' => [
            ['name' => 'from_title', 'label' => 'From Title', 'type' => 'text', 'req' => true],
            ['name' => 'reference_no', 'label' => 'Reference No', 'type' => 'text', 'req' => false],
            ['name' => 'to_title', 'label' => 'To Title', 'type' => 'text', 'req' => false],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'req' => true],
            ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'req' => false, 'col' => 12],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'req' => false, 'col' => 12],
        ],
        'tds' => ['from_title', 'reference_no', 'to_title', 'date']
    ],
    [
        'title' => 'Postal Dispatch',
        'icon' => 'bi-send',
        'var' => 'postal_dispatch',
        'vars' => 'postal_dispatches',
        'route' => 'school.front_office.postal_dispatches',
        'columns' => ['To Title', 'Reference No', 'From Title', 'Date'],
        'fields' => [
            ['name' => 'to_title', 'label' => 'To Title', 'type' => 'text', 'req' => true],
            ['name' => 'reference_no', 'label' => 'Reference No', 'type' => 'text', 'req' => false],
            ['name' => 'from_title', 'label' => 'From Title', 'type' => 'text', 'req' => false],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'req' => true],
            ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'req' => false, 'col' => 12],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'req' => false, 'col' => 12],
        ],
        'tds' => ['to_title', 'reference_no', 'from_title', 'date']
    ],
    [
        'title' => 'Gate Pass',
        'icon' => 'bi-door-open',
        'var' => 'gate_pass',
        'vars' => 'gate_passes',
        'route' => 'school.front_office.gate_passes',
        'columns' => ['Name', 'User Type', 'Phone', 'Date', 'Time'],
        'fields' => [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'req' => true],
            ['name' => 'user_type', 'label' => 'User Type', 'type' => 'text', 'req' => false],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text', 'req' => false],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'req' => true],
            ['name' => 'time', 'label' => 'Time', 'type' => 'time', 'req' => false],
            ['name' => 'purpose', 'label' => 'Purpose', 'type' => 'text', 'req' => false],
            ['name' => 'note', 'label' => 'Note', 'type' => 'textarea', 'req' => false, 'col' => 12],
        ],
        'tds' => ['name', 'user_type', 'phone', 'date', 'time']
    ],
];

foreach ($modules as $m) {
    $blade = "@extends('layouts.school')\n@section('title', '{$m['title']}')\n@section('content')\n";
    $blade .= "<div class=\"row\">\n    <div class=\"col-12\">\n        <div class=\"card-modern\">\n            <div class=\"card-header-modern d-flex justify-content-between align-items-center\">\n                <h5 class=\"mb-0\"><i class=\"bi {$m['icon']} me-2\"></i>{$m['title']} List</h5>\n                <button class=\"btn btn-light btn-sm\" data-bs-toggle=\"modal\" data-bs-target=\"#addModal\"><i class=\"bi bi-plus\"></i> Add {$m['title']}</button>\n            </div>\n            <div class=\"card-body p-0\">\n                <div class=\"table-responsive\">\n                    <table class=\"table table-hover mb-0\">\n                        <thead class=\"table-light\">\n                            <tr>\n";
    foreach ($m['columns'] as $col) {
        $blade .= "                                <th>{$col}</th>\n";
    }
    $blade .= "                                <th>Action</th>\n                            </tr>\n                        </thead>\n                        <tbody>\n                            @forelse(\${$m['vars']} as \$item)\n                            <tr>\n";
    
    foreach ($m['tds'] as $td) {
        $blade .= "                                <td>{{ \$item->{$td} }}</td>\n";
    }
    
    $blade .= "                                <td>\n                                    <div class=\"d-flex gap-2\">\n                                        <button class=\"btn btn-sm btn-outline-primary\" data-bs-toggle=\"modal\" data-bs-target=\"#editModal{{ \$item->id }}\"><i class=\"bi bi-pencil\"></i></button>\n                                        <form action=\"{{ route('{$m['route']}.delete', \$item->id) }}\" method=\"POST\" onsubmit=\"return confirm('Are you sure you want to delete this record?');\">\n                                            @csrf\n                                            @method('DELETE')\n                                            <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\"><i class=\"bi bi-trash\"></i></button>\n                                        </form>\n                                    </div>\n                                </td>\n                            </tr>\n";

    // Edit Modal
    $blade .= "
                            <!-- Edit Modal -->
                            <div class=\"modal fade\" id=\"editModal{{ \$item->id }}\" tabindex=\"-1\" aria-hidden=\"true\">
                                <div class=\"modal-dialog modal-lg modal-dialog-centered\">
                                    <div class=\"modal-content border-0 shadow-lg\" style=\"border-radius: 0 !important;\">
                                        <div class=\"modal-header card-header-modern m-0 rounded-0\">
                                            <h5 class=\"modal-title fw-bold\"><i class=\"bi bi-pencil-square me-2\"></i>Edit {$m['title']}</h5>
                                            <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
                                        </div>
                                        <form action=\"{{ route('{$m['route']}.update', \$item->id) }}\" method=\"POST\">
                                            @csrf
                                            <div class=\"modal-body\" style=\"padding: 2.5rem 2rem;\">
                                                <div class=\"row g-4 text-start\">\n";
    
    foreach ($m['fields'] as $f) {
        $col = $f['col'] ?? 6;
        $req = $f['req'] ? ' required' : '';
        $reqStar = $f['req'] ? ' <span class="text-danger">*</span>' : '';
        $blade .= "                                                    <div class=\"col-md-{$col}\">\n";
        $blade .= "                                                        <label class=\"form-label fw-semibold\" style=\"color: #475569;\">{$f['label']}{$reqStar}</label>\n";
        if ($f['type'] == 'textarea') {
            $blade .= "                                                        <textarea name=\"{$f['name']}\" class=\"form-control form-control-modern bg-light\" rows=\"2\"{$req}>{{ \$item->{$f['name']} }}</textarea>\n";
        } elseif ($f['type'] == 'select') {
            $blade .= "                                                        <select name=\"{$f['name']}\" class=\"form-select form-control-modern bg-light\"{$req}>\n";
            $blade .= "                                                            <option value=\"\">Select</option>\n";
            foreach ($f['options'] as $opt) {
                $blade .= "                                                            <option value=\"{$opt}\" {{ \$item->{$f['name']} == '{$opt}' ? 'selected' : '' }}>{$opt}</option>\n";
            }
            $blade .= "                                                        </select>\n";
        } else {
            $blade .= "                                                        <input type=\"{$f['type']}\" name=\"{$f['name']}\" class=\"form-control form-control-modern bg-light\" value=\"{{ \$item->{$f['name']} }}\"{$req}>\n";
        }
        $blade .= "                                                    </div>\n";
    }

    $blade .= "                                                </div>
                                            </div>
                                            <div class=\"modal-footer\" style=\"padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;\">
                                                <button type=\"button\" class=\"btn btn-outline-secondary px-4\" data-bs-dismiss=\"modal\" style=\"border-radius: 0 !important; font-weight: 500;\">Cancel</button>
                                                <button type=\"submit\" class=\"btn btn-primary px-5\" style=\"border-radius: 0 !important; font-weight: 500;\"><i class=\"bi bi-check2-circle me-2\"></i> Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>\n";

    $blade .= "                            @empty\n                            <tr><td colspan=\"10\" class=\"text-center py-4\">No records found</td></tr>\n                            @endforelse\n                        </tbody>\n                    </table>\n                </div>\n            </div>\n        </div>\n    </div>\n</div>\n";

    // Add Modal
    $blade .= "
<!-- Add Modal -->
<div class=\"modal fade\" id=\"addModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-lg modal-dialog-centered\">
        <div class=\"modal-content border-0 shadow-lg\" style=\"border-radius: 0 !important;\">
            <div class=\"modal-header card-header-modern m-0 rounded-0\">
                <h5 class=\"modal-title fw-bold\"><i class=\"bi bi-plus-circle me-2\"></i>Add {$m['title']}</h5>
                <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
            </div>
            <form action=\"{{ route('{$m['route']}.store') }}\" method=\"POST\">
                @csrf
                <div class=\"modal-body\" style=\"padding: 2.5rem 2rem;\">
                    <div class=\"row g-4 text-start\">\n";

    foreach ($m['fields'] as $f) {
        $col = $f['col'] ?? 6;
        $req = $f['req'] ? ' required' : '';
        $reqStar = $f['req'] ? ' <span class="text-danger">*</span>' : '';
        $val = ($f['type'] == 'date') ? "{{ date('Y-m-d') }}" : "";
        $blade .= "                        <div class=\"col-md-{$col}\">\n";
        $blade .= "                            <label class=\"form-label fw-semibold\" style=\"color: #475569;\">{$f['label']}{$reqStar}</label>\n";
        if ($f['type'] == 'textarea') {
            $blade .= "                            <textarea name=\"{$f['name']}\" class=\"form-control form-control-modern bg-light\" rows=\"2\"{$req}></textarea>\n";
        } elseif ($f['type'] == 'select') {
            $blade .= "                            <select name=\"{$f['name']}\" class=\"form-select form-control-modern bg-light\"{$req}>\n";
            $blade .= "                                <option value=\"\">Select</option>\n";
            foreach ($f['options'] as $opt) {
                $blade .= "                                <option value=\"{$opt}\">{$opt}</option>\n";
            }
            $blade .= "                            </select>\n";
        } else {
            $blade .= "                            <input type=\"{$f['type']}\" name=\"{$f['name']}\" class=\"form-control form-control-modern bg-light\" value=\"{$val}\"{$req}>\n";
        }
        $blade .= "                        </div>\n";
    }

    $blade .= "                    </div>
                </div>
                <div class=\"modal-footer\" style=\"padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;\">
                    <button type=\"button\" class=\"btn btn-outline-secondary px-4\" data-bs-dismiss=\"modal\" style=\"border-radius: 0 !important; font-weight: 500;\">Cancel</button>
                    <button type=\"submit\" class=\"btn btn-primary px-5\" style=\"border-radius: 0 !important; font-weight: 500;\"><i class=\"bi bi-check2-circle me-2\"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>\n@endsection\n";

    $file = "resources/views/school/front_office/{$m['vars']}/index.blade.php";
    file_put_contents($file, $blade);
    echo "Generated {$file}\n";
}
