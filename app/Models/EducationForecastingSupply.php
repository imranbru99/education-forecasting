<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationForecastingSupply extends Model
{
    protected $table = 'b0395_supply';

    protected $fillable = ['warehouse_name', 'tax_number', 'currency_code', 'last_cost', 'lead_days', 'preferred'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
