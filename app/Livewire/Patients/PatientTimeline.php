<?php

namespace App\Livewire\Patients;

use Livewire\Component;
use App\Models\Patient;
use App\Models\Test;
use App\Models\Visit;
use App\Models\VisitTest;

class PatientTimeline extends Component
{
    public Patient $patient;
    public $showEditModal = false;
    public $editName;
    public $editPhone;
    public $editAge;
    public $editAgeUnit;
    public $editGender;

    // Create Visit Modal properties
    public $showCreateVisitModal = false;
    public $selected_tests = [];
    public $discount = 0;
    public $amount_paid = 0;
    public $notes = '';
    public $test_search = '';
    public $testLimit = 10;

    public function mount(Patient $patient)
    {
        $this->patient = $patient;
    }

    public function startEdit()
    {
        $this->editName = $this->patient->name;
        $this->editPhone = $this->patient->phone;
        $this->editAge = $this->patient->age;
        $this->editAgeUnit = $this->patient->age_unit;
        $this->editGender = $this->patient->gender;
        $this->showEditModal = true;
    }

    public function savePatient()
    {
        $this->validate([
            'editName' => 'required|string|max:255',
            'editPhone' => 'required|string|max:20',
            'editAge' => 'required|integer|min:0',
            'editAgeUnit' => 'required|in:Years,Months,Days',
            'editGender' => 'required|in:male,female,Male,Female',
        ]);

        $this->patient->update([
            'name' => $this->editName,
            'phone' => $this->editPhone,
            'age' => $this->editAge,
            'age_unit' => $this->editAgeUnit,
            'gender' => strtolower($this->editGender),
        ]);

        $this->showEditModal = false;
        $this->patient->refresh();

        session()->flash('message', 'تم تحديث بيانات المريض بنجاح.');
    }

    public function openCreateVisitModal()
    {
        $this->selected_tests = [];
        $this->discount = 0;
        $this->amount_paid = 0;
        $this->notes = '';
        $this->test_search = '';
        $this->testLimit = 10;
        $this->showCreateVisitModal = true;
    }

    public function closeCreateVisitModal()
    {
        $this->showCreateVisitModal = false;
    }

    public function loadMoreTests()
    {
        $this->testLimit += 10;
    }

    public function removeTest($testId)
    {
        $testId = (int) $testId;
        $this->selected_tests = array_map('intval', $this->selected_tests);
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
        $this->selected_tests = array_map('intval', $this->selected_tests);
        if (in_array($testId, $this->selected_tests)) {
            $this->selected_tests = array_values(array_diff($this->selected_tests, [$testId]));
        } else {
            $this->selected_tests[] = $testId;
        }
        $this->amount_paid = $this->finalPrice;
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
        ], [
            'selected_tests.required' => 'يرجى اختيار تحليل واحد على الأقل للزيارة.',
            'selected_tests.min' => 'يرجى اختيار تحليل واحد على الأقل للزيارة.',
        ]);

        $visit = Visit::create([
            'visit_code' => 'VIS-' . strtoupper(substr(uniqid(), -6)),
            'patient_id' => $this->patient->id,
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

        $this->showCreateVisitModal = false;
        $this->patient->refresh();

        session()->flash('message', 'تم فتح الزيارة رقم #' . $visit->visit_code . ' بنجاح لهذا المريض.');
    }

    public function render()
    {
        $visits = $this->patient->visits()
            ->with(['visitTests.test', 'results', 'attachments'])
            ->latest()
            ->get();

        $totalPaid = $visits->sum('paid_amount');
        $totalCost = $visits->sum('total_amount');
        $outstanding = $totalCost - $totalPaid;

        return view('livewire.patients.patient-timeline', [
            'visits' => $visits,
            'totalPaid' => $totalPaid,
            'totalCost' => $totalCost,
            'outstanding' => $outstanding,
        ])->layout('layouts.app');
    }
}
