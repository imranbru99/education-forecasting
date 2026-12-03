<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationForecastingParty extends Model
{
    protected $table = 'b0395_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'learner_note', 'phone_no', 'handler_name'];

    protected $casts = [];
}
