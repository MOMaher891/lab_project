<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitTest extends Model
{
    protected $fillable = [
        'visit_id',
        'test_id',
        'price',
        'status',
        'doctor_notes',
        'custom_diagnosis',
        'microbiology_info',
    ];

    protected $casts = [
        'microbiology_info' => 'array',
    ];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    public function results()
    {
        return $this->hasMany(TestResult::class);
    }
}
