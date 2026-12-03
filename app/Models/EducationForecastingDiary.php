<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationForecastingDiary extends Model
{
    protected $table = 'b0395_diary';

    protected $fillable = ['location_name', 'closed_flag', 'severity', 'witness_name', 'attachment_ref', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean'];
}
