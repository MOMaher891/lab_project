<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    protected $fillable = [
        'visit_test_id',
        'test_parameter_id',
        'result_value',
        'is_abnormal',
        'comment',
    ];

    protected $casts = [
        'is_abnormal' => 'boolean',
    ];

    public function visitTest()
    {
        return $this->belongsTo(VisitTest::class);
    }

    public function parameter()
    {
        return $this->belongsTo(TestParameter::class, 'test_parameter_id');
    }
}
