<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'age',
        'age_unit',
        'gender',
    ];

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function attachments()
    {
        return $this->hasMany(PatientAttachment::class);
    }
}

