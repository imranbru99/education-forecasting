<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationForecastingCash extends Model
{
    protected $table = 'b0395_cash';

    protected $fillable = ['reference_code', 'chase_on', 'late_fee', 'due_on', 'method_name', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'late_fee' => 'decimal:2', 'due_on' => 'date'];
}
