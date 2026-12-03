<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationForecastingRecord extends Model
{
    protected $table = 'b0395_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'owner_name', 'due_on', 'sequence_no'];

    protected $casts = ['session_on' => 'date', 'due_on' => 'date'];
}
