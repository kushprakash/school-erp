<?php

$modules = [
    [
        'title' => 'Class Master',
        'icon' => 'bi-building',
        'vars' => 'classes',
        'route' => 'school.academic.classes',
        'columns' => ['Name'],
        'fields' => [
            ['name' => 'name', 'label' => 'Class Name', 'type' => 'text', 'req' => true]
        ],
        'tds' => ['name']
    ],
    [
        'title' => 'Section Master',
        'icon' => 'bi-diagram-2',
        'vars' => 'sections',
        'route' => 'school.academic.sections',
        'columns' => ['Section Name', 'Class'],
        'fields' => [
            ['name' => 'name', 'label' => 'Section Name', 'type' => 'text', 'req' => true],
            ['name' => 'class_id', 'label' => 'Class', 'type' => 'select_loop', 'options' => 'classes', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true]
        ],
        'tds' => ['name', 'class_name']
    ],
    [
        'title' => 'Subject Master',
        'icon' => 'bi-book',
        'vars' => 'subjects',
        'route' => 'school.academic.subjects',
        'columns' => ['Subject Name', 'Subject Code'],
        'fields' => [
            ['name' => 'name', 'label' => 'Subject Name', 'type' => 'text', 'req' => true],
            ['name' => 'code', 'label' => 'Subject Code', 'type' => 'text', 'req' => false]
        ],
        'tds' => ['name', 'code']
    ],
    [
        'title' => 'House Master',
        'icon' => 'bi-house-heart',
        'vars' => 'houses',
        'route' => 'school.academic.houses',
        'columns' => ['House Name', 'Description'],
        'fields' => [
            ['name' => 'name', 'label' => 'House Name', 'type' => 'text', 'req' => true],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'req' => false, 'col' => 12]
        ],
        'tds' => ['name', 'description']
    ],
    [
        'title' => 'Period Master',
        'icon' => 'bi-clock',
        'vars' => 'periods',
        'route' => 'school.academic.periods',
        'columns' => ['Period Name', 'Start Time', 'End Time'],
        'fields' => [
            ['name' => 'name', 'label' => 'Period Name', 'type' => 'text', 'req' => true],
            ['name' => 'start_time', 'label' => 'Start Time', 'type' => 'time', 'req' => true],
            ['name' => 'end_time', 'label' => 'End Time', 'type' => 'time', 'req' => true]
        ],
        'tds' => ['name', 'start_time', 'end_time']
    ],
    [
        'title' => 'Class Teacher Assign',
        'icon' => 'bi-person-badge',
        'vars' => 'class_teachers',
        'route' => 'school.academic.class_teachers',
        'columns' => ['Class', 'Section', 'Teacher'],
        'fields' => [
            ['name' => 'class_id', 'label' => 'Class', 'type' => 'select_loop', 'options' => 'classes', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true],
            ['name' => 'section_id', 'label' => 'Section', 'type' => 'select_loop', 'options' => 'sections', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true],
            ['name' => 'teacher_id', 'label' => 'Teacher', 'type' => 'select_loop', 'options' => 'teachers', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true]
        ],
        'tds' => ['class_name', 'section_name', 'teacher_name']
    ],
    [
        'title' => 'Subject Assign',
        'icon' => 'bi-journal-bookmark',
        'vars' => 'subject_assignments',
        'route' => 'school.academic.subject_assignments',
        'columns' => ['Class', 'Section', 'Subject'],
        'fields' => [
            ['name' => 'class_id', 'label' => 'Class', 'type' => 'select_loop', 'options' => 'classes', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true],
            ['name' => 'section_id', 'label' => 'Section', 'type' => 'select_loop', 'options' => 'sections', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true],
            ['name' => 'subject_id', 'label' => 'Subject', 'type' => 'select_loop', 'options' => 'subjects', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true]
        ],
        'tds' => ['class_name', 'section_name', 'subject_name']
    ],
    [
        'title' => 'Timetable Master',
        'icon' => 'bi-calendar-week',
        'vars' => 'timetables',
        'route' => 'school.academic.timetables',
        'columns' => ['Class', 'Section', 'Subject', 'Teacher', 'Day', 'Period', 'Room'],
        'fields' => [
            ['name' => 'class_id', 'label' => 'Class', 'type' => 'select_loop', 'options' => 'classes', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true],
            ['name' => 'section_id', 'label' => 'Section', 'type' => 'select_loop', 'options' => 'sections', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true],
            ['name' => 'subject_id', 'label' => 'Subject', 'type' => 'select_loop', 'options' => 'subjects', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => false],
            ['name' => 'teacher_id', 'label' => 'Teacher', 'type' => 'select_loop', 'options' => 'teachers', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => false],
            ['name' => 'period_id', 'label' => 'Period', 'type' => 'select_loop', 'options' => 'periods', 'opt_val' => 'id', 'opt_label' => 'name', 'req' => true],
            ['name' => 'day_of_week', 'label' => 'Day of Week', 'type' => 'select', 'options' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 'req' => true],
            ['name' => 'room_no', 'label' => 'Room No', 'type' => 'text', 'req' => false]
        ],
        'tds' => ['class_name', 'section_name', 'subject_name', 'teacher_name', 'day_of_week', 'period_name', 'room_no']
    ]
];

foreach ($modules as $m) {
    $dir = "resources/views/school/academic/{$m['vars']}";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $blade = "@extends('layouts.school')\n@section('title', '{$m['title']}')\n@section('content')\n";
    $blade .= "<div class=\"row\">\n    <div class=\"col-12\">\n        <div class=\"card-modern\">\n            <div class=\"card-header-modern d-flex justify-content-between align-items-center\">\n                <h5 class=\"mb-0\"><i class=\"bi {$m['icon']} me-2\"></i>{$m['title']} List</h5>\n                <button class=\"btn btn-light btn-sm\" data-bs-toggle=\"modal\" data-bs-target=\"#addModal\"><i class=\"bi bi-plus\"></i> Add {$m['title']}</button>\n            </div>\n            <div class=\"card-body p-0\">\n                <div class=\"table-responsive\">\n                    <table class=\"table table-hover mb-0\">\n                        <thead class=\"table-light\">\n                            <tr>\n";
    foreach ($m['columns'] as $col) {
        $blade .= "                                <th>{$col}</th>\n";
    }
    $blade .= "                                <th>Action</th>\n                            </tr>\n                        </thead>\n                        <tbody>\n                            @forelse(\${$m['vars']} as \$item)\n                            <tr>\n";
    
    foreach ($m['tds'] as $td) {
        // Handle relations in display table. We don't have belongsTo methods guaranteed, so let's do a quick DB lookup in Blade or assume the relations exist. I will assume we can do a DB lookup in Blade for simplicity since we don't have the models loaded with relationships. Wait, actually I'll generate the relationships in the models or just use \App\Models\SchoolClass::find($item->class_id)->name ?? '-'. That's safer.
        $val = "{{ \$item->{$td} }}";
        if (str_ends_with($td, '_name')) {
            $base = str_replace('_name', '', $td);
            if ($base == 'class') $model = 'SchoolClass';
            else $model = ucfirst($base);
            $val = "{{ \\App\\Models\\{$model}::find(\$item->{$base}_id)?->name ?? '-' }}";
        }
        $blade .= "                                <td>{$val}</td>\n";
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
        } elseif ($f['type'] == 'select_loop') {
            $blade .= "                                                        <select name=\"{$f['name']}\" class=\"form-select form-control-modern bg-light\"{$req}>\n";
            $blade .= "                                                            <option value=\"\">Select {$f['label']}</option>\n";
            $blade .= "                                                            @foreach(\${$f['options']} as \$opt)\n";
            $blade .= "                                                            <option value=\"{{ \$opt->{$f['opt_val']} }}\" {{ \$item->{$f['name']} == \$opt->{$f['opt_val']} ? 'selected' : '' }}>{{ \$opt->{$f['opt_label']} }}</option>\n";
            $blade .= "                                                            @endforeach\n";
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
        } elseif ($f['type'] == 'select_loop') {
            $blade .= "                            <select name=\"{$f['name']}\" class=\"form-select form-control-modern bg-light\"{$req}>\n";
            $blade .= "                                <option value=\"\">Select {$f['label']}</option>\n";
            $blade .= "                                @foreach(\${$f['options']} as \$opt)\n";
            $blade .= "                                <option value=\"{{ \$opt->{$f['opt_val']} }}\">{{ \$opt->{$f['opt_label']} }}</option>\n";
            $blade .= "                                @endforeach\n";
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

    $file = "{$dir}/index.blade.php";
    file_put_contents($file, $blade);
    echo "Generated {$file}\n";
}

