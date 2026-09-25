<div class="w-full max-w-7xl mx-auto py-4 sm:py-8 px-4 sm:px-6 lg:px-8 font-sans text-right" dir="rtl">
    <!-- Header (Arabic) -->
    <div class="mb-5 sm:mb-8 flex flex-col sm:flex-row-reverse justify-between items-start sm:items-end gap-4 text-right">
        <div>
            <h2 class="text-xl sm:text-3xl font-black text-slate-800 tracking-tight font-arabic">العروض وباقات الخصم</h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 font-arabic">إدارة باقات الفحوصات الدورية والخصومات والحملات التسويقية لمرضى المعمل.</p>
        </div>
        <button wire:click="create()" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-3 border border-transparent shadow-md text-xs sm:text-sm font-bold rounded-xl text-white bg-gradient-to-r from-teal-600 to-blue-600 hover:from-teal-700 hover:to-blue-700 transition-all font-arabic">
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            إضافة باقة عرض جديدة
        </button>
    </div>

    <!-- Messages -->
    @if (session()->has('message'))
        <div x-data="{ show: true }" x-show="show" class="mb-6 rounded-xl bg-emerald-50 p-4 border border-emerald-200 flex justify-between flex-row-reverse">
            <p class="text-sm font-bold text-emerald-800 font-arabic">{{ session('message') }}</p>
            <button @click="show = false" class="text-emerald-500 font-bold">&times;</button>
        </div>
    @endif

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @foreach($offers as $offer)
            <div class="bg-white border {{ $offer->is_active ? 'border-teal-100 shadow-xs' : 'border-slate-200 opacity-75' }} rounded-2xl sm:rounded-3xl p-4 sm:p-6 relative overflow-hidden group hover:shadow-md transition-all">
                @if($offer->is_active)
                    <div class="absolute top-0 left-0 bg-emerald-500 text-white text-[10px] font-bold px-3 py-0.5 rounded-br-2xl font-arabic">نشط حالياً</div>
                @else
                    <div class="absolute top-0 left-0 bg-slate-400 text-white text-[10px] font-bold px-3 py-0.5 rounded-br-2xl font-arabic">غير مفعل</div>
                @endif

                <div class="text-2xl sm:text-3xl font-black text-teal-600 font-sans mb-1.5">{{ $offer->discount_percentage }}% <span class="text-xs font-bold font-arabic text-teal-600">خصم</span></div>
                <h3 class="text-base sm:text-lg font-bold text-slate-800 mb-1.5 font-arabic">{{ $offer->title }}</h3>
                <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed mb-3 font-arabic">{{ $offer->description }}</p>
                
                <div class="text-[11px] text-slate-400 font-arabic mb-3 pt-2.5 border-t border-slate-50">
                    @if($offer->start_date && $offer->end_date)
                        <span>الصلاحية: </span>
                        <span class="font-sans font-bold text-slate-500">{{ $offer->start_date->format('Y/m/d') }} - {{ $offer->end_date->format('Y/m/d') }}</span>
                    @else
                        <span>عرض مستمر ودائم</span>
                    @endif
                </div>
                
                <!-- Actions: Always visible on mobile, hover on desktop -->
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-50 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                    <button wire:click="edit({{ $offer->id }})" class="px-3 py-1 bg-teal-50 text-teal-700 hover:bg-teal-100 rounded-lg text-xs font-bold font-arabic transition-colors">تعديل</button>
                    <button wire:click="delete({{ $offer->id }})" class="px-3 py-1 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg text-xs font-bold font-arabic transition-colors" onclick="confirm('هل أنت متأكد من حذف هذه الباقة نهائياً؟') || event.stopImmediatePropagation()">حذف</button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal Form (Arabic) -->
    @if($isModalOpen)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/60 transition-opacity backdrop-blur-sm" aria-hidden="true" @click="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-3xl text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form wire:submit.prevent="store">
                    <div class="bg-white px-6 pt-6 pb-4 sm:p-6 text-right">
                        <h3 class="text-lg leading-6 font-black text-slate-800 mb-6 font-arabic border-b border-slate-50 pb-3">{{ $offerId ? 'تعديل بيانات الباقة العرض' : 'إضافة باقة عرض جديدة للمعمل' }}</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">عنوان الباقة / اسم العرض</label>
                                <input type="text" wire:model="title" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-arabic">
                                @error('title') <span class="text-rose-500 text-xs block mt-1 font-arabic">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">وصف الباقة والتحاليل المشمولة بها</label>
                                <textarea wire:model="description" rows="3" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-arabic"></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">نسبة الخصم (%)</label>
                                <input type="number" wire:model="discount_percentage" min="0" max="100" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 font-sans text-center font-bold">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">تاريخ بدء العرض</label>
                                    <input type="date" wire:model="start_date" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-sans text-center">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-1 font-arabic">تاريخ انتهاء العرض</label>
                                    <input type="date" wire:model="end_date" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-sans text-center">
                                </div>
                            </div>
                            
                            <div class="flex items-center flex-row-reverse justify-end gap-2 pt-2">
                                <span class="block text-sm font-bold text-slate-700 font-arabic">تفعيل العرض فوراً في المعمل والموقع</span>
                                <input type="checkbox" wire:model="is_active" class="h-5 w-5 text-teal-600 focus:ring-teal-500 border-slate-200 rounded">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer Buttons -->
                    <div class="bg-slate-50/50 px-6 py-4 flex flex-row-reverse gap-3 border-t border-slate-50">
                        <button type="submit" class="inline-flex justify-center py-2.5 px-6 border border-transparent shadow-md text-sm font-bold rounded-xl text-white bg-teal-600 hover:bg-teal-700 focus:outline-none font-arabic">
                            حفظ الباقة
                        </button>
                        <button type="button" wire:click="closeModal()" class="inline-flex justify-center py-2.5 px-6 border border-slate-200 shadow-sm text-sm font-bold rounded-xl text-slate-700 bg-white hover:bg-slate-50 focus:outline-none font-arabic">
                            إلغاء
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
