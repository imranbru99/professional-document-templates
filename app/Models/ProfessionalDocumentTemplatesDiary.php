<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDocumentTemplatesDiary extends Model
{
    protected $table = 'b0678_diary';

    protected $fillable = ['owner_name', 'severity', 'witness_name', 'public_flag', 'diary_note', 'happened_on'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date'];
}
