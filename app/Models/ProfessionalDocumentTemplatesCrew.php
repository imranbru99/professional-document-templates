<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDocumentTemplatesCrew extends Model
{
    protected $table = 'b0678_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hired_on', 'hours_week', 'station_name', 'badge_code'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
