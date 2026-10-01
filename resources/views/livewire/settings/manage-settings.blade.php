<div class="max-w-7xl mx-auto py-6 sm:py-10 px-4 sm:px-6 lg:px-8 font-sans text-right">
    
    <!-- Header (Arabic) -->
    <div class="mb-6 sm:mb-8 text-right">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight font-arabic">إعدادات المعمل وتخصيص النظام</h2>
        <p class="mt-1 sm:mt-2 text-xs sm:text-sm text-slate-500 font-arabic">إدارة بارامترات النظام، الهواتف الرسمية، العناوين، والشعار الرسمي المعتمد بالفواتير وتقارير التحاليل.</p>
    </div>

    <!-- Success Message -->
    @if (session()->has('message'))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.500ms
             class="mb-6 rounded-xl bg-emerald-50 p-4 border border-emerald-200 flex items-center justify-between flex-row-reverse">
            <div class="flex items-center gap-2 flex-row-reverse">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-emerald-800 font-arabic">
                        {{ session('message') }}
                    </p>
                </div>
            </div>
            <button @click="show = false" class="text-emerald-500 font-bold">&times;</button>
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-6">
        <!-- Main Settings Card -->
        <div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden">
            <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-slate-50 bg-slate-50/50 text-right">
                <h3 class="text-base sm:text-lg font-bold text-slate-800 font-arabic">البيانات الأساسية وتفاصيل الاتصال</h3>
            </div>
            
            <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 text-right">
                <!-- Lab Name (AR) -->
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">اسم المعمل (بالعربية)</label>
                    <input type="text" wire:model="lab_name_ar" dir="rtl"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-arabic text-sm">
                </div>
                <!-- Lab Name (EN) -->
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">اسم المعمل (بالإنجليزية)</label>
                    <input type="text" wire:model="lab_name_en" dir="ltr"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-sans text-right text-sm">
                </div>

                <!-- Phones -->
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">رقم الهاتف للاستعلامات والدعم</label>
                    <input type="text" wire:model="phone_inquiries" dir="ltr"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-sans text-right text-sm">
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">رقم الهاتف لحجز الزيارات المنزلية</label>
                    <input type="text" wire:model="phone_home_visits" dir="ltr"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-sans text-right text-sm">
                </div>
                
                <!-- Financial & Management -->
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">تفاصيل الحساب المالي (إينستاباي / محفظة فودافون كاش)</label>
                    <input type="text" wire:model="instapay_details" dir="rtl"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-arabic text-sm">
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">إدارة المعمل والتواقيع (مثال: د. ماهر محمد سليمان)</label>
                    <input type="text" wire:model="management_info" dir="rtl"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-arabic text-sm">
                </div>
                
                <!-- Address & Working Hours -->
                <div class="md:col-span-2">
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">عنوان المركز الرئيسي والفروع</label>
                    <input type="text" wire:model="lab_address" dir="rtl" placeholder="شارع التحرير، وسط البلد، أمام المقر الرئيسي لبنك مصر."
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-arabic text-sm">
                    <p class="text-xs text-slate-400 mt-1 font-arabic">يظهر في بطاقة أوقات العمل وعناوين الفروع على الصفحة الرئيسية.</p>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">أوقات العمل (من السبت إلى الخميس)</label>
                    <input type="text" wire:model="working_hours_sat_thu" dir="ltr" placeholder="09:00 AM - 11:00 PM"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-sans text-right text-sm">
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">أوقات العمل (يوم الجمعة)</label>
                    <input type="text" wire:model="working_hours_friday" dir="ltr" placeholder="02:00 PM - 10:00 PM"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-sans text-right text-sm">
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">ملاحظات وشروط إخلاء المسؤولية (تظهر أسفل تقرير النتائج PDF المطبوع)</label>
                    <textarea wire:model="disclaimer_notes" rows="3" dir="rtl"
                              class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-arabic text-sm"></textarea>
                </div>
            </div>
        </div>

        <!-- SEO & Search Engine Optimization Card -->
        <div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden">
            <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <div class="text-right">
                    <h3 class="text-base sm:text-lg font-bold text-slate-800 font-arabic flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        تهيئة محركات البحث (SEO) والظهور في جوجل
                    </h3>
                    <p class="text-xs text-slate-500 font-arabic mt-1">تساعد هذه البيانات في ظهور المعمل بالمراتب الأولى عند بحث العملاء في جوجل عن (معمل الرحمن للتحاليل الطبية / معمل الرحمن الخصوص).</p>
                </div>
            </div>
            
            <div class="p-4 sm:p-6 space-y-4 sm:space-y-6 text-right">
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">عنوان الموقع لمحركات البحث (Meta Title)</label>
                    <input type="text" wire:model="seo_title" dir="rtl" placeholder="معمل الرحمن للتحاليل الطبية - الخصوص | دقة وسرعة في النتائج"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-arabic text-sm">
                    <p class="text-xs text-slate-400 mt-1 font-arabic">العنوان الرئيسي الذي يظهر كنتيجة بحث في جوجل وفي شريط المتصفح.</p>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">الوصف المختصر للمعمل في جوجل (Meta Description)</label>
                    <textarea wire:model="seo_description" rows="3" dir="rtl" placeholder="معمل الرحمن للتحاليل الطبية بالخصوص..."
                              class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-arabic text-sm"></textarea>
                    <p class="text-xs text-slate-400 mt-1 font-arabic">الوصف التوضيحي الذي يظهر تحت العنوان في نتائج بحث Google.</p>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">الكلمات المفتاحية والدلالية (Keywords)</label>
                    <input type="text" wire:model="seo_keywords" dir="rtl" placeholder="معمل الرحمن للتحاليل الطبية, معمل الرحمن الخصوص, معمل تحاليل في الخصوص"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-arabic text-sm">
                    <p class="text-xs text-slate-400 mt-1 font-arabic">افصل بين كل كلمة وأخرى بفاصلة ( , ).</p>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-1 font-arabic">رمز إثبات ملكية جوجل (Google Site Verification Code)</label>
                    <input type="text" wire:model="google_site_verification" dir="ltr" placeholder="google-site-verification=xxxxxxxxxxxx"
                           class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 transition-colors font-sans text-right text-sm">
                    <p class="text-xs text-slate-400 mt-1 font-arabic">كود التحقق الخاص بـ Google Search Console لتأكيد ملكية الموقع وأرشفته فوراً.</p>
                </div>
            </div>
        </div>

        <!-- File Uploads Card -->
        <div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden">
            <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-slate-50 bg-slate-50/50 text-right">
                <h3 class="text-base sm:text-lg font-bold text-slate-800 font-arabic">الشعار الرسمي المعتمد والتوقيعات</h3>
            </div>
            
            <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 text-center">
                <!-- Logo -->
                <div class="flex flex-col items-center justify-center border-2 border-dashed border-slate-200 rounded-2xl p-4 sm:p-6 hover:bg-slate-50/50 transition-colors relative group">
                    <div class="w-full text-center">
                        @if ($logo)
                            <img src="{{ $logo->temporaryUrl() }}" class="mx-auto h-24 object-contain rounded-lg shadow-sm mb-4">
                        @elseif ($existing_logo)
                            <div class="relative inline-block mb-4">
                                <img src="{{ asset('storage/' . $existing_logo) }}" class="mx-auto h-24 object-contain rounded-lg shadow-sm">
                                <button type="button" wire:click="removeLogo" wire:confirm="هل أنت متأكد من رغبتك في حذف الشعار؟" class="absolute -top-2 -right-2 bg-rose-500 text-white rounded-full p-1 hover:bg-rose-600 shadow transition-all" title="حذف الشعار">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @else
                            <svg class="mx-auto h-12 w-12 text-slate-350 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        @endif
                        <div>
                            <label class="relative cursor-pointer bg-white rounded-lg border border-slate-200 px-4 py-2 text-xs sm:text-sm font-bold text-teal-600 hover:text-teal-700 transition-colors shadow-sm focus-within:outline-none inline-block">
                                <span>تحميل الشعار الرسمي للمعمل</span>
                                <input type="file" wire:model="logo" class="sr-only" accept="image/*">
                            </label>
                        </div>
                        <div wire:loading wire:target="logo" class="text-xs text-teal-600 font-bold mt-2">جاري رفع الملف...</div>
                        @error('logo') <span class="text-xs text-rose-500 block mt-1 font-arabic">{{ $message }}</span> @enderror
                        <p class="text-[10px] text-slate-400 mt-3 font-arabic">ملفات PNG أو JPG أو SVG بحد أقصى 5 ميجابايت</p>
                    </div>
                </div>

                <!-- Signature -->
                <div class="flex flex-col items-center justify-center border-2 border-dashed border-slate-200 rounded-2xl p-4 sm:p-6 hover:bg-slate-50/50 transition-colors relative group">
                    <div class="w-full text-center">
                        @if ($digital_signature)
                            <img src="{{ $digital_signature->temporaryUrl() }}" class="mx-auto h-24 object-contain rounded-lg shadow-sm mb-4">
                        @elseif ($existing_signature)
                            <div class="relative inline-block mb-4">
                                <img src="{{ asset('storage/' . $existing_signature) }}" class="mx-auto h-24 object-contain rounded-lg shadow-sm">
                                <button type="button" wire:click="removeSignature" wire:confirm="هل أنت متأكد من رغبتك في حذف التوقيع؟" class="absolute -top-2 -right-2 bg-rose-500 text-white rounded-full p-1 hover:bg-rose-600 shadow transition-all" title="حذف التوقيع">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @else
                            <svg class="mx-auto h-12 w-12 text-slate-350 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        @endif
                        <div>
                            <label class="relative cursor-pointer bg-white rounded-lg border border-slate-200 px-4 py-2 text-xs sm:text-sm font-bold text-teal-600 hover:text-teal-700 transition-colors shadow-sm focus-within:outline-none inline-block">
                                <span>تحميل توقيع المدير الطبي المعتمد</span>
                                <input type="file" wire:model="digital_signature" class="sr-only" accept="image/*">
                            </label>
                        </div>
                        <div wire:loading wire:target="digital_signature" class="text-xs text-teal-600 font-bold mt-2">جاري رفع الملف...</div>
                        @error('digital_signature') <span class="text-xs text-rose-500 block mt-1 font-arabic">{{ $message }}</span> @enderror
                        <p class="text-[10px] text-slate-400 mt-3 font-arabic">ينصح باستخدام صورة توقيع بخلفية شفافة PNG بحد أقصى 5 ميجابايت</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end pt-2 sm:pt-4">
            <button type="submit" class="w-full sm:w-auto inline-flex justify-center py-3.5 px-8 border border-transparent shadow-lg text-sm font-bold rounded-xl text-white bg-teal-600 hover:bg-teal-700 transform transition-all hover:scale-[1.02] font-arabic">
                <span wire:loading.remove wire:target="save">حفظ وتحديث الإعدادات</span>
                <span wire:loading wire:target="save" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    جاري حفظ الإعدادات...
                </span>
            </button>
        </div>
    </form>
</div>
