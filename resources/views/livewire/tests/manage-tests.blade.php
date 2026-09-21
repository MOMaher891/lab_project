<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8 font-sans text-right">
    <!-- Header (Arabic) -->
    <div class="mb-8 text-right">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight font-arabic">إدارة التحاليل وقائمة الأسعار</h2>
        <p class="mt-2 text-sm text-slate-500 font-arabic">تنظيم وإدارة كتالوج التحاليل الطبية والأسعار المعتمدة بالمعمل، وتعديلها دفعة واحدة.</p>
    </div>

    <!-- Success & Error Messages -->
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
                    <p class="text-sm font-bold text-emerald-800 font-arabic">{{ session('message') }}</p>
                </div>
            </div>
            <button @click="show = false" class="text-emerald-500 font-bold">&times;</button>
        </div>
    @endif
    @if (session()->has('error'))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.500ms
             class="mb-6 rounded-xl bg-rose-50 p-4 border border-rose-200 flex items-center justify-between flex-row-reverse">
            <div class="flex items-center gap-2 flex-row-reverse">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-rose-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-rose-800 font-arabic">{{ session('error') }}</p>
                </div>
            </div>
            <button @click="show = false" class="text-rose-500 font-bold">&times;</button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Upload & Actions (RTL) -->
        <div class="space-y-6">
            <!-- Upload Card -->
            <div class="bg-white border border-slate-100 shadow-sm rounded-2xl p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-3 font-arabic">استيراد وتحديث عبر إكسيل</h3>
                <p class="text-xs text-slate-400 mb-5 leading-relaxed font-arabic">
                    قم برفع ملف Excel (امتداد `.xlsx` أو `.csv`) لتحديث أو إدراج التحاليل دفعة واحدة. يجب أن يحتوي الملف على الأعمدة التالية بشكل متطابق: 
                    <code class="bg-slate-50 px-1.5 py-0.5 rounded border border-slate-100 font-sans text-xs">NAME TEST</code> (الاسم بالإنجليزية)، 
                    <code class="bg-slate-50 px-1.5 py-0.5 rounded border border-slate-100 font-sans text-xs">Arabic Name</code> (الاسم بالعربية)، 
                    <code class="bg-slate-50 px-1.5 py-0.5 rounded border border-slate-100 font-sans text-xs">SAMPLE</code> (نوع العينة)، 
                    <code class="bg-slate-50 px-1.5 py-0.5 rounded border border-slate-100 font-sans text-xs">price</code> (سعر التحليل).
                </p>
                
                <form wire:submit.prevent="importExcel" class="space-y-4">
                    <div x-data="{ isDropping: false }" 
                         @dragover.prevent="isDropping = true" 
                         @dragleave.prevent="isDropping = false" 
                         @drop.prevent="isDropping = false; $refs.fileInput.files = $event.dataTransfer.files; $refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }))"
                         :class="isDropping ? 'border-teal-500 bg-teal-50/50' : 'border-slate-200 bg-white'"
                         class="border-2 border-dashed rounded-2xl p-6 text-center transition-colors cursor-pointer hover:bg-slate-50/50"
                         @click="$refs.fileInput.click()">
                        
                        <svg class="mx-auto h-12 w-12 text-teal-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" />
                        </svg>
                        
                        <div class="text-sm text-teal-600 font-bold font-arabic">
                            @if($excelFile)
                                {{ $excelFile->getClientOriginalName() }}
                            @else
                                انقر هنا أو اسحب ملف Excel لرفعه
                            @endif
                        </div>
                        
                        <input type="file" wire:model="excelFile" x-ref="fileInput" class="hidden" accept=".xlsx, .csv">
                        @error('excelFile') <span class="text-xs text-rose-500 block mt-1 font-arabic">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" @if(!$excelFile) disabled @endif
                            class="w-full inline-flex justify-center py-3 px-4 border border-transparent shadow-md text-sm font-bold rounded-xl text-white bg-teal-600 hover:bg-teal-700 disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed transition-colors focus:outline-none font-arabic">
                        <span wire:loading.remove wire:target="importExcel">بدء استيراد وتحديث البيانات</span>
                        <span wire:loading wire:target="importExcel" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            جاري استيراد وتحديث الأسعار...
                        </span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Table (RTL Table) -->
        <div class="lg:col-span-2">
            <div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden">
                <div class="p-4 border-b border-slate-50 bg-slate-50/50 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <!-- Search Input & Add Button -->
                    <div class="w-full sm:w-2/3 flex gap-2">
                        <button type="button" wire:click="openCreateModal" class="inline-flex items-center justify-center px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all flex-row-reverse gap-1.5 font-arabic">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            إضافة جديد
                        </button>
                        <div class="flex-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" wire:model.live.debounce.300ms="search" class="focus:ring-teal-500 focus:border-teal-500 block w-full pr-10 pl-4 py-2 sm:text-sm border-slate-200 rounded-xl transition-colors font-arabic" placeholder="ابحث باسم التحليل بالإنجليزية أو العربية...">
                        </div>
                    </div>
                    <span class="text-xs font-bold bg-teal-50 border border-teal-100 text-teal-700 px-3 py-1 rounded-lg font-arabic flex items-center gap-1">
                        <span>إجمالي التحاليل:</span>
                        <span class="font-sans font-black">{{ $tests->total() }}</span>
                    </span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-right">
                        <thead class="bg-slate-50/50">
                            <tr class="font-arabic font-bold text-xs text-slate-400">
                                <th scope="col" class="px-6 py-3.5 tracking-wider">اسم الفحص والتحليل</th>
                                <th scope="col" class="px-6 py-3.5 tracking-wider">القسم / التخصص</th>
                                <th scope="col" class="px-6 py-3.5 tracking-wider">نوع العينة</th>
                                <th scope="col" class="px-6 py-3.5 tracking-wider">المدة (بالأيام)</th>
                                <th scope="col" class="px-6 py-3.5 tracking-wider">الحالة</th>
                                <th scope="col" class="px-6 py-3.5 tracking-wider">سعر الفحص</th>
                                <th scope="col" class="px-6 py-3.5 tracking-wider text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-50">
                            @forelse($tests as $test)
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-slate-800 font-sans">{{ $test->name }}</span>
                                        <span class="text-xs text-slate-400 font-arabic mt-1" dir="rtl">{{ $test->arabic_name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-arabic">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-slate-50 border border-slate-100 text-slate-600">
                                        {{ $test->category->name ?? 'غير محدد' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-arabic">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-teal-50 border border-teal-100 text-teal-700">
                                        {{ $test->sample_type ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-sans">
                                    {{ $test->processing_time_days ?? 0 }} يوم
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-arabic">
                                    @if($test->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-emerald-50 border border-emerald-100 text-emerald-700">نشط</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-rose-50 border border-rose-100 text-rose-700">معطل</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-teal-600 font-sans">
                                    EGP {{ number_format($test->price, 0) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <button type="button" wire:click="editTest({{ $test->id }})" class="inline-flex items-center justify-center p-1.5 bg-blue-50 border border-blue-100 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400 font-arabic space-y-1">
                                    <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                    <h4 class="font-bold text-slate-800">لا يوجد تحاليل مسجلة بالأسعار</h4>
                                    <p class="text-xs text-slate-400">يرجى رفع ملف Excel يحتوي على قائمة الأسعار للبدء.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $tests->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Edit & Create Test Modal -->
    @if($isEditModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('isEditModalOpen', false)"></div>

                <!-- Spacer to center modal -->
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal panel (Expanded to max-w-3xl) -->
                <div class="inline-block align-bottom bg-white rounded-3xl text-right overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full border border-slate-100">
                    <div class="bg-white px-6 pt-6 pb-4 sm:p-6 sm:pb-4">
                        <div class="text-right">
                            <h3 class="text-xl font-black text-slate-800 mb-6 font-arabic" id="modal-title">
                                {{ $editingTestId ? 'تعديل بيانات التحليل' : 'إضافة تحليل طبي جديد' }}
                            </h3>
                            
                            <form wire:submit.prevent="saveTest" class="space-y-4 font-arabic">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- Name (English) -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1.5">اسم التحليل (بالإنجليزية)</label>
                                        <input type="text" wire:model="editForm.name" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-sans font-semibold text-right" placeholder="e.g. Complete Blood Count (CBC)">
                                        @error('editForm.name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Arabic Name -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1.5">اسم التحليل (بالعربية)</label>
                                        <input type="text" wire:model="editForm.arabic_name" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-bold text-right" placeholder="مثال: صورة دم كاملة">
                                        @error('editForm.arabic_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- Category Dropdown -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1.5">القسم / التخصص</label>
                                        <select wire:model="editForm.category_id" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-bold text-right">
                                            <option value="">-- اختر القسم --</option>
                                            @foreach($this->categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('editForm.category_id') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Sample Type -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1.5">نوع العينة</label>
                                        <input type="text" wire:model="editForm.sample_type" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-bold text-right" placeholder="مثال: عينة دم أو سيروم">
                                        @error('editForm.sample_type') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
                                    <!-- Price -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1.5">سعر الفحص (ج.م)</label>
                                        <input type="number" wire:model="editForm.price" min="0" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-sans font-bold text-center">
                                        @error('editForm.price') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Processing Time -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1.5">مدة التحليل (بالأيام)</label>
                                        <input type="number" wire:model="editForm.processing_time_days" min="0" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-sans font-bold text-center">
                                        @error('editForm.processing_time_days') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Template Type -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 mb-1.5">قالب التقرير</label>
                                        <select wire:model="editForm.template_type" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 font-bold text-right">
                                            <option value="standard">قياسي (Standard)</option>
                                            <option value="microbiology">مزرعة (Microbiology)</option>
                                            <option value="narrative">سردي (Narrative)</option>
                                        </select>
                                        @error('editForm.template_type') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <!-- Active Status Toggle -->
                                    <div class="pt-4 flex items-center justify-end">
                                        <label class="inline-flex items-center cursor-pointer flex-row-reverse gap-2">
                                            <span class="text-sm font-bold text-slate-700">نشط ومتاح للطلب</span>
                                            <input type="checkbox" wire:model="editForm.is_active" class="form-checkbox h-5 w-5 text-teal-600 rounded border-slate-300">
                                        </label>
                                        @error('editForm.is_active') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <!-- Horizontal Divider -->
                                <hr class="my-6 border-slate-100">

                                <!-- Test Parameters Section -->
                                <div class="bg-slate-50/50 rounded-2xl p-4 border border-slate-100/50">
                                    <div class="flex justify-between items-center mb-4">
                                        <button type="button" wire:click="addParameterRow" class="inline-flex items-center justify-center px-3 py-1.5 bg-teal-50 border border-teal-100 text-teal-700 hover:bg-teal-100 text-xs font-bold rounded-xl shadow-sm transition-all gap-1.5 font-arabic">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                            إضافة عنصر قياس / فحص جديد
                                        </button>
                                        <h4 class="text-sm font-black text-slate-800 font-arabic">عناصر القياس والفحص للتحليل (Parameters)</h4>
                                    </div>

                                    <div class="space-y-4 max-h-[260px] overflow-y-auto pl-1 pr-1">
                                        @foreach($testParameters as $index => $param)
                                            <div class="p-4 bg-white rounded-2xl border border-slate-100 shadow-sm relative group transition-all hover:border-teal-200">
                                                
                                                <!-- Delete button -->
                                                <button type="button" wire:click="removeParameterRow({{ $index }})" 
                                                        class="absolute left-3 top-3 p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" 
                                                        title="حذف هذا العنصر">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>

                                                <!-- Inputs Grid -->
                                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pl-8">
                                                    <!-- Parameter Name -->
                                                    <div class="md:col-span-2">
                                                        <label class="block text-[10px] font-bold text-slate-400 mb-1">اسم العنصر (بالإنجليزية أو العربية) *</label>
                                                        <input type="text" wire:model="testParameters.{{ $index }}.name" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-teal-500 focus:ring focus:ring-teal-200 text-right" placeholder="مثال: Deoxy Cortisol 11">
                                                        @error("testParameters.{$index}.name") <span class="text-rose-500 text-[10px] mt-0.5 block">{{ $message }}</span> @enderror
                                                    </div>

                                                    <!-- Unit -->
                                                    <div>
                                                        <label class="block text-[10px] font-bold text-slate-400 mb-1">الوحدة</label>
                                                        <input type="text" wire:model="testParameters.{{ $index }}.unit" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-teal-500 focus:ring focus:ring-teal-200 text-center font-sans" placeholder="مثال: pg/ml">
                                                        @error("testParameters.{$index}.unit") <span class="text-rose-500 text-[10px] mt-0.5 block">{{ $message }}</span> @enderror
                                                    </div>

                                                    <!-- Min Value -->
                                                    <div>
                                                        <label class="block text-[10px] font-bold text-slate-400 mb-1">الحد الأدنى (رقمي)</label>
                                                        <input type="number" step="any" wire:model="testParameters.{{ $index }}.min_value" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-teal-500 focus:ring focus:ring-teal-200 text-center font-sans" placeholder="مثال: 11.5">
                                                        @error("testParameters.{$index}.min_value") <span class="text-rose-500 text-[10px] mt-0.5 block">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-3 pl-8">
                                                    <!-- Max Value -->
                                                    <div>
                                                        <label class="block text-[10px] font-bold text-slate-400 mb-1">الحد الأقصى (رقمي)</label>
                                                        <input type="number" step="any" wire:model="testParameters.{{ $index }}.max_value" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-teal-500 focus:ring focus:ring-teal-200 text-center font-sans" placeholder="مثال: 16.5">
                                                        @error("testParameters.{$index}.max_value") <span class="text-rose-500 text-[10px] mt-0.5 block">{{ $message }}</span> @enderror
                                                    </div>

                                                    <!-- Text normal range -->
                                                    <div class="md:col-span-3">
                                                        <label class="block text-[10px] font-bold text-slate-400 mb-1">المعدل الطبيعي (نصي - اختياري)</label>
                                                        <input type="text" wire:model="testParameters.{{ $index }}.normal_range_text" class="w-full rounded-xl border-slate-200 text-xs font-semibold focus:border-teal-500 focus:ring focus:ring-teal-200 text-right" placeholder="مثال: سلبي (Negative) أو 10 - 20 حسب الفئة العمرية">
                                                        @error("testParameters.{$index}.normal_range_text") <span class="text-rose-500 text-[10px] mt-0.5 block">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Footer actions inside form -->
                                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                                    <button type="button" wire:click="$set('isEditModalOpen', false)" class="inline-flex justify-center px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                                        إلغاء
                                    </button>
                                    <button type="submit" class="inline-flex justify-center px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-sm font-bold shadow-md shadow-teal-500/10 transition-colors">
                                        حفظ البيانات
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
