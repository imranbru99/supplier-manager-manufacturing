<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerManufacturingParty extends Model
{
    protected $table = 'b0164_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'credit_ok', 'channel_name', 'sequence_no'];

    protected $casts = ['credit_ok' => 'boolean'];
}
