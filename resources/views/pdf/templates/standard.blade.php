<table class="results-table">
    <thead>
        <tr>
            <th style="width: 32%;">Test Parameter</th>
            <th style="width: 18%; text-align: center;">Result</th>
            <th style="width: 12%; text-align: center;">Flag</th>
            <th style="width: 14%;">Unit</th>
            <th style="width: 24%;">Reference Range</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vt->test->parameters as $param)
            @php
                $result = $visit->results->where('visit_test_id', $vt->id)->where('test_parameter_id', $param->id)->first();
                $val = $result ? $result->result_value : '';
                $isAbnormal = $result ? $result->is_abnormal : false;
                $comment = $result ? $result->comment : '';

                // Calculate Flag indicator
                $flagText = 'Normal';
                $flagClass = 'flag-normal';
                if ($val !== '' && $val !== null && is_numeric($val) && $param->min_value !== null && $param->max_value !== null) {
                    $numVal = (float)$val;
                    if ($numVal > (float)$param->max_value) {
                        $flagText = 'HIGH *';
                        $flagClass = 'flag-high';
                    } elseif ($numVal < (float)$param->min_value) {
                        $flagText = 'LOW *';
                        $flagClass = 'flag-low';
                    }
                } elseif ($isAbnormal) {
                    $flagText = 'Abnormal *';
                    $flagClass = 'flag-high';
                }
            @endphp
            <tr>
                <!-- Parameter Name & Comment -->
                <td>
                    <span class="param-name">{{ $param->name }}</span>
                    @if($param->arabic_name)
                        <span style="font-size: 8.5px; color: #64748b;"> ({{ $param->arabic_name }})</span>
                    @endif
                    @if($comment)
                        <div class="param-comment-box">
                            <strong>Note:</strong> {{ $comment }}
                        </div>
                    @endif
                </td>

                <!-- Result Value -->
                <td style="text-align: center;">
                    @if($isAbnormal || $flagText !== 'Normal')
                        <span class="result-abnormal">{{ $val ?: '-' }}</span>
                    @else
                        <span class="result-val">{{ $val ?: '-' }}</span>
                    @endif
                </td>

                <!-- Flag -->
                <td style="text-align: center;">
                    <span class="{{ $flagClass }}">{{ $val ? $flagText : '-' }}</span>
                </td>

                <!-- Unit -->
                <td>
                    <span style="color: #475569; font-weight: 500;">{{ $param->unit ?: '-' }}</span>
                </td>

                <!-- Reference Range -->
                <td>
                    <span style="color: #334155;">
                        @if($param->normal_range_text)
                            {{ $param->normal_range_text }}
                        @elseif($param->min_value !== null || $param->max_value !== null)
                            {{ $param->min_value ?? '0' }} - {{ $param->max_value ?? '∞' }}
                        @else
                            -
                        @endif
                    </span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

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
