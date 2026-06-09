<?php

$models = [
    'House' => [
        'table' => 'houses',
        'fillable' => "['branch_id', 'name', 'description', 'created_by', 'updated_by']"
    ],
    'Period' => [
        'table' => 'periods',
        'fillable' => "['branch_id', 'name', 'start_time', 'end_time', 'created_by', 'updated_by']"
    ],
    'ClassTeacher' => [
        'table' => 'class_teachers',
        'fillable' => "['branch_id', 'session_id', 'class_id', 'section_id', 'teacher_id', 'created_by', 'updated_by']"
    ],
    'SubjectAssignment' => [
        'table' => 'subject_assignments',
        'fillable' => "['branch_id', 'session_id', 'class_id', 'section_id', 'subject_id', 'created_by', 'updated_by']"
    ],
    'Timetable' => [
        'table' => 'timetables',
        'fillable' => "['branch_id', 'session_id', 'class_id', 'section_id', 'subject_id', 'teacher_id', 'period_id', 'day_of_week', 'room_no', 'created_by', 'updated_by']"
    ]
];

foreach ($models as $name => $data) {
    $content = "<?php\n\nnamespace App\Models;\n\nuse Illuminate\Database\Eloquent\Model;\nuse Illuminate\Database\Eloquent\SoftDeletes;\n\nclass {$name} extends Model\n{\n    use SoftDeletes;\n    protected \$connection = 'tenant';\n    protected \$table = '{$data['table']}';\n    protected \$fillable = {$data['fillable']};\n\n    // Relationships can be added here\n}\n";
    file_put_contents("app/Models/{$name}.php", $content);
    echo "Created {$name}.php\n";
}

// Update SchoolClass.php, Section.php, Subject.php
$updates = ['SchoolClass', 'Section', 'Subject'];
foreach ($updates as $modelName) {
    $path = "app/Models/{$modelName}.php";
    if (file_exists($path)) {
        $content = file_get_contents($path);
        if (strpos($content, 'use SoftDeletes;') === false) {
            $content = str_replace('use Illuminate\Database\Eloquent\Model;', "use Illuminate\Database\Eloquent\Model;\nuse Illuminate\Database\Eloquent\SoftDeletes;", $content);
            $content = preg_replace('/class ' . $modelName . ' extends Model\s*\{/', "class {$modelName} extends Model\n{\n    use SoftDeletes;", $content);
            
            // Assuming fillable exists
            $content = preg_replace("/protected \\\$fillable = \\[(.*?)\\];/s", "protected \$fillable = [$1, 'created_by', 'updated_by'];", $content);
            file_put_contents($path, $content);
            echo "Updated {$modelName}.php\n";
        }
    }
}

