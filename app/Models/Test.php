<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'category_id',
        'template_type',
        'name',
        'arabic_name',
        'sample_type',
        'price',
        'processing_time_days',
        'is_active',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function visitTests()
    {
        return $this->hasMany(VisitTest::class);
    }

    public function parameters()
    {
        return $this->hasMany(TestParameter::class)->orderBy('sort_order');
    }
}

