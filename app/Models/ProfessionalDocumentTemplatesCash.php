<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDocumentTemplatesCash extends Model
{
    protected $table = 'b0678_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'paid_amount', 'method_name', 'money_state'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
