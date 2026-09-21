<?php

namespace App\Services;

use App\Models\Test;

class ClinicalLaboratoryDictionary
{
    /**
     * Get exact reference values for known clinical tests.
     */
    public static function getKnownExactTests(): array
    {
        return [
            // ==================== GLUCOSE & DIABETES ====================
            'fasting blood sugar' => ['unit' => 'mg/dL', 'normal' => '70 - 99 mg/dL (Normal), 100 - 125 (Prediabetes)', 'min' => 70, 'max' => 99, 'default' => ''],
            'fasting blood glucose' => ['unit' => 'mg/dL', 'normal' => '70 - 99 mg/dL (Normal), 100 - 125 (Prediabetes)', 'min' => 70, 'max' => 99, 'default' => ''],
            'fbs' => ['unit' => 'mg/dL', 'normal' => '70 - 99 mg/dL', 'min' => 70, 'max' => 99, 'default' => ''],
            'fbg' => ['unit' => 'mg/dL', 'normal' => '70 - 99 mg/dL', 'min' => 70, 'max' => 99, 'default' => ''],
            'post prandial blood sugar' => ['unit' => 'mg/dL', 'normal' => '< 140 mg/dL (Normal), 140 - 199 (Prediabetes)', 'min' => 70, 'max' => 140, 'default' => ''],
            'post prandial blood glucose' => ['unit' => 'mg/dL', 'normal' => '< 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],
            '2 hrs pp blood glucose' => ['unit' => 'mg/dL', 'normal' => '< 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],
            '2 hrs post prandial blood glucose' => ['unit' => 'mg/dL', 'normal' => '< 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],
            '2 hours post prandial' => ['unit' => 'mg/dL', 'normal' => '< 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],
            '2hpp' => ['unit' => 'mg/dL', 'normal' => '< 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],
            'random blood sugar' => ['unit' => 'mg/dL', 'normal' => '70 - 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],
            'random blood glucose' => ['unit' => 'mg/dL', 'normal' => '70 - 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],
            'rbs' => ['unit' => 'mg/dL', 'normal' => '70 - 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],
            'hba1c' => ['unit' => '%', 'normal' => '4.0 - 5.6 % (Non-diabetic), 5.7 - 6.4 % (Prediabetes), >= 6.5 % (Diabetic)', 'min' => 4.0, 'max' => 5.6, 'default' => ''],
            'glycated hemoglobin' => ['unit' => '%', 'normal' => '4.0 - 5.6 %', 'min' => 4.0, 'max' => 5.6, 'default' => ''],
            'hemoglobin a1c' => ['unit' => '%', 'normal' => '4.0 - 5.6 %', 'min' => 4.0, 'max' => 5.6, 'default' => ''],
            'fasting insulin' => ['unit' => 'µIU/mL', 'normal' => '2.6 - 24.9 µIU/mL', 'min' => 2.6, 'max' => 24.9, 'default' => ''],
            'insulin' => ['unit' => 'µIU/mL', 'normal' => '2.6 - 24.9 µIU/mL', 'min' => 2.6, 'max' => 24.9, 'default' => ''],
            'c-peptide' => ['unit' => 'ng/mL', 'normal' => '1.1 - 4.4 ng/mL', 'min' => 1.1, 'max' => 4.4, 'default' => ''],
            'homa-ir' => ['unit' => 'Index', 'normal' => '< 2.5 (Normal insulin sensitivity)', 'min' => 0, 'max' => 2.5, 'default' => ''],
            'fructosamine' => ['unit' => 'µmol/L', 'normal' => '200 - 285 µmol/L', 'min' => 200, 'max' => 285, 'default' => ''],
            'ogtt' => ['unit' => 'mg/dL', 'normal' => 'Fasting: < 95, 1h: < 180, 2h: < 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],
            'glucose tolerance test' => ['unit' => 'mg/dL', 'normal' => 'Fasting: < 95, 1h: < 180, 2h: < 140 mg/dL', 'min' => 70, 'max' => 140, 'default' => ''],

            // ==================== KIDNEY FUNCTION & ELECTROLYTES ====================
            'creatinine' => ['unit' => 'mg/dL', 'normal' => 'Male: 0.7 - 1.3 | Female: 0.5 - 1.1 mg/dL', 'min' => 0.5, 'max' => 1.3, 'default' => ''],
            'serum creatinine' => ['unit' => 'mg/dL', 'normal' => 'Male: 0.7 - 1.3 | Female: 0.5 - 1.1 mg/dL', 'min' => 0.5, 'max' => 1.3, 'default' => ''],
            'creatinine in serum' => ['unit' => 'mg/dL', 'normal' => 'Male: 0.7 - 1.3 | Female: 0.5 - 1.1 mg/dL', 'min' => 0.5, 'max' => 1.3, 'default' => ''],
            'creatinine clearance' => ['unit' => 'mL/min', 'normal' => 'Male: 90 - 140 | Female: 80 - 125 mL/min', 'min' => 80, 'max' => 140, 'default' => ''],
            'creatinine (urine)' => ['unit' => 'mg/dL', 'normal' => '20 - 320 mg/dL', 'min' => 20, 'max' => 320, 'default' => ''],
            'creatinine in urine' => ['unit' => 'mg/dL', 'normal' => '20 - 320 mg/dL', 'min' => 20, 'max' => 320, 'default' => ''],
            'creatinine in 24 hrs urine' => ['unit' => 'g/24h', 'normal' => 'Male: 1.0 - 2.0 | Female: 0.8 - 1.8 g/24h', 'min' => 0.8, 'max' => 2.0, 'default' => ''],
            'creatinine fluid' => ['unit' => 'mg/dL', 'normal' => '0.5 - 1.2 mg/dL', 'min' => 0.5, 'max' => 1.2, 'default' => ''],
            'urea' => ['unit' => 'mg/dL', 'normal' => '15 - 45 mg/dL', 'min' => 15, 'max' => 45, 'default' => ''],
            'serum urea' => ['unit' => 'mg/dL', 'normal' => '15 - 45 mg/dL', 'min' => 15, 'max' => 45, 'default' => ''],
            'blood urea' => ['unit' => 'mg/dL', 'normal' => '15 - 45 mg/dL', 'min' => 15, 'max' => 45, 'default' => ''],
            'urea ( urine )' => ['unit' => 'g/24h', 'normal' => '12 - 20 g/24h', 'min' => 12, 'max' => 20, 'default' => ''],
            'bun' => ['unit' => 'mg/dL', 'normal' => '7 - 20 mg/dL', 'min' => 7, 'max' => 20, 'default' => ''],
            'blood urea nitrogen' => ['unit' => 'mg/dL', 'normal' => '7 - 20 mg/dL', 'min' => 7, 'max' => 20, 'default' => ''],
            'uric acid' => ['unit' => 'mg/dL', 'normal' => 'Male: 3.5 - 7.2 | Female: 2.6 - 6.0 mg/dL', 'min' => 2.6, 'max' => 7.2, 'default' => ''],
            'serum uric acid' => ['unit' => 'mg/dL', 'normal' => 'Male: 3.5 - 7.2 | Female: 2.6 - 6.0 mg/dL', 'min' => 2.6, 'max' => 7.2, 'default' => ''],
            'uric acid in 24hrs urine' => ['unit' => 'mg/24h', 'normal' => '250 - 750 mg/24h', 'min' => 250, 'max' => 750, 'default' => ''],
            'uric acid in urine' => ['unit' => 'mg/dL', 'normal' => '25 - 75 mg/dL', 'min' => 25, 'max' => 75, 'default' => ''],
            'urate in urine /24hrs' => ['unit' => 'mg/24h', 'normal' => '250 - 750 mg/24h', 'min' => 250, 'max' => 750, 'default' => ''],
            'egfr' => ['unit' => 'mL/min/1.73m²', 'normal' => '> 90 mL/min/1.73m² (Normal renal function)', 'min' => 90, 'max' => 120, 'default' => ''],
            'microalbumin 24hrs. in urine' => ['unit' => 'mg/24h', 'normal' => '< 30 mg/24h (Microalbuminuria: 30 - 300 mg/24h)', 'min' => 0, 'max' => 30, 'default' => ''],
            'microalbumin 24hrs. in urine.' => ['unit' => 'mg/24h', 'normal' => '< 30 mg/24h', 'min' => 0, 'max' => 30, 'default' => ''],
            'albumin/creatinine (mau)' => ['unit' => 'mg/g', 'normal' => '< 30 mg/g (Microalbuminuria: 30 - 300 mg/g)', 'min' => 0, 'max' => 30, 'default' => ''],
            'sodium' => ['unit' => 'mmol/L', 'normal' => '135 - 145 mmol/L', 'min' => 135, 'max' => 145, 'default' => ''],
            'sodium (na) in serum' => ['unit' => 'mmol/L', 'normal' => '135 - 145 mmol/L', 'min' => 135, 'max' => 145, 'default' => ''],
            'sodium (na) in urine' => ['unit' => 'mmol/L', 'normal' => '40 - 220 mmol/L', 'min' => 40, 'max' => 220, 'default' => ''],
            'sodium (na) /24hrs urine' => ['unit' => 'mmol/24h', 'normal' => '40 - 220 mmol/24h', 'min' => 40, 'max' => 220, 'default' => ''],
            'potassium' => ['unit' => 'mmol/L', 'normal' => '3.5 - 5.1 mmol/L', 'min' => 3.5, 'max' => 5.1, 'default' => ''],
            'potassium (k) in serum' => ['unit' => 'mmol/L', 'normal' => '3.5 - 5.1 mmol/L', 'min' => 3.5, 'max' => 5.1, 'default' => ''],
            'potassium(k) in urine' => ['unit' => 'mmol/L', 'normal' => '25 - 125 mmol/L', 'min' => 25, 'max' => 125, 'default' => ''],
            'potassium (k) in urine 24 hr' => ['unit' => 'mmol/24h', 'normal' => '25 - 125 mmol/24h', 'min' => 25, 'max' => 125, 'default' => ''],
            'chloride' => ['unit' => 'mmol/L', 'normal' => '96 - 108 mmol/L', 'min' => 96, 'max' => 108, 'default' => ''],
            'chloride in serum' => ['unit' => 'mmol/L', 'normal' => '96 - 108 mmol/L', 'min' => 96, 'max' => 108, 'default' => ''],
            'chloride in urine' => ['unit' => 'mmol/L', 'normal' => '110 - 250 mmol/L', 'min' => 110, 'max' => 250, 'default' => ''],
            'chloride -sy- fluid' => ['unit' => 'mmol/L', 'normal' => '96 - 108 mmol/L', 'min' => 96, 'max' => 108, 'default' => ''],
            'calcium' => ['unit' => 'mg/dL', 'normal' => '8.5 - 10.5 mg/dL', 'min' => 8.5, 'max' => 10.5, 'default' => ''],
            'calcium (total)' => ['unit' => 'mg/dL', 'normal' => '8.5 - 10.5 mg/dL', 'min' => 8.5, 'max' => 10.5, 'default' => ''],
            'ionized calcium' => ['unit' => 'mmol/L', 'normal' => '1.12 - 1.32 mmol/L (4.5 - 5.6 mg/dL)', 'min' => 1.12, 'max' => 1.32, 'default' => ''],
            'calcium in urine/24hrs' => ['unit' => 'mg/24h', 'normal' => '100 - 300 mg/24h', 'min' => 100, 'max' => 300, 'default' => ''],
            'phosphorus' => ['unit' => 'mg/dL', 'normal' => '2.5 - 4.5 mg/dL', 'min' => 2.5, 'max' => 4.5, 'default' => ''],
            'phosphorus in urine' => ['unit' => 'g/24h', 'normal' => '0.4 - 1.3 g/24h', 'min' => 0.4, 'max' => 1.3, 'default' => ''],
            'magnesium' => ['unit' => 'mg/dL', 'normal' => '1.7 - 2.6 mg/dL', 'min' => 1.7, 'max' => 2.6, 'default' => ''],
            'magnesium in urine' => ['unit' => 'mg/24h', 'normal' => '73 - 122 mg/24h', 'min' => 73, 'max' => 122, 'default' => ''],
            'anion gap' => ['unit' => 'mmol/L', 'normal' => '8 - 16 mmol/L', 'min' => 8, 'max' => 16, 'default' => ''],
            'osmolality (urine) 24 hrs' => ['unit' => 'mOsm/kg', 'normal' => '300 - 900 mOsm/kg', 'min' => 300, 'max' => 900, 'default' => ''],
            'osmolality (urine) random' => ['unit' => 'mOsm/kg', 'normal' => '50 - 1200 mOsm/kg', 'min' => 50, 'max' => 1200, 'default' => ''],
            'cystine in urine' => ['unit' => 'mg/24h', 'normal' => '10 - 100 mg/24h', 'min' => 10, 'max' => 100, 'default' => ''],

            // ==================== LIVER FUNCTION & ENZYMES ====================
            'alt (sgpt)' => ['unit' => 'U/L', 'normal' => 'Up to 45 U/L (Male: < 50, Female: < 35 U/L)', 'min' => 0, 'max' => 45, 'default' => ''],
            'alt' => ['unit' => 'U/L', 'normal' => 'Up to 45 U/L', 'min' => 0, 'max' => 45, 'default' => ''],
            'sgpt' => ['unit' => 'U/L', 'normal' => 'Up to 45 U/L', 'min' => 0, 'max' => 45, 'default' => ''],
            'ast (sgot)' => ['unit' => 'U/L', 'normal' => 'Up to 40 U/L (Male: < 40, Female: < 32 U/L)', 'min' => 0, 'max' => 40, 'default' => ''],
            'ast' => ['unit' => 'U/L', 'normal' => 'Up to 40 U/L', 'min' => 0, 'max' => 40, 'default' => ''],
            'sgot' => ['unit' => 'U/L', 'normal' => 'Up to 40 U/L', 'min' => 0, 'max' => 40, 'default' => ''],
            'alp (alkaline phosphatase)' => ['unit' => 'U/L', 'normal' => '40 - 130 U/L (Adults)', 'min' => 40, 'max' => 130, 'default' => ''],
            'alkaline phosphatase' => ['unit' => 'U/L', 'normal' => '40 - 130 U/L', 'min' => 40, 'max' => 130, 'default' => ''],
            'alkaline phosphatase isoenzymes' => ['unit' => '%', 'normal' => 'Liver: 20 - 70%, Bone: 20 - 55%, Intestinal: < 10%', 'min' => null, 'max' => null, 'default' => ''],
            'ggt' => ['unit' => 'U/L', 'normal' => 'Male: 10 - 55 | Female: 5 - 38 U/L', 'min' => 5, 'max' => 55, 'default' => ''],
            'total bilirubin' => ['unit' => 'mg/dL', 'normal' => '0.2 - 1.2 mg/dL', 'min' => 0.2, 'max' => 1.2, 'default' => ''],
            'direct bilirubin' => ['unit' => 'mg/dL', 'normal' => '0.0 - 0.3 mg/dL', 'min' => 0.0, 'max' => 0.3, 'default' => ''],
            'indirect bilirubin' => ['unit' => 'mg/dL', 'normal' => '0.2 - 0.8 mg/dL', 'min' => 0.2, 'max' => 0.8, 'default' => ''],
            'total protein' => ['unit' => 'g/dL', 'normal' => '6.4 - 8.3 g/dL', 'min' => 6.4, 'max' => 8.3, 'default' => ''],
            'serum total protein' => ['unit' => 'g/dL', 'normal' => '6.4 - 8.3 g/dL', 'min' => 6.4, 'max' => 8.3, 'default' => ''],
            'total protein (urine)' => ['unit' => 'mg/dL', 'normal' => '< 10 mg/dL', 'min' => 0, 'max' => 10, 'default' => ''],
            'protein in 24 hours urine' => ['unit' => 'mg/24h', 'normal' => '< 150 mg/24h', 'min' => 0, 'max' => 150, 'default' => ''],
            'protein in urine random' => ['unit' => 'mg/dL', 'normal' => '< 10 mg/dL', 'min' => 0, 'max' => 10, 'default' => ''],
            'albumin' => ['unit' => 'g/dL', 'normal' => '3.5 - 5.2 g/dL', 'min' => 3.5, 'max' => 5.2, 'default' => ''],
            'albumin in urine' => ['unit' => 'mg/dL', 'normal' => '< 2.0 mg/dL', 'min' => 0, 'max' => 2.0, 'default' => ''],
            'globulin' => ['unit' => 'g/dL', 'normal' => '2.0 - 3.5 g/dL', 'min' => 2.0, 'max' => 3.5, 'default' => ''],
            'a/g ratio' => ['unit' => 'Ratio', 'normal' => '1.2 - 2.2', 'min' => 1.2, 'max' => 2.2, 'default' => ''],
            'ldh' => ['unit' => 'U/L', 'normal' => '135 - 225 U/L', 'min' => 135, 'max' => 225, 'default' => ''],
            'amylase' => ['unit' => 'U/L', 'normal' => '28 - 100 U/L', 'min' => 28, 'max' => 100, 'default' => ''],
            'amylase (urine)' => ['unit' => 'U/L', 'normal' => '24 - 400 U/L', 'min' => 24, 'max' => 400, 'default' => ''],
            'lipase' => ['unit' => 'U/L', 'normal' => '13 - 60 U/L', 'min' => 13, 'max' => 60, 'default' => ''],
            '5-nucleotidase' => ['unit' => 'U/L', 'normal' => '0 - 15 U/L', 'min' => 0, 'max' => 15, 'default' => ''],
            '5-neucleotidase' => ['unit' => 'U/L', 'normal' => '0 - 15 U/L', 'min' => 0, 'max' => 15, 'default' => ''],
            'cholinestrase' => ['unit' => 'U/L', 'normal' => '5300 - 12900 U/L', 'min' => 5300, 'max' => 12900, 'default' => ''],
            'bile salt' => ['unit' => 'µmol/L', 'normal' => '< 10 µmol/L', 'min' => 0, 'max' => 10, 'default' => ''],
            'aldolase' => ['unit' => 'U/L', 'normal' => '1.5 - 8.1 U/L', 'min' => 1.5, 'max' => 8.1, 'default' => ''],
            'ammonia (nh3)' => ['unit' => 'µmol/L', 'normal' => '16 - 60 µmol/L (28 - 102 µg/dL)', 'min' => 16, 'max' => 60, 'default' => ''],
            'alpha 1 antitrypsin' => ['unit' => 'mg/dL', 'normal' => '90 - 200 mg/dL', 'min' => 90, 'max' => 200, 'default' => ''],
            'alpha-2-macroglobulin' => ['unit' => 'mg/dL', 'normal' => '130 - 300 mg/dL', 'min' => 130, 'max' => 300, 'default' => ''],
            'acid phosphatase (total)' => ['unit' => 'U/L', 'normal' => '< 6.5 U/L', 'min' => 0, 'max' => 6.5, 'default' => ''],
            'acid phosphatase (prostatic -pap)' => ['unit' => 'U/L', 'normal' => '< 3.5 U/L', 'min' => 0, 'max' => 3.5, 'default' => ''],

            // ==================== LIPIDS & CARDIO ====================
            'total lipids.' => ['unit' => 'mg/dL', 'normal' => '400 - 800 mg/dL', 'min' => 400, 'max' => 800, 'default' => ''],
            'apolipoprotein a1' => ['unit' => 'mg/dL', 'normal' => 'Male: 110 - 205 | Female: 125 - 215 mg/dL', 'min' => 110, 'max' => 215, 'default' => ''],
            'apolipoprotein b' => ['unit' => 'mg/dL', 'normal' => '55 - 130 mg/dL', 'min' => 55, 'max' => 130, 'default' => ''],
            'lipoprotein (a)' => ['unit' => 'mg/dL', 'normal' => '< 30 mg/dL', 'min' => 0, 'max' => 30, 'default' => ''],
            'troponin i' => ['unit' => 'ng/mL', 'normal' => '< 0.04 ng/mL', 'min' => 0, 'max' => 0.04, 'default' => 'Negative'],
            'troponin i (qualitative)' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'troponin t' => ['unit' => 'ng/mL', 'normal' => '< 0.01 ng/mL', 'min' => 0, 'max' => 0.01, 'default' => 'Negative'],
            'ck (total)' => ['unit' => 'U/L', 'normal' => 'Male: 39 - 308 | Female: 26 - 192 U/L', 'min' => 26, 'max' => 308, 'default' => ''],
            'ck-mb' => ['unit' => 'U/L', 'normal' => '< 25 U/L (< 5 ng/mL)', 'min' => 0, 'max' => 25, 'default' => ''],
            'myoglobin' => ['unit' => 'ng/mL', 'normal' => '25 - 72 ng/mL', 'min' => 25, 'max' => 72, 'default' => ''],
            'myoglobin in urine' => ['unit' => 'µg/L', 'normal' => '< 20 µg/L (Negative)', 'min' => 0, 'max' => 20, 'default' => 'Negative'],
            'bnp' => ['unit' => 'pg/mL', 'normal' => '< 100 pg/mL', 'min' => 0, 'max' => 100, 'default' => ''],
            'nt-probnp' => ['unit' => 'pg/mL', 'normal' => '< 125 pg/mL (< 75 yrs), < 450 pg/mL (> 75 yrs)', 'min' => 0, 'max' => 125, 'default' => ''],

            // ==================== HEMATOLOGY & COAGULATION ====================
            'hb%' => ['unit' => 'g/dL', 'normal' => 'Male: 13.5 - 17.5 | Female: 12.0 - 15.5 g/dL', 'min' => 12.0, 'max' => 17.5, 'default' => ''],
            'rbcs count' => ['unit' => '10^6/µL', 'normal' => 'Male: 4.5 - 5.9 | Female: 4.0 - 5.2 x10^6/µL', 'min' => 4.0, 'max' => 5.9, 'default' => ''],
            'plt (platelet count)' => ['unit' => '10^3/µL', 'normal' => '150 - 450 x10^3/µL', 'min' => 150, 'max' => 450, 'default' => ''],
            'plt(platelt count) -fluid' => ['unit' => '10^3/µL', 'normal' => 'Fluid Specific Limit', 'min' => null, 'max' => null, 'default' => ''],
            'tlc (w.b.cs count)' => ['unit' => '10^3/µL', 'normal' => '4.0 - 11.0 x10^3/µL', 'min' => 4.0, 'max' => 11.0, 'default' => ''],
            'total leucocytic count (tlc)' => ['unit' => '10^3/µL', 'normal' => '4.0 - 11.0 x10^3/µL', 'min' => 4.0, 'max' => 11.0, 'default' => ''],
            'reticulocyte count (retics)' => ['unit' => '%', 'normal' => '0.5 - 2.5 %', 'min' => 0.5, 'max' => 2.5, 'default' => ''],
            'esr' => ['unit' => 'mm/hr', 'normal' => '1st hr: Male 0-15, Female 0-20 | 2nd hr: Male 0-25, Female 0-30 mm/hr', 'min' => 0, 'max' => 20, 'default' => ''],
            'prothrombin time (pt)' => ['unit' => 'seconds', 'normal' => '11.0 - 14.5 seconds (INR: 0.8 - 1.2, Activity: 70-100%)', 'min' => 11.0, 'max' => 14.5, 'default' => ''],
            'inr' => ['unit' => 'Ratio', 'normal' => '0.8 - 1.2 (Therapeutic: 2.0 - 3.0)', 'min' => 0.8, 'max' => 1.2, 'default' => ''],
            'ptt' => ['unit' => 'seconds', 'normal' => '25 - 38 seconds (Control: 30s)', 'min' => 25, 'max' => 38, 'default' => ''],
            'pt&ptt' => ['unit' => 'seconds', 'normal' => 'PT: 11.0 - 14.5s | PTT: 25.0 - 38.0s', 'min' => 11.0, 'max' => 38.0, 'default' => ''],
            'fibrinogen' => ['unit' => 'mg/dL', 'normal' => '200 - 400 mg/dL', 'min' => 200, 'max' => 400, 'default' => ''],
            'd-dimer' => ['unit' => 'µg/mL FEU', 'normal' => '< 0.50 µg/mL FEU (< 500 ng/mL)', 'min' => 0, 'max' => 0.50, 'default' => ''],
            'bleeding time (bt)' => ['unit' => 'minutes', 'normal' => '2.0 - 7.0 min (Ivy method)', 'min' => 2.0, 'max' => 7.0, 'default' => ''],
            'clotting time (ct)' => ['unit' => 'minutes', 'normal' => '4.0 - 10.0 min (Lee-White method)', 'min' => 4.0, 'max' => 10.0, 'default' => ''],
            'abo (blood group)' => ['unit' => '-', 'normal' => 'A, B, AB, O / Rh (+ / -)', 'min' => null, 'max' => null, 'default' => 'O Positive'],
            'coombs direct' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'coombs indirect' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'sickling test' => ['unit' => '-', 'normal' => 'Negative (No sickling observed)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'g6pd' => ['unit' => 'U/g Hb', 'normal' => '7.0 - 20.5 U/g Hb (Normal activity)', 'min' => 7.0, 'max' => 20.5, 'default' => ''],
            'protein c' => ['unit' => '%', 'normal' => '70 - 140 %', 'min' => 70, 'max' => 140, 'default' => ''],
            'protein s' => ['unit' => '%', 'normal' => '65 - 140 %', 'min' => 65, 'max' => 140, 'default' => ''],
            'antithrombin iii' => ['unit' => '%', 'normal' => '80 - 120 %', 'min' => 80, 'max' => 120, 'default' => ''],
            'activated protein c-resistance' => ['unit' => 'Ratio', 'normal' => '> 2.0 Ratio (Normal)', 'min' => 2.0, 'max' => 5.0, 'default' => ''],
            'lupus anticoagulant' => ['unit' => 'Ratio', 'normal' => 'Negative (< 1.20 Ratio)', 'min' => 0, 'max' => 1.20, 'default' => 'Negative'],
            'schistocytes' => ['unit' => '%', 'normal' => '< 0.5 % (Normal: No fragmented RBCs seen)', 'min' => 0, 'max' => 0.5, 'default' => 'Negative (< 0.5 %)'],
            'von willibrand factor activity (ristocetin cofactor)' => ['unit' => '%', 'normal' => '50 - 150 %', 'min' => 50, 'max' => 150, 'default' => ''],
            'von-willebrand factor (concenteration)' => ['unit' => '%', 'normal' => '50 - 150 %', 'min' => 50, 'max' => 150, 'default' => ''],

            // ==================== THYROID & HORMONES ====================
            'tsh' => ['unit' => 'µIU/mL', 'normal' => '0.4 - 4.2 µIU/mL (Pregnancy: 1st tri 0.1-2.5, 2nd 0.2-3.0, 3rd 0.3-3.0)', 'min' => 0.4, 'max' => 4.2, 'default' => ''],
            'free t3' => ['unit' => 'pg/mL', 'normal' => '2.3 - 4.2 pg/mL (3.5 - 6.5 pmol/L)', 'min' => 2.3, 'max' => 4.2, 'default' => ''],
            'ft3' => ['unit' => 'pg/mL', 'normal' => '2.3 - 4.2 pg/mL', 'min' => 2.3, 'max' => 4.2, 'default' => ''],
            'free t4' => ['unit' => 'ng/dL', 'normal' => '0.8 - 1.8 ng/dL (10 - 23 pmol/L)', 'min' => 0.8, 'max' => 1.8, 'default' => ''],
            'ft4' => ['unit' => 'ng/dL', 'normal' => '0.8 - 1.8 ng/dL', 'min' => 0.8, 'max' => 1.8, 'default' => ''],
            'total t3' => ['unit' => 'ng/dL', 'normal' => '80 - 200 ng/dL', 'min' => 80, 'max' => 200, 'default' => ''],
            'total t4' => ['unit' => 'µg/dL', 'normal' => '5.0 - 12.0 µg/dL', 'min' => 5.0, 'max' => 12.0, 'default' => ''],
            'thyroglobulin' => ['unit' => 'ng/mL', 'normal' => '1.4 - 78.0 ng/mL', 'min' => 1.4, 'max' => 78.0, 'default' => ''],
            'atg' => ['unit' => 'IU/mL', 'normal' => '< 115 IU/mL (Negative)', 'min' => 0, 'max' => 115, 'default' => 'Negative'],
            'anti tpo' => ['unit' => 'IU/mL', 'normal' => '< 35 IU/mL (Negative: < 35)', 'min' => 0, 'max' => 35, 'default' => 'Negative'],
            'anti-tg' => ['unit' => 'IU/mL', 'normal' => '< 115 IU/mL (Negative: < 115)', 'min' => 0, 'max' => 115, 'default' => 'Negative'],
            'tsi(thyroid stimulating immunoglobulin)' => ['unit' => '%', 'normal' => '< 140 % (Negative)', 'min' => 0, 'max' => 140, 'default' => 'Negative'],
            'fsh' => ['unit' => 'mIU/mL', 'normal' => 'Male: 1.5 - 12.4 | Female: Follicular 3.5-12.5, Ovulatory 4.7-21.5, Luteal 1.7-7.7, Menopause 25.8-134.8', 'min' => 1.5, 'max' => 12.4, 'default' => ''],
            'lh' => ['unit' => 'mIU/mL', 'normal' => 'Male: 1.7 - 8.6 | Female: Follicular 2.4-12.6, Ovulatory 14.0-95.6, Luteal 1.0-11.4, Menopause 7.7-58.5', 'min' => 1.7, 'max' => 8.6, 'default' => ''],
            'prolactin' => ['unit' => 'ng/mL', 'normal' => 'Male: 4.0 - 15.2 | Female (non-pregnant): 4.8 - 23.3 ng/mL', 'min' => 4.0, 'max' => 23.3, 'default' => ''],
            'total testosterone' => ['unit' => 'ng/dL', 'normal' => 'Male: 280 - 1100 | Female: 15 - 70 ng/dL', 'min' => 15, 'max' => 1100, 'default' => ''],
            'free testosterone' => ['unit' => 'pg/mL', 'normal' => 'Male: 9.0 - 30.0 | Female: 0.3 - 2.8 pg/mL', 'min' => 0.3, 'max' => 30.0, 'default' => ''],
            'estradiol (e2)' => ['unit' => 'pg/mL', 'normal' => 'Male: 10-40 | Female: Follicular 12.5-166, Mid-cycle 85-498, Luteal 43.8-211, Menopause < 30', 'min' => 10, 'max' => 166, 'default' => ''],
            'progesterone' => ['unit' => 'ng/mL', 'normal' => 'Male: < 0.5 | Female: Follicular 0.2-1.5, Luteal 5.0-20.0, Menopause < 0.5', 'min' => 0.2, 'max' => 20.0, 'default' => ''],
            'amh' => ['unit' => 'ng/mL', 'normal' => '1.0 - 4.0 ng/mL (Normal fertility: 2.0-6.8, Low: < 1.0, High/PCOS: > 4.0)', 'min' => 1.0, 'max' => 4.0, 'default' => ''],
            'dhea-s' => ['unit' => 'µg/dL', 'normal' => 'Male: 80 - 560 | Female: 35 - 430 µg/dL', 'min' => 35, 'max' => 560, 'default' => ''],
            'androstenedione' => ['unit' => 'ng/mL', 'normal' => '0.6 - 3.1 ng/mL', 'min' => 0.6, 'max' => 3.1, 'default' => ''],
            '17- hydroxy progesterone' => ['unit' => 'ng/mL', 'normal' => 'Male: 0.5 - 2.5 | Female: Follicular 0.2 - 1.3, Luteal 1.0 - 4.5', 'min' => 0.2, 'max' => 2.5, 'default' => ''],
            '21-hydroxy progesterone' => ['unit' => 'ng/mL', 'normal' => '0.2 - 2.5 ng/mL', 'min' => 0.2, 'max' => 2.5, 'default' => ''],
            '11 deoxy cortisol' => ['unit' => 'µg/dL', 'normal' => '< 1.0 µg/dL', 'min' => 0, 'max' => 1.0, 'default' => ''],
            'cortisol (am)' => ['unit' => 'µg/dL', 'normal' => '6.0 - 23.0 µg/dL (170 - 500 nmol/L)', 'min' => 6.0, 'max' => 23.0, 'default' => ''],
            'cortisol (pm)' => ['unit' => 'µg/dL', 'normal' => '3.0 - 13.0 µg/dL', 'min' => 3.0, 'max' => 13.0, 'default' => ''],
            'cortisol (free) 24 hrs. urine' => ['unit' => 'µg/24h', 'normal' => '10 - 100 µg/24h', 'min' => 10, 'max' => 100, 'default' => ''],
            'cortisol (unextracted) 24 hrs. urine' => ['unit' => 'µg/24h', 'normal' => '10 - 100 µg/24h', 'min' => 10, 'max' => 100, 'default' => ''],
            'acth' => ['unit' => 'pg/mL', 'normal' => 'Morning: 7.2 - 63.3 pg/mL (PM: < 30 pg/mL)', 'min' => 7.2, 'max' => 63.3, 'default' => ''],
            'acth (am)' => ['unit' => 'pg/mL', 'normal' => '7.2 - 63.3 pg/mL', 'min' => 7.2, 'max' => 63.3, 'default' => ''],
            'acth (pm)' => ['unit' => 'pg/mL', 'normal' => '< 30.0 pg/mL', 'min' => 0, 'max' => 30.0, 'default' => ''],
            'adh (antidiuretic hormone)' => ['unit' => 'pg/mL', 'normal' => '1.0 - 5.0 pg/mL', 'min' => 1.0, 'max' => 5.0, 'default' => ''],
            'growth hormone' => ['unit' => 'ng/mL', 'normal' => 'Fasting: 0.05 - 8.0 ng/mL', 'min' => 0.05, 'max' => 8.0, 'default' => ''],
            'igf-1' => ['unit' => 'ng/mL', 'normal' => '100 - 350 ng/mL (Age-dependent adult range)', 'min' => 100, 'max' => 350, 'default' => ''],
            'pth' => ['unit' => 'pg/mL', 'normal' => '15 - 65 pg/mL', 'min' => 15, 'max' => 65, 'default' => ''],
            'aldosterone' => ['unit' => 'ng/dL', 'normal' => 'Upright: 4.0 - 31.0 | Supine: 1.0 - 16.0 ng/dL', 'min' => 1.0, 'max' => 31.0, 'default' => ''],
            'aldosterone in urine24hrs' => ['unit' => 'µg/24h', 'normal' => '2.0 - 20.0 µg/24h', 'min' => 2.0, 'max' => 20.0, 'default' => ''],
            'pregnancy test (urine).c' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'shbg' => ['unit' => 'nmol/L', 'normal' => 'Male: 18 - 54 | Female: 32 - 128 nmol/L', 'min' => 18, 'max' => 128, 'default' => ''],
            'ace (angiotensin converting enz.)' => ['unit' => 'U/L', 'normal' => '8 - 52 U/L', 'min' => 8, 'max' => 52, 'default' => ''],
            'adrenaline level (epinephrine)' => ['unit' => 'pg/mL', 'normal' => '< 100 pg/mL', 'min' => 0, 'max' => 100, 'default' => ''],
            'nor- adrenaline' => ['unit' => 'pg/mL', 'normal' => '70 - 750 pg/mL', 'min' => 70, 'max' => 750, 'default' => ''],
            'nor adrenaline in urine' => ['unit' => 'µg/24h', 'normal' => '15 - 80 µg/24h', 'min' => 15, 'max' => 80, 'default' => ''],
            'catecholamines urine (24 hrs urine)' => ['unit' => 'µg/24h', 'normal' => '< 100 µg/24h', 'min' => 0, 'max' => 100, 'default' => ''],
            'dopamine in urine' => ['unit' => 'µg/24h', 'normal' => '65 - 400 µg/24h', 'min' => 65, 'max' => 400, 'default' => ''],
            'histamine in urine 24h' => ['unit' => 'µg/24h', 'normal' => '< 45 µg/24h', 'min' => 0, 'max' => 45, 'default' => ''],
            'homocysteine in urine' => ['unit' => 'µmol/24h', 'normal' => '< 30 µmol/24h', 'min' => 0, 'max' => 30, 'default' => ''],

            // ==================== VITAMINS & MINERALS ====================
            'vitamin d3 (25 hydroxycholecalciferol)' => ['unit' => 'ng/mL', 'normal' => 'Deficiency: < 20, Insufficiency: 20-29, Sufficiency: 30-100 ng/mL', 'min' => 30, 'max' => 100, 'default' => ''],
            'vitamin d (1,25 dihydroxycholecalciferol)' => ['unit' => 'pg/mL', 'normal' => '19.9 - 79.3 pg/mL', 'min' => 19.9, 'max' => 79.3, 'default' => ''],
            'vitamin b12 (cyanocobalamine)' => ['unit' => 'pg/mL', 'normal' => '200 - 900 pg/mL (Normal), < 200 (Deficient)', 'min' => 200, 'max' => 900, 'default' => ''],
            'folic acid' => ['unit' => 'ng/mL', 'normal' => '4.0 - 20.0 ng/mL (Normal), < 4.0 (Deficient)', 'min' => 4.0, 'max' => 20.0, 'default' => ''],
            'iron' => ['unit' => 'µg/dL', 'normal' => '60 - 170 µg/dL (Male: 65 - 175, Female: 50 - 170)', 'min' => 50, 'max' => 175, 'default' => ''],
            'ferritin' => ['unit' => 'ng/mL', 'normal' => 'Male: 30 - 400 | Female: 15 - 150 ng/mL', 'min' => 15, 'max' => 400, 'default' => ''],
            'tibc (total iron binding capacity)' => ['unit' => 'µg/dL', 'normal' => '250 - 450 µg/dL', 'min' => 250, 'max' => 450, 'default' => ''],
            'zinc (zn ) serum' => ['unit' => 'µg/dL', 'normal' => '70 - 120 µg/dL', 'min' => 70, 'max' => 120, 'default' => ''],
            'zinc (zn) in urine' => ['unit' => 'µg/24h', 'normal' => '300 - 800 µg/24h', 'min' => 300, 'max' => 800, 'default' => ''],
            'zn for a-fluid' => ['unit' => 'µg/dL', 'normal' => '10 - 50 µg/dL', 'min' => 10, 'max' => 50, 'default' => ''],
            'zn for p fluid' => ['unit' => 'µg/dL', 'normal' => '10 - 50 µg/dL', 'min' => 10, 'max' => 50, 'default' => ''],
            'copper in urine (cu)' => ['unit' => 'µg/24h', 'normal' => '15 - 60 µg/24h', 'min' => 15, 'max' => 60, 'default' => ''],
            'ceruloplasmin' => ['unit' => 'mg/dL', 'normal' => '20 - 60 mg/dL', 'min' => 20, 'max' => 60, 'default' => ''],
            'ceruloplasmin in 24 h urine' => ['unit' => 'µg/24h', 'normal' => '< 40 µg/24h', 'min' => 0, 'max' => 40, 'default' => ''],
            'vitamin b1 ( thiamine )' => ['unit' => 'nmol/L', 'normal' => '70 - 180 nmol/L', 'min' => 70, 'max' => 180, 'default' => ''],
            'vitamin b2 ( fad )' => ['unit' => 'µg/L', 'normal' => '140 - 370 µg/L', 'min' => 140, 'max' => 370, 'default' => ''],
            'vitamin b3 ( niacina )' => ['unit' => 'µg/mL', 'normal' => '0.5 - 8.4 µg/mL', 'min' => 0.5, 'max' => 8.4, 'default' => ''],
            'vitamin b5 (phathotenic acid)' => ['unit' => 'µg/L', 'normal' => '100 - 500 µg/L', 'min' => 100, 'max' => 500, 'default' => ''],
            'vitamin b6 (pyridoxal phosphate)' => ['unit' => 'µg/L', 'normal' => '5.0 - 50.0 µg/L', 'min' => 5.0, 'max' => 50.0, 'default' => ''],
            'vitamin b7' => ['unit' => 'ng/L', 'normal' => '200 - 500 ng/L', 'min' => 200, 'max' => 500, 'default' => ''],
            'vitamin c (ascorbic acid) in plasma' => ['unit' => 'mg/dL', 'normal' => '0.4 - 2.0 mg/dL', 'min' => 0.4, 'max' => 2.0, 'default' => ''],
            'vitamin c (ascorbic acid) in urine' => ['unit' => 'mg/24h', 'normal' => '20 - 40 mg/24h', 'min' => 20, 'max' => 40, 'default' => ''],
            'vitamin e' => ['unit' => 'mg/L', 'normal' => '5.5 - 18.0 mg/L', 'min' => 5.5, 'max' => 18.0, 'default' => ''],
            'vitamin h' => ['unit' => 'ng/L', 'normal' => '200 - 500 ng/L', 'min' => 200, 'max' => 500, 'default' => ''],
            'vitamin k1' => ['unit' => 'ng/mL', 'normal' => '0.2 - 3.2 ng/mL', 'min' => 0.2, 'max' => 3.2, 'default' => ''],
            'manganese in urine' => ['unit' => 'µg/L', 'normal' => '< 2.0 µg/L', 'min' => 0, 'max' => 2.0, 'default' => ''],

            // ==================== INFLAMMATORY, AUTOIMMUNE & SEROLOGY ====================
            'crp' => ['unit' => 'mg/L', 'normal' => '< 6.0 mg/L (Negative: < 6.0)', 'min' => 0, 'max' => 6.0, 'default' => 'Negative'],
            'crp (c-reactive protein)' => ['unit' => 'mg/L', 'normal' => '< 6.0 mg/L (Negative: < 6.0)', 'min' => 0, 'max' => 6.0, 'default' => 'Negative'],
            'asot (anti-streptolysin-o titre)' => ['unit' => 'IU/mL', 'normal' => '< 200 IU/mL (Adults), < 150 IU/mL (Children)', 'min' => 0, 'max' => 200, 'default' => 'Negative (< 200)'],
            'anti ccp abs' => ['unit' => 'U/mL', 'normal' => '< 20 U/mL (Negative: < 20, Positive: >= 20)', 'min' => 0, 'max' => 20, 'default' => 'Negative'],
            'ana elisa' => ['unit' => 'Index', 'normal' => 'Negative (< 1.0 Index)', 'min' => 0, 'max' => 1.0, 'default' => 'Negative'],
            'ana - i.f.' => ['unit' => 'Titer', 'normal' => 'Negative (< 1:80)', 'min' => null, 'max' => null, 'default' => 'Negative (< 1:80)'],
            'ana - titer' => ['unit' => 'Titer', 'normal' => 'Negative (< 1:80)', 'min' => null, 'max' => null, 'default' => 'Negative (< 1:80)'],
            'ana by if pattern' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'ama' => ['unit' => 'RU/mL', 'normal' => '< 20 RU/mL (Negative)', 'min' => 0, 'max' => 20, 'default' => 'Negative'],
            'anca (c&p)' => ['unit' => 'RU/mL', 'normal' => 'Negative (< 20 RU/mL)', 'min' => 0, 'max' => 20, 'default' => 'Negative'],
            'anca-c' => ['unit' => 'RU/mL', 'normal' => '< 20 RU/mL (Negative)', 'min' => 0, 'max' => 20, 'default' => 'Negative'],
            'anca-p' => ['unit' => 'RU/mL', 'normal' => '< 20 RU/mL (Negative)', 'min' => 0, 'max' => 20, 'default' => 'Negative'],
            'widal test' => ['unit' => 'Titer', 'normal' => 'Negative (< 1:80 for Salmonella Typhi O, H, AH, BH)', 'min' => null, 'max' => null, 'default' => 'Negative (< 1:80)'],
            'widal aggulanation test' => ['unit' => 'Titer', 'normal' => 'Negative (< 1:80)', 'min' => null, 'max' => null, 'default' => 'Negative (< 1:80)'],
            'brucella aggulanation test' => ['unit' => 'Titer', 'normal' => 'Negative (< 1:80 for B. melitensis & B. abortus)', 'min' => null, 'max' => null, 'default' => 'Negative (< 1:80)'],
            'paul bunnel' => ['unit' => 'Titer', 'normal' => 'Negative (< 1:56)', 'min' => null, 'max' => null, 'default' => 'Negative (< 1:56)'],
            'cryoglobulin' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'amyloid-a.' => ['unit' => 'mg/L', 'normal' => '< 6.4 mg/L', 'min' => 0, 'max' => 6.4, 'default' => 'Negative'],
            'acti-fibro test' => ['unit' => 'Score', 'normal' => 'F0 (No fibrosis: 0.0 - 0.27)', 'min' => 0, 'max' => 0.27, 'default' => ''],
            'adenovirus ag in stool' => ['unit' => '-', 'normal' => 'Negative (Non-Reactive)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'alpha-1- antitrypsin in stool' => ['unit' => 'mg/g', 'normal' => '< 0.54 mg/g', 'min' => 0, 'max' => 0.54, 'default' => ''],
            'alpha-glucosidase (semen)' => ['unit' => 'mU/ejaculate', 'normal' => '>= 20 mU/ejaculate', 'min' => 20, 'max' => 100, 'default' => ''],
            'acrosin activity' => ['unit' => 'µIU/10^6 sperm', 'normal' => '>= 25 µIU/10^6 sperm', 'min' => 25, 'max' => 100, 'default' => ''],
            'aminogram' => ['unit' => 'µmol/L', 'normal' => 'Within Normal Amino Acid Profile Limits', 'min' => null, 'max' => null, 'default' => 'Normal'],

            // ==================== TUMOR MARKERS ====================
            'cea' => ['unit' => 'ng/mL', 'normal' => 'Non-smoker: < 3.0 | Smoker: < 5.0 ng/mL', 'min' => 0, 'max' => 3.0, 'default' => ''],
            'afp' => ['unit' => 'ng/mL', 'normal' => '< 10.0 ng/mL (< 8.0 IU/mL)', 'min' => 0, 'max' => 10.0, 'default' => ''],
            'afp c.s.f' => ['unit' => 'ng/mL', 'normal' => '< 1.5 ng/mL', 'min' => 0, 'max' => 1.5, 'default' => ''],
            'afp-l3' => ['unit' => '%', 'normal' => '< 10.0 %', 'min' => 0, 'max' => 10.0, 'default' => ''],
            'ca 125' => ['unit' => 'U/mL', 'normal' => '< 35 U/mL', 'min' => 0, 'max' => 35, 'default' => ''],
            'ca 19-9' => ['unit' => 'U/mL', 'normal' => '< 37 U/mL', 'min' => 0, 'max' => 37, 'default' => ''],
            'ca 15-3' => ['unit' => 'U/mL', 'normal' => '< 30 U/mL', 'min' => 0, 'max' => 30, 'default' => ''],
            'ca 72-4' => ['unit' => 'U/mL', 'normal' => '< 6.9 U/mL', 'min' => 0, 'max' => 6.9, 'default' => ''],
            'calcitonin' => ['unit' => 'pg/mL', 'normal' => 'Male: < 11.8 | Female: < 4.8 pg/mL', 'min' => 0, 'max' => 11.8, 'default' => ''],
            'chromogranin a' => ['unit' => 'ng/mL', 'normal' => '< 100 ng/mL', 'min' => 0, 'max' => 100, 'default' => ''],
            'beta2- microglobulin (serum)' => ['unit' => 'mg/L', 'normal' => '1.0 - 2.4 mg/L', 'min' => 1.0, 'max' => 2.4, 'default' => ''],
            'b2 microglobulin (urine)' => ['unit' => 'µg/L', 'normal' => '< 300 µg/L', 'min' => 0, 'max' => 300, 'default' => ''],

            // ==================== TDM & DRUGS ====================
            'depakine (valproic acid)' => ['unit' => 'µg/mL', 'normal' => '50 - 100 µg/mL (Therapeutic range)', 'min' => 50, 'max' => 100, 'default' => ''],
            'valproic acid' => ['unit' => 'µg/mL', 'normal' => '50 - 100 µg/mL (Therapeutic range)', 'min' => 50, 'max' => 100, 'default' => ''],
            'sirolimus (rapamune) level' => ['unit' => 'ng/mL', 'normal' => '4.0 - 12.0 ng/mL (Trough level)', 'min' => 4.0, 'max' => 12.0, 'default' => ''],
            'alcohol in urine' => ['unit' => 'mg/dL', 'normal' => 'Negative (0.0 mg/dL)', 'min' => 0, 'max' => 0.0, 'default' => 'Negative'],
            'amphetamine in urine.' => ['unit' => '-', 'normal' => 'Negative (Cutoff: 500 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'barbiturates (urine)' => ['unit' => '-', 'normal' => 'Negative (Cutoff: 200 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'benzodiazepine (urine)' => ['unit' => '-', 'normal' => 'Negative (Cutoff: 300 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'cannabinoids (urine)' => ['unit' => '-', 'normal' => 'Negative (Cutoff: 50 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'cocaine in urine.' => ['unit' => '-', 'normal' => 'Negative (Cutoff: 150 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'heroin (urine)' => ['unit' => '-', 'normal' => 'Negative (Cutoff: 300 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'morphine (urine)' => ['unit' => '-', 'normal' => 'Negative (Cutoff: 300 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'nicotine in urine' => ['unit' => 'ng/mL', 'normal' => 'Non-smoker: < 20 ng/mL', 'min' => 0, 'max' => 20, 'default' => ''],
            'opiates (urine)' => ['unit' => '-', 'normal' => 'Negative (Cutoff: 300 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'tramadol in urine' => ['unit' => '-', 'normal' => 'Negative (Cutoff: 100 ng/mL)', 'min' => null, 'max' => null, 'default' => 'Negative'],

            // ==================== SPECIAL & STOOL ====================
            'calprotectin in stool' => ['unit' => 'µg/g', 'normal' => '< 50 µg/g (Normal), 50 - 200 (Borderline), > 200 (Positive/IBD)', 'min' => 0, 'max' => 50, 'default' => ''],
            'h.pylori (ag) in stool' => ['unit' => '-', 'normal' => 'Negative (Non-Reactive)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'lactoferrin in stool' => ['unit' => 'µg/g', 'normal' => '< 7.24 µg/g (Normal / Non-inflammatory)', 'min' => 0, 'max' => 7.24, 'default' => ''],
            'occult blood in stool' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'occult blood in stool by immunological' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'ph in stool' => ['unit' => '-', 'normal' => '6.5 - 7.5 (Neutral to slightly acidic)', 'min' => 6.5, 'max' => 7.5, 'default' => '7.0'],
            'reducing sugar in stool' => ['unit' => '-', 'normal' => 'Negative (< 0.25 g/dL)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'schebo test' => ['unit' => 'µg/g', 'normal' => '> 200 µg/g (Normal pancreatic elastase)', 'min' => 200, 'max' => 500, 'default' => ''],
            '5 h.i.a.a in 24hrs urine' => ['unit' => 'mg/24h', 'normal' => '2.0 - 8.0 mg/24h', 'min' => 2.0, 'max' => 8.0, 'default' => ''],
            '17-ketosteroids in urine (total)' => ['unit' => 'mg/24h', 'normal' => 'Male: 8.0 - 20.0 | Female: 6.0 - 15.0 mg/24h', 'min' => 6.0, 'max' => 20.0, 'default' => ''],
            'syphillis' => ['unit' => '-', 'normal' => 'Non-Reactive (Negative)', 'min' => null, 'max' => null, 'default' => 'Non-Reactive (Negative)'],
            'acetone in urine' => ['unit' => '-', 'normal' => 'Nil / Negative', 'min' => null, 'max' => null, 'default' => 'Nil'],
            'urine glucose' => ['unit' => '-', 'normal' => 'Nil / Negative', 'min' => null, 'max' => null, 'default' => 'Nil'],
            'urine ph' => ['unit' => '-', 'normal' => '5.0 - 7.5', 'min' => 5.0, 'max' => 7.5, 'default' => '6.0'],
            'specific gravity in urine' => ['unit' => '-', 'normal' => '1.005 - 1.030', 'min' => 1.005, 'max' => 1.030, 'default' => '1.020'],
            'reducing sugar in urine' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'fructose in urine' => ['unit' => '-', 'normal' => 'Negative', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'glucosaminoglycane (screening), urine' => ['unit' => 'mg/mmol', 'normal' => '< 25.0 mg/mmol creatinine', 'min' => 0, 'max' => 25.0, 'default' => ''],
            'phenylalanine in urine' => ['unit' => 'mg/dL', 'normal' => '< 2.0 mg/dL', 'min' => 0, 'max' => 2.0, 'default' => ''],
            'methyl malonic acid in urine' => ['unit' => 'mmol/mol', 'normal' => '< 5.0 mmol/mol creatinine', 'min' => 0, 'max' => 5.0, 'default' => ''],
            'organic acid in urine' => ['unit' => '-', 'normal' => 'Normal Pattern / No Abnormal Metabolites', 'min' => null, 'max' => null, 'default' => 'Normal Pattern'],
            'ornithinin in urine' => ['unit' => 'µmol/24h', 'normal' => '< 15 µmol/24h', 'min' => 0, 'max' => 15, 'default' => ''],
            'oxalate 24 h in urine' => ['unit' => 'mg/24h', 'normal' => '10 - 45 mg/24h', 'min' => 10, 'max' => 45, 'default' => ''],
            'oxalate in urine' => ['unit' => 'mg/dL', 'normal' => '1.0 - 4.5 mg/dL', 'min' => 1.0, 'max' => 4.5, 'default' => ''],
            'citrate in urine' => ['unit' => 'mg/24h', 'normal' => '320 - 1240 mg/24h', 'min' => 320, 'max' => 1240, 'default' => ''],
            'metanephrine in 24 her' => ['unit' => 'µg/24h', 'normal' => '< 350 µg/24h', 'min' => 0, 'max' => 350, 'default' => ''],
            'metanephrines in urine' => ['unit' => 'µg/24h', 'normal' => '< 350 µg/24h', 'min' => 0, 'max' => 350, 'default' => ''],
            'nor metanephrin in urine 24 h' => ['unit' => 'µg/24h', 'normal' => '< 600 µg/24h', 'min' => 0, 'max' => 600, 'default' => ''],
            'phynyl metanephrine in urine' => ['unit' => 'µg/24h', 'normal' => '< 350 µg/24h', 'min' => 0, 'max' => 350, 'default' => ''],
            'phynyl metanephrine ni 24 her' => ['unit' => 'µg/24h', 'normal' => '< 350 µg/24h', 'min' => 0, 'max' => 350, 'default' => ''],
            'bilharzial ag in urine' => ['unit' => '-', 'normal' => 'Negative (Non-Reactive)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'legionella antigen in urine' => ['unit' => '-', 'normal' => 'Negative (Non-Reactive)', 'min' => null, 'max' => null, 'default' => 'Negative'],
            'immuno fixation in urine' => ['unit' => '-', 'normal' => 'Normal / No Monoclonal Band Detected', 'min' => null, 'max' => null, 'default' => 'No Monoclonal Band Detected'],
            'protein electrophoresis (urine)' => ['unit' => '-', 'normal' => 'Normal Pattern / No Bence Jones Protein', 'min' => null, 'max' => null, 'default' => 'Normal Pattern'],
            'kappa light chain in urine' => ['unit' => 'mg/L', 'normal' => '< 10 mg/L', 'min' => 0, 'max' => 10, 'default' => ''],
            'lambda light chain in urine' => ['unit' => 'mg/L', 'normal' => '< 5.0 mg/L', 'min' => 0, 'max' => 5.0, 'default' => ''],
            'dna fragmentation for semen' => ['unit' => '%', 'normal' => '< 15 % (Excellent), 15-30% (Fair), > 30% (High DFI)', 'min' => 0, 'max' => 15, 'default' => ''],
            'peroxidase in semen' => ['unit' => '10^6/mL', 'normal' => '< 1.0 x10^6/mL', 'min' => 0, 'max' => 1.0, 'default' => ''],
            'anti sperm abs in semen' => ['unit' => '%', 'normal' => '< 20 % (Negative)', 'min' => 0, 'max' => 20, 'default' => 'Negative'],
            '118 cyclin d1' => ['unit' => '-', 'normal' => 'Negative / Normal Expression', 'min' => null, 'max' => null, 'default' => 'Negative'],
        ];
    }

    /**
     * Resolve standard unit, normal range, and bounds for any test.
     */
    public static function resolve(Test $test): array
    {
        $rawName = trim(str_replace(["\r", "\n"], ' ', $test->name));
        $name = strtolower($rawName);
        $sample = strtolower($test->sample_type ?: '');

        $exacts = self::getKnownExactTests();

        if (isset($exacts[$name])) {
            return $exacts[$name];
        }

        $cleanName = preg_replace('/[^\w\s]/', ' ', $name);
        $cleanName = preg_replace('/\s+/', ' ', trim($cleanName));
        if (isset($exacts[$cleanName])) {
            return $exacts[$cleanName];
        }

        // Microbiology / Cultures & Swabs
        if (str_contains($name, 'c/s') || str_contains($name, 'culture') || str_contains($name, 'مزرعة') || str_contains($name, 'swab') || str_contains($name, 'discharge') || str_contains($name, 'smear')) {
            if (str_contains($name, 'fungus') || str_contains($name, 'fungal')) {
                return [
                    'unit' => '-',
                    'normal' => 'No Fungal Growth after 2-4 weeks of incubation (مزرعة فطريات سلبية)',
                    'min' => null,
                    'max' => null,
                    'default' => 'No Fungal Growth'
                ];
            } elseif (str_contains($name, 't.b.') || str_contains($name, 'tb ') || str_contains($name, 'tuberculosis')) {
                return [
                    'unit' => '-',
                    'normal' => 'No Growth of M. Tuberculosis after 6 weeks (مزرعة درن سلبية)',
                    'min' => null,
                    'max' => null,
                    'default' => 'No Growth of Mycobacterium Tuberculosis'
                ];
            } else {
                return [
                    'unit' => '-',
                    'normal' => 'No Bacterial Growth After 48-72 Hours at 37°C (مزرعة سلبية - لا يوجد نمو بكتيري)',
                    'min' => null,
                    'max' => null,
                    'default' => 'No Bacterial Growth After 48 Hours'
                ];
            }
        }

        // Stains
        if (str_contains($name, 'gram stain') || str_contains($name, 'z.n') || str_contains($name, 'zn ') || str_contains($name, 'zn-') || str_contains($name, 'acid fast') || str_contains($name, 'stain') || str_contains($name, 'صبغة')) {
            return [
                'unit' => '-',
                'normal' => 'Negative / No Microorganisms Seen',
                'min' => null,
                'max' => null,
                'default' => 'Negative (No Acid Fast Bacilli / Microorganisms Seen)'
            ];
        }

        // PCR / Molecular / Genetics
        if (str_contains($name, 'pcr') || str_contains($name, 'dna') || str_contains($name, 'rna') || str_contains($name, 'quantitative pcr') || str_contains($name, 'viral load')) {
            if (str_contains($name, 'quant') || str_contains($name, 'quantitative') || str_contains($name, 'load')) {
                return [
                    'unit' => 'IU/mL',
                    'normal' => 'Target Not Detected (Lower limit of detection: 12 - 15 IU/mL)',
                    'min' => 0,
                    'max' => 15,
                    'default' => 'Target Not Detected (Negative)'
                ];
            } else {
                return [
                    'unit' => '-',
                    'normal' => 'Target Not Detected (Negative)',
                    'min' => null,
                    'max' => null,
                    'default' => 'Target Not Detected (Negative)'
                ];
            }
        }

        if (str_contains($name, 'genotype') || str_contains($name, 'mutation') || str_contains($name, 'karyotype') || str_contains($name, 'deletion') || str_contains($name, 'hla') || str_contains($name, 'factor v') || str_contains($name, 'prothrombin gene') || str_contains($name, 'mthfr')) {
            return [
                'unit' => '-',
                'normal' => 'Normal (No Mutation Detected / Wild Type Normal)',
                'min' => null,
                'max' => null,
                'default' => 'No Mutation Detected (Normal Wild Type)'
            ];
        }

        // Autoantibodies & Antibodies (Anti-*, * Ab, * Abs, * Antibody)
        if (str_contains($name, 'anti-') || str_contains($name, 'anti ') || str_contains($name, ' ab') || str_contains($name, ' abs') || str_contains($name, 'antibody') || str_contains($name, 'antibodies') || str_contains($name, 'autoantibody') || str_contains($name, 'asma') || str_contains($name, 'lkm') || str_contains($name, 'ag')) {
            if (str_contains($name, 'titer') || str_contains($name, 'titre') || str_contains($name, 'i.f.') || str_contains($name, 'if')) {
                return [
                    'unit' => 'Titer',
                    'normal' => 'Negative (< 1:80 or < 1:100)',
                    'min' => null,
                    'max' => null,
                    'default' => 'Negative (< 1:80)'
                ];
            } elseif (str_contains($name, 'igg') || str_contains($name, 'igm') || str_contains($name, 'iga')) {
                return [
                    'unit' => 'RU/mL',
                    'normal' => 'Negative (< 20 RU/mL, Borderline: 20-30, Positive: > 30)',
                    'min' => 0,
                    'max' => 20,
                    'default' => 'Negative (< 20 RU/mL)'
                ];
            } else {
                return [
                    'unit' => 'Index',
                    'normal' => 'Negative (< 1.0 Index / Non-Reactive)',
                    'min' => 0,
                    'max' => 1.0,
                    'default' => 'Negative (< 1.0 Index)'
                ];
            }
        }

        // 24 Hours Urine Tests
        if (str_contains($name, '24h') || str_contains($name, '24 h') || str_contains($name, '24hrs') || str_contains($name, '24 hrs')) {
            if (str_contains($name, 'protein') || str_contains($name, 'albumin')) {
                return [
                    'unit' => 'mg/24h',
                    'normal' => '< 150 mg/24h (Microalbuminuria: 30 - 300 mg/24h)',
                    'min' => 0,
                    'max' => 150,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'creatinine')) {
                return [
                    'unit' => 'g/24h',
                    'normal' => 'Male: 1.0 - 2.0 | Female: 0.8 - 1.8 g/24h',
                    'min' => 0.8,
                    'max' => 2.0,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'calcium')) {
                return [
                    'unit' => 'mg/24h',
                    'normal' => '100 - 300 mg/24h',
                    'min' => 100,
                    'max' => 300,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'uric')) {
                return [
                    'unit' => 'mg/24h',
                    'normal' => '250 - 750 mg/24h',
                    'min' => 250,
                    'max' => 750,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'sodium') || str_contains($name, 'na')) {
                return [
                    'unit' => 'mmol/24h',
                    'normal' => '40 - 220 mmol/24h',
                    'min' => 40,
                    'max' => 220,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'potassium') || str_contains($name, 'k')) {
                return [
                    'unit' => 'mmol/24h',
                    'normal' => '25 - 125 mmol/24h',
                    'min' => 25,
                    'max' => 125,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'phosphorus') || str_contains($name, 'phosphate')) {
                return [
                    'unit' => 'g/24h',
                    'normal' => '0.4 - 1.3 g/24h',
                    'min' => 0.4,
                    'max' => 1.3,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'oxalate')) {
                return [
                    'unit' => 'mg/24h',
                    'normal' => '10 - 45 mg/24h',
                    'min' => 10,
                    'max' => 45,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'citrate')) {
                return [
                    'unit' => 'mg/24h',
                    'normal' => '320 - 1240 mg/24h',
                    'min' => 320,
                    'max' => 1240,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'metanephrine') || str_contains($name, 'catecholamine') || str_contains($name, 'adrenaline') || str_contains($name, 'noradrenaline') || str_contains($name, 'dopamine')) {
                return [
                    'unit' => 'µg/24h',
                    'normal' => '< 350 µg/24h',
                    'min' => 0,
                    'max' => 350,
                    'default' => ''
                ];
            } else {
                return [
                    'unit' => 'mg/24h',
                    'normal' => 'Normal 24h Excretion Range',
                    'min' => null,
                    'max' => null,
                    'default' => ''
                ];
            }
        }

        // Body Fluids
        if (str_contains($sample, 'fluid') || str_contains($sample, 'csf') || str_contains($name, 'fluid') || str_contains($name, 'csf') || str_contains($name, 'a-fluid') || str_contains($name, 'p.fluid') || str_contains($name, 'sy- fluid')) {
            if (str_contains($name, 'ada') || str_contains($name, 'adenosine deaminase')) {
                return [
                    'unit' => 'U/L',
                    'normal' => '< 30 U/L (Negative for TB, > 40 U/L highly suggestive of TB)',
                    'min' => 0,
                    'max' => 30,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'ldh')) {
                return [
                    'unit' => 'U/L',
                    'normal' => '< 200 U/L (Transudate < 200, Exudate > 200)',
                    'min' => 0,
                    'max' => 200,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'protein') || str_contains($name, 'albumin')) {
                return [
                    'unit' => 'g/dL',
                    'normal' => '< 3.0 g/dL (Transudate < 3.0, Exudate >= 3.0)',
                    'min' => 0,
                    'max' => 3.0,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'glucose')) {
                return [
                    'unit' => 'mg/dL',
                    'normal' => '60 - 80 mg/dL (or > 60% of blood glucose)',
                    'min' => 60,
                    'max' => 80,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'chloride')) {
                return [
                    'unit' => 'mmol/L',
                    'normal' => '118 - 132 mmol/L (CSF)',
                    'min' => 118,
                    'max' => 132,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'creatinine')) {
                return [
                    'unit' => 'mg/dL',
                    'normal' => '0.5 - 1.2 mg/dL',
                    'min' => 0.5,
                    'max' => 1.2,
                    'default' => ''
                ];
            } elseif (str_contains($name, 'zinc') || str_contains($name, 'zn')) {
                return [
                    'unit' => 'µg/dL',
                    'normal' => '10 - 50 µg/dL',
                    'min' => 10,
                    'max' => 50,
                    'default' => ''
                ];
            } else {
                return [
                    'unit' => 'mg/dL',
                    'normal' => 'Within Normal Body Fluid Limits',
                    'min' => null,
                    'max' => null,
                    'default' => ''
                ];
            }
        }

        // General Enzymes (*ase)
        if (str_ends_with($name, 'ase') || str_contains($name, ' kinase') || str_contains($name, ' phosphatase') || str_contains($name, ' dehydrogenase') || str_contains($name, ' transferase')) {
            return [
                'unit' => 'U/L',
                'normal' => 'Normal Enzymatic Activity Limit',
                'min' => null,
                'max' => null,
                'default' => ''
            ];
        }

        // Ratios / Indices
        if (str_contains($name, 'ratio') || str_contains($name, 'index') || str_contains($name, 'titer')) {
            return [
                'unit' => 'Ratio',
                'normal' => 'Normal Reference Ratio',
                'min' => null,
                'max' => null,
                'default' => ''
            ];
        }

        if (str_contains($name, 'level') || str_contains($name, 'serum')) {
            return [
                'unit' => 'ng/mL',
                'normal' => 'Normal Clinical Range',
                'min' => null,
                'max' => null,
                'default' => ''
            ];
        }

        return [
            'unit' => '-',
            'normal' => 'Normal',
            'min' => null,
            'max' => null,
            'default' => 'Normal'
        ];
    }
}
