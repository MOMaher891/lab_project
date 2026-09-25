<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8 font-sans text-right" dir="rtl"
    x-data="resultEntry()"
    @keydown.window.ctrl.s.prevent="$wire.saveResults()"
    @keydown.window.meta.s.prevent="$wire.saveResults()">

    <!-- Top Action Row -->
    <div class="mb-6 flex justify-between items-center flex-row-reverse">
        <a href="{{ route('patients.timeline', $visit->patient_id) }}" class="inline-flex items-center text-sm font-bold text-teal-600 hover:text-teal-700 transition-colors gap-2">
            <span>العودة لملف المريض</span>
            <svg class="w-4 h-4 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <h2 class="text-2xl font-black text-slate-800 tracking-tight font-arabic">إدخال واعتماد نتائج التحاليل الطبية</h2>
    </div>

    <!-- Patient Header Card -->
    <div class="bg-gradient-to-r from-teal-900 via-slate-900 to-blue-900 rounded-3xl shadow-xl p-6 text-white mb-8 border border-slate-800 relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-48 h-48 bg-teal-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -left-16 -bottom-16 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
            <div class="md:col-span-2 space-y-2 border-l md:border-l border-white/10 pl-6">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-white/10 text-teal-200 border border-white/5">
                    كود الزيارة: {{ $visit->visit_code }}
                </span>
                <h1 class="text-2xl font-black tracking-wide text-white">{{ $visit->patient->name }}</h1>
                <div class="flex gap-4 items-center mt-1 text-slate-300 text-sm">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        {{ $visit->patient->phone ?: 'بدون رقم هاتف' }}
                    </span>
                </div>
            </div>

            <div class="space-y-1 md:border-l border-white/10 pl-6">
                <div class="text-xs text-slate-400 font-bold">العمر والنوع</div>
                <div class="text-lg font-bold text-white mt-1">
                    {{ $visit->patient->age }}
                    {{ strtolower($visit->patient->age_unit) === 'years' ? 'سنة' : (strtolower($visit->patient->age_unit) === 'months' ? 'شهر' : 'يوم') }}
                    <span class="text-slate-400 mx-1.5">•</span>
                    {{ strtolower($visit->patient->gender) === 'male' ? 'ذكر' : 'أنثى' }}
                </div>
            </div>

            <div class="flex flex-col md:items-end justify-center">
                <div class="text-xs text-slate-400 font-bold mb-2">حالة الفحص الحالية</div>
                @if($visit->status === 'completed')
                <span class="inline-flex items-center px-4 py-1.5 rounded-2xl text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 ml-2 animate-pulse"></span>
                    مكتملة ومحفوظة
                </span>
                @else
                <span class="inline-flex items-center px-4 py-1.5 rounded-2xl text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                    <span class="w-2 h-2 rounded-full bg-amber-400 ml-2 animate-pulse"></span>
                    معلقة (قيد الإدخال)
                </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Alert / Guide Banner -->
    <div class="mb-6 bg-slate-50 border border-slate-200 rounded-2xl p-4 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-teal-50 text-teal-700 rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-800">توجيه وحفظ سريع للسرعة الفائقة</h4>
                <p class="text-xs text-slate-500 mt-0.5">يمكنك التنقل بين النتائج بـ <span class="font-sans font-semibold">▲ / ▼</span> أو زر <span class="font-sans font-semibold">Enter</span>. واضغط على <kbd class="px-1.5 py-0.5 bg-white border border-slate-300 rounded text-slate-700 text-[10px] font-sans font-bold">Ctrl + S</kbd> للحفظ السريع والاعتماد في أي وقت.</p>
            </div>
        </div>
    </div>

    <!-- Message Flash Alert -->
    @if (session()->has('message'))
    <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.400ms
        class="mb-6 rounded-2xl bg-emerald-50 p-4 border border-emerald-200 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="p-1 bg-emerald-500 text-white rounded-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <p class="text-sm font-bold text-emerald-900">{{ session('message') }}</p>
        </div>
        <button type="button" @click="show = false" class="text-emerald-500 hover:text-emerald-700 font-bold text-lg">&times;</button>
    </div>
    @endif

    <!-- Form Container -->
    <form wire:submit.prevent="saveResults" class="space-y-8">
        @foreach($visit->visitTests as $visitTest)
        <div class="bg-white border border-slate-100 shadow-lg rounded-3xl overflow-hidden hover:shadow-xl transition-shadow duration-300">

            <!-- Card Header -->
            <div class="px-6 py-4 bg-gradient-to-l from-slate-50 to-white border-b border-slate-100 flex justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-2.5 h-6 bg-teal-500 rounded-full"></div>
                    <div>
                        <h3 class="text-lg font-black text-slate-800 font-sans">{{ $visitTest->test->name }}</h3>
                        @if($visitTest->test->arabic_name)
                        <p class="text-xs text-slate-400 font-semibold mt-0.5" dir="rtl">{{ $visitTest->test->arabic_name }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-bold bg-teal-50 border border-teal-100 text-teal-700 font-arabic">
                        القالب:
                        @if($visitTest->test->template_type === 'microbiology')
                        مزرعة (Microbiology)
                        @elseif($visitTest->test->template_type === 'narrative')
                        تقرير سردي (Narrative)
                        @else
                        جدول قياسي (Standard)
                        @endif
                    </span>
                    @if($visitTest->test->sample_type)
                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-bold bg-slate-50 border border-slate-100 text-slate-600 font-arabic">
                        عينة: {{ $visitTest->test->sample_type }}
                    </span>
                    @endif
                </div>
            </div>

            <!-- Card Body based on template_type -->
            <div class="p-6 space-y-6">
                @if($visitTest->test->template_type === 'microbiology')
                <!-- MICROBIOLOGY TEMPLATE WORKSPACE -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Sample Source -->
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1.5">مصدر العينة (Specimen Source)</label>
                        <input type="text"
                            wire:model="microbiologyInfo.{{ $visitTest->id }}.sample_source"
                            class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-sm rounded-xl border-slate-200 transition-all font-sans font-bold py-2.5 px-3"
                            placeholder="مثال: Urine, Blood, Pus">
                    </div>

                    <!-- Colony Count -->
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1.5">عدد المستعمرات (Colony Count)</label>
                        <input type="text"
                            wire:model="microbiologyInfo.{{ $visitTest->id }}.colony_count"
                            class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-sm rounded-xl border-slate-200 transition-all font-sans font-bold py-2.5 px-3"
                            placeholder="مثال: 10^5 CFU/ml">
                    </div>

                    <!-- Organism(s) Isolated -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-400 mb-1.5">الميكروب المعزول (Organism Isolated)</label>
                        <input type="text"
                            wire:model="microbiologyInfo.{{ $visitTest->id }}.organisms"
                            class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-sm rounded-xl border-slate-200 transition-all font-sans font-bold py-2.5 px-3"
                            placeholder="مثال: Escherichia coli">
                    </div>
                </div>

                <!-- Culture Result/Growth -->
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-1.5">نتيجة المزرعة والنمو (Culture Result / Growth Description)</label>
                    <input type="text"
                        wire:model="microbiologyInfo.{{ $visitTest->id }}.culture_result"
                        class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-sm rounded-xl border-slate-200 transition-all font-sans font-bold py-2.5 px-3"
                        placeholder="مثال: Significant bacteriuria detected or No growth of micro-organisms after 48 hrs">
                </div>

                <!-- Susceptibility Table -->
                <div class="border border-slate-100 rounded-2xl overflow-hidden mt-4">
                    <div class="px-4 py-3 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                        <span class="text-xs font-black text-slate-700">حساسية المضادات الحيوية (Antibiotic Susceptibility)</span>
                        <button type="button"
                            wire:click="addAntibiotic({{ $visitTest->id }})"
                            class="inline-flex items-center justify-center px-3 py-1 bg-teal-50 border border-teal-100 text-teal-700 hover:bg-teal-100 text-xs font-bold rounded-xl shadow-sm transition-all gap-1 font-arabic">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                            </svg>
                            إضافة مضاد حيوي
                        </button>
                    </div>

                    <table class="min-w-full divide-y divide-slate-100 text-right font-sans">
                        <thead class="bg-slate-50/30">
                            <tr class="text-xs font-bold text-slate-400">
                                <th class="px-6 py-3 w-2/5 text-right">المضاد الحيوي (Antibiotic)</th>
                                <th class="px-6 py-3 w-1/3 text-right">الحساسية (Susceptibility)</th>
                                <th class="px-6 py-3 text-center w-1/6">القطر المقاس (Zone - optional)</th>
                                <th class="px-6 py-3 text-center w-10">إجراء</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-50">
                            @forelse(($microbiologyInfo[$visitTest->id]['antibiotics'] ?? []) as $index => $ab)
                            <tr class="hover:bg-slate-50/10">
                                <!-- Antibiotic Name -->
                                <td class="px-6 py-2.5">
                                    <input type="text"
                                        wire:model="microbiologyInfo.{{ $visitTest->id }}.antibiotics.{{ $index }}.name"
                                        class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-xs rounded-lg border-slate-200 transition-all font-sans font-bold py-1.5 px-2"
                                        placeholder="Antibiotic Name">
                                </td>

                                <!-- Susceptibility select -->
                                <td class="px-6 py-2.5">
                                    <select wire:model="microbiologyInfo.{{ $visitTest->id }}.antibiotics.{{ $index }}.susceptibility"
                                        class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-xs rounded-lg border-slate-200 transition-all font-sans font-bold py-1.5 px-2 text-right">
                                        <option value="">اختر القيمة...</option>
                                        <option value="S">Sensitive (S) - حساس</option>
                                        <option value="I">Intermediate (I) - متوسط</option>
                                        <option value="R">Resistant (R) - مقاوم</option>
                                    </select>
                                </td>

                                <!-- Inhibition Zone -->
                                <td class="px-6 py-2.5">
                                    <input type="text"
                                        wire:model="microbiologyInfo.{{ $visitTest->id }}.antibiotics.{{ $index }}.zone"
                                        class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-xs rounded-lg border-slate-200 transition-all font-sans font-bold text-center py-1.5 px-2"
                                        placeholder="e.g. 21 mm">
                                </td>

                                <!-- Remove antibiotic row -->
                                <td class="px-6 py-2.5 text-center">
                                    <button type="button"
                                        wire:click="removeAntibiotic({{ $visitTest->id }}, {{ $index }})"
                                        class="text-rose-450 hover:text-rose-600 p-1.5 hover:bg-rose-50 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-xs text-slate-400">لا يوجد مضادات حيوية مضافة. انقر على "إضافة مضاد حيوي" لتبدأ.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @elseif($visitTest->test->template_type === 'narrative')
                <!-- NARRATIVE TEMPLATE WORKSPACE -->
                <div class="space-y-6">
                    @foreach($visitTest->test->parameters as $parameter)
                    <div class="bg-slate-50/50 rounded-2xl p-4 border border-slate-100">
                        <label class="block text-sm font-bold text-slate-700 mb-2">{{ $parameter->name }}</label>
                        <textarea wire:model="results.{{ $visitTest->id }}.{{ $parameter->id }}"
                            rows="6"
                            class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-sm rounded-xl border-slate-200 transition-all font-sans font-semibold py-3 px-4 text-left"
                            dir="ltr"
                            placeholder="اكتب التقرير السردي المخصص هنا..."></textarea>
                    </div>
                    @endforeach
                </div>

                @else
                <!-- STANDARD PARAMETER WORKSPACE: Mobile Cards + Desktop Table -->
                
                <!-- 1. MOBILE CARD VIEW (Phones & Small Screens) -->
                <div class="block md:hidden space-y-3">
                    @foreach($visitTest->test->parameters as $parameter)
                    <div class="p-3.5 bg-slate-50/70 rounded-2xl border border-slate-100 space-y-2.5"
                         x-data="{ 
                            val: @entangle('results.'.$visitTest->id.'.'.$parameter->id),
                            min: {{ $parameter->min_value ?? 'null' }},
                            max: {{ $parameter->max_value ?? 'null' }},
                            get isAbnormal() {
                                if(this.val === '' || this.val === null) return false;
                                if(this.min !== null && this.max !== null) {
                                    let v = parseFloat(this.val);
                                    return isNaN(v) ? false : (v < this.min || v > this.max);
                                }
                                return false;
                            }
                         }">
                        <!-- Top Info: Name, Unit, Normal Range -->
                        <div class="flex items-start justify-between gap-2">
                            <div class="text-right">
                                <span class="font-black text-slate-800 text-sm font-sans block">{{ $parameter->name }}</span>
                                <div class="flex items-center gap-1 text-[11px] text-slate-400 font-sans mt-0.5" dir="ltr">
                                    <span>Normal:</span>
                                    <span class="font-semibold text-slate-600">
                                        @if($parameter->normal_range_text)
                                            {{ $parameter->normal_range_text }}
                                        @elseif($parameter->min_value !== null || $parameter->max_value !== null)
                                            {{ $parameter->min_value ?? '0' }} - {{ $parameter->max_value ?? '∞' }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @if($parameter->unit)
                                <span class="bg-white px-2 py-0.5 rounded-lg border border-slate-200 text-slate-700 text-xs font-bold font-sans">
                                    {{ $parameter->unit }}
                                </span>
                            @endif
                        </div>

                        <!-- Result Input Field -->
                        <div class="relative">
                            <input type="text"
                                x-model="val"
                                class="result-input focus:ring-teal-500 focus:border-teal-500 block w-full text-base rounded-xl border transition-all font-sans font-bold text-center py-2 px-3 shadow-xs"
                                :class="isAbnormal ? 'border-rose-300 text-rose-900 bg-rose-50/90 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-200 text-slate-800 bg-white'"
                                @keydown.enter.prevent="focusNext($event.target)"
                                @keydown.down.prevent="focusNext($event.target)"
                                @keydown.up.prevent="focusPrev($event.target)"
                                placeholder="أدخل النتيجة هنا...">

                            <!-- Abnormal indicator badge -->
                            <div x-show="isAbnormal" class="absolute left-3 top-1/2 -translate-y-1/2 flex items-center text-rose-500 animate-pulse" title="خارج المعدل الطبيعي">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Parameter Comment Input -->
                        <div>
                            <input type="text"
                                wire:model="parameterComments.{{ $visitTest->id }}.{{ $parameter->id }}"
                                class="focus:ring-teal-500 focus:border-teal-500 block w-full text-xs rounded-xl border-slate-200 transition-all font-sans py-1.5 px-3 text-right bg-white/80 placeholder:text-slate-400 font-arabic"
                                placeholder="ملاحظة على هذا العنصر (اختياري)...">
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- 2. DESKTOP TABLE VIEW (Tablets & Desktop) -->
                <div class="hidden md:block overflow-x-auto border border-slate-100 rounded-2xl">
                    <table class="min-w-full divide-y divide-slate-100 text-right">
                        <thead class="bg-slate-50/40">
                            <tr class="font-bold text-xs text-slate-450 tracking-wider">
                                <th scope="col" class="px-6 py-4 w-1/4 text-right">اسم التحليل القياسي</th>
                                <th scope="col" class="px-6 py-4 w-1/4 text-center">النتيجة (Value)</th>
                                <th scope="col" class="px-6 py-4 w-1/6 text-right">الوحدة</th>
                                <th scope="col" class="px-6 py-4 w-1/6 text-right">المعدل الطبيعي</th>
                                <th scope="col" class="px-6 py-4 w-1/4 text-right">ملاحظة الطبيب على العنصر (Comment)</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-50">
                            @foreach($visitTest->test->parameters as $parameter)
                            <tr class="hover:bg-slate-50/20 transition-colors">
                                <!-- Parameter Name -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-700 font-sans">
                                    {{ $parameter->name }}
                                </td>

                                <!-- Result Input -->
                                <td class="px-6 py-3 whitespace-nowrap"
                                    x-data="{ 
                                                    val: @entangle('results.'.$visitTest->id.'.'.$parameter->id),
                                                    min: {{ $parameter->min_value ?? 'null' }},
                                                    max: {{ $parameter->max_value ?? 'null' }},
                                                    get isAbnormal() {
                                                        if(this.val === '' || this.val === null) return false;
                                                        if(this.min !== null && this.max !== null) {
                                                            let v = parseFloat(this.val);
                                                            return isNaN(v) ? false : (v < this.min || v > this.max);
                                                        }
                                                        return false;
                                                    }
                                                }">
                                    <div class="relative max-w-[200px] mx-auto">
                                        <input type="text"
                                            x-model="val"
                                            class="result-input focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-sm rounded-xl border-slate-200 transition-all font-sans font-bold text-center py-2.5 px-3"
                                            :class="isAbnormal ? 'border-rose-300 text-rose-900 bg-rose-50/90 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-200 text-slate-800 bg-white'"
                                            @keydown.enter.prevent="focusNext($event.target)"
                                            @keydown.down.prevent="focusNext($event.target)"
                                            @keydown.up.prevent="focusPrev($event.target)"
                                            placeholder="النتيجة">

                                        <!-- Abnormal indicator badge -->
                                        <div x-show="isAbnormal" class="absolute left-3 top-1/2 -translate-y-1/2 flex items-center text-rose-500 animate-pulse" title="خارج المعدل الطبيعي">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </td>

                                <!-- Unit -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-sans font-medium">
                                    {{ $parameter->unit ?: '-' }}
                                </td>

                                <!-- Reference Range -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-sans font-medium">
                                    @if($parameter->normal_range_text)
                                    {{ $parameter->normal_range_text }}
                                    @elseif($parameter->min_value !== null || $parameter->max_value !== null)
                                    {{ $parameter->min_value ?? '0' }} - {{ $parameter->max_value ?? '∞' }}
                                    @else
                                    <span class="text-slate-300">-</span>
                                    @endif
                                </td>

                                <!-- Parameter Comment -->
                                <td class="px-6 py-3 whitespace-nowrap">
                                    <input type="text"
                                        wire:model="parameterComments.{{ $visitTest->id }}.{{ $parameter->id }}"
                                        class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-xs rounded-xl border-slate-200 transition-all font-sans font-semibold py-2 px-3 text-right"
                                        placeholder="ملاحظات على العنصر">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <!-- GENERAL COMMENTS & DIAGNOSIS SECTION -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6 border-t border-slate-100 pt-6">
                    <!-- General Notes -->
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1.5 font-arabic">ملاحظات الطبيب وتوصيات التقرير (Doctor's General Notes)</label>
                        <textarea wire:model="visitTestNotes.{{ $visitTest->id }}"
                            rows="2"
                            class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-sm rounded-xl border-slate-200 transition-all font-sans font-semibold py-2 px-3 text-right"
                            placeholder="أضف ملاحظات أو توجيهات عامة تظهر بأسفل نتيجة هذا الفحص..."></textarea>
                    </div>

                    <!-- Custom Diagnosis -->
                    <div>
                        <label class="block text-xs font-bold text-slate-400 mb-1.5 font-arabic">التشخيص النهائي والاستنتاج (Conclusion / Final Diagnosis)</label>
                        <textarea wire:model="visitTestDiagnosis.{{ $visitTest->id }}"
                            rows="2"
                            class="focus:ring-teal-500 focus:border-teal-500 block w-full sm:text-sm rounded-xl border-slate-200 transition-all font-sans font-semibold py-2 px-3 text-right"
                            placeholder="اكتب التشخيص الإكلينيكي أو الاستنتاج النهائي للفحص..."></textarea>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        <!-- Action Footer -->
        <div class="sticky bottom-3 sm:bottom-6 z-30 mt-6 sm:mt-10 p-3 sm:p-4 rounded-2xl bg-white/95 backdrop-blur-md shadow-2xl border border-slate-200 flex items-center justify-between flex-row-reverse gap-2 sm:gap-4">
            <button type="submit" class="inline-flex justify-center items-center py-2.5 sm:py-3.5 px-4 sm:px-8 border border-transparent shadow-lg shadow-teal-600/30 text-xs sm:text-base font-black rounded-xl text-white bg-teal-600 hover:bg-teal-700 active:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-500/30 transition-all duration-200 font-arabic cursor-pointer flex-1 sm:flex-initial">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 ml-1.5 sm:ml-2 text-teal-100 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>حفظ واعتماد النتائج</span>
            </button>

            <div class="flex items-center gap-2">
                <a href="{{ route('patients.timeline', $visit->patient_id) }}" class="inline-flex justify-center items-center py-2.5 sm:py-3.5 px-3 sm:px-6 border border-slate-200 text-xs sm:text-base font-bold rounded-xl text-slate-700 bg-white hover:bg-slate-50 transition-colors font-arabic">
                    إلغاء
                </a>

                @if($visit->status === 'completed')
                <a href="{{ route('visits.report', $visit->id) }}" target="_blank" class="inline-flex justify-center items-center py-2.5 sm:py-3.5 px-3 sm:px-6 border border-teal-200 text-xs sm:text-base font-bold rounded-xl text-teal-700 bg-teal-50 hover:bg-teal-100 transition-colors font-arabic">
                    <svg class="w-4 h-4 ml-1 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    <span class="hidden sm:inline">طباعة التقرير</span>
                    <span class="sm:hidden">طباعة</span>
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('resultEntry', () => ({
            init() {
                // Focus first input or textarea automatically
                setTimeout(() => {
                    const firstInput = document.querySelector('.result-input, textarea');
                    if (firstInput) {
                        firstInput.focus();
                    }
                }, 100);
            },
            focusNext(currentElement) {
                const inputs = Array.from(document.querySelectorAll('.result-input'));
                const index = inputs.indexOf(currentElement);
                if (index > -1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                    inputs[index + 1].select();
                }
            },
            focusPrev(currentElement) {
                const inputs = Array.from(document.querySelectorAll('.result-input'));
                const index = inputs.indexOf(currentElement);
                if (index > 0) {
                    inputs[index - 1].focus();
                    inputs[index - 1].select();
                }
            }
        }));
    });
</script>