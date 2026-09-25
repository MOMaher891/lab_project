<!DOCTYPE html>
<html dir="ltr">

<head>
    <meta charset="utf-8">
    <title>Lab Report #{{ $visit->visit_code ?: $visit->id }}</title>
    <style>
        @page {
            margin: 12mm 10mm 15mm 10mm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.4;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* Header Styles */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .lab-brand-en {
            font-size: 18px;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .lab-brand-ar {
            font-size: 19px;
            font-weight: bold;
            color: #0f172a;
        }

        .lab-subtitle {
            font-size: 9px;
            color: #64748b;
            margin-top: 2px;
            font-weight: 500;
        }

        .lab-contact-info {
            font-size: 8.5px;
            color: #475569;
            margin-top: 3px;
            line-height: 1.3;
        }

        .logo-img {
            max-height: 65px;
            max-width: 110px;
        }

        .logo-placeholder {
            display: inline-block;
            background-color: #0f766e;
            color: #ffffff;
            font-weight: bold;
            font-size: 20px;
            width: 50px;
            height: 50px;
            line-height: 50px;
            text-align: center;
            border-radius: 10px;
        }

        .header-divider {
            height: 3px;
            background-color: #0f766e;
            margin-bottom: 12px;
            border-radius: 2px;
        }

        /* Patient Info Card */
        .patient-card {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .patient-card td {
            padding: 6px 10px;
            font-size: 10px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .patient-card .label {
            color: #475569;
            font-weight: bold;
            width: 16%;
            background-color: #f1f5f9;
        }

        .patient-card .value {
            color: #0f172a;
            font-weight: 600;
            width: 34%;
        }

        .patient-name-val {
            font-size: 11px;
            font-weight: bold;
            color: #0f766e;
        }

        .visit-code-badge {
            display: inline-block;
            background-color: #0f766e;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 3px;
        }

        /* Section Headings */
        .test-section-header {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            margin-bottom: 6px;
            background-color: #f1f5f9;
            border-left: 4px solid #0f766e;
        }

        .test-section-header td {
            padding: 6px 10px;
            vertical-align: middle;
        }

        .test-title-en {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }

        .test-title-ar {
            font-size: 11px;
            color: #475569;
            font-weight: normal;
        }

        .test-meta-badge {
            font-size: 8.5px;
            color: #0f766e;
            font-weight: bold;
            background-color: #ccfbf1;
            padding: 2px 6px;
            border-radius: 3px;
            border: 1px solid #99f6e4;
        }

        /* Standard Results Table */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .results-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 6px 8px;
            border: 1px solid #0f766e;
            text-align: left;
        }

        .results-table td {
            padding: 6px 8px;
            font-size: 10px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .results-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .param-name {
            font-weight: bold;
            color: #1e293b;
        }

        .param-comment-box {
            font-size: 8.5px;
            color: #475569;
            margin-top: 2px;
            font-style: italic;
        }

        .result-val {
            font-weight: bold;
            font-size: 11px;
            color: #0f172a;
        }

        .result-abnormal {
            color: #b91c1c;
            font-weight: bold;
            background-color: #fee2e2;
            padding: 2px 5px;
            border-radius: 3px;
            display: inline-block;
            border: 1px solid #fecaca;
        }

        .flag-high {
            color: #b91c1c;
            font-weight: bold;
            font-size: 8.5px;
        }

        .flag-low {
            color: #2563eb;
            font-weight: bold;
            font-size: 8.5px;
        }

        .flag-normal {
            color: #16a34a;
            font-weight: 500;
            font-size: 8.5px;
        }

        /* Doctor Notes & Diagnosis Boxes */
        .doctor-box {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            margin-bottom: 10px;
        }

        .doctor-notes-card {
            background-color: #f0fdfa;
            border: 1px solid #99f6e4;
            border-left: 3px solid #0d9488;
            padding: 7px 10px;
            border-radius: 4px;
            font-size: 9.5px;
            color: #134e4a;
            margin-bottom: 6px;
        }

        .doctor-diagnosis-card {
            background-color: #eef2ff;
            border: 1px solid #c7d2fe;
            border-left: 3px solid #4f46e5;
            padding: 7px 10px;
            border-radius: 4px;
            font-size: 9.5px;
            color: #312e81;
            margin-bottom: 6px;
        }

        .box-title {
            font-weight: bold;
            font-size: 9.5px;
            text-transform: uppercase;
            margin-bottom: 3px;
            display: block;
        }

        /* Footer & Signatures */
        .footer-wrapper {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
        }

        .footer-wrapper td {
            vertical-align: top;
            padding: 0;
        }

        .auth-seal {
            border: 1px dashed #cbd5e1;
            background-color: #f8fafc;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 8.5px;
            color: #64748b;
            line-height: 1.4;
        }

        .signature-box {
            text-align: right;
            padding-right: 15px;
        }

        .signature-box .doctor-title {
            font-size: 10px;
            font-weight: bold;
            color: #0f172a;
        }

        .signature-box .doctor-name {
            font-size: 11px;
            font-weight: bold;
            color: #0f766e;
            margin-top: 2px;
        }

        .signature-container {
            margin-top: 6px;
        }

        .signature-label {
            font-size: 11px;
            font-weight: bold;
            color: #475569;
            vertical-align: middle;
            display: inline-block;
            margin-right: 6px;
        }

        .signature-img {
            height: 70px;
            width: auto;
            max-width: 250px;
            vertical-align: middle;
            display: inline-block;
            margin-top: 2px;
        }

        .bottom-disclaimer {
            margin-top: 15px;
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            line-height: 1.3;
        }
    </style>
</head>

<body>

    <!-- Header Section -->
    <table class="header-table">
        <tr>
            <!-- Left Branding (English) -->
            <td style="width: 42%; text-align: left;">
                <div class="lab-brand-en">{{ $labNameEn }}</div>
                <div class="lab-subtitle">CLINICAL LABORATORY & DIAGNOSTIC CENTER</div>
                <div class="lab-contact-info">
                    @if($phoneInquiries) Tel: {{ $phoneInquiries }} @endif
                    @if($phoneHomeVisits) | Hotline: {{ $phoneHomeVisits }} @endif
                </div>
            </td>

            <!-- Center Logo -->
            <td style="width: 16%; text-align: center;">
                @if($logo && file_exists(public_path('storage/' . $logo)))
                <img src="{{ public_path('storage/' . $logo) }}" class="logo-img">
                @else
                <div class="logo-placeholder">LAB</div>
                @endif
            </td>

            <!-- Right Branding (Arabic) -->
            <td style="width: 42%; text-align: right;">
                <div class="lab-brand-ar">{{ $labNameAr }}</div>
                <div class="lab-subtitle">معمل تحاليل طبية وفحوصات تشخيصية شاملة</div>
                <div class="lab-contact-info">
                    إشراف وإدارة: {{ $managementInfo }}
                </div>
            </td>
        </tr>
    </table>

    <div class="header-divider"></div>

    <!-- Patient & Visit Card -->
    <table class="patient-card">
        <tr>
            <td class="label">Patient Name</td>
            <td class="value">
                <span class="patient-name-val">{{ $visit->patient->name }}</span>
            </td>
            <td class="label">Visit ID / Code</td>
            <td class="value">
                <span class="visit-code-badge">{{ $visit->visit_code ?: '#' . $visit->id }}</span>
            </td>
        </tr>
        <tr>
            <td class="label">Age / Sex</td>
            <td class="value">
                {{ $visit->patient->age }} {{ strtolower($visit->patient->age_unit) === 'years' ? 'Years' : (strtolower($visit->patient->age_unit) === 'months' ? 'Months' : 'Days') }} /
                {{ strtolower($visit->patient->gender) === 'male' ? 'Male (ذكر)' : 'Female (أنثى)' }}
            </td>
            <td class="label">Date & Time</td>
            <td class="value">
                {{ $visit->created_at->format('Y-m-d H:i') }}
            </td>
        </tr>
        <tr>
            <td class="label">Phone / File</td>
            <td class="value">
                {{ $visit->patient->phone ?: 'N/A' }}
            </td>
            <td class="label">Referred By</td>
            <td class="value">
                {{ $managementInfo }}
            </td>
        </tr>
    </table>

    <!-- Tests Results Loop -->
    @foreach($visit->visitTests as $vt)
    <!-- Test Header Bar -->
    <table class="test-section-header">
        <tr>
            <td style="text-align: left;">
                <span class="test-title-en">{{ $vt->test->name }}</span>
                @if($vt->test->arabic_name)
                <span class="test-title-ar">({{ $vt->test->arabic_name }})</span>
                @endif
            </td>
            <td style="text-align: right; width: 30%;">
                @if($vt->test->sample_type)
                <span class="test-meta-badge">Sample: {{ $vt->test->sample_type }}</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- Specific Template -->
    @if($vt->test->template_type === 'microbiology')
    @include('pdf.templates.microbiology', ['vt' => $vt, 'visit' => $visit])
    @elseif($vt->test->template_type === 'narrative')
    @include('pdf.templates.narrative', ['vt' => $vt, 'visit' => $visit])
    @else
    @include('pdf.templates.standard', ['vt' => $vt, 'visit' => $visit])
    @endif
    @endforeach

    <!-- Footer & Doctor Signature Section -->
    <table class="footer-wrapper">
        <tr>
            <!-- Electronic Verification Seal -->
            <td style="width: 55%;">
                <div class="auth-seal">
                    <strong>Electronic Report Verification:</strong><br>
                    This laboratory report has been digitally approved, reviewed, and finalized by authorized clinical consultants.
                </div>
            </td>

            <!-- Signature & Management Approval -->
            <td style="width: 45%;">
                <div class="signature-box">
                    <div class="doctor-title">Medical Consultant / Consultant Pathologist</div>
                    <div class="doctor-name">{{ $managementInfo }}</div>
                    @if($signature && file_exists(public_path('storage/' . $signature)))
                    <div class="signature-container">
                        <span class="signature-label">Signature :</span>
                        <img src="{{ public_path('storage/' . $signature) }}" class="signature-img" style="height: 70px; width: auto; vertical-align: middle;">
                    </div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- Disclaimer -->
    <div class="bottom-disclaimer">
        <p style="margin: 0 0 3px 0;">{{ $disclaimer }}</p>
        <p style="margin: 0;">{{ $labNameEn }} - LIMS Diagnostic System | Printed: {{ now()->format('Y-m-d H:i') }}</p>
    </div>

</body>

</html>