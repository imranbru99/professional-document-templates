<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDocumentTemplatesRecord extends Model
{
    protected $table = 'b0678_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'owner_name', 'channel_name', 'approved_flag'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'approved_flag' => 'boolean'];
}
