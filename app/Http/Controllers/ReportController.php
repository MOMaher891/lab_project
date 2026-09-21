<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function generatePDF(Visit $visit)
    {
        $visit->load('patient', 'visitTests.test.parameters', 'visitTests.results.parameter', 'results');
        
        $labNameEn = Setting::get('lab_name_en', 'Al-Rahman Lab');
        $labNameAr = Setting::get('lab_name_ar', 'معمل الرحمن');
        $managementInfo = Setting::get('management_info', 'د. ماهر محمد');
        $phoneInquiries = Setting::get('phone_inquiries', '');
        $phoneHomeVisits = Setting::get('phone_home_visits', '');
        $logo = Setting::get('lab_logo');
        $signature = Setting::get('digital_signature');
        $disclaimer = Setting::get('disclaimer_notes', 'نتائج التحاليل الطبية مخصصة للاستخدام الطبي السريري بواسطة الطبيب المعالج. جميع الفحوصات تمت وفقاً لأعلى معايير الجودة ومراقبة الدقة.');

        $html = view('pdf.report', compact(
            'visit', 
            'labNameEn', 
            'labNameAr', 
            'managementInfo',
            'phoneInquiries',
            'phoneHomeVisits',
            'logo', 
            'signature', 
            'disclaimer'
        ))->render();

        if (class_exists(\ArPHP\I18N\Arabic::class)) {
            $arabic = new \ArPHP\I18N\Arabic();
            $p = $arabic->arIdentify($html);
            for ($i = count($p) - 1; $i >= 0; $i -= 2) {
                $utf8ar = $arabic->utf8Glyphs(substr($html, $p[$i - 1], $p[$i] - $p[$i - 1]));
                $html = substr_replace($html, $utf8ar, $p[$i - 1], $p[$i] - $p[$i - 1]);
            }
        }

        $pdf = Pdf::loadHTML($html)
            ->setPaper('a4', 'portrait')
            ->setOption(['defaultFont' => 'DejaVu Sans']);

        return $pdf->stream('Report-' . $visit->id . '.pdf');
    }
}
