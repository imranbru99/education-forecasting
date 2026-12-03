<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationForecastingCrew extends Model
{
    protected $table = 'b0395_crew';

    protected $fillable = ['phone_no', 'hired_on', 'hours_week', 'active_crew', 'skill_name', 'review_on'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
