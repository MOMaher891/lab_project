<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Patient;
use App\Models\Visit;
use App\Models\Test;
use App\Models\TestParameter;
use App\Models\VisitTest;
use App\Models\TestResult;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ResultsEntryTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_save_standard_test_results_and_comments()
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Hematology']);
        $patient = Patient::create([
            'name' => 'Ahmad Doctor Test',
            'phone' => '01000000001',
            'age' => 35,
            'age_unit' => 'years',
            'gender' => 'male',
        ]);
        $visit = Visit::create([
            'visit_code' => 'VIS-1001',
            'patient_id' => $patient->id,
            'status' => 'pending',
            'total_price' => 100,
            'paid_amount' => 100,
        ]);
        $test = Test::create([
            'category_id' => $category->id,
            'name' => 'Hemoglobin Test',
            'price' => 100,
            'template_type' => 'standard',
        ]);
        $parameter = TestParameter::create([
            'test_id' => $test->id,
            'name' => 'Hb',
            'unit' => 'g/dL',
            'min_value' => 12.0,
            'max_value' => 18.0,
            'default_value' => '14.0',
        ]);
        $visitTest = VisitTest::create([
            'visit_id' => $visit->id,
            'test_id' => $test->id,
            'price' => 100,
            'status' => 'pending',
        ]);

        $this->actingAs($user);

        Livewire::test(\App\Livewire\Results\EnterResults::class, ['visit' => $visit])
            ->assertSet("results.{$visitTest->id}.{$parameter->id}", '14.0') // loaded from default_value
            ->set("results.{$visitTest->id}.{$parameter->id}", '10.5') // abnormal value
            ->set("parameterComments.{$visitTest->id}.{$parameter->id}", 'Low Hb')
            ->set("visitTestNotes.{$visitTest->id}", 'Patient needs iron supplements')
            ->set("visitTestDiagnosis.{$visitTest->id}", 'Anemia')
            ->call('saveResults')
            ->assertHasNoErrors();

        // Assert database updates
        $this->assertDatabaseHas('test_results', [
            'visit_test_id' => $visitTest->id,
            'test_parameter_id' => $parameter->id,
            'result_value' => '10.5',
            'is_abnormal' => true,
            'comment' => 'Low Hb',
        ]);

        $this->assertDatabaseHas('visit_tests', [
            'id' => $visitTest->id,
            'doctor_notes' => 'Patient needs iron supplements',
            'custom_diagnosis' => 'Anemia',
            'status' => 'completed',
        ]);

        $this->assertEquals('completed', $visit->fresh()->status);
    }

    public function test_can_save_microbiology_test_results_and_antibiotics()
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Microbiology']);
        $patient = Patient::create([
            'name' => 'Saeed Microbiology Test',
            'phone' => '01000000002',
            'age' => 40,
            'age_unit' => 'years',
            'gender' => 'male',
        ]);
        $visit = Visit::create([
            'visit_code' => 'VIS-1002',
            'patient_id' => $patient->id,
            'status' => 'pending',
            'total_price' => 200,
            'paid_amount' => 200,
        ]);
        $test = Test::create([
            'category_id' => $category->id,
            'name' => 'Urine Culture',
            'price' => 200,
            'template_type' => 'microbiology',
        ]);
        $visitTest = VisitTest::create([
            'visit_id' => $visit->id,
            'test_id' => $test->id,
            'price' => 200,
            'status' => 'pending',
        ]);

        $this->actingAs($user);

        Livewire::test(\App\Livewire\Results\EnterResults::class, ['visit' => $visit])
            ->set("microbiologyInfo.{$visitTest->id}.sample_source", 'Urine Mid-Stream')
            ->set("microbiologyInfo.{$visitTest->id}.culture_result", 'Heavy Growth of E. coli')
            ->set("microbiologyInfo.{$visitTest->id}.colony_count", '10^5 CFU/ml')
            ->set("microbiologyInfo.{$visitTest->id}.organisms", 'Escherichia coli')
            ->set("microbiologyInfo.{$visitTest->id}.antibiotics.0.name", 'Ciprofloxacin')
            ->set("microbiologyInfo.{$visitTest->id}.antibiotics.0.susceptibility", 'S')
            ->set("microbiologyInfo.{$visitTest->id}.antibiotics.0.zone", '25 mm')
            ->call('saveResults')
            ->assertHasNoErrors();

        $visitTest->refresh();
        $info = $visitTest->microbiology_info;
        
        $this->assertEquals('Urine Mid-Stream', $info['sample_source']);
        $this->assertEquals('Heavy Growth of E. coli', $info['culture_result']);
        $this->assertEquals('Ciprofloxacin', $info['antibiotics'][0]['name']);
        $this->assertEquals('S', $info['antibiotics'][0]['susceptibility']);
        $this->assertEquals('25 mm', $info['antibiotics'][0]['zone']);
        $this->assertEquals('completed', $visitTest->status);
    }
}
