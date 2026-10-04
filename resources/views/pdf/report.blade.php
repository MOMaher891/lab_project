<!DOCTYPE html>
<html dir="ltr">

<head>
    <meta charset="utf-8">
    <title>Lab Report #{{ $visit->visit_code ?: $visit->id }}</title>
    <style>
        @page {
            margin: 5mm 8mm 45mm 8mm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #1e293b;
            line-height: 1.35;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* Header Styles */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .lab-brand-en {
            font-size: 15px;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .lab-brand-ar {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
        }

        .lab-subtitle {
            font-size: 8.5px;
            color: #64748b;
            margin-top: 1px;
            font-weight: 500;
        }

        .lab-contact-info {
            font-size: 8px;
            color: #475569;
            margin-top: 1px;
            line-height: 1.2;
        }

        .logo-img {
            max-height: 48px;
            max-width: 90px;
        }

        .logo-placeholder {
            display: inline-block;
            background-color: #0f766e;
            color: #ffffff;
            font-weight: bold;
            font-size: 16px;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 6px;
        }

        .header-divider {
            height: 2px;
            background-color: #0f766e;
            margin-bottom: 5px;
            border-radius: 2px;
        }

        /* Patient Info Card */
        .patient-card {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }

        .patient-card td {
            padding: 3.5px 6px;
            font-size: 9.5px;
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
            padding: 1px 5px;
            border-radius: 3px;
        }

        /* Section Headings */
        .test-section-header {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 3px;
            background-color: #f1f5f9;
            border-left: 3px solid #0f766e;
        }

        .test-section-header td {
            padding: 3.5px 6px;
            vertical-align: middle;
        }

        .test-title-en {
            font-size: 12.5px;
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
            padding: 1px 4px;
            border-radius: 3px;
            border: 1px solid #99f6e4;
        }

        /* Standard Results Table (Enlarged and optimized) */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .results-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 4px 7px;
            border: 1px solid #0f766e;
            text-align: left;
        }

        .results-table td {
            padding: 3.5px 7px;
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
            font-size: 10px;
        }

        .param-comment-box {
            font-size: 8px;
            color: #475569;
            margin-top: 1px;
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
            padding: 1px 4px;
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
            margin-top: 4px;
            margin-bottom: 5px;
        }

        .doctor-notes-card {
            background-color: #f0fdfa;
            border: 1px solid #99f6e4;
            border-left: 3px solid #0d9488;
            padding: 4px 6px;
            border-radius: 4px;
            font-size: 8.5px;
            color: #134e4a;
            margin-bottom: 3px;
        }

        .doctor-diagnosis-card {
            background-color: #eef2ff;
            border: 1px solid #c7d2fe;
            border-left: 3px solid #4f46e5;
            padding: 4px 6px;
            border-radius: 4px;
            font-size: 8.5px;
            color: #312e81;
            margin-bottom: 3px;
        }

        .box-title {
            font-weight: bold;
            font-size: 8.5px;
            text-transform: uppercase;
            margin-bottom: 1px;
            display: block;
        }

        /* Under-Table Approval & Verification Row */
        .under-table-approval {
            margin-top: 4px;
            margin-bottom: 4px;
            width: 100%;
            page-break-inside: avoid;
        }

        .auth-seal {
            border: 1px dashed #cbd5e1;
            background-color: #f8fafc;
            padding: 4px 7px;
            border-radius: 4px;
            font-size: 7.5px;
            color: #64748b;
            line-height: 1.25;
            width: 88%;
        }

        .doctor-approval-box {
            text-align: right;
            padding-right: 4px;
        }

        .doctor-approval-box .doctor-title {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
        }

        .doctor-approval-box .doctor-name {
            font-size: 13.5px;
            font-weight: bold;
            color: #0f766e;
            margin-top: 2px;
        }

        /* Fixed Bottom Signature (Above Disclaimer) */
        .fixed-signature-container {
            position: fixed;
            bottom: -28mm;
            left: 0px;
            right: 0px;
            height: 43mm;
        }

        .bottom-signature-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signature-container {
            display: inline-block;
            text-align: right;
        }

        .signature-label {
            font-size: 16px;
            font-weight: bold;
            color: #475569;
            vertical-align: middle;
            display: inline-block;
            margin-right: 8px;
        }

        .signature-img {
            height: 160px;
            max-height: 180px;
            width: auto;
            max-width: 450px;
            vertical-align: middle;
            display: inline-block;
        }

        /* Fixed Bottom Disclaimer (Always visible at the absolute bottom of page) */
        .bottom-disclaimer {
            position: fixed;
            bottom: -33mm;
            left: 0px;
            right: 0px;
            border-top: 1px solid #cbd5e1;
            padding-top: 2px;
            text-align: center;
            font-size: 7.5px;
            color: #94a3b8;
            line-height: 1.2;
        }
    </style>
</head>

<body>

    <!-- Fixed Bottom Signature -->
    <div class="fixed-signature-container">
        @php
            $signaturePath = null;
            if ($signature) {
                if (file_exists(storage_path('app/public/' . $signature))) {
                    $signaturePath = storage_path('app/public/' . $signature);
                } elseif (file_exists(public_path('storage/' . $signature))) {
                    $signaturePath = public_path('storage/' . $signature);
                }
            }
        @endphp

        <table class="bottom-signature-table">
            <tr>
                <td style="width: 40%;"></td>
                <td style="width: 60%; text-align: right; vertical-align: middle;">
                    @if($signaturePath)
                    <div class="signature-container">
                        <span class="signature-label">Signature :</span>
                        <img src="{{ $signaturePath }}" class="signature-img">
                    </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- Fixed Bottom Page Disclaimer -->
    <div class="bottom-disclaimer">
        <p style="margin: 0 0 2px 0;">{{ $disclaimer }}</p>
        <p style="margin: 0;">{{ $labNameEn }} - LIMS Diagnostic System | Printed: {{ now()->format('Y-m-d H:i') }}</p>
    </div>

    <!-- Group tests: Multi-parameter tests each get their own page; single-parameter tests are combined onto shared pages -->
    @php
    $pageGroups = [];
    $currentSingleGroup = [];
    $currentCount = 0;
    $maxSinglePerPage = 8;

    foreach ($visit->visitTests as $vt) {
    $paramCount = $vt->test->parameters ? $vt->test->parameters->count() : 0;
    $isMulti = ($vt->test->template_type !== 'standard') || ($paramCount > 1);

    if ($isMulti) {
    if (!empty($currentSingleGroup)) {
    $pageGroups[] = $currentSingleGroup;
    $currentSingleGroup = [];
    $currentCount = 0;
    }
    $pageGroups[] = [$vt];
    } else {
    if ($currentCount >= $maxSinglePerPage) {
    $pageGroups[] = $currentSingleGroup;
    $currentSingleGroup = [];
    $currentCount = 0;
    }
    $currentSingleGroup[] = $vt;
    $currentCount++;
    }
    }

    if (!empty($currentSingleGroup)) {
    $pageGroups[] = $currentSingleGroup;
    }
    @endphp

    <!-- Render Page Groups -->
    @foreach($pageGroups as $groupIndex => $groupTests)
    <div class="test-page-wrapper" style="@if(!$loop->last) page-break-after: always; @endif">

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
                    @php
                    $logoPath = null;
                    if ($logo) {
                    if (file_exists(storage_path('app/public/' . $logo))) {
                    $logoPath = storage_path('app/public/' . $logo);
                    } elseif (file_exists(public_path('storage/' . $logo))) {
                    $logoPath = public_path('storage/' . $logo);
                    }
                    }
                    @endphp
                    @if($logoPath)
                    <img src="{{ $logoPath }}" class="logo-img">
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

        <!-- Tests in this page -->
        @foreach($groupTests as $vt)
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

        <!-- Doctor Approval & Electronic Verification Section (Directly below the table) -->
        <div class="under-table-approval">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <!-- Electronic Verification Seal (Left) -->
                    <td style="width: 48%; vertical-align: top;">
                        <div class="auth-seal">
                            <strong>Electronic Report Verification:</strong><br>
                            This laboratory report has been digitally approved, reviewed, and finalized by authorized clinical consultants.
                        </div>
                    </td>

                    <!-- Doctor Title & Name (Right) -->
                    <td style="width: 52%; vertical-align: top; text-align: right;">
                        <div class="doctor-approval-box">
                            <div class="doctor-title">Medical Consultant / Consultant Pathologist</div>
                            <div class="doctor-name">{{ $managementInfo }}</div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

    </div>
    @endforeach

</body>

</html>