<?php

namespace App\Livewire\Results;

use Livewire\Component;
use App\Models\Visit;
use App\Models\TestResult;

class EnterResults extends Component
{
    public Visit $visit;
    public $results = [];
    public $parameterComments = [];
    public $visitTestNotes = [];
    public $visitTestDiagnosis = [];
    public $microbiologyInfo = [];

    public function mount(Visit $visit)
    {
        $this->visit = $visit->load('visitTests.test.parameters', 'visitTests.results', 'results');

        foreach ($this->visit->visitTests as $visitTest) {
            $this->visitTestNotes[$visitTest->id] = $visitTest->doctor_notes ?? '';
            $this->visitTestDiagnosis[$visitTest->id] = $visitTest->custom_diagnosis ?? '';

            if ($visitTest->test->template_type === 'microbiology') {
                $this->microbiologyInfo[$visitTest->id] = $visitTest->microbiology_info ?: [
                    'sample_source' => '',
                    'culture_result' => 'No Growth',
                    'colony_count' => '',
                    'organisms' => '',
                    'antibiotics' => [
                        ['name' => 'Amikacin', 'susceptibility' => '', 'zone' => ''],
                        ['name' => 'Amoxicillin/Clavulanic acid', 'susceptibility' => '', 'zone' => ''],
                        ['name' => 'Ceftriaxone', 'susceptibility' => '', 'zone' => ''],
                        ['name' => 'Ciprofloxacin', 'susceptibility' => '', 'zone' => ''],
                        ['name' => 'Levofloxacin', 'susceptibility' => '', 'zone' => ''],
                        ['name' => 'Imipenem', 'susceptibility' => '', 'zone' => ''],
                        ['name' => 'Meropenem', 'susceptibility' => '', 'zone' => ''],
                        ['name' => 'Nitrofurantoin', 'susceptibility' => '', 'zone' => ''],
                        ['name' => 'Sulfamethoxazole/Trimethoprim', 'susceptibility' => '', 'zone' => ''],
                    ]
                ];
            }

            foreach ($visitTest->test->parameters as $parameter) {
                $existing = $visitTest->results
                    ->where('test_parameter_id', $parameter->id)
                    ->first();
                $this->results[$visitTest->id][$parameter->id] = $existing ? $existing->result_value : ($parameter->default_value ?? '');
                $this->parameterComments[$visitTest->id][$parameter->id] = $existing ? ($existing->comment ?? '') : '';
            }
        }
    }

    public function addAntibiotic($visitTestId)
    {
        if (isset($this->microbiologyInfo[$visitTestId])) {
            $this->microbiologyInfo[$visitTestId]['antibiotics'][] = [
                'name' => '',
                'susceptibility' => '',
                'zone' => '',
            ];
        }
    }

    public function removeAntibiotic($visitTestId, $index)
    {
        if (isset($this->microbiologyInfo[$visitTestId]['antibiotics'][$index])) {
            unset($this->microbiologyInfo[$visitTestId]['antibiotics'][$index]);
            $this->microbiologyInfo[$visitTestId]['antibiotics'] = array_values($this->microbiologyInfo[$visitTestId]['antibiotics']);
        }
    }

    public function saveResults()
    {
        foreach ($this->visit->visitTests as $visitTest) {
            $visitTestUpdateData = [
                'doctor_notes' => $this->visitTestNotes[$visitTest->id] ?? null,
                'custom_diagnosis' => $this->visitTestDiagnosis[$visitTest->id] ?? null,
            ];

            if ($visitTest->test->template_type === 'microbiology') {
                $visitTestUpdateData['microbiology_info'] = $this->microbiologyInfo[$visitTest->id] ?? null;
            }

            $visitTest->update($visitTestUpdateData);

            foreach ($visitTest->test->parameters as $parameter) {
                $value = $this->results[$visitTest->id][$parameter->id] ?? null;
                $comment = $this->parameterComments[$visitTest->id][$parameter->id] ?? null;
                
                $isAbnormal = false;
                if ($value !== null && $value !== '') {
                    $valFloat = (float) $value;
                    $min = (float) $parameter->min_value;
                    $max = (float) $parameter->max_value;
                    if ($parameter->min_value !== null && $parameter->max_value !== null) {
                        if ($valFloat < $min || $valFloat > $max) {
                            $isAbnormal = true;
                        }
                    }
                }

                TestResult::updateOrCreate(
                    [
                        'visit_test_id' => $visitTest->id,
                        'test_parameter_id' => $parameter->id,
                    ],
                    [
                        'result_value' => $value,
                        'is_abnormal' => $isAbnormal,
                        'comment' => $comment,
                    ]
                );
            }

            $visitTest->update(['status' => 'completed']);
        }

        $this->visit->update(['status' => 'completed']);
        
        session()->flash('message', 'تم حفظ واعتماد جميع نتائج التحاليل بنجاح.');
        
        $this->mount($this->visit->fresh());
    }

    public function render()
    {
        return view('livewire.results.enter-results')->layout('layouts.app');
    }
}
