@php
    $micro = is_array($vt->microbiology_info) ? $vt->microbiology_info : (json_decode($vt->microbiology_info, true) ?: []);
    $antibiotics = $micro['antibiotics'] ?? [];
    // Filter out rows where antibiotic name is blank
    if (is_array($antibiotics)) {
        $antibiotics = array_filter($antibiotics, function($ab) {
            return !empty(trim($ab['name'] ?? ''));
        });
    } else {
        $antibiotics = [];
    }
@endphp

<!-- Specimen & Culture Summary Card -->
<table style="width: 100%; border-collapse: collapse; margin-bottom: 10px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px;">
    <tr>
        <td style="padding: 6px 10px; font-size: 9.5px; border: 1px solid #e2e8f0; width: 25%; font-weight: bold; background-color: #f1f5f9; color: #475569;">
            Specimen Source
        </td>
        <td style="padding: 6px 10px; font-size: 10px; border: 1px solid #e2e8f0; width: 25%; font-weight: 600; color: #0f172a;">
            {{ !empty($micro['sample_source']) ? $micro['sample_source'] : ($vt->test->sample_type ?: 'Not Specified') }}
        </td>
        <td style="padding: 6px 10px; font-size: 9.5px; border: 1px solid #e2e8f0; width: 25%; font-weight: bold; background-color: #f1f5f9; color: #475569;">
            Colony Count
        </td>
        <td style="padding: 6px 10px; font-size: 10px; border: 1px solid #e2e8f0; width: 25%; font-weight: 600; color: #0f172a;">
            {{ !empty($micro['colony_count']) ? $micro['colony_count'] : 'N/A' }}
        </td>
    </tr>
    <tr>
        <td style="padding: 6px 10px; font-size: 9.5px; border: 1px solid #e2e8f0; font-weight: bold; background-color: #f1f5f9; color: #475569;">
            Organism(s) Isolated
        </td>
        <td style="padding: 6px 10px; font-size: 10px; border: 1px solid #e2e8f0; font-weight: bold; color: #0f766e; font-style: italic;">
            {{ !empty($micro['organisms']) ? $micro['organisms'] : 'None Isolated' }}
        </td>
        <td style="padding: 6px 10px; font-size: 9.5px; border: 1px solid #e2e8f0; font-weight: bold; background-color: #f1f5f9; color: #475569;">
            Culture Result
        </td>
        <td style="padding: 6px 10px; font-size: 10px; border: 1px solid #e2e8f0; font-weight: 600; color: #0f172a;">
            {{ !empty($micro['culture_result']) ? $micro['culture_result'] : 'No Growth After 48 Hours' }}
        </td>
    </tr>
</table>

<!-- Antibiotic Susceptibility Table -->
@if(count($antibiotics) > 0)
    <div style="font-size: 10px; font-weight: bold; color: #0f766e; margin-top: 10px; margin-bottom: 5px; text-transform: uppercase;">
        Antibiotic Susceptibility Profile (حساسية المضادات الحيوية)
    </div>
    
    <table class="results-table">
        <thead>
            <tr>
                <th style="width: 45%;">Antibiotic Name</th>
                <th style="width: 30%; text-align: center;">Susceptibility Result</th>
                <th style="width: 25%; text-align: center;">Zone Diameter</th>
            </tr>
        </thead>
        <tbody>
            @foreach($antibiotics as $ab)
                @php
                    $sus = $ab['susceptibility'] ?? '';
                    $susText = '-';
                    $susStyle = '';
                    if ($sus === 'S') {
                        $susText = 'Sensitive (S) - حساس';
                        $susStyle = 'background-color: #dcfce7; color: #15803d; font-weight: bold; padding: 2px 6px; border-radius: 3px; border: 1px solid #bbf7d0; display: inline-block;';
                    } elseif ($sus === 'I') {
                        $susText = 'Intermediate (I) - متوسط';
                        $susStyle = 'background-color: #fef3c7; color: #b45309; font-weight: bold; padding: 2px 6px; border-radius: 3px; border: 1px solid #fde68a; display: inline-block;';
                    } elseif ($sus === 'R') {
                        $susText = 'Resistant (R) - مقاوم';
                        $susStyle = 'background-color: #fee2e2; color: #b91c1c; font-weight: bold; padding: 2px 6px; border-radius: 3px; border: 1px solid #fecaca; display: inline-block;';
                    }
                @endphp
                <tr>
                    <td><strong>{{ $ab['name'] ?? '-' }}</strong></td>
                    <td style="text-align: center;">
                        <span style="{{ $susStyle }}">{{ $susText }}</span>
                    </td>
                    <td style="text-align: center; color: #475569;">{{ !empty($ab['zone']) ? $ab['zone'] : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- Doctor Notes & Diagnostic Conclusion -->
@if($vt->doctor_notes || $vt->custom_diagnosis)
    <div style="margin-top: 6px; margin-bottom: 12px;">
        @if($vt->doctor_notes)
            <div class="doctor-notes-card">
                <span class="box-title">Clinical Notes & Recommendations (ملاحظات وتوصيات التقرير):</span>
                <div style="line-height: 1.4;">{{ $vt->doctor_notes }}</div>
            </div>
        @endif

        @if($vt->custom_diagnosis)
            <div class="doctor-diagnosis-card">
                <span class="box-title">Conclusion & Final Diagnosis (التشخيص النهائي والاستنتاج):</span>
                <div style="line-height: 1.4; font-weight: 600;">{{ $vt->custom_diagnosis }}</div>
            </div>
        @endif
    </div>
@endif
