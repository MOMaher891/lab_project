<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8 font-sans text-right">
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl flex items-center justify-between flex-row shadow-sm">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-sm font-bold font-arabic">{{ session('message') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 mr-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif
    
    <!-- Header Card (Arabic) -->
    <div class="bg-white border border-slate-100 rounded-3xl overflow-hidden mb-8 relative">
        <div class="absolute top-0 left-0 p-8 opacity-5 pointer-events-none">
            <svg class="w-48 h-48 text-teal-800" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
        </div>
        
        <div class="p-8 sm:p-10 flex flex-col sm:flex-row items-center sm:items-start justify-between relative z-10 gap-6">
            <div class="flex items-center gap-6">
                <div class="h-24 w-24 rounded-full bg-gradient-to-br from-teal-50 to-teal-100 flex items-center justify-center border-4 border-white shadow-md">
                    <span class="text-3xl font-extrabold text-teal-700">{{ mb_substr($patient->name, 0, 1) }}</span>
                </div>
                <div class="text-right">
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">{{ $patient->name }}</h2>
                    <div class="mt-2 flex flex-wrap gap-3 justify-start">
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-semibold bg-slate-50 border border-slate-100 text-slate-600 font-sans" dir="ltr">
                            <svg class="w-4 h-4 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            {{ $patient->phone }}
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-bold bg-teal-50/60 border border-teal-100 text-teal-700 font-arabic">
                            العمر: {{ $patient->age }} @if($patient->age_unit === 'Years') سنة @elseif($patient->age_unit === 'Months') شهر @else يوم @endif / @if(strtolower($patient->gender) === 'male') ذكر @else أنثى @endif
                        </span>
                        <button type="button" wire:click="startEdit" class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-bold bg-blue-50/80 border border-blue-100 text-blue-700 font-arabic hover:bg-blue-100 transition-colors">
                            <svg class="w-3.5 h-3.5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            تعديل البيانات
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Financial Summary (Arabic) -->
            <div class="flex gap-4 text-center">
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 min-w-[120px]">
                    <div class="text-xs text-slate-400 font-bold font-arabic mb-1">إجمالي الزيارات</div>
                    <div class="text-2xl font-black text-slate-800 font-sans">{{ $visits->count() }}</div>
                </div>
                <div class="bg-teal-50/50 rounded-2xl p-4 border border-teal-100 min-w-[120px]">
                    <div class="text-xs text-teal-700 font-bold font-arabic mb-1">إجمالي المدفوع</div>
                    <div class="text-2xl font-black text-teal-700 font-sans">EGP {{ number_format($totalPaid, 0) }}</div>
                </div>
                <div class="bg-rose-50/50 rounded-2xl p-4 border border-rose-100 min-w-[120px]">
                    <div class="text-xs text-rose-700 font-bold font-arabic mb-1">المتبقي للمعمل</div>
                    <div class="text-2xl font-black {{ $outstanding > 0 ? 'text-rose-700' : 'text-emerald-600' }} font-sans">
                        EGP {{ number_format($outstanding, 0) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline (RTL Aligned) -->
    <div class="relative max-w-4xl mx-auto">
        @if($visits->count() > 0)
            <!-- Line on the right side in RTL -->
            <div class="absolute top-0 bottom-0 w-0.5 bg-slate-200" style="right: 110px;"></div>
            
            <div class="space-y-12">
                @foreach($visits as $visit)
                    <div class="relative pl-2" style="padding-right: 140px;">
                        <!-- Timeline Dot (RTL: right side) -->
                        <div class="absolute top-6 rounded-full border-4 border-white shadow-sm {{ $visit->status === 'completed' ? 'bg-emerald-500' : 'bg-teal-500' }}" style="right: 102px; width: 18px; height: 18px;"></div>
                        
                        <!-- Date Badge (RTL: right-0) -->
                        <div class="absolute right-0 top-5 text-center" style="width: 90px;">
                            <div class="text-sm font-bold text-slate-800 font-sans">{{ $visit->created_at->format('d M') }}</div>
                            <div class="text-xs text-slate-400 font-sans mt-0.5">{{ $visit->created_at->format('Y') }}</div>
                        </div>

                        <!-- Visit Card -->
                        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            
                            <!-- Card Header -->
                            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                                <div class="flex items-center gap-3">
                                    <h3 class="text-base font-bold text-slate-800 font-sans">زيارة رقم #{{ $visit->visit_code }}</h3>
                                    @if($visit->status === 'completed')
                                        <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 font-arabic">معتمدة ومكتملة</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100 font-arabic">قيد المراجعة</span>
                                    @endif
                                </div>
                                <div class="text-sm font-bold text-slate-500 font-sans">
                                    إجمالي الفاتورة: EGP {{ number_format($visit->total_amount, 0) }}
                                </div>
                            </div>
                            
                            <!-- Card Body -->
                            <div class="p-6 text-right">
                                <!-- Requested Tests -->
                                <div class="mb-6">
                                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3 font-arabic">الفحوصات والتحاليل المطلوبة</h4>
                                    <div class="flex flex-wrap gap-2 justify-start">
                                        @foreach($visit->visitTests as $vt)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-sm font-bold bg-teal-50/30 text-teal-800 border border-teal-100">
                                                <span>{{ $vt->test->name ?? 'تحليل غير معروف' }}</span>
                                                @if($vt->status === 'completed')
                                                    <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Notes & Attachments -->
                                @if($visit->notes || $visit->attachments->count() > 0)
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                                        @if($visit->notes)
                                            <div class="text-right">
                                                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 font-arabic">ملاحظات الطبيب والمعمل</h4>
                                                <p class="text-sm text-amber-900 bg-amber-50/50 p-3 rounded-xl border border-amber-100 font-arabic">{{ $visit->notes }}</p>
                                            </div>
                                        @endif
                                        
                                        @if($visit->attachments->count() > 0)
                                            <div class="text-right">
                                                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 font-arabic">المرفقات والملفات</h4>
                                                <ul class="space-y-2">
                                                    @foreach($visit->attachments as $attachment)
                                                        <li>
                                                            <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="flex items-center p-2 rounded-xl hover:bg-slate-50 transition-colors border border-slate-100 group justify-between">
                                                                <div class="flex items-center gap-2">
                                                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                                    <span class="text-sm text-slate-600 group-hover:text-teal-600 font-medium truncate max-w-[150px]">{{ $attachment->file_name ?? 'ملف مرفق' }}</span>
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
                            
                            <!-- Card Footer: Actions -->
                            <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex justify-start gap-3">
                                <a href="{{ route('visits.report', $visit->id) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-bold rounded-xl text-white bg-gradient-to-r from-teal-600 to-blue-600 hover:from-teal-700 hover:to-blue-700 transition-all font-arabic">
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    طباعة تقرير التحليل
                                </a>
                                <a href="{{ route('visits.results', $visit->id) }}" class="inline-flex items-center px-4 py-2 border border-slate-200 shadow-sm text-sm font-bold rounded-xl text-slate-700 bg-white hover:bg-slate-50 transition-all font-arabic">
                                    تعديل وإدخال النتائج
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
                    <a href="{{ route('visits.create') }}" class="inline-flex items-center px-6 py-3 border border-transparent shadow-sm text-base font-bold rounded-xl text-white bg-teal-600 hover:bg-teal-700 transition-colors font-arabic">
                        تسجيل أول زيارة مريض
                    </a>
                </div>
            </div>
        @endif
    </div>
    <!-- Edit Patient Modal -->
    <div x-data="{ show: @entangle('showEditModal') }" x-show="show" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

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
