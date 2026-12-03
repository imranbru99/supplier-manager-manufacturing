<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerManufacturingCash extends Model
{
    protected $table = 'b0164_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'net_amount', 'money_state', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2'];
}
