<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientAttachment extends Model
{
    protected $fillable = [
        'patient_id',
        'visit_id',
        'file_path',
        'file_type',
        'title',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }
}
