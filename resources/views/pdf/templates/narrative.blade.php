@foreach($vt->test->parameters as $param)
    @php
        $result = $visit->results->where('visit_test_id', $vt->id)->where('test_parameter_id', $param->id)->first();
        $val = $result ? $result->result_value : '';
    @endphp
    
    <div style="margin-bottom: 12px; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 12px; background-color: #f8fafc;">
        <div style="color: #0f766e; margin-bottom: 6px; font-weight: bold; font-size: 11px; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px;">
            {{ $param->name }}
            @if($param->arabic_name)
                <span style="font-size: 9px; color: #64748b;">({{ $param->arabic_name }})</span>
            @endif
        </div>
        <div style="font-size: 10.5px; line-height: 1.6; color: #1e293b; white-space: pre-line;">
            {!! nl2br(e($val ?: 'No report description entered.')) !!}
        </div>
    </div>
@endforeach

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
