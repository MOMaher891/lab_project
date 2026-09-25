<div class="w-full max-w-7xl mx-auto py-4 sm:py-8 px-4 sm:px-6 lg:px-8 font-sans text-right" dir="rtl">
    <!-- Header (Arabic) -->
    <div class="mb-5 sm:mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4 text-right">
        <div>
            <h2 class="text-xl sm:text-3xl font-black text-slate-800 tracking-tight font-arabic">دليل ملفات المرضى</h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 font-arabic">البحث في السجلات الطبية للمرضى ومراجعة أرشيف الفحوصات الخاصة بهم.</p>
        </div>
        <a href="{{ route('visits.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-3 border border-transparent shadow-md text-xs sm:text-sm font-bold rounded-xl text-white bg-gradient-to-r from-teal-600 to-blue-600 hover:from-teal-700 hover:to-blue-700 transition-all font-arabic">
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            تسجيل مريض وزيارة جديدة
        </a>
    </div>

    <!-- Main Card -->
    <div class="bg-white border border-slate-100 rounded-2xl sm:rounded-3xl shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row justify-between items-center gap-3">
            <!-- Search bar -->
            <div class="w-full sm:w-1/2 relative rounded-xl shadow-xs">
                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" class="focus:ring-teal-500 focus:border-teal-500 block w-full pr-10 pl-4 py-2.5 text-xs sm:text-sm border-slate-200 rounded-xl transition-colors font-arabic" placeholder="البحث باسم المريض أو رقم الهاتف...">
            </div>
            <div class="text-xs sm:text-sm font-bold text-slate-500 font-arabic flex items-center justify-between w-full sm:w-auto gap-2">
                <span>إجمالي الملفات:</span>
                <span class="font-sans text-teal-700 bg-teal-50 px-3 py-1 rounded-lg border border-teal-100 font-black">{{ $patients->total() }}</span>
            </div>
        </div>

        <!-- 1. Mobile Cards View -->
        <div class="block sm:hidden p-4 space-y-3">
            @forelse($patients as $patient)
                <div class="bg-slate-50/70 border border-slate-200/80 rounded-2xl p-4 space-y-3 text-right shadow-xs">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0 h-11 w-11 bg-teal-50 border border-teal-100 rounded-xl flex items-center justify-center font-black text-teal-700 text-base shadow-2xs">
                                {{ mb_substr($patient->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="text-sm sm:text-base font-black text-slate-800 font-arabic">{{ $patient->name }}</div>
                                <div class="text-xs text-slate-400 font-sans mt-0.5" dir="ltr">{{ $patient->phone }}</div>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-teal-50 text-teal-700 border border-teal-100 font-sans flex-shrink-0">
                            {{ $patient->visits_count }} زيارة
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between pt-2.5 border-t border-slate-200/70 text-xs">
                        <span class="text-slate-500 font-arabic bg-white px-2.5 py-1 rounded-lg border border-slate-200/80 text-[11px]">
                            {{ $patient->age }} {{ $patient->age_unit === 'Years' ? 'سنة' : ($patient->age_unit === 'Months' ? 'شهر' : 'يوم') }} • {{ strtolower($patient->gender) === 'male' ? 'ذكر' : 'أنثى' }}
                        </span>
                        <a href="{{ route('patients.timeline', $patient->id) }}" class="inline-flex items-center gap-1 text-white bg-teal-600 hover:bg-teal-700 px-3 py-1.5 rounded-xl font-bold font-arabic text-xs shadow-xs transition-colors">
                            <span>الملف الطبي</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-slate-400 font-arabic text-xs">لا يوجد مرضى مسجلين</div>
            @endforelse
        </div>
        
        <!-- 2. Desktop Table View -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-right">
                <thead class="bg-slate-50/50">
                    <tr class="font-arabic font-bold text-xs text-slate-400">
                        <th class="px-6 py-3.5 tracking-wider">اسم المريض</th>
                        <th class="px-6 py-3.5 tracking-wider">رقم الهاتف</th>
                        <th class="px-6 py-3.5 tracking-wider">العمر / النوع</th>
                        <th class="px-6 py-3.5 tracking-wider">إجمالي الزيارات بالمعمل</th>
                        <th class="px-6 py-3.5 text-left tracking-wider">خيارات</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-50">
                    @forelse($patients as $patient)
                    <tr class="hover:bg-slate-50/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 h-10 w-10 bg-teal-50 border border-teal-100 rounded-lg flex items-center justify-center font-bold text-teal-700">
                                    {{ mb_substr($patient->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-slate-800">{{ $patient->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-slate-600 font-sans" dir="ltr">{{ $patient->phone }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-arabic">
                            <div class="text-sm text-slate-500">
                                {{ $patient->age }} 
                                @if($patient->age_unit === 'Years') سنة @elseif($patient->age_unit === 'Months') شهر @else يوم @endif
                                / 
                                @if(strtolower($patient->gender) === 'male') ذكر @else أنثى @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-lg text-xs font-black bg-teal-50 border border-teal-100 text-teal-700 font-sans">{{ $patient->visits_count }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-left text-sm font-medium">
                            <a href="{{ route('patients.timeline', $patient->id) }}" class="inline-flex items-center text-teal-600 hover:text-teal-700 bg-white border border-slate-200 shadow-sm px-3.5 py-2 rounded-xl hover:bg-slate-50 transition-colors font-arabic">
                                عرض الملف الطبي &larr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-arabic space-y-2">
                            <svg class="mx-auto h-12 w-12 text-slate-350" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <h3 class="mt-2 text-sm font-bold text-slate-800">لا يوجد مرضى مسجلين</h3>
                            <p class="text-xs text-slate-400">ابدأ بتسجيل زيارة وفحوصات لمريض جديد لتظهر البيانات في هذا الجدول.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 sm:px-6 py-3.5 sm:py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $patients->links() }}
        </div>
    </div>
</div>
