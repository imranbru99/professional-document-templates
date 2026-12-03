<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDocumentTemplatesSupply extends Model
{
    protected $table = 'b0678_supply';

    protected $fillable = ['item_name', 'pack_qty', 'next_delivery', 'preferred', 'warehouse_name', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
