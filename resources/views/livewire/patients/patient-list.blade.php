<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8 font-sans">
    <!-- Header (Arabic) -->
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4 text-right">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight font-arabic">دليل ملفات المرضى</h2>
            <p class="mt-2 text-sm text-slate-500 font-arabic">البحث في السجلات الطبية للمرضى ومراجعة أرشيف الفحوصات الخاصة بهم.</p>
        </div>
        <a href="{{ route('visits.create') }}" class="inline-flex items-center px-5 py-3 border border-transparent shadow-md text-sm font-bold rounded-xl text-white bg-gradient-to-r from-teal-600 to-blue-600 hover:from-teal-700 hover:to-blue-700 transition-all font-arabic">
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            تسجيل مريض وزيارة جديدة
        </a>
    </div>

    <!-- Main Card -->
    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-50 bg-slate-50/50 flex flex-col sm:flex-row justify-between items-center gap-4 text-right">
            <!-- Search bar -->
            <div class="w-full md:w-1/2 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" class="focus:ring-teal-500 focus:border-teal-500 block w-full pr-10 pl-4 py-2.5 sm:text-sm border-slate-200 rounded-xl transition-colors font-arabic" placeholder="البحث باسم المريض أو رقم الهاتف الموبايل...">
            </div>
            <div class="text-sm font-bold text-slate-500 font-arabic flex items-center gap-1.5">
                <span>إجمالي الملفات المسجلة:</span>
                <span class="font-sans text-teal-600 bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-100">{{ $patients->total() }}</span>
            </div>
        </div>
        
        <div class="overflow-x-auto">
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
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $patients->links() }}
        </div>
    </div>
</div>
