<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'visit_code',
        'patient_id',
        'total_amount',
        'discount',
        'paid_amount',
        'remaining_amount',
        'payment_method',
        'status',
        'is_home_visit',
        'notes',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function tests()
    {
        return $this->belongsToMany(Test::class, 'visit_tests');
    }

    public function visitTests()
    {
        return $this->hasMany(VisitTest::class);
    }

    public function results()
    {
        return $this->hasManyThrough(TestResult::class, VisitTest::class);
    }

    public function attachments()
    {
        return $this->hasMany(PatientAttachment::class);
    }
}

