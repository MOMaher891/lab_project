<div class="w-full max-w-7xl mx-auto py-2 sm:py-6 font-sans text-right" dir="rtl">
    @if (session()->has('message'))
        <div class="mb-4 sm:mb-6 p-3.5 sm:p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center justify-between flex-row shadow-sm">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-xs sm:text-sm font-bold font-arabic">{{ session('message') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif
    
    <!-- Header Card (Arabic) -->
    <div class="bg-white border border-slate-100 rounded-3xl overflow-hidden mb-6 sm:mb-8 relative shadow-sm">
        <div class="absolute top-0 left-0 p-8 opacity-5 pointer-events-none">
            <svg class="w-48 h-48 text-teal-800" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
        </div>
        
        <div class="p-4 sm:p-8 flex flex-col lg:flex-row items-stretch lg:items-center justify-between relative z-10 gap-5">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-6 text-center sm:text-right">
                <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-full bg-gradient-to-br from-teal-50 to-teal-100 flex items-center justify-center border-4 border-white shadow-md flex-shrink-0">
                    <span class="text-xl sm:text-3xl font-extrabold text-teal-700">{{ mb_substr($patient->name, 0, 1) }}</span>
                </div>
                <div class="text-center sm:text-right">
                    <h2 class="text-xl sm:text-3xl font-black text-slate-800 tracking-tight font-arabic">{{ $patient->name }}</h2>
                    <div class="mt-2 flex flex-wrap gap-2 justify-center sm:justify-start items-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs sm:text-sm font-semibold bg-slate-50 border border-slate-100 text-slate-600 font-sans" dir="ltr">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            {{ $patient->phone }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs sm:text-sm font-bold bg-teal-50/60 border border-teal-100 text-teal-700 font-arabic">
                            العمر: {{ $patient->age }} @if($patient->age_unit === 'Years') سنة @elseif($patient->age_unit === 'Months') شهر @else يوم @endif / @if(strtolower($patient->gender) === 'male') ذكر @else أنثى @endif
                        </span>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2 justify-center sm:justify-start">
                        <button type="button" wire:click="startEdit" class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs sm:text-sm font-bold bg-blue-50/80 border border-blue-100 text-blue-700 font-arabic hover:bg-blue-100 transition-colors">
                            <svg class="w-3.5 h-3.5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            تعديل البيانات
                        </button>
                        <button type="button" wire:click="openCreateVisitModal" class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-teal-600 to-blue-600 hover:from-teal-700 hover:to-blue-700 shadow-md shadow-teal-500/20 hover:shadow-teal-500/40 transition-all font-arabic">
                            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            فتح زيارة جديدة لهذا المريض
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Financial Summary (Responsive 3-Column Grid) -->
            <div class="grid grid-cols-3 gap-2 sm:gap-3 w-full lg:w-auto text-center">
                <div class="bg-slate-50 rounded-2xl p-2.5 sm:p-3.5 border border-slate-100 flex flex-col justify-center">
                    <div class="text-[10px] sm:text-xs text-slate-400 font-bold font-arabic mb-0.5 truncate">إجمالي الزيارات</div>
                    <div class="text-base sm:text-2xl font-black text-slate-800 font-sans">{{ $visits->count() }}</div>
                </div>
                <div class="bg-teal-50/50 rounded-2xl p-2.5 sm:p-3.5 border border-teal-100 flex flex-col justify-center">
                    <div class="text-[10px] sm:text-xs text-teal-700 font-bold font-arabic mb-0.5 truncate">إجمالي المدفوع</div>
                    <div class="text-xs sm:text-lg font-black text-teal-700 font-sans truncate">EGP {{ number_format($totalPaid, 0) }}</div>
                </div>
                <div class="bg-rose-50/50 rounded-2xl p-2.5 sm:p-3.5 border border-rose-100 flex flex-col justify-center">
                    <div class="text-[10px] sm:text-xs text-rose-700 font-bold font-arabic mb-0.5 truncate">المتبقي للمعمل</div>
                    <div class="text-xs sm:text-lg font-black {{ $outstanding > 0 ? 'text-rose-700' : 'text-emerald-600' }} font-sans truncate">
                        EGP {{ number_format($outstanding, 0) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline (Fully Responsive on Mobile & Desktop) -->
    <div class="relative max-w-4xl mx-auto w-full px-0">
        @if($visits->count() > 0)
            <!-- Line on the right side in RTL (Desktop: md and up) -->
            <div class="hidden md:block absolute top-0 bottom-0 w-0.5 bg-slate-200" style="right: 110px;"></div>
            
            <div class="space-y-4 md:space-y-6">
                @foreach($visits as $visit)
                    <div class="relative w-full md:pr-36">
                        <!-- Timeline Dot (Desktop only) -->
                        <div class="hidden md:block absolute top-6 rounded-full border-4 border-white shadow-sm {{ $visit->status === 'completed' ? 'bg-emerald-500' : 'bg-teal-500' }}" style="right: 102px; width: 18px; height: 18px;"></div>
                        
                        <!-- Date Badge (Desktop only) -->
                        <div class="hidden md:block absolute right-0 top-5 text-center" style="width: 90px;">
                            <div class="text-sm font-bold text-slate-800 font-sans">{{ $visit->created_at->format('d M') }}</div>
                            <div class="text-xs text-slate-400 font-sans mt-0.5">{{ $visit->created_at->format('Y') }}</div>
                        </div>

                        <!-- Visit Card -->
                        <div class="bg-white rounded-2xl border border-slate-200/70 overflow-hidden shadow-xs hover:shadow-md transition-shadow w-full">
                            
                            <!-- Card Header: Clean Single Row with No Wrapping Clutter -->
                            <div class="p-3 sm:p-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 text-right">
                                    <div class="w-8 h-8 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-700 font-bold text-xs font-sans flex-shrink-0">
                                        #
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs sm:text-sm font-black text-slate-800 font-sans">زيارة {{ $visit->visit_code }}</span>
                                            @if($visit->status === 'completed')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] sm:text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 font-arabic">معتمدة</span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] sm:text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100 font-arabic">قيد المراجعة</span>
                                            @endif
                                        </div>
                                        <span class="md:hidden text-[11px] text-slate-400 font-sans block mt-0.5">
                                            {{ $visit->created_at->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="text-left flex-shrink-0">
                                    <div class="text-[10px] text-slate-400 font-bold font-arabic">الفاتورة</div>
                                    <div class="text-xs sm:text-sm font-black text-teal-700 font-sans">
                                        EGP {{ number_format($visit->total_amount, 0) }}
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Card Body -->
                            <div class="p-3 sm:p-4 text-right space-y-3">
                                <!-- Requested Tests -->
                                <div>
                                    <span class="text-[11px] font-bold text-slate-400 block mb-1.5 font-arabic">التحاليل والفحوصات:</span>
                                    <div class="flex flex-wrap gap-1.5 justify-start">
                                        @foreach($visit->visitTests as $vt)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-xs font-bold bg-slate-50 text-slate-700 border border-slate-200/80">
                                                <span>{{ $vt->test->name ?? 'تحليل غير معروف' }}</span>
                                                @if($vt->status === 'completed')
                                                    <svg class="w-3.5 h-3.5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Notes & Attachments -->
                                @if($visit->notes || $visit->attachments->count() > 0)
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                                        @if($visit->notes)
                                            <div class="text-right">
                                                <span class="text-[11px] font-bold text-slate-400 block mb-1 font-arabic">ملاحظات:</span>
                                                <p class="text-xs text-amber-900 bg-amber-50/60 p-2 rounded-xl border border-amber-100 font-arabic leading-relaxed">{{ $visit->notes }}</p>
                                            </div>
                                        @endif
                                        
                                        @if($visit->attachments->count() > 0)
                                            <div class="text-right">
                                                <span class="text-[11px] font-bold text-slate-400 block mb-1 font-arabic">المرفقات:</span>
                                                <ul class="space-y-1">
                                                    @foreach($visit->attachments as $attachment)
                                                        <li>
                                                            <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="flex items-center p-1.5 rounded-xl hover:bg-slate-50 transition-colors border border-slate-100 group justify-between">
                                                                <div class="flex items-center gap-1.5">
                                                                    <svg class="w-4 h-4 text-slate-400 group-hover:text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                                    <span class="text-xs text-slate-600 group-hover:text-teal-600 font-medium truncate max-w-[140px]">{{ $attachment->file_name ?? 'ملف مرفق' }}</span>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Card Footer: Sleek Side-by-Side Action Buttons -->
                            <div class="p-2.5 sm:p-3 bg-slate-50/50 border-t border-slate-100 grid grid-cols-2 sm:flex sm:justify-start gap-2">
                                <a href="{{ route('visits.results', $visit->id) }}" class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold text-teal-800 bg-teal-50/80 hover:bg-teal-100 border border-teal-200/80 transition-all font-arabic gap-1.5">
                                    <svg class="w-4 h-4 text-teal-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <span>إدخال النتائج</span>
                                </a>
                                
                                <a href="{{ route('visits.report', $visit->id) }}" target="_blank" class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 transition-all font-arabic gap-1.5 shadow-xs">
                                    <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <span>طباعة التقرير</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty state -->
            <div class="text-center py-20 bg-white border border-slate-100 rounded-3xl">
                <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <h3 class="mt-4 text-lg font-bold text-slate-800 font-arabic">لا يوجد تاريخ زيارات لهذا المريض</h3>
                <p class="mt-1 text-sm text-slate-400 font-arabic">لم يسجل هذا المريض أي زيارات أو سحب عينات في المعمل بعد.</p>
                <div class="mt-6">
                    <button type="button" wire:click="openCreateVisitModal" class="inline-flex items-center px-6 py-3 border border-transparent shadow-sm text-base font-bold rounded-xl text-white bg-teal-600 hover:bg-teal-700 transition-colors font-arabic">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                        تسجيل أول زيارة لهذا المريض
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Create Visit Modal (Premium Redesigned 2-Column POS Layout) -->
    <div x-data="{ show: @entangle('showCreateVisitModal') }" x-show="show" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="show = false"></div>

        <!-- Modal Dialog -->
        <div class="flex min-h-full items-center justify-center p-2 sm:p-6">
            <div @click.away="show = false" class="relative bg-white rounded-2xl sm:rounded-3xl shadow-2xl w-full max-w-5xl overflow-hidden border border-slate-100 transform transition-all text-right flex flex-col max-h-[95vh]">
                
                <!-- Modal Header -->
                <div class="px-4 sm:px-6 py-3.5 sm:py-4 bg-slate-50/80 border-b border-slate-100 flex justify-between items-center">
                    <div class="text-right">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-teal-500 animate-pulse"></span>
                            <h3 class="text-base sm:text-lg font-black text-slate-800 font-arabic">تسجيل زيارة جديدة وسحب عينات</h3>
                        </div>
                        <p class="text-xs text-slate-500 font-arabic mt-0.5">
                            المريض: <strong class="text-teal-800">{{ $patient->name }}</strong>
                            <span class="text-slate-300 mx-1.5">•</span>
                            <span dir="ltr" class="font-sans text-slate-600 font-semibold">{{ $patient->phone }}</span>
                        </p>
                    </div>
                    <button @click="show = false" type="button" class="p-1.5 sm:p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Form Content: 2 Columns on Large Screens -->
                <form wire:submit.prevent="saveVisit" class="overflow-y-auto p-4 sm:p-6 flex-1 text-right">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        
                        <!-- RIGHT COLUMN (7 Cols): Search, Quick Chips & Available Tests -->
                        <div class="lg:col-span-7 space-y-4">
                            
                            <!-- Search Bar -->
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1.5 font-arabic">ابحث عن التحليل بالاسم (عربي أو إنجليزي):</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    </div>
                                    <input type="text" 
                                           wire:model.live.debounce.200ms="test_search" 
                                           placeholder="مثال: CBC, سكر, Urine, وظائف كبد..." 
                                           class="block w-full pr-10 pl-9 py-2.5 rounded-xl border-slate-200 focus:border-teal-500 focus:ring focus:ring-teal-100 font-arabic text-sm text-right bg-slate-50/50 focus:bg-white transition-all">
                                    @if($test_search)
                                        <button type="button" wire:click="$set('test_search', '')" class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 hover:text-slate-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <!-- Popular Tests Quick Chips -->
                            @if($this->popularTests->isNotEmpty())
                                <div class="text-right">
                                    <span class="text-[11px] font-bold text-slate-400 block mb-1.5 font-arabic">التحاليل الأكثر طلباً (نقرة سريعة):</span>
                                    <div class="flex flex-wrap gap-1.5 justify-start">
                                        @foreach($this->popularTests as $popular)
                                            <button type="button" 
                                                    wire:key="popular-chip-{{ $popular->id }}"
                                                    wire:click="toggleTest({{ $popular->id }})" 
                                                    class="px-2.5 py-1.5 rounded-xl text-xs font-bold border transition-all font-arabic flex items-center gap-1.5 {{ in_array($popular->id, $selected_tests) ? 'bg-teal-600 text-white border-teal-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                                                <span>{{ $popular->name }}</span>
                                                <span class="font-sans text-[10px] opacity-80">EGP {{ number_format($popular->price, 0) }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Available Tests List (Limited to 10 with Load More) -->
                            <div class="space-y-2.5">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-bold text-slate-500 font-arabic">
                                        التحاليل المتاحة (يظهر {{ count($this->availableTests) }} من {{ $this->totalMatchingTestsCount }})
                                    </span>
                                    @error('selected_tests') 
                                        <span class="text-rose-500 text-xs font-arabic font-bold">{{ $message }}</span> 
                                    @enderror
                                </div>

                                <div class="space-y-2 max-h-72 overflow-y-auto pl-1 pr-0.5">
                                    @forelse($this->availableTests as $test)
                                        <label wire:key="available-test-{{ $test->id }}" class="flex items-center justify-between p-3 border rounded-2xl cursor-pointer transition-all {{ in_array($test->id, $selected_tests) ? 'bg-teal-50/80 border-teal-500 shadow-sm ring-1 ring-teal-500' : 'bg-white border-slate-200/70 hover:bg-slate-50 hover:border-teal-200' }}">
                                            <div class="flex items-center gap-3">
                                                <input type="checkbox" wire:model.live="selected_tests" value="{{ $test->id }}" class="form-checkbox h-4.5 w-4.5 text-teal-600 rounded border-slate-300 focus:ring-teal-500">
                                                <div class="text-right">
                                                    <div class="text-xs font-bold text-slate-800">{{ $test->name }}</div>
                                                    @if($test->arabic_name)
                                                        <div class="text-[11px] text-slate-400 font-arabic mt-0.5" dir="rtl">{{ $test->arabic_name }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            <span class="text-xs font-black text-teal-700 bg-teal-50 px-2.5 py-1 rounded-lg font-sans border border-teal-100/50">
                                                EGP {{ number_format($test->price, 0) }}
                                            </span>
                                        </label>
                                    @empty
                                        <div class="py-8 text-center text-xs text-slate-400 font-arabic border border-dashed border-slate-200 rounded-2xl">
                                            لا توجد تحاليل مطابقة لبحثك.
                                        </div>
                                    @endforelse
                                </div>

                                <!-- Load More Button -->
                                @if($this->totalMatchingTestsCount > count($this->availableTests))
                                    <div class="text-center pt-1">
                                        <button type="button" 
                                                wire:click="loadMoreTests" 
                                                class="w-full py-2.5 bg-slate-50 hover:bg-teal-50 text-teal-700 hover:text-teal-800 border border-slate-200 hover:border-teal-300 font-bold text-xs rounded-xl transition-all font-arabic flex items-center justify-center gap-1.5">
                                            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            <span>عرض المزيد من التحاليل (+10) — متبقي {{ $this->totalMatchingTestsCount - count($this->availableTests) }} تحليل</span>
                                        </button>
                                    </div>
                                @endif
                            </div>

                            <!-- Doctor / Lab Notes -->
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1 font-arabic">ملاحظات الزيارة أو تشخيص الطبيب (اختياري):</label>
                                <textarea wire:model="notes" rows="2" placeholder="اكتب أي تعليمات خاصة بالعينة أو المريض..." class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-100 text-xs font-arabic text-right bg-slate-50/40 focus:bg-white"></textarea>
                            </div>

                        </div>

                        <!-- LEFT COLUMN (5 Cols): Selected Tests Bill & Financial Breakdown -->
                        <div class="lg:col-span-5 space-y-4 bg-slate-50/70 p-4 rounded-3xl border border-slate-200/80">
                            
                            <!-- Selected Tests Drawer -->
                            <div>
                                <div class="flex items-center justify-between pb-2 border-b border-slate-200 mb-2.5">
                                    <span class="text-xs font-bold text-slate-700 font-arabic flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                        التحاليل المحددة للزيارة
                                    </span>
                                    <span class="bg-teal-600 text-white text-[11px] font-black px-2.5 py-0.5 rounded-full font-arabic">
                                        {{ count($selected_tests) }} تحليل
                                    </span>
                                </div>

                                <div class="max-h-40 overflow-y-auto space-y-1.5 pl-1">
                                    @forelse($this->selectedTestsObjects as $selectedTest)
                                        <div wire:key="selected-test-{{ $selectedTest->id }}" class="flex items-center justify-between bg-white border border-teal-100 rounded-xl px-3 py-2 text-xs shadow-xs">
                                            <div class="text-right truncate max-w-[150px]">
                                                <span class="font-bold text-slate-800 block truncate">{{ $selectedTest->name }}</span>
                                                @if($selectedTest->arabic_name)
                                                    <span class="text-[10px] text-slate-400 font-arabic block truncate">{{ $selectedTest->arabic_name }}</span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="font-black text-teal-700 font-sans">EGP {{ number_format($selectedTest->price, 0) }}</span>
                                                <button type="button" 
                                                        wire:click="removeTest({{ $selectedTest->id }})" 
                                                        title="إزالة هذا التحليل"
                                                        class="text-slate-300 hover:text-rose-600 hover:bg-rose-50 p-1 rounded-lg transition-colors">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-4 text-center text-xs text-slate-400 font-arabic border border-dashed border-slate-200 rounded-xl bg-white/60">
                                            لم تختر أي تحليل بعد
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Financial Summary Breakdown Table -->
                            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs space-y-3 font-arabic text-right">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-slate-500 font-medium">مجموع التحاليل:</span>
                                    <span class="font-black text-slate-800 font-sans text-sm">EGP {{ number_format($this->totalPrice, 0) }}</span>
                                </div>

                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-slate-500 font-medium">قيمة الخصم:</span>
                                    <div class="flex items-center gap-1.5" dir="ltr">
                                        <span class="text-[11px] text-slate-400 font-sans">EGP</span>
                                        <input type="number" min="0" wire:model.live="discount" class="w-20 py-1 px-2 text-center rounded-lg border-slate-200 text-slate-800 font-sans font-bold text-xs focus:border-teal-500 focus:ring-teal-200 bg-slate-50/50">
                                    </div>
                                </div>

                                <div class="pt-2 border-t border-slate-100 flex justify-between items-center">
                                    <span class="text-xs font-black text-slate-800">الصافي المطلوب:</span>
                                    <span class="font-black text-teal-700 font-sans text-base">EGP {{ number_format($this->finalPrice, 0) }}</span>
                                </div>

                                <div class="flex justify-between items-center text-xs">
                                    <span class="font-bold text-slate-700">المبلغ المدفوع الآن:</span>
                                    <div class="flex items-center gap-1.5" dir="ltr">
                                        <span class="text-[11px] text-slate-400 font-sans">EGP</span>
                                        <input type="number" min="0" wire:model.live="amount_paid" class="w-20 py-1 px-2 text-center rounded-lg border-teal-400 text-teal-800 font-sans font-black text-xs bg-teal-50/60 focus:border-teal-600 focus:ring-teal-200">
                                    </div>
                                </div>

                                <div class="pt-2 border-t border-slate-100 flex justify-between items-center text-xs">
                                    <span class="font-bold text-slate-500">المتبقي على المريض:</span>
                                    <span class="font-black font-sans text-sm {{ $this->remainingPrice > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                        EGP {{ number_format($this->remainingPrice, 0) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Actions inside Left Column -->
                            <div class="pt-1 space-y-2">
                                <button type="submit" wire:loading.attr="disabled" class="w-full py-3 px-4 rounded-xl text-white bg-gradient-to-r from-teal-600 to-blue-600 hover:from-teal-700 hover:to-blue-700 font-arabic text-sm font-bold shadow-md shadow-teal-500/20 transition-all flex items-center justify-center gap-2 disabled:opacity-50">
                                    <span wire:loading.remove wire:target="saveVisit" class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        حفظ الزيارة وإصدار الإيصال
                                    </span>
                                    <span wire:loading wire:target="saveVisit" class="flex items-center gap-2">
                                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        جاري الحفظ...
                                    </span>
                                </button>
                                
                                <button type="button" @click="show = false" class="w-full py-2 px-4 rounded-xl border border-slate-200 text-slate-500 hover:bg-white hover:text-slate-700 transition-all font-arabic text-xs font-bold">
                                    إلغاء النافذة
                                </button>
                            </div>

                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Edit Patient Modal -->
    <div x-data="{ show: @entangle('showEditModal') }" x-show="show" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="show = false"></div>

        <!-- Modal Dialog -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div @click.away="show = false" class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-100 transform transition-all p-6 text-right">
                
                <!-- Modal Header -->
                <div class="flex justify-between items-center pb-4 border-b border-slate-200 flex-row-reverse mb-6">
                    <h3 class="text-xl font-bold text-slate-800 font-arabic">تعديل بيانات المريض</h3>
                    <button @click="show = false" type="button" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Form content -->
                <form wire:submit.prevent="savePatient" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 font-arabic">الاسم بالكامل</label>
                        <input type="text" wire:model="editName" dir="rtl" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-right font-arabic">
                        @error('editName') <span class="text-rose-500 text-xs mt-1 block font-arabic">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 font-arabic">رقم الهاتف</label>
                        <input type="text" wire:model="editPhone" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-left font-sans" dir="ltr">
                        @error('editPhone') <span class="text-rose-500 text-xs mt-1 block font-arabic">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 font-arabic">العمر</label>
                            <input type="number" wire:model="editAge" min="0" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-center font-sans">
                            @error('editAge') <span class="text-rose-500 text-xs mt-1 block font-arabic">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 font-arabic">الوحدة</label>
                            <select wire:model="editAgeUnit" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-right font-arabic">
                                <option value="Years">سنة</option>
                                <option value="Months">شهر</option>
                                <option value="Days">يوم</option>
                            </select>
                            @error('editAgeUnit') <span class="text-rose-500 text-xs mt-1 block font-arabic">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 font-arabic">النوع</label>
                        <select wire:model="editGender" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-right font-arabic">
                            <option value="male">ذكر</option>
                            <option value="female">أنثى</option>
                        </select>
                        @error('editGender') <span class="text-rose-500 text-xs mt-1 block font-arabic">{{ $message }}</span> @enderror
                    </div>

                    <!-- Footer Actions -->
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="show = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-500 hover:bg-slate-50 transition-all font-arabic text-sm font-bold">
                            إلغاء
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl text-white bg-teal-600 hover:bg-teal-700 transition-all font-arabic text-sm font-bold shadow-md shadow-teal-500/10">
                            حفظ التعديلات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
