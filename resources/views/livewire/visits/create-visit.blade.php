<div class="max-w-5xl mx-auto py-10 sm:px-6 lg:px-8 font-sans">
    <!-- Header (Arabic) -->
    <div class="mb-8 text-right">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight font-arabic">تسجيل زيارة طبية جديدة</h2>
        <p class="mt-2 text-sm text-slate-500 font-arabic">تسجيل بيانات المريض وإسناد التحاليل والفحوصات المطلوبة لإصدار الفاتورة.</p>
    </div>

    <form wire:submit.prevent="saveVisit" class="space-y-8 text-right">
        
        <!-- Patient Selection Card -->
        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 rounded-t-2xl flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-800 font-arabic">١. بيانات المريض</h3>
                <div class="flex items-center">
                    <label class="inline-flex items-center cursor-pointer gap-2">
                        <input type="checkbox" wire:model.live="is_new_patient" class="form-checkbox h-5 w-5 text-teal-600 rounded border-slate-300">
                        <span class="text-sm font-bold text-slate-700 font-arabic">مريض جديد (تسجيل لأول مرة)</span>
                    </label>
                </div>
            </div>
            
            <div class="p-6">
                @if(!$is_new_patient)
                    <div class="space-y-4">
                        @if($patient_id)
                            <!-- Selected Patient Card -->
                            @php
                                $selectedPatient = \App\Models\Patient::find($patient_id);
                            @endphp
                            @if($selectedPatient)
                                <div class="p-4 bg-teal-50/50 border border-teal-100 rounded-2xl flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="h-12 w-12 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-bold text-slate-800">{{ $selectedPatient->name }}</div>
                                            <div class="text-xs text-slate-500 mt-1 flex gap-2 justify-start">
                                                <span>هاتف: {{ $selectedPatient->phone }}</span>
                                                <span>•</span>
                                                <span>العمر: {{ $selectedPatient->age }} {{ $selectedPatient->age_unit == 'Years' ? 'سنة' : ($selectedPatient->age_unit == 'Months' ? 'شهر' : 'يوم') }}</span>
                                                <span>•</span>
                                                <span>النوع: {{ strtolower($selectedPatient->gender) === 'male' ? 'ذكر' : 'أنثى' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" wire:click="clearSelectedPatient" class="text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-3.5 py-2 rounded-xl border border-rose-100 transition-all font-arabic">
                                        تغيير المريض
                                    </button>
                                </div>
                                <input type="hidden" wire:model="patient_id" name="patient_id">
                            @endif
                        @else
                            <!-- Search & Dropdown Select -->
                            <div class="relative" x-data="{ showDropdown: true }" @click.away="showDropdown = false">
                                <label class="block text-sm font-bold text-slate-700 mb-2 font-arabic">ابحث عن المريض المسجل</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    </div>
                                    <input type="text" 
                                           wire:model.live.debounce.150ms="patient_search" 
                                           @focus="showDropdown = true"
                                           dir="rtl"
                                           placeholder="اكتب اسم المريض أو رقم الهاتف للبحث..." 
                                           class="block w-full pr-10 pl-4 py-3 rounded-xl border-slate-200 focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-arabic text-sm text-right">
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
                                                                class="w-full flex items-center justify-between px-4 py-3.5 hover:bg-teal-50/50 transition-all text-right font-sans">
                                                            <div class="text-right">
                                                                <div class="text-sm font-bold text-slate-800 font-arabic">{{ $patient->name }}</div>
                                                                <div class="text-xs text-slate-400 mt-1 flex gap-2 justify-start">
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
                                            <div class="p-4 text-center text-sm text-slate-400 font-arabic">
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
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">الاسم بالكامل</label>
                            <input type="text" wire:model="new_patient.name" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50">
                            @error('new_patient.name') <span class="text-rose-500 text-xs block mt-1 font-arabic">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">رقم الهاتف</label>
                            <input type="text" wire:model="new_patient.phone" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-sans" dir="ltr">
                            @error('new_patient.phone') <span class="text-rose-500 text-xs block mt-1 font-arabic">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">العمر</label>
                                <input type="number" wire:model="new_patient.age" min="0" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-sans">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">الوحدة</label>
                                <select wire:model="new_patient.age_unit" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-arabic">
                                    <option value="Years">سنة</option>
                                    <option value="Months">شهر</option>
                                    <option value="Days">يوم</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">النوع</label>
                            <select wire:model="new_patient.gender" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-arabic">
                                <option value="male">ذكر</option>
                                <option value="female">أنثى</option>
                            </select>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tests Selection Card -->
        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-800 font-arabic">٢. تحديد الفحوصات والتحاليل المطلوبة</h3>
                <span class="bg-teal-100 text-teal-800 text-xs font-bold px-3 py-1 rounded-full font-arabic">{{ count($selected_tests) }} تحليل محدد</span>
            </div>
            
            <div class="p-6 space-y-6">
                <!-- Search input for tests -->
                <div>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" wire:model.live.debounce.150ms="test_search" placeholder="ابحث عن التحاليل بالاسم العربي أو الإنجليزي لتصفية القائمة أدناه..." class="block w-full pr-10 pl-4 py-3.5 rounded-xl border-slate-200 focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-arabic text-sm text-right">
                    </div>
                </div>

                <!-- Popular / Frequently Used Tests -->
                @if($this->popularTests->isNotEmpty())
                    <div class="text-right">
                        <span class="text-[11px] font-bold text-slate-400 block mb-2 font-arabic">التحاليل الأكثر استخداماً وسحباً:</span>
                        <div class="flex flex-wrap gap-2 justify-start">
                            @foreach($this->popularTests as $popular)
                                <button type="button" wire:click="toggleTest({{ $popular->id }})" class="px-3.5 py-2 rounded-xl text-xs font-bold border transition-all font-arabic {{ in_array((string)$popular->id, $selected_tests) ? 'bg-teal-600 text-white border-teal-600 shadow-md shadow-teal-500/10' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100/80 hover:border-slate-300' }}">
                                    {{ $popular->name }}
                                    @if($popular->arabic_name)
                                        <span class="opacity-70 text-[10px] font-medium mr-0.5">({{ $popular->arabic_name }})</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Available Tests List -->
                <div>
                    @if($this->availableTests->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 h-64 overflow-y-auto pl-2">
                            @foreach($this->availableTests as $test)
                                <label class="flex items-center p-4 border border-slate-100 rounded-xl cursor-pointer hover:bg-slate-50 hover:border-teal-300 transition-all {{ in_array($test->id, $selected_tests) ? 'bg-teal-50/30 border-teal-500 ring-1 ring-teal-500' : '' }}">
                                    <input type="checkbox" wire:model.live="selected_tests" value="{{ $test->id }}" class="form-checkbox h-5 w-5 text-teal-600 rounded border-slate-300 ml-3">
                                    <div class="flex-1 text-right">
                                        <div class="text-sm font-bold text-slate-850">{{ $test->name }}</div>
                                        <div class="text-xs text-slate-400 mt-1 font-arabic" dir="rtl">{{ $test->arabic_name }}</div>
                                        <div class="text-xs text-teal-600 font-bold font-sans mt-1">EGP {{ number_format($test->price, 0) }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <div class="py-12 border border-dashed border-slate-200 rounded-2xl text-center text-sm text-slate-400 font-arabic">
                            لا توجد تحاليل مطابقة لبحثك في قاعدة البيانات.
                        </div>
                    @endif
                </div>
                @error('selected_tests') <span class="text-rose-500 text-xs mt-2 block font-arabic">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Financials Card -->
        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-50 bg-slate-50/50">
                <h3 class="text-lg font-bold text-slate-800 font-arabic">٣. الحساب والدفع والاعتماد</h3>
            </div>
            
            <div class="p-6 grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">ملاحظات الطبيب أو المعمل (اختياري)</label>
                        <textarea wire:model="notes" rows="4" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-arabic"></textarea>
                    </div>
                </div>

                <div class="bg-slate-50/50 rounded-2xl p-6 border border-slate-100/80 space-y-4 text-right">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500 font-arabic">المجموع الفرعي للتحاليل</span>
                        <span class="text-base font-bold text-slate-900 font-sans">EGP {{ number_format($this->totalPrice, 0) }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500 font-arabic">قيمة الخصم</span>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-slate-400 font-arabic">ج.م</span>
                            <input type="number" wire:model.live="discount" class="w-24 rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-sans text-center font-bold">
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                        <span class="text-base font-black text-slate-800 font-arabic">إجمالي المطلوب</span>
                        <span class="text-xl font-black text-teal-600 font-sans">EGP {{ number_format($this->finalPrice, 0) }}</span>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                        <span class="text-sm font-bold text-slate-800 font-arabic">المبلغ المدفوع حالياً</span>
                        <input type="number" wire:model.live="amount_paid" class="w-24 rounded-xl border-teal-500 shadow-sm focus:border-teal-600 focus:ring focus:ring-teal-200 font-sans text-center font-black bg-teal-50 text-teal-800">
                    </div>

                    <div class="flex justify-between items-center pt-2">
                        <span class="text-sm font-bold text-slate-400 font-arabic">المبلغ المتبقي</span>
                        <span class="text-base font-bold font-sans {{ $this->remainingPrice > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            EGP {{ number_format($this->remainingPrice, 0) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-4">
            <button type="submit" class="inline-flex items-center justify-center py-4 px-10 border border-transparent shadow-lg text-base font-bold rounded-xl text-white bg-gradient-to-r from-teal-600 to-blue-600 hover:from-teal-700 hover:to-blue-700 transition-all transform hover:scale-[1.02] font-arabic">
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                حفظ زيارة المريض وإصدار الإيصال
            </button>
        </div>
    </form>
</div>
