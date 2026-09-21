<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestParameter extends Model
{
    protected $fillable = [
        'test_id',
        'name',
        'unit',
        'normal_range_text',
        'min_value',
        'max_value',
        'default_value',
        'sort_order',
    ];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function results()
    {
        return $this->hasMany(TestResult::class);
    }
}
