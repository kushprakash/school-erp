<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Timetable extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    protected $table = 'timetables';
    protected $fillable = ['branch_id', 'session_id', 'class_id', 'section_id', 'subject_id', 'teacher_id', 'period_id', 'day_of_week', 'room_no', 'created_by', 'updated_by'];

    // Relationships can be added here
}
