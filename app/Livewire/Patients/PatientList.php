<?php

namespace App\Livewire\Patients;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Patient;

class PatientList extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $patients = Patient::withCount('visits')
            ->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('phone', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.patients.patient-list', compact('patients'))->layout('layouts.app');
    }
}
