<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerManufacturingSupply extends Model
{
    protected $table = 'b0164_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'next_delivery', 'quality_ok', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
