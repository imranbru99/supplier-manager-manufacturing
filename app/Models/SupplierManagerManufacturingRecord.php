<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerManufacturingRecord extends Model
{
    protected $table = 'b0164_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'unit_cost', 'approved_flag', 'renewal_on'];

    protected $casts = ['unit_cost' => 'decimal:2', 'approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
