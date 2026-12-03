<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDocumentTemplatesParty extends Model
{
    protected $table = 'b0678_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'quantity_count', 'window_end', 'source_name'];

    protected $casts = ['window_end' => 'datetime'];
}
