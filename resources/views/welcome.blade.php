@php
$offers = \App\Models\Offer::where('is_active', true)->where('end_date', '>=', today())->orderBy('end_date', 'asc')->take(6)->get();
$tests = \App\Models\Test::where('is_active', true)->get();
$labNameAr = \App\Models\Setting::get('lab_name_ar', 'معمل الرحمن للتحاليل الطبية');
$labNameEn = \App\Models\Setting::get('lab_name_en', 'Al-Rahman Lab');
$phoneInquiries = \App\Models\Setting::get('phone_inquiries', '01146788020');
$phoneHomeVisits = \App\Models\Setting::get('phone_home_visits', '01146788020');
$managementInfo = \App\Models\Setting::get('management_info', 'د. ماهر محمد');
$labAddress = \App\Models\Setting::get('lab_address', 'الخصوص - شارع الخصوص العمومي، محافظة القليوبية');
$workingHoursSatThu = \App\Models\Setting::get('working_hours_sat_thu', '09:00 AM - 11:00 PM');
$workingHoursFriday = \App\Models\Setting::get('working_hours_friday', '02:00 PM - 10:00 PM');
$seoTitle = \App\Models\Setting::get('seo_title', 'معمل الرحمن للتحاليل الطبية - الخصوص | دقة وسرعة في النتائج وزيارات منزلية');
$seoDescription = \App\Models\Setting::get('seo_description', 'معمل الرحمن للتحاليل الطبية بالخصوص - أفضل معمل تحاليل طبية في الخصوص والقليوبية تحت إشراف نخبة من الأطباء المتخصصين. نتائج دقيقة، باقات تحاليل شاملة، وسحب عينات وزيارات منزلية مجانية.');
$seoKeywords = \App\Models\Setting::get('seo_keywords', 'معمل الرحمن للتحاليل الطبية, معمل الرحمن الخصوص, معمل تحاليل في الخصوص, معمل الرحمن, معامل الخصوص, تحاليل طبية الخصوص, تحاليل دم الخصوص, زيارات منزلية للتحاليل بالخصوص, دكتور تحاليل الخصوص, باقات تحاليل الخصوص');
$googleSiteVerification = \App\Models\Setting::get('google_site_verification', '');
$labLogo = \App\Models\Setting::get('lab_logo');
$ogImageUrl = $labLogo ? asset('storage/' . $labLogo) : asset('images/lab_hero_banner.png');

$medicalBusinessSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'MedicalBusiness',
    'name' => 'معمل الرحمن للتحاليل الطبية',
    'alternateName' => ['معمل الرحمن الخصوص', 'معمل الرحمن', 'Al-Rahman Medical Laboratory'],
    'image' => $ogImageUrl,
    'url' => url('/'),
    'telephone' => $phoneInquiries,
    'priceRange' => '$$',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $labAddress,
        'addressLocality' => 'الخصوص',
        'addressRegion' => 'القليوبية',
        'postalCode' => '13725',
        'addressCountry' => 'EG',
    ],
    'geo' => [
        '@type' => 'GeoCoordinates',
        'latitude' => 30.1650,
        'longitude' => 31.3325,
    ],
    'openingHoursSpecification' => [
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
            'opens' => '09:00',
            'closes' => '23:00',
        ],
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => 'Friday',
            'opens' => '14:00',
            'closes' => '22:00',
        ],
    ],
    'areaServed' => [
        ['@type' => 'Place', 'name' => 'الخصوص'],
        ['@type' => 'Place', 'name' => 'المرج'],
        ['@type' => 'Place', 'name' => 'عزبة النخل'],
        ['@type' => 'Place', 'name' => 'محافظة القليوبية'],
    ],
    'medicalSpecialty' => 'Pathology',
    'description' => $seoDescription,
];

$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'أين يقع معمل الرحمن للتحاليل الطبية بالخصوص؟',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'يقع معمل الرحمن في ' . $labAddress . '، ويقدم خدماته لسكان الخصوص والمناطق المجاورة بأعلى دقة وأحدث الأجهزة.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'هل يوفر معمل الرحمن بالخصوص خدمة الزيارات المنزلية وسحب العينات؟',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'نعم، يوفر معمل الرحمن بالخصوص خدمة سحب العينات والزيارات المنزلية المجانية لكبار السن وجميع المرضى داخل نطاق الخصوص عبر الاتصال أو الواتساب على الرقم ' . $phoneHomeVisits . '.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'ما هي مواعيد عمل معمل الرحمن في الخصوص؟',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'يعمل المعمل طوال أيام الأسبوع: من السبت إلى الخميس من ' . $workingHoursSatThu . '، ويوم الجمعة من ' . $workingHoursFriday . '.',
            ],
        ],
        [
            '@type' => 'Question',
            'name' => 'كيف يمكنني استلام نتائج التحاليل الطبية من معمل الرحمن؟',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'يمكنك استلام النتائج مطبوعة من مقر المعمل بالخصوص أو تحميل تقرير PDF الرقمي المعتمد أو استلامها مباشرة وفورياً عبر تطبيق الواتساب.',
            ],
        ],
    ],
];
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth scroll-pt-20">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seoTitle }}</title>

    <!-- Essential SEO Meta Tags -->
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="author" content="{{ $labNameAr }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Local SEO Geo Meta Tags for Al Khosous / Qalyubia -->
    <meta name="geo.region" content="EG-KB">
    <meta name="geo.placename" content="الخصوص, محافظة القليوبية, مصر">
    <meta name="geo.position" content="30.1650;31.3325">
    <meta name="ICBM" content="30.1650, 31.3325">

    @if(!empty($googleSiteVerification))
    <!-- Google Search Console Verification -->
    <meta name="google-site-verification" content="{{ $googleSiteVerification }}">
    @endif

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="business.business">
    <meta property="og:site_name" content="{{ $labNameAr }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="ar_EG">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">

    <!-- Schema.org JSON-LD Structured Data for Local Medical Business & FAQ -->
    <script type="application/ld+json">
    {!! json_encode($medicalBusinessSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    <!-- FAQPage Schema for Search Rich Snippets -->
    <script type="application/ld+json">
    {!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    <!-- Fonts: Cairo & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-slate-800 bg-slate-50/50 font-arabic" x-data="{ mobileMenu: false }">

    <!-- Navigation Bar -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100/80 shadow-sm shadow-slate-100/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-10">
                    <!-- Logo & Brand -->
                    <a href="/" class="flex items-center gap-3 group">
                        <x-application-logo class="h-12 w-auto text-teal-600 transition-transform duration-300 group-hover:scale-110" />
                        <div class="flex flex-col text-right">
                            <span class="text-xl font-black text-slate-900 leading-none">{{ $labNameAr }}</span>
                            <span class="text-xs text-slate-400 font-semibold tracking-wider font-sans uppercase mt-1.5">{{ $labNameEn }}</span>
                        </div>
                    </a>

                    <!-- Desktop Menu Links -->
                    <nav class="hidden md:flex items-center gap-8 font-semibold text-sm text-slate-600">
                        <a href="#hero" class="hover:text-teal-600 transition-colors">الرئيسية</a>
                        <a href="#services" class="hover:text-teal-600 transition-colors">خدماتنا</a>
                        @if(count($offers) > 0)
                        <a href="#offers" class="hover:text-teal-600 transition-colors">العروض والخصومات</a>
                        @endif
                        <a href="#faq" class="hover:text-teal-600 transition-colors">الأسئلة الشائعة</a>
                        <a href="#contact" class="hover:text-teal-600 transition-colors">اتصل بنا</a>
                    </nav>
                </div>

                <!-- Portal Control -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-teal-600 to-blue-600 hover:from-teal-700 hover:to-blue-700 shadow-md shadow-teal-500/10 transition-all transform hover:-translate-y-0.5">
                        لوحة التحكم (المعمل)
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-3 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-all">
                        بوابة الطاقم الطبي
                    </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button & Quick Control Panel Button -->
                <div class="flex items-center gap-2 md:hidden">
                    @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-bold text-teal-700 bg-teal-50 border border-teal-100 hover:bg-teal-100 transition-colors font-arabic">
                        لوحة التحكم
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-50 border border-slate-200 hover:bg-slate-100 transition-colors font-arabic">
                        دخول الطاقم
                    </a>
                    @endauth

                    <button @click="mobileMenu = !mobileMenu" class="p-2 rounded-xl text-slate-400 hover:text-slate-500 hover:bg-slate-50 transition-colors">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer Backdrop -->
    <div x-show="mobileMenu"
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="mobileMenu = false"
        class="md:hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[998]"
        style="display: none;"></div>

    <!-- Mobile Navigation Drawer Panel -->
    <div x-show="mobileMenu"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="md:hidden fixed inset-y-0 right-0 w-4/5 max-w-sm bg-white shadow-2xl z-[999] p-6 flex flex-col justify-between overflow-y-auto"
        style="display: none;">

        <div class="space-y-8">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <a href="/" class="flex items-center gap-2">
                    <x-application-logo class="h-10 w-auto text-teal-600" />
                    <div class="flex flex-col text-right">
                        <span class="font-bold text-slate-800 text-sm leading-tight">{{ $labNameAr }}</span>
                        <span class="text-[10px] text-slate-400 font-semibold uppercase">{{ $labNameEn }}</span>
                    </div>
                </a>
                <button @click="mobileMenu = false" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <nav class="flex flex-col gap-4 font-bold text-base text-slate-700">
                <a @click="mobileMenu = false" href="#hero" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-teal-50 hover:text-teal-600 transition-colors">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>الرئيسية</span>
                </a>
                <a @click="mobileMenu = false" href="#services" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-teal-50 hover:text-teal-600 transition-colors">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span>خدماتنا</span>
                </a>
                @if(count($offers) > 0)
                <a @click="mobileMenu = false" href="#offers" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-teal-50 hover:text-teal-600 transition-colors">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7.464 1.218a5.5 5.5 0 117.778 7.778L12 18l-.314-.304a5.5 5.5 0 01-3.15-7.478z"></path>
                    </svg>
                    <span>العروض والخصومات</span>
                </a>
                @endif
                <a @click="mobileMenu = false" href="#contact" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-teal-50 hover:text-teal-600 transition-colors">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    <span>اتصل بنا</span>
                </a>
            </nav>
        </div>

        <div class="border-t border-slate-100 pt-6 mt-6 flex flex-col gap-3">
            @auth
            <a href="{{ route('dashboard') }}" class="w-full text-center py-3.5 bg-gradient-to-r from-teal-600 to-blue-600 text-white font-bold rounded-xl shadow-md">
                لوحة التحكم
            </a>
            @else
            <a href="{{ route('login') }}" class="w-full text-center py-3.5 border border-slate-200 text-slate-700 font-bold rounded-xl hover:bg-slate-50 transition-colors">
                بوابة الطاقم الطبي
            </a>
            @endauth
        </div>
    </div>

    <!-- Hero Section -->
    <section id="hero" class="relative overflow-hidden py-12 md:py-24 bg-white">
        <!-- Glow Backgrounds -->
        <div class="absolute top-[-10%] right-[-10%] w-[45%] h-[45%] rounded-full bg-teal-200/10 blur-3xl z-0"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[45%] h-[45%] rounded-full bg-blue-200/10 blur-3xl z-0"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Text Side (7 Columns) -->
                <div class="lg:col-span-7 text-right space-y-6">
                    <div class="inline-flex flex-wrap items-center gap-2">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-teal-50 border border-teal-100 text-teal-800 text-xs font-bold shadow-sm">
                            <span class="w-2.5 h-2.5 rounded-full bg-teal-500 animate-pulse"></span>
                            تحت إشراف: {{ $managementInfo }}
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            الفرع الرئيسي: الخصوص - القليوبية
                        </div>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 leading-tight">
                        معمل الرحمن للتحاليل الطبية بالخصوص <br />
                        <span class="bg-gradient-to-r from-teal-600 to-blue-600 bg-clip-text text-transparent">دقة تشخيصية ورعاية تثق بها أسرتك</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-500 font-medium leading-relaxed max-w-2xl">
                        أهلاً بكم في <strong>معمل الرحمن للتحاليل الطبية</strong> بمدينة الخصوص. نلتزم بتقديم أدق النتائج التشخيصية بأحدث النظم والأجهزة المعملية الآلية بالكامل. نوفر خدمة سحب العينات والزيارات المنزلية المجانية بمدينة الخصوص والمناطق المجاورة، مع إمكانية استلام النتائج وفحصها عبر الواتساب فوراً.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-2 justify-start">
                        <a href="tel:{{ $phoneHomeVisits }}" class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-teal-600 to-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-teal-500/20 hover:shadow-teal-500/40 transition-all transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            اطلب زيارة منزلية مجانية في الخصوص
                        </a>

                        <a href="#services" class="inline-flex items-center justify-center px-6 py-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl transition-all">
                            استكشف الفحوصات والخدمات
                        </a>
                    </div>
                </div>

                <!-- Real Generated Image Side (5 Columns) -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-md aspect-4/3 rounded-3xl overflow-hidden shadow-2xl border-4 border-white transform hover:scale-[1.02] transition-transform duration-500">
                        <!-- Glowing Frame Border -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-teal-600/10 to-transparent z-10 pointer-events-none"></div>

                        <!-- Real Generated Lab Banner Image -->
                        <img src="{{ asset('images/lab_hero_banner.png') }}"
                            alt="معمل الرحمن للتحاليل الطبية الخصوص"
                            class="w-full h-full object-cover">

                        <!-- Small overlay card -->
                        <div class="absolute bottom-4 right-4 left-4 bg-white/90 backdrop-blur-md p-4 rounded-2xl border border-slate-100/50 shadow-lg z-20 text-right">
                            <span class="text-xs font-bold text-teal-600 block">معمل الرحمن الخصوص</span>
                            <span class="text-sm font-black text-slate-800 mt-1 block">أحدث أجهزة التحاليل الآلية بنسبة خطأ 0%</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-slate-50 border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-3xl sm:text-4xl font-black text-teal-600 font-sans">100%</div>
                    <div class="text-sm text-slate-500 font-bold mt-1">دقة ومطابقة للمعايير الدولية</div>
                </div>
                <div>
                    <div class="text-3xl sm:text-4xl font-black text-blue-600 font-sans">20,000+</div>
                    <div class="text-sm text-slate-500 font-bold mt-1">عينة تم تحليلها في الخصوص</div>
                </div>
                <div>
                    <div class="text-3xl sm:text-4xl font-black text-teal-600 font-sans">0 ج.م</div>
                    <div class="text-sm text-slate-500 font-bold mt-1">سحب عينات بالمنزل في الخصوص</div>
                </div>
                <div>
                    <div class="text-3xl sm:text-4xl font-black text-blue-600 font-sans">15 دقيقة</div>
                    <div class="text-sm text-slate-500 font-bold mt-1">سرعة تلبية الزيارة المنزلية</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 md:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-16">
            <div class="space-y-4 max-w-xl mx-auto">
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900">خدمات معمل الرحمن للتحاليل الطبية بالخصوص</h2>
                <p class="text-slate-500 font-medium">نحن في {{ $labNameAr }} نسعى لتقديم باقة متكاملة من أدق الخدمات والتحاليل المعملية لأهالي الخصوص وضواحيها.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 hover:shadow-xl transition-all duration-300 text-right group">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 flex items-center justify-center text-teal-600 group-hover:bg-teal-600 group-hover:text-white transition-colors duration-300 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">فحوصات طبية شاملة</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        نقدم جميع أنواع التحاليل الطبية من فحوصات الدم، صورة الدم الكاملة CBC، وظائف الكبد والكلى، السكر التراكمي، المناعة، الهرمونات، ودلالات الأورام.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 hover:shadow-xl transition-all duration-300 text-right group">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">النتائج الرقمية عبر الواتساب</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        يمكنك استلام نتائج تحاليلك الطبية بصيغة PDF فور اعتمادها وإرسالها مباشرة إلى هاتفك عبر الواتساب، مما يوفر وقتك وجهدك.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 hover:shadow-xl transition-all duration-300 text-right group">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 flex items-center justify-center text-teal-600 group-hover:bg-teal-600 group-hover:text-white transition-colors duration-300 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7.464 1.218a5.5 5.5 0 117.778 7.778L12 18l-.314-.304a5.5 5.5 0 01-3.15-7.478z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">باقات وعروض توفيرية بالخصوص</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        باقات تحاليل مخصصة بأسعار تنافسية تناسب جميع أفراد الأسرة لتشجيع الفحص المبكر والاطمئنان الدوري على الصحة العامة.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Geographic Coverage Banner -->
    <section class="py-10 bg-gradient-to-r from-teal-50 to-blue-50 border-y border-teal-100/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h3 class="text-xl sm:text-2xl font-black text-slate-800">
                نخدم كافة مناطق مدينة الخصوص والمناطق المجاورة
            </h3>
            <p class="text-sm text-slate-600 max-w-3xl mx-auto leading-relaxed">
                تغطي خدمات معمل الرحمن وسحب العينات المنزلي كافة شوارع وأحياء الخصوص: شارع الخصوص العمومي، محطة الشجرة، شارع الرشاح، السقيلي، شارع العروبة، عزبة النخل، المرج، والخانكة بمحافظة القليوبية.
            </p>
            <div class="flex flex-wrap justify-center gap-2 pt-2">
                <span class="px-3 py-1 bg-white rounded-full text-xs font-bold text-teal-700 border border-teal-100 shadow-sm">معمل الرحمن الخصوص</span>
                <span class="px-3 py-1 bg-white rounded-full text-xs font-bold text-teal-700 border border-teal-100 shadow-sm">تحاليل طبية بالخصوص</span>
                <span class="px-3 py-1 bg-white rounded-full text-xs font-bold text-teal-700 border border-teal-100 shadow-sm">زيارة منزلية مجانية</span>
                <span class="px-3 py-1 bg-white rounded-full text-xs font-bold text-teal-700 border border-teal-100 shadow-sm">معمل تحاليل القليوبية</span>
            </div>
        </div>
    </section>

    <!-- Offers Section -->
    @if(count($offers) > 0)
    <section id="offers" class="py-20 md:py-28 bg-slate-50 border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center space-y-4 max-w-xl mx-auto">
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900">باقات التحاليل والعروض النشطة في الخصوص</h2>
                <p class="text-slate-500 font-medium">باقات تحاليل شاملة تم اختيارها وتنسيقها بواسطة أطباء المعمل لمتابعة صحتك بأسعار مخفضة.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($offers as $offer)
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 relative overflow-hidden text-right flex flex-col justify-between">
                    <!-- Discount Ribbon -->
                    <div class="absolute top-0 left-0 bg-red-500 text-white text-xs font-black px-4 py-2 rounded-br-2xl font-sans">
                        {{ $offer->discount_percentage }}% خصم
                    </div>

                    <div class="space-y-4 mt-6">
                        <h3 class="text-xl font-bold text-slate-800 leading-snug">{{ $offer->title }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">{{ $offer->description }}</p>
                    </div>

                    <div class="border-t border-slate-50 pt-6 mt-6 flex items-center justify-between">
                        <div class="text-right">
                            <span class="text-xs text-slate-400 block mb-1">صلاحية العرض</span>
                            <span class="text-xs text-slate-600 font-bold font-sans">
                                @if($offer->start_date && $offer->end_date)
                                {{ $offer->start_date->format('Y/m/d') }} - {{ $offer->end_date->format('Y/m/d') }}
                                @else
                                عرض مستمر
                                @endif
                            </span>
                        </div>
                        <a href="tel:{{ $phoneInquiries }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-teal-50 hover:bg-teal-100 text-teal-700 font-bold rounded-xl text-xs transition-colors border border-teal-100/50">
                            اتصل واحجز
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- FAQ Section for SEO & User Help -->
    <section id="faq" class="py-20 md:py-28 bg-white" x-data="{ activeFaq: null }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center space-y-4">
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900">الأسئلة الشائعة حول معمل الرحمن للتحاليل الطبية بالخصوص</h2>
                <p class="text-slate-500 font-medium">كل ما تود معرفته عن خدمات المعمل ومواعيد العمل وحجز الزيارات المنزلية في الخصوص.</p>
            </div>

            <div class="space-y-4">
                <!-- FAQ 1 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors">
                    <button @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full p-6 text-right font-bold text-slate-800 flex justify-between items-center gap-4 bg-slate-50/50 hover:bg-slate-100/60 transition-colors">
                        <span class="text-base sm:text-lg">أين يقع مقر معمل الرحمن للتحاليل الطبية بالخصوص؟</span>
                        <svg class="w-5 h-5 text-teal-600 transform transition-transform" :class="activeFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="activeFaq === 1" x-collapse class="p-6 text-slate-600 text-sm leading-relaxed border-t border-slate-100 bg-white">
                        يقع معمل الرحمن للتحاليل الطبية في <strong>{{ $labAddress }}</strong>، ونستقبل المراجعين طوال أيام الأسبوع لتقديم كافة الفحوصات والتحاليل المعملية بأعلى المعايير الدقيقة.
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors">
                    <button @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full p-6 text-right font-bold text-slate-800 flex justify-between items-center gap-4 bg-slate-50/50 hover:bg-slate-100/60 transition-colors">
                        <span class="text-base sm:text-lg">هل يوفر معمل الرحمن بالخصوص خدمة سحب العينات والزيارات المنزلية؟</span>
                        <svg class="w-5 h-5 text-teal-600 transform transition-transform" :class="activeFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="activeFaq === 2" x-collapse class="p-6 text-slate-600 text-sm leading-relaxed border-t border-slate-100 bg-white">
                        نعم، يوفر <strong>معمل الرحمن الخصوص</strong> خدمة سحب العينات والزيارات المنزلية المجانية لكبار السن والمرضى في كافة أرجاء مدينة الخصوص وضواحيها. يمكنك حجز الزيارة عبر الاتصال أو الواتساب على رقم الزيارات المنزلية: <strong>{{ $phoneHomeVisits }}</strong>.
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors">
                    <button @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full p-6 text-right font-bold text-slate-800 flex justify-between items-center gap-4 bg-slate-50/50 hover:bg-slate-100/60 transition-colors">
                        <span class="text-base sm:text-lg">ما هي مواعيد عمل معمل الرحمن في الخصوص؟</span>
                        <svg class="w-5 h-5 text-teal-600 transform transition-transform" :class="activeFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="activeFaq === 3" x-collapse class="p-6 text-slate-600 text-sm leading-relaxed border-t border-slate-100 bg-white">
                        نعمل لخدمتكم طوال الأسبوع: <br/>
                        • من السبت إلى الخميس: <strong>{{ $workingHoursSatThu }}</strong><br/>
                        • يوم الجمعة: <strong>{{ $workingHoursFriday }}</strong>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors">
                    <button @click="activeFaq = (activeFaq === 4 ? null : 4)" class="w-full p-6 text-right font-bold text-slate-800 flex justify-between items-center gap-4 bg-slate-50/50 hover:bg-slate-100/60 transition-colors">
                        <span class="text-base sm:text-lg">كيف أستلم نتيجة التحاليل من معمل الرحمن؟</span>
                        <svg class="w-5 h-5 text-teal-600 transform transition-transform" :class="activeFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="activeFaq === 4" x-collapse class="p-6 text-slate-600 text-sm leading-relaxed border-t border-slate-100 bg-white">
                        بإمكانك استلام التقرير الورقي المعتمد مباشرة من مقر المعمل بالخصوص، أو استلام تقرير PDF فوري عالي الجودة عبر رسائل تطبيق الواتساب بمجرد اعتماد النتيجة من الطبيب المشرف.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 md:py-28 bg-gradient-to-br from-teal-900 to-slate-900 text-white relative overflow-hidden">
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                <!-- Left: Contact info -->
                <div class="space-y-8 text-right">
                    <div class="space-y-4">
                        <h2 class="text-3xl sm:text-4xl font-black">جاهزون للإجابة على استفساراتكم على مدار الساعة</h2>
                        <p class="text-teal-200/80 font-medium">سواء كنت بحاجة للاستعلام عن تحليل، أسعار الباقات، أو حجز موعد زيارة منزلية، فريق خدمة العملاء جاهز لخدمتك فوراً.</p>
                    </div>

                    <div class="space-y-6">
                        <!-- Contact item 1 -->
                        <div class="flex gap-4 items-start justify-start">
                            <div class="text-right">
                                <h4 class="text-sm font-bold text-teal-300">الرقم الموحد للاستعلامات والأسعار</h4>
                                <a href="tel:{{ $phoneInquiries }}" class="text-2xl font-black font-sans text-white tracking-wide block mt-1 hover:text-teal-300 transition-colors">{{ $phoneInquiries }}</a>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-teal-500/10 flex items-center justify-center text-teal-400 mt-1 border border-teal-500/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Contact item 2 -->
                        <div class="flex gap-4 items-start justify-start">
                            <div class="text-right">
                                <h4 class="text-sm font-bold text-teal-300">الرقم المخصص للزيارات المنزلية (واتس ومكالمات)</h4>
                                <a href="tel:{{ $phoneHomeVisits }}" class="text-2xl font-black font-sans text-white tracking-wide block mt-1 hover:text-teal-300 transition-colors">{{ $phoneHomeVisits }}</a>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-teal-500/10 flex items-center justify-center text-teal-400 mt-1 border border-teal-500/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Info Panel -->
                <div class="bg-white/5 border border-white/10 rounded-3xl p-8 backdrop-blur-md text-right space-y-6">
                    <h3 class="text-xl font-bold text-teal-300">أوقات العمل وعناوين الفروع</h3>

                    <div class="space-y-4 text-sm text-teal-100/90 leading-relaxed">
                        <div class="flex justify-between border-b border-white/10 pb-3">
                            <span>من السبت إلى الخميس</span>
                            <span class="font-bold font-sans" dir="ltr">{{ $workingHoursSatThu }}</span>
                        </div>
                        <div class="flex justify-between border-b border-white/10 pb-3">
                            <span>يوم الجمعة</span>
                            <span class="font-bold font-sans" dir="ltr">{{ $workingHoursFriday }}</span>
                        </div>
                        <div class="pt-3">
                            <h4 class="font-bold text-teal-300 mb-1">المركز الرئيسي للمعمل:</h4>
                            <p class="leading-relaxed">{{ $labAddress }}</p>
                        </div>
                    </div>

                    <div class="pt-4">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $phoneHomeVisits) }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl shadow-lg transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.248 8.477 3.517 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.504-5.717-1.465L0 24zm6.59-4.846c1.6.95 3.197 1.451 4.793 1.451 5.385 0 9.768-4.321 9.77-9.63 0-2.573-1.002-4.991-2.823-6.814-1.821-1.821-4.237-2.822-6.812-2.822-5.388 0-9.772 4.322-9.774 9.633 0 1.767.479 3.491 1.386 5.03l-.307 1.12.381-.1.18-.052z"></path>
                            </svg>
                            تواصل معنا الآن عبر الواتساب مباشرة
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 bg-slate-900 border-t border-slate-800 text-center text-sm text-slate-500 font-sans">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="flex justify-center items-center gap-3">
                <x-application-logo class="h-8 w-auto text-teal-500" />
                <span class="text-base font-bold text-white font-arabic">{{ $labNameAr }}</span>
            </div>
            <p class="text-xs">حقوق النشر والطبع محفوظة © {{ date('Y') }} لمشروع إدارة المعمل الطبي LIMS.</p>
            <div class="text-[10px] text-slate-600">
                Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
            </div>
        </div>
    </footer>

</body>

</html>