<?php

namespace App\Livewire\Visits;

use Livewire\Component;
use App\Models\Patient;
use App\Models\Test;
use App\Models\Visit;
use App\Models\VisitTest;

class CreateVisit extends Component
{
    public $patient_id;
    public $new_patient = [
        'name' => '',
        'phone' => '',
        'gender' => 'male',
        'age' => '',
        'age_unit' => 'Years',
    ];
    public $is_new_patient = false;

    public $selected_tests = [];
    public $discount = 0;
    public $amount_paid = 0;
    public $notes = '';

    public $patient_search = '';
    public $test_search = '';
    public $testLimit = 10;

    public function getTotalMatchingTestsCountProperty()
    {
        $query = Test::where('is_active', true);
        if ($this->test_search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->test_search . '%')
                  ->orWhere('arabic_name', 'like', '%' . $this->test_search . '%');
            });
        }
        return $query->count();
    }

    public function getAvailableTestsProperty()
    {
        $query = Test::where('is_active', true);
        if ($this->test_search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->test_search . '%')
                  ->orWhere('arabic_name', 'like', '%' . $this->test_search . '%');
            });
        }
        return $query->orderBy('name')->take($this->testLimit)->get();
    }

    public function loadMoreTests()
    {
        $this->testLimit += 10;
    }

    public function getPopularTestsProperty()
    {
        return Test::where('is_active', true)
            ->withCount('visitTests')
            ->has('visitTests')
            ->orderBy('visit_tests_count', 'desc')
            ->take(8)
            ->get();
    }

    public function toggleTest($testId)
    {
        $testId = (int) $testId;
        $this->selected_tests = array_map('intval', (array) $this->selected_tests);
        if (in_array($testId, $this->selected_tests)) {
            $this->selected_tests = array_values(array_diff($this->selected_tests, [$testId]));
        } else {
            $this->selected_tests[] = $testId;
        }
        $this->amount_paid = $this->finalPrice;
    }

    public function removeTest($testId)
    {
        $testId = (int) $testId;
        $this->selected_tests = array_map('intval', (array) $this->selected_tests);
        $this->selected_tests = array_values(array_diff($this->selected_tests, [$testId]));
        $this->amount_paid = $this->finalPrice;
    }

    public function getSelectedTestsObjectsProperty()
    {
        if (empty($this->selected_tests)) {
            return collect();
        }
        return Test::whereIn('id', $this->selected_tests)->get();
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'test_search') {
            $this->testLimit = 10;
        }
        if (str_starts_with($propertyName, 'selected_tests')) {
            $this->selected_tests = array_map('intval', (array) $this->selected_tests);
            $this->amount_paid = $this->finalPrice;
        }
        if ($propertyName === 'discount') {
            $this->amount_paid = $this->finalPrice;
        }
    }

    public function getPatientsProperty()
    {
        if (strlen($this->patient_search) < 1) {
            return collect();
        }
        return Patient::where(function($q) {
                $q->where('name', 'like', '%' . $this->patient_search . '%')
                  ->orWhere('phone', 'like', '%' . $this->patient_search . '%');
            })
            ->orderBy('name')
            ->take(10)
            ->get();
    }

    public function selectPatient($patientId)
    {
        $this->patient_id = $patientId;
        $this->patient_search = '';
    }

    public function clearSelectedPatient()
    {
        $this->patient_id = null;
        $this->patient_search = '';
    }

    public function getTotalPriceProperty()
    {
        if (empty($this->selected_tests)) {
            return 0;
        }
        return (float) Test::whereIn('id', $this->selected_tests)->sum('price');
    }

    public function getFinalPriceProperty()
    {
        return max(0, $this->totalPrice - (float) $this->discount);
    }

    public function getRemainingPriceProperty()
    {
        return max(0, $this->finalPrice - (float) $this->amount_paid);
    }

    public function saveVisit()
    {
        $this->validate([
            'selected_tests' => 'required|array|min:1',
            'discount' => 'numeric|min:0',
            'amount_paid' => 'numeric|min:0',
        ]);

        if ($this->is_new_patient) {
            $this->validate([
                'new_patient.name' => 'required|string',
                'new_patient.phone' => 'required|string',
                'new_patient.age' => 'required|integer|min:0',
            ]);
            $patient = Patient::create($this->new_patient);
            $this->patient_id = $patient->id;
        } else {
            $this->validate(['patient_id' => 'required|exists:patients,id']);
        }

        $visit = Visit::create([
            'visit_code' => 'VIS-' . strtoupper(substr(uniqid(), -6)),
            'patient_id' => $this->patient_id,
            'total_amount' => $this->finalPrice,
            'discount' => (float) $this->discount,
            'paid_amount' => (float) $this->amount_paid,
            'remaining_amount' => $this->remainingPrice,
            'status' => 'pending',
            'notes' => $this->notes,
        ]);

        foreach ($this->selected_tests as $testId) {
            $test = Test::find($testId);
            VisitTest::create([
                'visit_id' => $visit->id,
                'test_id' => $testId,
                'price' => $test ? $test->price : 0,
                'status' => 'pending'
            ]);
        }

        return redirect()->route('patients.timeline', $this->patient_id)
            ->with('message', 'تم تسجيل وحجز الزيارة بنجاح.');
    }

    public function render()
    {
        return view('livewire.visits.create-visit')->layout('layouts.app');
    }
}
