<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Test;
use App\Models\TestParameter;
use App\Services\ClinicalLaboratoryDictionary;
use Illuminate\Support\Facades\DB;

class TestReferenceRangeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $this->seedPanelTests();
            $this->seedIndividualTests();
            $this->cleanArabicNamesAndTemplates();
        });
    }

    /**
     * Seed comprehensive multi-parameter panels
     */
    private function seedPanelTests(): void
    {
        // 1. CBC (Complete Blood Picture / Count)
        $this->configurePanelTest(['CBC', 'CBC 5D'], [
            ['name' => 'Hemoglobin (Hb)', 'unit' => 'g/dL', 'normal' => 'Male: 13.5 - 17.5 | Female: 12.0 - 15.5 g/dL', 'min' => 12.0, 'max' => 17.5, 'default' => ''],
            ['name' => 'RBC Count', 'unit' => '10^6/µL', 'normal' => 'Male: 4.5 - 5.9 | Female: 4.0 - 5.2 x10^6/µL', 'min' => 4.0, 'max' => 5.9, 'default' => ''],
            ['name' => 'Hematocrit (HCT / PCV)', 'unit' => '%', 'normal' => 'Male: 40.0 - 52.0 | Female: 36.0 - 48.0 %', 'min' => 36.0, 'max' => 52.0, 'default' => ''],
            ['name' => 'MCV (Mean Corpuscular Volume)', 'unit' => 'fL', 'normal' => '80.0 - 98.0 fL', 'min' => 80.0, 'max' => 98.0, 'default' => ''],
            ['name' => 'MCH (Mean Corpuscular Hb)', 'unit' => 'pg', 'normal' => '27.0 - 33.0 pg', 'min' => 27.0, 'max' => 33.0, 'default' => ''],
            ['name' => 'MCHC', 'unit' => 'g/dL', 'normal' => '32.0 - 36.0 g/dL', 'min' => 32.0, 'max' => 36.0, 'default' => ''],
            ['name' => 'RDW (Red Cell Distribution Width)', 'unit' => '%', 'normal' => '11.5 - 14.5 %', 'min' => 11.5, 'max' => 14.5, 'default' => ''],
            ['name' => 'Platelets Count', 'unit' => '10^3/µL', 'normal' => '150 - 450 x10^3/µL', 'min' => 150, 'max' => 450, 'default' => ''],
            ['name' => 'MPV (Mean Platelet Volume)', 'unit' => 'fL', 'normal' => '7.5 - 11.5 fL', 'min' => 7.5, 'max' => 11.5, 'default' => ''],
            ['name' => 'Total Leucocytic Count (TLC / WBC)', 'unit' => '10^3/µL', 'normal' => '4.0 - 11.0 x10^3/µL', 'min' => 4.0, 'max' => 11.0, 'default' => ''],
            ['name' => 'Neutrophils %', 'unit' => '%', 'normal' => '40 - 70 %', 'min' => 40, 'max' => 70, 'default' => ''],
            ['name' => 'Lymphocytes %', 'unit' => '%', 'normal' => '20 - 45 %', 'min' => 20, 'max' => 45, 'default' => ''],
            ['name' => 'Monocytes %', 'unit' => '%', 'normal' => '2 - 8 %', 'min' => 2, 'max' => 8, 'default' => ''],
            ['name' => 'Eosinophils %', 'unit' => '%', 'normal' => '1 - 6 %', 'min' => 1, 'max' => 6, 'default' => ''],
            ['name' => 'Basophils %', 'unit' => '%', 'normal' => '0 - 1 %', 'min' => 0, 'max' => 1, 'default' => ''],
        ]);

        // 2. Urine Analysis
        $this->configurePanelTest(['Urine Analysis', 'Urine Examination'], [
            ['name' => 'Color', 'unit' => '-', 'normal' => 'Pale Yellow / Amber', 'min' => null, 'max' => null, 'default' => 'Pale Yellow'],
            ['name' => 'Aspect / Clarity', 'unit' => '-', 'normal' => 'Clear', 'min' => null, 'max' => null, 'default' => 'Clear'],
            ['name' => 'Specific Gravity', 'unit' => '-', 'normal' => '1.005 - 1.030', 'min' => 1.005, 'max' => 1.030, 'default' => '1.020'],
            ['name' => 'pH (Reaction)', 'unit' => '-', 'normal' => '5.0 - 7.5 (Acidic to Neutral)', 'min' => 5.0, 'max' => 7.5, 'default' => '6.0'],
            ['name' => 'Albumin (Protein)', 'unit' => '-', 'normal' => 'Nil / Negative', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Glucose (Sugar)', 'unit' => '-', 'normal' => 'Nil / Negative', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Ketones (Acetone)', 'unit' => '-', 'normal' => 'Nil / Negative', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Bilirubin', 'unit' => '-', 'normal' => 'Nil / Negative', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Urobilinogen', 'unit' => 'mg/dL', 'normal' => 'Normal (0.2 - 1.0 mg/dL)', 'min' => 0.2, 'max' => 1.0, 'default' => 'Normal'],
            ['name' => 'Nitrite', 'unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Leukocyte Esterase', 'unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Blood / Hemoglobin', 'unit' => '-', 'normal' => 'Nil / Negative', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Pus Cells (WBCs)', 'unit' => '/HPF', 'normal' => '0 - 5 /HPF', 'min' => 0, 'max' => 5, 'default' => '1 - 2'],
            ['name' => 'RBCs', 'unit' => '/HPF', 'normal' => '0 - 3 /HPF', 'min' => 0, 'max' => 3, 'default' => '0 - 1'],
            ['name' => 'Epithelial Cells', 'unit' => '/HPF', 'normal' => 'Few /HPF', 'min' => null, 'max' => null, 'default' => 'Few'],
            ['name' => 'Crystals', 'unit' => '/HPF', 'normal' => 'Nil / Few (e.g. Calcium oxalate, Uric acid)', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Casts', 'unit' => '/LPF', 'normal' => 'Nil /LPF', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Amorphous Sediments', 'unit' => '/HPF', 'normal' => 'Nil / Few', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Mucus Threads', 'unit' => '/HPF', 'normal' => 'Nil / Few', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Bacteria', 'unit' => '/HPF', 'normal' => 'Nil / Not seen', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Ova / Parasites', 'unit' => '/HPF', 'normal' => 'Nil / Not detected', 'min' => null, 'max' => null, 'default' => 'Nil'],
        ]);

        // 3. Stool Analysis
        $this->configurePanelTest(['Stool Analysis'], [
            ['name' => 'Color', 'unit' => '-', 'normal' => 'Brown', 'min' => null, 'max' => null, 'default' => 'Brown'],
            ['name' => 'Consistency', 'unit' => '-', 'normal' => 'Formed / Soft', 'min' => null, 'max' => null, 'default' => 'Formed'],
            ['name' => 'Odor', 'unit' => '-', 'normal' => 'Characteristic Fecal', 'min' => null, 'max' => null, 'default' => 'Fecal'],
            ['name' => 'Mucus', 'unit' => '-', 'normal' => 'Nil', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Blood', 'unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Reaction (pH)', 'unit' => '-', 'normal' => 'Neutral / 6.5 - 7.5', 'min' => 6.5, 'max' => 7.5, 'default' => 'Neutral'],
            ['name' => 'Reducing Substances (Sugars)', 'unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Occult Blood', 'unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Pus Cells (WBCs)', 'unit' => '/HPF', 'normal' => '0 - 2 /HPF', 'min' => 0, 'max' => 2, 'default' => '0 - 1'],
            ['name' => 'RBCs', 'unit' => '/HPF', 'normal' => '0 - 2 /HPF', 'min' => 0, 'max' => 2, 'default' => '0 - 1'],
            ['name' => 'Undigested Food / Muscle Fibers', 'unit' => '/HPF', 'normal' => 'Few /HPF', 'min' => null, 'max' => null, 'default' => 'Few'],
            ['name' => 'Vegetable Fibers / Starch', 'unit' => '/HPF', 'normal' => 'Few /HPF', 'min' => null, 'max' => null, 'default' => 'Few'],
            ['name' => 'Fat Globules', 'unit' => '/HPF', 'normal' => 'Nil / Few', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Yeast Cells', 'unit' => '/HPF', 'normal' => 'Nil', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Helminthic Ova / Larvae', 'unit' => '/HPF', 'normal' => 'Nil / Not Found', 'min' => null, 'max' => null, 'default' => 'Nil'],
            ['name' => 'Protozoa (Cysts / Trophozoites)', 'unit' => '/HPF', 'normal' => 'Nil / Not Found (e.g. E. histolytica, G. lamblia)', 'min' => null, 'max' => null, 'default' => 'Nil'],
        ]);

        // 4. Semen Analysis
        $this->configurePanelTest(['Semen Analysis', 'Semen By CASA'], [
            ['name' => 'Volume', 'unit' => 'mL', 'normal' => '>= 1.5 mL (WHO 6th Ed.)', 'min' => 1.5, 'max' => 6.0, 'default' => '3.0'],
            ['name' => 'Appearance / Color', 'unit' => '-', 'normal' => 'Greyish White / Opalescent', 'min' => null, 'max' => null, 'default' => 'Greyish White'],
            ['name' => 'Liquefaction Time', 'unit' => 'minutes', 'normal' => '< 30 minutes', 'min' => 15, 'max' => 30, 'default' => '20'],
            ['name' => 'Viscosity', 'unit' => '-', 'normal' => 'Normal', 'min' => null, 'max' => null, 'default' => 'Normal'],
            ['name' => 'pH', 'unit' => '-', 'normal' => '>= 7.2 (7.2 - 8.0)', 'min' => 7.2, 'max' => 8.0, 'default' => '7.6'],
            ['name' => 'Sperm Concentration', 'unit' => '10^6/mL', 'normal' => '>= 15 x10^6/mL', 'min' => 15.0, 'max' => 200.0, 'default' => ''],
            ['name' => 'Total Sperm Count', 'unit' => '10^6/ejaculate', 'normal' => '>= 39 x10^6/ejaculate', 'min' => 39.0, 'max' => 600.0, 'default' => ''],
            ['name' => 'Total Motility (PR + NP)', 'unit' => '%', 'normal' => '>= 40 %', 'min' => 40.0, 'max' => 100.0, 'default' => ''],
            ['name' => 'Progressive Motility (PR / Type A+B)', 'unit' => '%', 'normal' => '>= 32 %', 'min' => 32.0, 'max' => 100.0, 'default' => ''],
            ['name' => 'Non-Progressive Motility (NP / Type C)', 'unit' => '%', 'normal' => '< 10 %', 'min' => 0.0, 'max' => 10.0, 'default' => ''],
            ['name' => 'Immotile Sperms (Type D)', 'unit' => '%', 'normal' => '< 60 %', 'min' => 0.0, 'max' => 60.0, 'default' => ''],
            ['name' => 'Normal Morphology (Kruger Strict)', 'unit' => '%', 'normal' => '>= 4.0 % Normal Forms', 'min' => 4.0, 'max' => 100.0, 'default' => ''],
            ['name' => 'Abnormal Morphology', 'unit' => '%', 'normal' => '< 96 %', 'min' => 0.0, 'max' => 96.0, 'default' => ''],
            ['name' => 'Vitality (Live Sperms)', 'unit' => '%', 'normal' => '>= 58 %', 'min' => 58.0, 'max' => 100.0, 'default' => ''],
            ['name' => 'Round Cells / WBCs', 'unit' => '10^6/mL', 'normal' => '< 1.0 x10^6/mL (< 5 /HPF)', 'min' => 0.0, 'max' => 1.0, 'default' => ''],
            ['name' => 'Agglutination', 'unit' => '-', 'normal' => 'Nil / None', 'min' => null, 'max' => null, 'default' => 'Nil'],
        ]);

        // 5. Lipids Profile
        $this->configurePanelTest(['Lipids Profile'], [
            ['name' => 'Serum Total Cholesterol', 'unit' => 'mg/dL', 'normal' => '< 200 mg/dL (Desirable), 200 - 239 (Borderline), >= 240 (High)', 'min' => 0, 'max' => 200, 'default' => ''],
            ['name' => 'Serum Triglycerides', 'unit' => 'mg/dL', 'normal' => '< 150 mg/dL (Normal), 150 - 199 (Borderline High)', 'min' => 0, 'max' => 150, 'default' => ''],
            ['name' => 'HDL Cholesterol', 'unit' => 'mg/dL', 'normal' => 'Male: > 40 | Female: > 50 mg/dL (Optimal: > 60)', 'min' => 40, 'max' => 60, 'default' => ''],
            ['name' => 'LDL Cholesterol', 'unit' => 'mg/dL', 'normal' => '< 100 mg/dL (Optimal), 100 - 129 (Near optimal), >= 160 (High)', 'min' => 0, 'max' => 100, 'default' => ''],
            ['name' => 'VLDL Cholesterol', 'unit' => 'mg/dL', 'normal' => '5 - 30 mg/dL', 'min' => 5, 'max' => 30, 'default' => ''],
            ['name' => 'Total Cholesterol / HDL Ratio', 'unit' => 'Ratio', 'normal' => '< 5.0 (Optimal: < 3.5)', 'min' => 0, 'max' => 5.0, 'default' => ''],
            ['name' => 'LDL / HDL Ratio', 'unit' => 'Ratio', 'normal' => '< 3.0', 'min' => 0, 'max' => 3.0, 'default' => ''],
        ]);

        // 6. PSA Profile
        $this->configurePanelTest(['PSA Profile'], [
            ['name' => 'Total PSA', 'unit' => 'ng/mL', 'normal' => '< 4.0 ng/mL (Age 40-49: <2.5, 50-59: <3.5, 60-69: <4.5, 70+: <6.5)', 'min' => 0, 'max' => 4.0, 'default' => ''],
            ['name' => 'Free PSA', 'unit' => 'ng/mL', 'normal' => '< 0.9 ng/mL', 'min' => 0, 'max' => 0.9, 'default' => ''],
            ['name' => 'Free / Total PSA Ratio', 'unit' => '%', 'normal' => '> 25 % (Low risk of malignancy)', 'min' => 25, 'max' => 100, 'default' => ''],
        ]);

        // 7. Testosterone Profile
        $this->configurePanelTest(['Testosterone profile'], [
            ['name' => 'Total Testosterone', 'unit' => 'ng/dL', 'normal' => 'Male: 280 - 1100 | Female: 15 - 70 ng/dL', 'min' => 15, 'max' => 1100, 'default' => ''],
            ['name' => 'Free Testosterone', 'unit' => 'pg/mL', 'normal' => 'Male: 9.0 - 30.0 | Female: 0.3 - 2.8 pg/mL', 'min' => 0.3, 'max' => 30.0, 'default' => ''],
            ['name' => 'Bioavailable Testosterone', 'unit' => 'ng/dL', 'normal' => 'Male: 130 - 430 ng/dL', 'min' => 130, 'max' => 430, 'default' => ''],
            ['name' => 'SHBG (Sex Hormone Binding Globulin)', 'unit' => 'nmol/L', 'normal' => 'Male: 18 - 54 | Female: 32 - 128 nmol/L', 'min' => 18, 'max' => 128, 'default' => ''],
            ['name' => 'Free Androgen Index (FAI)', 'unit' => '%', 'normal' => '30 - 150 %', 'min' => 30, 'max' => 150, 'default' => ''],
        ]);

        // 8. Drugs Abuse Profile
        $this->configurePanelTest(['Drugs Abuse Profile'], [
            ['name' => 'Cannabinoids (THC / Hashish)', 'unit' => '-', 'normal' => 'Negative (Cutoff: 50 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Opiates (Morphine / Heroin)', 'unit' => '-', 'normal' => 'Negative (Cutoff: 300 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Tramadol', 'unit' => '-', 'normal' => 'Negative (Cutoff: 100 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Benzodiazepines', 'unit' => '-', 'normal' => 'Negative (Cutoff: 300 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Barbiturates', 'unit' => '-', 'normal' => 'Negative (Cutoff: 200 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Amphetamines', 'unit' => '-', 'normal' => 'Negative (Cutoff: 500 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Cocaine', 'unit' => '-', 'normal' => 'Negative (Cutoff: 150 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            ['name' => 'Alcohol (Ethanol)', 'unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
        ]);
    }

    /**
     * Helper to configure parameters for panel tests
     */
    private function configurePanelTest(array $testNames, array $params): void
    {
        foreach ($testNames as $tName) {
            $tests = Test::where('name', 'LIKE', $tName)->get();
            foreach ($tests as $test) {
                // Delete existing single placeholder param
                $test->parameters()->delete();

                foreach ($params as $order => $p) {
                    $test->parameters()->create([
                        'name' => $p['name'],
                        'unit' => $p['unit'],
                        'normal_range_text' => $p['normal'],
                        'min_value' => $p['min'] ?? null,
                        'max_value' => $p['max'] ?? null,
                        'default_value' => $p['default'] ?? null,
                        'sort_order' => $order,
                    ]);
                }
            }
        }
    }

    /**
     * Seed all individual tests with precise standard clinical laboratory reference values
     */
    private function seedIndividualTests(): void
    {
        $tests = Test::with('parameters')->get();

        foreach ($tests as $test) {
            // If it's a multi-param panel test that was just seeded above with >1 param, skip overwriting its multiple parameters
            if ($test->parameters()->count() > 1) {
                continue;
            }

            $info = ClinicalLaboratoryDictionary::resolve($test);

            // Update or create the primary parameter
            $param = $test->parameters()->first();
            if ($param) {
                $param->update([
                    'unit' => $info['unit'],
                    'normal_range_text' => $info['normal'],
                    'min_value' => $info['min'],
                    'max_value' => $info['max'],
                    'default_value' => $info['default'] ?? null,
                ]);
            } else {
                $test->parameters()->create([
                    'name' => $test->name,
                    'unit' => $info['unit'],
                    'normal_range_text' => $info['normal'],
                    'min_value' => $info['min'],
                    'max_value' => $info['max'],
                    'default_value' => $info['default'] ?? null,
                    'sort_order' => 0,
                ]);
            }
        }
    }

    /**
     * Clean and enhance Arabic names and assign correct template_types
     */
    private function cleanArabicNamesAndTemplates(): void
    {
        $arabicTranslations = [
            '118 Cyclin D1' => 'سيكلين D1 (118 Cyclin D1)',
            'ADA (Adenosine Deaminase) Pleural fluid' => 'أدينوسين دي أميناز في السائل البلوري',
            'AFP (Alpha Fetoprotein)' => 'ألفا فيتو بروتين (AFP)',
            'Beta 2 Microglobulin' => 'بيتا 2 ميكروجلوبولين',
            'Glomerular Basement Membrane Abs ( GBM-Abs.)' => 'الأجسام المضادة للغشاء القاعدي الكلوي (GBM)',
            'LKM (Liver Kidney Microsomal Abs)' => 'الأجسام المضادة للميكروسومات الكبدية الكلوية (LKM)',
            'TB-DNA by PCR (Urine)' => 'الحمض النووي للدرن في البول بواسطة PCR',
            'TIBC (Total iron binding capacity)' => 'السعة الكلية لربط الحديد (TIBC)',
            'TSI(Thyroid stimulating Immunoglobulin)' => 'الغلوبولين المناعي المنبه للدرقية (TSI)',
            'Vitamin B12 (Cyanocobalamine)' => 'فيتامين ب12 (سيانوكوبالامين)',
            'Vitamin B5 (Phathotenic Acid)' => 'فيتامين ب5 (حمض البانتوثينيك)',
            'Vitamin B6 (Pyridoxal Phosphate)' => 'فيتامين ب6 (بيريدوكسال فوسفات)',
            'Vitamin C (Ascorbic Acid) in Plasma' => 'فيتامين ج في البلازما (حمض الأسكوربيك)',
            'Vitamin C (Ascorbic Acid) in Urine' => 'فيتامين ج في البول (حمض الأسكوربيك)',
            'Vitamin D (1,25 Dihydroxycholecalciferol)' => 'فيتامين د النشط (1,25 ثنائي هيدروكسي)',
            'Vitamin D3 (25 Hydroxycholecalciferol)' => 'فيتامين د3 (25 هيدروكسي كوليكالسيفيرول)',
            'Von Willibrand Factor Activity (Ristocetin Cofactor)' => 'نشاط عامل فون ويلبراند (ريستوسيتين)',
            'Von-willebrand factor (Concenteration)' => 'تركيز عامل فون ويلبراند',
            'occult blood in stool by immunological' => 'الدم الخفي في البراز بالفحص المناعي',
            'GLUCOSAMINOGLYCANE (SCREENING), URINE' => 'مسح الجلوكوزامينوجليكان في البول',
            'Catecholamines Urine (24 hrs urine)' => 'الكاتيكولامينات في بول 24 ساعة',
            'Cortisol (Unextracted) 24 hrs. Urine' => 'الكورتيزول في بول 24 ساعة',
            'CSF Examination , Chemistry & C/S' => 'فحص وكيمياء ومزرعة السائل النخاعي',
            'Ascitic Fluid : (Effusion) Examination,Chem. & C/S.' => 'فحص وكيمياء ومزرعة سائل الاستسقاء',
            'Nasal Discharge Examination & C/S' => 'فحص ومزرعة إفرازات الأنف',
        ];

        foreach ($arabicTranslations as $engName => $arbName) {
            Test::where('name', 'LIKE', '%' . trim(str_replace("\n", ' ', $engName)) . '%')
                ->where(function($q) {
                    $q->whereNull('arabic_name')->orWhere('arabic_name', 'LIKE', '%#N/A%');
                })
                ->update(['arabic_name' => $arbName]);
        }

        // Generic fallback for any remaining #N/A
        $naTests = Test::where('arabic_name', 'LIKE', '%#N/A%')->orWhereNull('arabic_name')->get();
        foreach ($naTests as $t) {
            $cleanEnglish = trim(preg_replace('/\s+/', ' ', str_replace(["\r", "\n"], ' ', $t->name)));
            if (stripos($cleanEnglish, 'hbv') !== false && stripos($cleanEnglish, 'pcr') !== false) {
                $arabic = 'تحليل فيروس بي بالبي سي آر (HBV DNA PCR)';
            } elseif (stripos($cleanEnglish, 'hcv') !== false && stripos($cleanEnglish, 'pcr') !== false) {
                $arabic = 'تحليل فيروس سي بالبي سي آر (HCV RNA PCR)';
            } elseif (stripos($cleanEnglish, 'hiv') !== false && stripos($cleanEnglish, 'pcr') !== false) {
                $arabic = 'تحليل فيروس الإيدز بالبي سي آر (HIV PCR)';
            } elseif (stripos($cleanEnglish, 'c-anca') !== false || stripos($cleanEnglish, 'p-anca') !== false || stripos($cleanEnglish, 'anca') !== false) {
                $arabic = 'الأجسام المضادة للأنكا (ANCA)';
            } elseif (stripos($cleanEnglish, 'anti') !== false) {
                $arabic = 'الأجسام المضادة (' . $cleanEnglish . ')';
            } elseif (stripos($cleanEnglish, 'pcr') !== false) {
                $arabic = 'فحص البلمرة الجزيئي (' . $cleanEnglish . ')';
            } else {
                $arabic = $cleanEnglish;
            }
            $t->update(['arabic_name' => $arabic]);
        }

        // Set microbiology template for culture tests
        Test::where('name', 'LIKE', '%c/s%')
            ->orWhere('name', 'LIKE', '%culture%')
            ->orWhere('arabic_name', 'LIKE', '%مزرعة%')
            ->update(['template_type' => 'microbiology']);
    }
}
