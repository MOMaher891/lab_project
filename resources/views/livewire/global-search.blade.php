<div x-data="{ 
        isOpen: false, 
        toggle() { this.isOpen = !this.isOpen; if(this.isOpen) setTimeout(() => $refs.searchInput.focus(), 150); }
    }"
    @keydown.window="if ($event.ctrlKey && $event.key === 'k') { $event.preventDefault(); toggle(); }"
    @keydown.escape.window="isOpen = false"
    class="relative">

    <!-- Search Trigger Button -->
    @if($isMobile)
        <button @click="toggle" type="button" class="p-2.5 rounded-xl text-slate-500 hover:bg-slate-50 hover:text-teal-600 transition-colors focus:outline-none">
            <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </button>
    @else
        <!-- Renders dynamically based on collapsed state inside sidebar -->
        <button @click="toggle" type="button" 
                class="w-full flex items-center justify-between transition-all text-right font-arabic"
                :class="desktopCollapsed ? 'justify-center p-3 rounded-xl bg-slate-800/40 hover:bg-slate-800 text-slate-400' : 'px-4 py-3 rounded-xl bg-slate-800/40 hover:bg-slate-800 border border-slate-800 text-slate-400 hover:text-white'">
            <div class="flex items-center gap-2" :class="desktopCollapsed ? 'justify-center' : ''">
                <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <span class="text-xs font-semibold" x-show="!desktopCollapsed">البحث السريع...</span>
            </div>
            <kbd x-show="!desktopCollapsed" class="hidden sm:inline-block font-sans px-1.5 py-0.5 text-[9px] text-slate-555 text-slate-500 bg-slate-950 border border-slate-800 rounded-md">Ctrl+K</kbd>
        </button>
    @endif

    <!-- Modal Backdrop -->
    <div x-show="isOpen" x-transition.opacity
         class="fixed inset-0 z-[80] bg-slate-950/70 backdrop-blur-sm"
         style="display: none;"></div>

    <!-- Modal Content -->
    <div x-show="isOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         class="fixed inset-0 z-[80] overflow-y-auto"
         style="display: none;">
         
        <div class="flex min-h-full items-start justify-center pt-20 px-4 pb-4 sm:p-0">
            <div @click.away="isOpen = false" class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden mt-10 border border-slate-100">
                <!-- Search Input Field -->
                <div class="relative flex items-center border-b border-slate-100">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    
                    <input wire:model.live.debounce.200ms="query" x-ref="searchInput" type="text" dir="rtl"
                           class="h-16 w-full border-0 bg-transparent pr-12 pl-4 text-slate-800 placeholder:text-slate-400 focus:ring-0 sm:text-base text-right font-arabic"
                           placeholder="ابحث عن مريض بالاسم/الهاتف، أو فحص بالاسم العربي/الإنجليزي...">
                           
                    <button @click="isOpen = false" type="button" class="absolute left-4 p-1.5 rounded-lg text-slate-400 hover:bg-slate-50 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Results Section -->
                @if (strlen($query) > 1)
                    <div class="max-h-[28rem] overflow-y-auto divide-y divide-slate-50">
                        <!-- Patients Results -->
                        @if (count($patients) > 0)
                            <div class="p-3 text-right">
                                <span class="text-[11px] font-bold text-slate-400 block px-3 mb-2 font-arabic">المرضى المسجلين</span>
                                <ul class="space-y-1">
                                    @foreach ($patients as $patient)
                                        <li>
                                            <a href="{{ route('patients.timeline', $patient->id) }}" class="flex items-center justify-between px-3 py-2.5 hover:bg-teal-50/50 rounded-xl transition-all group flex-row-reverse">
                                                <div class="flex items-center gap-3 flex-row-reverse">
                                                    <div class="flex-shrink-0 bg-teal-100/60 rounded-xl h-10 w-10 flex items-center justify-center text-teal-600 font-bold group-hover:bg-teal-100">
                                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                    </div>
                                                    <div class="text-right">
                                                        <div class="text-sm font-bold text-slate-800 group-hover:text-teal-600 transition-colors">{{ $patient->name }}</div>
                                                        <div class="text-xs text-slate-400 mt-0.5 font-sans" dir="ltr">{{ $patient->phone }}</div>
                                                    </div>
                                                </div>
                                                <div class="text-xs text-slate-400 font-arabic bg-slate-50 px-2.5 py-1 rounded-lg">
                                                    {{ $patient->age }} {{ $patient->age_unit == 'Years' ? 'سنة' : ($patient->age_unit == 'Months' ? 'شهر' : 'يوم') }} • {{ strtolower($patient->gender) === 'male' ? 'ذكر' : 'أنثى' }}
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Tests Results -->
                        @if (count($tests) > 0)
                            <div class="p-3 text-right">
                                <span class="text-[11px] font-bold text-slate-400 block px-3 mb-2 font-arabic">الفحوصات والتحاليل الطبية</span>
                                <ul class="space-y-1">
                                    @foreach ($tests as $test)
                                        <li>
                                            <a href="{{ route('tests', ['search' => $test->name]) }}" class="flex items-center justify-between px-3 py-2.5 hover:bg-blue-50/50 rounded-xl transition-all group flex-row-reverse">
                                                <div class="flex items-center gap-3 flex-row-reverse">
                                                    <div class="flex-shrink-0 bg-blue-100/60 rounded-xl h-10 w-10 flex items-center justify-center text-blue-600 font-bold group-hover:bg-blue-100">
                                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                                    </div>
                                                    <div class="text-right">
                                                        <div class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">{{ $test->name }}</div>
                                                        <div class="text-xs text-slate-400 mt-0.5 font-arabic" dir="rtl">{{ $test->arabic_name }}</div>
                                                    </div>
                                                </div>
                                                <div class="text-sm font-extrabold text-blue-600 font-sans">
                                                    EGP {{ number_format($test->price, 0) }}
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (count($patients) === 0 && count($tests) === 0)
                            <div class="px-6 py-12 text-center text-sm text-slate-500 font-arabic">
                                لا توجد نتائج مطابقة لـ "{{ $query }}"
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
