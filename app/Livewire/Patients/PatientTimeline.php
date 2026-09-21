<?php

namespace App\Livewire\Patients;

use Livewire\Component;
use App\Models\Patient;

class PatientTimeline extends Component
{
    public Patient $patient;
    public $showEditModal = false;
    public $editName;
    public $editPhone;
    public $editAge;
    public $editAgeUnit;
    public $editGender;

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
