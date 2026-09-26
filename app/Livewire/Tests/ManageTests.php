<?php

namespace App\Livewire\Tests;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Test;
use App\Models\Category;
use App\Imports\TestsImport;
use Maatwebsite\Excel\Facades\Excel;

class ManageTests extends Component
{
    use WithFileUploads, WithPagination;

    public $excelFile;
    public $search = '';

    public $testParameters = [];
    public $isEditModalOpen = false;
    public $editingTestId = null;
    public $editForm = [];

    public function mount()
    {
        $this->search = request()->query('search', '');
    }

    public function importExcel()
    {
        $this->validate([
            'excelFile' => 'required|mimes:xlsx,csv,txt|max:10240',
        ]);

        try {
            $import = new TestsImport();
            Excel::import($import, $this->excelFile);
            
            session()->flash('message', "تم استيراد وتحديث {$import->importedCount} تحليل بنجاح.");
            $this->reset('excelFile');
        } catch (\Exception $e) {
            session()->flash('error', 'حدث خطأ أثناء استيراد الملف: ' . $e->getMessage());
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getCategoriesProperty()
    {
        return Category::orderBy('name')->get();
    }

    public function openCreateModal()
    {
        $this->resetErrorBag();
        $this->editingTestId = null;
        $this->editForm = [
            'name' => '',
            'arabic_name' => '',
            'category_id' => '',
            'template_type' => 'standard',
            'sample_type' => '',
            'price' => 0,
            'processing_time_days' => 0,
            'is_active' => true,
        ];
        $this->testParameters = [
            [
                'name' => '',
                'unit' => '',
                'normal_range_text' => '',
                'min_value' => '',
                'max_value' => '',
            ]
        ];
        $this->isEditModalOpen = true;
    }

    public function editTest($testId)
    {
        $this->resetErrorBag();
        $test = Test::with('parameters')->findOrFail($testId);
        $this->editingTestId = $test->id;
        $this->editForm = [
            'name' => $test->name,
            'arabic_name' => $test->arabic_name ?? '',
            'category_id' => $test->category_id ?? '',
            'template_type' => $test->template_type ?? 'standard',
            'sample_type' => $test->sample_type ?? '',
            'price' => $test->price,
            'processing_time_days' => $test->processing_time_days ?? 0,
            'is_active' => (bool) $test->is_active,
        ];
        $this->testParameters = $test->parameters->map(function($param) {
            return [
                'id' => $param->id,
                'name' => $param->name,
                'unit' => $param->unit ?? '',
                'normal_range_text' => $param->normal_range_text ?? '',
                'min_value' => $param->min_value !== null ? (float)$param->min_value : '',
                'max_value' => $param->max_value !== null ? (float)$param->max_value : '',
            ];
        })->toArray();

        if (empty($this->testParameters)) {
            $this->testParameters = [
                [
                    'name' => $test->name,
                    'unit' => '',
                    'normal_range_text' => '',
                    'min_value' => '',
                    'max_value' => '',
                ]
            ];
        }

        $this->isEditModalOpen = true;
    }

    public function addParameterRow()
    {
        $this->testParameters[] = [
            'name' => '',
            'unit' => '',
            'normal_range_text' => '',
            'min_value' => '',
            'max_value' => '',
        ];
    }

    public function removeParameterRow($index)
    {
        unset($this->testParameters[$index]);
        $this->testParameters = array_values($this->testParameters);
        if (empty($this->testParameters)) {
            $this->addParameterRow();
        }
    }

    public function saveTest()
    {
        $this->validate([
            'editForm.name' => 'required|string|max:255',
            'editForm.arabic_name' => 'nullable|string|max:255',
            'editForm.category_id' => 'nullable|exists:categories,id',
            'editForm.template_type' => 'required|in:standard,microbiology,narrative',
            'editForm.sample_type' => 'nullable|string|max:255',
            'editForm.price' => 'required|numeric|min:0',
            'editForm.processing_time_days' => 'nullable|integer|min:0',
            'editForm.is_active' => 'required|boolean',
            'testParameters.*.name' => 'required|string|max:255',
            'testParameters.*.unit' => 'nullable|string|max:255',
            'testParameters.*.normal_range_text' => 'nullable|string|max:255',
            'testParameters.*.min_value' => 'nullable|numeric',
            'testParameters.*.max_value' => 'nullable|numeric',
        ], [
            'editForm.name.required' => 'اسم التحليل بالإنجليزية مطلوب.',
            'editForm.price.required' => 'سعر الفحص مطلوب.',
            'testParameters.*.name.required' => 'اسم عنصر القياس مطلوب.',
            'testParameters.*.min_value.numeric' => 'يجب أن يكون الحد الأدنى رقماً.',
            'testParameters.*.max_value.numeric' => 'يجب أن يكون الحد الأقصى رقماً.',
        ]);

        if ($this->editingTestId) {
            $test = Test::findOrFail($this->editingTestId);
            $test->update($this->editForm);
            session()->flash('message', 'تم تحديث بيانات التحليل بنجاح.');
        } else {
            $test = Test::create($this->editForm);
            session()->flash('message', 'تم إضافة التحليل الجديد بنجاح.');
        }

        // Sync parameters
        $existingParamIds = [];
        foreach ($this->testParameters as $index => $paramData) {
            $param = \App\Models\TestParameter::updateOrCreate(
                [
                    'id' => $paramData['id'] ?? null,
                    'test_id' => $test->id,
                ],
                [
                    'name' => $paramData['name'],
                    'unit' => $paramData['unit'] !== '' ? $paramData['unit'] : null,
                    'normal_range_text' => $paramData['normal_range_text'] !== '' ? $paramData['normal_range_text'] : null,
                    'min_value' => $paramData['min_value'] !== '' ? $paramData['min_value'] : null,
                    'max_value' => $paramData['max_value'] !== '' ? $paramData['max_value'] : null,
                    'sort_order' => $index,
                ]
            );
            $existingParamIds[] = $param->id;
        }

        // Delete parameters that were removed in the UI
        $test->parameters()->whereNotIn('id', $existingParamIds)->delete();

        $this->isEditModalOpen = false;
        $this->editingTestId = null;
    }

    public function render()
    {
        $tests = Test::with('category')
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('arabic_name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.tests.manage-tests', [
            'tests' => $tests,
        ])->layout('layouts.app');
    }
}
