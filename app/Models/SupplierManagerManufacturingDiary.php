<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerManufacturingDiary extends Model
{
    protected $table = 'b0164_diary';

    protected $fillable = ['witness_name', 'cost_impact', 'happened_on', 'happened_at', 'follow_up_on', 'entry_body'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
