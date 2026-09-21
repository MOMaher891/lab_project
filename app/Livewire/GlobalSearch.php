<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Patient;
use App\Models\Test;

class GlobalSearch extends Component
{
    public $query = '';
    public $isMobile = false;

    public function render()
    {
        $patients = [];
        $tests = [];

        if (strlen($this->query) > 1) {
            $patients = Patient::where('name', 'like', '%' . $this->query . '%')
                ->orWhere('phone', 'like', '%' . $this->query . '%')
                ->take(5)
                ->get();

            $tests = Test::where('is_active', true)
                ->where(function($q) {
                    $q->where('name', 'like', '%' . $this->query . '%')
                      ->orWhere('arabic_name', 'like', '%' . $this->query . '%');
                })
                ->take(5)
                ->get();
        }

        return view('livewire.global-search', [
            'patients' => $patients,
            'tests' => $tests,
        ]);
    }
}
