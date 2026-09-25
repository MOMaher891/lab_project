<div class="w-full max-w-5xl mx-auto py-4 sm:py-8 px-4 sm:px-6 lg:px-8 font-sans text-right" dir="rtl">
    <!-- Header (Arabic) -->
    <div class="mb-5 sm:mb-8 text-right">
        <h2 class="text-xl sm:text-3xl font-black text-slate-800 tracking-tight font-arabic">تسجيل زيارة طبية جديدة</h2>
        <p class="mt-1 text-xs sm:text-sm text-slate-500 font-arabic">تسجيل بيانات المريض وإسناد التحاليل والفحوصات المطلوبة لإصدار الفاتورة.</p>
    </div>

    <form wire:submit.prevent="saveVisit" class="space-y-6 sm:space-y-8 text-right">
        
        <!-- Patient Selection Card -->
        <div class="bg-white border border-slate-100 rounded-2xl sm:rounded-3xl shadow-xs overflow-hidden">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-slate-100 bg-slate-50/60 flex flex-wrap justify-between items-center gap-2">
                <h3 class="text-base sm:text-lg font-bold text-slate-800 font-arabic">١. بيانات المريض</h3>
                <div class="flex items-center">
                    <label class="inline-flex items-center cursor-pointer gap-2">
                        <input type="checkbox" wire:model.live="is_new_patient" class="form-checkbox h-4.5 w-4.5 text-teal-600 rounded border-slate-300">
                        <span class="text-xs sm:text-sm font-bold text-slate-700 font-arabic">مريض جديد (تسجيل لأول مرة)</span>
                    </label>
                </div>
            </div>
            
            <div class="p-4 sm:p-6">
                @if(!$is_new_patient)
                    <div class="space-y-4">
                        @if($patient_id)
                            <!-- Selected Patient Card -->
                            @php
                                $selectedPatient = \App\Models\Patient::find($patient_id);
                            @endphp
                            @if($selectedPatient)
                                <div class="p-3.5 sm:p-4 bg-teal-50/50 border border-teal-100 rounded-2xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold flex-shrink-0">
                                            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-bold text-slate-800">{{ $selectedPatient->name }}</div>
                                            <div class="text-xs text-slate-500 mt-0.5 flex flex-wrap gap-1.5 justify-start">
                                                <span>هاتف: {{ $selectedPatient->phone }}</span>
                                                <span>•</span>
                                                <span>العمر: {{ $selectedPatient->age }} {{ $selectedPatient->age_unit == 'Years' ? 'سنة' : ($selectedPatient->age_unit == 'Months' ? 'شهر' : 'يوم') }}</span>
                                                <span>•</span>
                                                <span>النوع: {{ strtolower($selectedPatient->gender) === 'male' ? 'ذكر' : 'أنثى' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" wire:click="clearSelectedPatient" class="w-full sm:w-auto text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-xl border border-rose-100 transition-all font-arabic text-center">
                                        تغيير المريض
                                    </button>
                                </div>
                                <input type="hidden" wire:model="patient_id" name="patient_id">
                            @endif
                        @else
                            <!-- Search & Dropdown Select -->
                            <div class="relative" x-data="{ showDropdown: true }" @click.away="showDropdown = false">
                                <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5 font-arabic">ابحث عن المريض المسجل</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    </div>
                                    <input type="text" 
                                           wire:model.live.debounce.150ms="patient_search" 
                                           @focus="showDropdown = true"
                                           dir="rtl"
                                           placeholder="اكتب اسم المريض أو رقم الهاتف للبحث..." 
                                           class="block w-full pr-10 pl-4 py-2.5 sm:py-3 rounded-xl border-slate-200 focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-arabic text-xs sm:text-sm text-right">
                                </div>

                                <!-- Search Results Panel -->
                                @if(strlen($patient_search) >= 1)
                                    <div x-show="showDropdown" class="absolute z-30 w-full mt-2 bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden max-h-60 overflow-y-auto">
                                        @if($this->patients->isNotEmpty())
                                            <ul class="divide-y divide-slate-100">
                                                @foreach($this->patients as $patient)
                                                    <li>
                                                        <button type="button" 
                                                                wire:click="selectPatient({{ $patient->id }})" 
                                                                class="w-full flex items-center justify-between px-3.5 py-3 hover:bg-teal-50/50 transition-all text-right font-sans">
                                                            <div class="text-right">
                                                                <div class="text-xs sm:text-sm font-bold text-slate-800 font-arabic">{{ $patient->name }}</div>
                                                                <div class="text-[11px] text-slate-400 mt-0.5 flex gap-1.5 justify-start">
                                                                    <span>{{ $patient->phone }}</span>
                                                                    <span>•</span>
                                                                    <span class="font-arabic">{{ $patient->age }} {{ $patient->age_unit == 'Years' ? 'سنة' : ($patient->age_unit == 'Months' ? 'شهر' : 'يوم') }}</span>
                                                                </div>
                                                            </div>
                                                            <span class="text-xs font-bold text-teal-600 bg-teal-50 px-2.5 py-1 rounded-lg font-arabic">اختيار</span>
                                                        </button>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="p-4 text-center text-xs sm:text-sm text-slate-400 font-arabic">
                                                لا توجد نتائج مطابقة لـ "{{ $patient_search }}"
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            @error('patient_id') <span class="text-rose-500 text-xs mt-1 block font-arabic">{{ $message }}</span> @enderror
                        @endif
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        <div>
                            <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">الاسم بالكامل</label>
                            <input type="text" wire:model="new_patient.name" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 text-sm">
                            @error('new_patient.name') <span class="text-rose-500 text-xs block mt-1 font-arabic">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">رقم الهاتف</label>
                            <input type="text" wire:model="new_patient.phone" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-sans text-sm" dir="ltr">
                            @error('new_patient.phone') <span class="text-rose-500 text-xs block mt-1 font-arabic">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">العمر</label>
                                <input type="number" wire:model="new_patient.age" min="0" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-sans text-sm text-center">
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">الوحدة</label>
                                <select wire:model="new_patient.age_unit" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-arabic text-sm">
                                    <option value="Years">سنة</option>
                                    <option value="Months">شهر</option>
                                    <option value="Days">يوم</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">النوع</label>
                            <select wire:model="new_patient.gender" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-arabic text-sm">
                                <option value="male">ذكر</option>
                                <option value="female">أنثى</option>
                            </select>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tests Selection Card -->
        <div class="bg-white border border-slate-100 rounded-2xl sm:rounded-3xl shadow-xs overflow-hidden">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-slate-100 bg-slate-50/60 flex justify-between items-center">
                <h3 class="text-base sm:text-lg font-bold text-slate-800 font-arabic">٢. تحديد الفحوصات والتحاليل المطلوبة</h3>
                <span class="bg-teal-100 text-teal-800 text-xs font-bold px-2.5 py-0.5 rounded-full font-arabic">{{ count($selected_tests) }} تحليل</span>
            </div>
            
            <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
                <!-- Search input for tests -->
                <div>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" wire:model.live.debounce.150ms="test_search" placeholder="ابحث عن التحاليل بالاسم العربي أو الإنجليزي..." class="block w-full pr-10 pl-4 py-2.5 sm:py-3.5 rounded-xl border-slate-200 focus:border-teal-500 focus:ring focus:ring-teal-200 font-arabic text-xs sm:text-sm text-right">
                    </div>
                </div>

                <!-- Popular / Frequently Used Tests -->
                @if($this->popularTests->isNotEmpty())
                    <div class="text-right">
                        <span class="text-[11px] font-bold text-slate-400 block mb-1.5 font-arabic">التحاليل الأكثر طلباً:</span>
                        <div class="flex flex-wrap gap-1.5 justify-start">
                            @foreach($this->popularTests as $popular)
                                <button type="button" wire:click="toggleTest({{ $popular->id }})" class="px-3 py-1.5 rounded-xl text-xs font-bold border transition-all font-arabic {{ in_array($popular->id, $selected_tests) ? 'bg-teal-600 text-white border-teal-600 shadow-xs' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100/80 hover:border-slate-300' }}">
                                    {{ $popular->name }}
                                    @if($popular->arabic_name)
                                        <span class="opacity-70 text-[10px] font-medium mr-0.5">({{ $popular->arabic_name }})</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Available Tests List (10 by 10) -->
                <div>
                    @if($this->availableTests->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($this->availableTests as $test)
                                <label class="flex items-center p-3 sm:p-4 border border-slate-200/70 rounded-2xl cursor-pointer hover:bg-slate-50 hover:border-teal-300 transition-all shadow-2xs {{ in_array($test->id, $selected_tests) ? 'bg-teal-50/50 border-teal-500 ring-1 ring-teal-500' : 'bg-white' }}">
                                    <input type="checkbox" wire:model.live="selected_tests" value="{{ $test->id }}" class="form-checkbox h-4.5 w-4.5 text-teal-600 rounded border-slate-300 ml-3">
                                    <div class="flex-1 text-right">
                                        <div class="text-xs sm:text-sm font-black text-slate-800 font-sans leading-snug">{{ $test->name }}</div>
                                        @if($test->arabic_name)
                                            <div class="text-[11px] text-slate-500 mt-0.5 font-arabic" dir="rtl">{{ $test->arabic_name }}</div>
                                        @endif
                                        <div class="text-xs text-teal-700 font-bold font-sans mt-1">EGP {{ number_format($test->price, 0) }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <!-- Load More Button (10 by 10) -->
                        @if($this->totalMatchingTestsCount > count($this->availableTests))
                            <div class="pt-4 text-center">
                                <button type="button" wire:click="loadMoreTests" class="inline-flex items-center justify-center px-6 py-2.5 bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-700 font-bold text-xs sm:text-sm rounded-xl border border-slate-200 transition-colors font-arabic gap-2 shadow-2xs">
                                    <span>عرض المزيد من التحاليل ({{ count($this->availableTests) }} من {{ $this->totalMatchingTestsCount }})</span>
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </div>
                        @endif
                    @else
                        <div class="py-10 border border-dashed border-slate-200 rounded-2xl text-center text-xs sm:text-sm text-slate-400 font-arabic">
                            لا توجد تحاليل مطابقة لبحثك في قاعدة البيانات.
                        </div>
                    @endif
                </div>
                @error('selected_tests') <span class="text-rose-500 text-xs mt-1 block font-arabic">{{ $message }}</span> @enderror

                <!-- Selected Tests Review Box (Card 2) -->
                @if(count($selected_tests) > 0)
                    <div class="bg-teal-50/60 border border-teal-200/80 rounded-2xl p-4 space-y-3 pt-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs sm:text-sm font-black text-teal-900 font-arabic flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                التحاليل المختارة حالياً ({{ count($selected_tests) }}):
                            </span>
                            <button type="button" wire:click="$set('selected_tests', [])" class="text-xs font-bold text-rose-600 hover:text-rose-800 font-arabic">
                                إلغاء تحديد الكل
                            </button>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($this->selectedTestsObjects as $selectedItem)
                                <span class="inline-flex items-center gap-2 bg-white border border-teal-200 text-slate-800 px-3 py-1.5 rounded-xl text-xs font-bold shadow-2xs font-sans">
                                    <span>{{ $selectedItem->name }}</span>
                                    @if($selectedItem->arabic_name)
                                        <span class="text-slate-400 font-arabic font-normal text-[11px]">({{ $selectedItem->arabic_name }})</span>
                                    @endif
                                    <span class="text-teal-700 font-black">EGP {{ number_format($selectedItem->price, 0) }}</span>
                                    <button type="button" wire:click="removeTest({{ $selectedItem->id }})" class="text-slate-400 hover:text-rose-600 font-black text-base leading-none pr-1" title="إزالة التحليل">&times;</button>
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Financials Card -->
        <div class="bg-white border border-slate-100 rounded-2xl sm:rounded-3xl shadow-xs overflow-hidden">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-slate-50 bg-slate-50/60">
                <h3 class="text-base sm:text-lg font-bold text-slate-800 font-arabic">٣. الحساب والدفع والاعتماد</h3>
            </div>
            
            <div class="p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <!-- Selected Tests Itemized Summary for Doctor -->
                    @if(count($selected_tests) > 0)
                        <div class="bg-slate-50/70 rounded-2xl p-4 border border-slate-200/80 space-y-2.5 text-right font-arabic">
                            <span class="text-xs font-bold text-slate-600 block border-b border-slate-200 pb-1.5 font-arabic">قائمة التحاليل المطلوبة للفاتورة:</span>
                            <div class="space-y-1.5 max-h-48 overflow-y-auto">
                                @foreach($this->selectedTestsObjects as $item)
                                    <div class="flex items-center justify-between text-xs py-1 border-b border-slate-100 last:border-0">
                                        <div class="flex items-center gap-2">
                                            <button type="button" wire:click="removeTest({{ $item->id }})" class="text-rose-400 hover:text-rose-600 font-black text-sm" title="إزالة">&times;</button>
                                            <span class="font-bold text-slate-800 font-sans">{{ $item->name }}</span>
                                            @if($item->arabic_name)
                                                <span class="text-slate-400 font-arabic text-[11px]">({{ $item->arabic_name }})</span>
                                            @endif
                                        </div>
                                        <span class="font-black text-teal-700 font-sans">EGP {{ number_format($item->price, 0) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">ملاحظات الطبيب أو المعمل (اختياري)</label>
                        <textarea wire:model="notes" rows="3" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-arabic text-xs sm:text-sm" placeholder="أية ملاحظات سريرية أو طبية خاصة بهذه الزيارة..."></textarea>
                    </div>
                </div>

                <div class="bg-slate-50/60 rounded-2xl p-4 sm:p-5 border border-slate-200/80 space-y-3 text-right font-arabic">
                    <div class="flex justify-between items-center text-xs sm:text-sm">
                        <span class="text-slate-500 font-arabic">مجموع التحاليل</span>
                        <span class="font-bold text-slate-900 font-sans">EGP {{ number_format($this->totalPrice, 0) }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center text-xs sm:text-sm">
                        <span class="text-slate-500 font-arabic">قيمة الخصم</span>
                        <div class="flex items-center gap-1.5" dir="ltr">
                            <span class="text-[11px] text-slate-400 font-sans">EGP</span>
                            <input type="number" wire:model.live="discount" class="w-20 py-1 px-2 rounded-xl border-slate-200 shadow-xs focus:border-teal-500 focus:ring focus:ring-teal-200 font-sans text-center font-bold text-xs sm:text-sm">
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center pt-3 border-t border-slate-200 text-xs sm:text-sm">
                        <span class="font-black text-slate-800 font-arabic">الصافي المطلوب</span>
                        <span class="text-base sm:text-lg font-black text-teal-700 font-sans">EGP {{ number_format($this->finalPrice, 0) }}</span>
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t border-slate-200 text-xs sm:text-sm">
                        <span class="font-bold text-slate-700 font-arabic">المدفوع الآن</span>
                        <div class="flex items-center gap-1.5" dir="ltr">
                            <span class="text-[11px] text-slate-400 font-sans">EGP</span>
                            <input type="number" wire:model.live="amount_paid" class="w-20 py-1 px-2 rounded-xl border-teal-400 shadow-xs focus:border-teal-600 focus:ring focus:ring-teal-200 font-sans text-center font-black bg-teal-50 text-teal-800 text-xs sm:text-sm">
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-2 text-xs sm:text-sm">
                        <span class="font-bold text-slate-500 font-arabic">المتبقي</span>
                        <span class="font-black font-sans {{ $this->remainingPrice > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            EGP {{ number_format($this->remainingPrice, 0) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-2 pb-6">
            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center py-3 sm:py-3.5 px-8 border border-transparent shadow-lg shadow-teal-600/20 text-sm sm:text-base font-bold rounded-xl text-white bg-gradient-to-r from-teal-600 to-blue-600 hover:from-teal-700 hover:to-blue-700 transition-all font-arabic">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                حفظ زيارة المريض وإصدار الإيصال
            </button>
        </div>
    </form>
</div>
