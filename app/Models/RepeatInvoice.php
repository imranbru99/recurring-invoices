<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepeatInvoice extends Model
{
    protected $table = 'repeat_invoices';

    protected $fillable = ['client', 'cadence', 'amount', 'next_on'];

    protected $casts = ['amount' => 'decimal:2', 'next_on' => 'date'];
}
