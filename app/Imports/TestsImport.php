<?php

namespace App\Imports;

use App\Models\Test;
use App\Models\Category;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TestsImport implements ToCollection, WithHeadingRow, WithMultipleSheets
{
    public $importedCount = 0;
    
    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function collection(Collection $rows)
    {
        $category = Category::firstOrCreate(['name' => 'General']);
        
        foreach ($rows as $row) {
            $name = $row['name_test'] ?? $row['name'] ?? null;
            
            if (!$name) {
                continue;
            }

            // Get price (support both "the_price" and "price")
            $priceVal = $row['the_price'] ?? $row['price'] ?? 0;

            // Get processing time (support "processing_time_days" and "date")
            $processingTimeStr = $row['processing_time_days'] ?? $row['date'] ?? null;
            $processingTimeDays = $this->parseProcessingTimeDays($processingTimeStr);

            $test = Test::updateOrCreate(
                ['name' => $name],
                [
                    'arabic_name' => $row['arabic_name'] ?? null,
                    'sample_type' => $row['sample'] ?? null,
                    'price' => (float) $priceVal,
                    'processing_time_days' => $processingTimeDays,
                    'category_id' => $category->id,
                ]
            );

            if ($test->parameters()->count() === 0) {
                $info = \App\Services\ClinicalLaboratoryDictionary::resolve($test);
                $test->parameters()->create([
                    'name' => $test->name,
                    'unit' => $info['unit'] ?? null,
                    'normal_range_text' => $info['normal'] ?? null,
                    'min_value' => $info['min'] ?? null,
                    'max_value' => $info['max'] ?? null,
                    'default_value' => $info['default'] ?? null,
                    'sort_order' => 0,
                ]);
            }
            
            $this->importedCount++;
        }
    }

    /**
     * Parse processing time string into integer number of days.
     */
    private function parseProcessingTimeDays($dateString)
    {
        if (!$dateString) {
            return 1;
        }
        
        $dateString = strtolower(trim($dateString));
        
        if (preg_match('/(\d+)\s*(day|days|yom|yoom)/i', $dateString, $matches)) {
            return (int)$matches[1];
        }
        
        if (preg_match('/(\d+)\s*(hour|hours|saa|saah)/i', $dateString, $matches)) {
            $hours = (int)$matches[1];
            return max(1, (int)ceil($hours / 24));
        }
        
        if (preg_match('/(\d+)/', $dateString, $matches)) {
            return (int)$matches[1];
        }
        
        return 1;
    }
}
