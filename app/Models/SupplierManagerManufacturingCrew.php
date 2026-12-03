<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerManufacturingCrew extends Model
{
    protected $table = 'b0164_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'active_crew', 'crew_note', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
