<x-app-layout>
    <div class="py-4 sm:py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6 sm:space-y-8 font-sans">
            
            <!-- Dashboard Title / Header (Arabic Only) -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white border border-slate-100 p-5 sm:p-6 rounded-2xl shadow-xs">
                <div class="text-right">
                    <h2 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight font-arabic">مركز إدارة المعمل الطبي (LIMS)</h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-500 font-medium font-arabic">
                        مرحباً بك مجدداً، دكتور <span class="text-teal-600 font-bold">{{ auth()->user()->name }}</span>! إليك نظرة عامة سريعة على سير العمل اليوم.
                    </p>
                </div>
                <!-- Date Badge -->
                <div class="px-3.5 py-1.5 sm:px-4 sm:py-2 bg-slate-50 border border-slate-100 rounded-xl flex items-center gap-2 text-slate-500 font-semibold text-xs font-arabic">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>{{ now()->format('Y/m/d') }} - {{ now()->locale('ar')->dayName }}</span>
                </div>
            </div>

            @php
                $todayVisits = \App\Models\Visit::whereDate('created_at', today())->count();
                $totalPatients = \App\Models\Patient::count();
                $totalTests = \App\Models\Test::count();
                $todayRevenue = \App\Models\Visit::whereDate('created_at', today())->sum('paid_amount');
                $recentVisits = \App\Models\Visit::with('patient')->latest()->take(5)->get();
            @endphp

            <!-- Statistics Grid (2x2 on Mobile, 4 Cols on Desktop) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 text-right">
                
                <!-- Stat Card: Today's Visits -->
                <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-6 shadow-xs relative overflow-hidden group">
                    <div class="flex items-center justify-between mb-2 sm:mb-4">
                        <div class="text-xs font-bold text-slate-400 font-arabic truncate">حالات اليوم</div>
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-teal-50 flex items-center justify-center text-teal-600 border border-teal-100 flex-shrink-0">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                    </div>
                    <div class="text-xl sm:text-3xl font-black text-slate-900 tracking-tight font-sans">{{ $todayVisits }}</div>
                    <div class="mt-1 text-[10px] sm:text-xs text-slate-400 font-arabic font-medium truncate">مريض تم تسجيلهم اليوم</div>
                </div>

                <!-- Stat Card: Today's Revenue -->
                <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-6 shadow-xs relative overflow-hidden group">
                    <div class="flex items-center justify-between mb-2 sm:mb-4">
                        <div class="text-xs font-bold text-slate-400 font-arabic truncate">إيراد اليوم</div>
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 border border-emerald-100 flex-shrink-0">
                            <span class="text-xs sm:text-sm font-black font-arabic">ج.م</span>
                        </div>
                    </div>
                    <div class="text-lg sm:text-3xl font-black text-slate-900 tracking-tight font-sans truncate">{{ number_format($todayRevenue, 0) }} <span class="text-[10px] sm:text-xs font-bold font-arabic text-emerald-600">ج.م</span></div>
                    <div class="mt-1 text-[10px] sm:text-xs text-slate-400 font-arabic font-medium truncate">المدفوعات المستلمة</div>
                </div>

                <!-- Stat Card: Total Patients -->
                <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-6 shadow-xs relative overflow-hidden group">
                    <div class="flex items-center justify-between mb-2 sm:mb-4">
                        <div class="text-xs font-bold text-slate-400 font-arabic truncate">إجمالي المرضى</div>
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 border border-blue-100 flex-shrink-0">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-xl sm:text-3xl font-black text-slate-900 tracking-tight font-sans">{{ $totalPatients }}</div>
                    <div class="mt-1 text-[10px] sm:text-xs text-slate-400 font-arabic font-medium truncate">ملفات مسجلة بالكامل</div>
                </div>

                <!-- Stat Card: Available Tests -->
                <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-6 shadow-xs relative overflow-hidden group">
                    <div class="flex items-center justify-between mb-2 sm:mb-4">
                        <div class="text-xs font-bold text-slate-400 font-arabic truncate">التحاليل المتاحة</div>
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 border border-amber-100 flex-shrink-0">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                    </div>
                    <div class="text-xl sm:text-3xl font-black text-slate-900 tracking-tight font-sans">{{ $totalTests }}</div>
                    <div class="mt-1 text-[10px] sm:text-xs text-slate-400 font-arabic font-medium truncate">تحليل طبي مسعر</div>
                </div>
            </div>

            <!-- Main Layout Split Grid (RTL) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                
                <!-- Right / Main: Recent Visits Table (RTL) -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                            <h3 class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-2 font-arabic">
                                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                سجل آخر الزيارات المسجلة
                            </h3>
                            <span class="text-[10px] sm:text-xs font-semibold px-2.5 py-1 bg-teal-50 border border-teal-100 text-teal-700 rounded-full font-arabic">تحديث فوري</span>
                        </div>

                        <!-- 1. Mobile Cards for Recent Visits -->
                        <div class="block sm:hidden p-4 space-y-3">
                            @forelse($recentVisits as $visit)
                                <div class="bg-slate-50/70 border border-slate-200/80 rounded-2xl p-4 space-y-2.5 text-right shadow-xs">
                                    <div class="flex items-center justify-between">
                                        <a href="{{ route('visits.results', $visit->id) }}" class="text-sm font-black text-teal-600 hover:text-teal-700 font-sans">
                                            #{{ $visit->visit_code }}
                                        </a>
                                        @if($visit->status === 'completed')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 font-arabic">معتمدة</span>
                                        @elseif($visit->status === 'pending')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 font-arabic">تحت المراجعة</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 font-arabic">ملغاة</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between text-xs pt-2 border-t border-slate-200/70">
                                        <div>
                                            <div class="font-bold text-slate-800 font-arabic text-sm">{{ $visit->patient->name ?? 'مريض غير مسجل' }}</div>
                                            <div class="text-xs text-slate-400 font-sans mt-0.5" dir="ltr">{{ $visit->patient->phone ?? 'بدون رقم' }}</div>
                                        </div>
                                        <div class="text-left">
                                            <span class="text-xs font-black text-slate-800 font-sans bg-white px-3 py-1 rounded-lg border border-slate-200 shadow-2xs">
                                                EGP {{ number_format($visit->paid_amount, 0) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center text-slate-400 text-xs font-arabic">لا توجد زيارات مسجلة اليوم.</div>
                            @endforelse
                        </div>

                        <!-- 2. Desktop Table for Recent Visits -->
                        <div class="hidden sm:block overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100 text-right">
                                <thead class="bg-slate-50/50">
                                    <tr class="font-arabic font-bold text-xs text-slate-400">
                                        <th scope="col" class="px-6 py-3.5 tracking-wider">كود الزيارة / التاريخ</th>
                                        <th scope="col" class="px-6 py-3.5 tracking-wider">المريض / الهاتف</th>
                                        <th scope="col" class="px-6 py-3.5 tracking-wider">حالة النتائج</th>
                                        <th scope="col" class="px-6 py-3.5 tracking-wider">المدفوع</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-slate-50">
                                    @forelse($recentVisits as $visit)
                                        <tr class="hover:bg-slate-50/30 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <a href="{{ route('visits.results', $visit->id) }}" class="text-sm font-bold text-teal-600 hover:text-teal-700 hover:underline font-sans">
                                                    #{{ $visit->visit_code }}
                                                </a>
                                                <span class="text-[10px] text-slate-400 font-medium block font-sans mt-0.5">{{ $visit->created_at->format('Y/m/d H:i') }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-semibold text-slate-800 font-arabic">{{ $visit->patient->name ?? 'مريض غير مسجل' }}</div>
                                                <div class="text-xs text-slate-400 font-sans mt-0.5">{{ $visit->patient->phone ?? 'بدون رقم هاتف' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap font-arabic">
                                                @if($visit->status === 'completed')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">تم الاعتماد</span>
                                                @elseif($visit->status === 'pending')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">تحت المراجعة</span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100">ملغاة</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-900 font-sans">
                                                EGP {{ number_format($visit->paid_amount, 0) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-sm font-medium font-arabic">
                                                <svg class="w-8 h-8 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-3"></path></svg>
                                                لا توجد زيارات مسجلة اليوم حتى الآن.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Left: Shortcuts & Operations (RTL) -->
                <div class="space-y-6 text-right">
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-6">
                        <h3 class="text-lg font-bold text-slate-800 border-b border-slate-50 pb-4 font-arabic">اختصارات العمل السريعة</h3>
                        
                        <div class="space-y-4">
                            <!-- Link 1 -->
                            <a href="{{ route('visits.create') }}" class="flex items-center gap-4 p-4 rounded-xl border border-slate-50 hover:border-teal-500/20 hover:bg-teal-50/10 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-600 transition-transform duration-300 group-hover:scale-110 shadow-sm flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 font-arabic">تسجيل زيارة وحجز تحاليل</h4>
                                    <p class="text-xs text-slate-400 font-arabic mt-0.5">إضافة بيانات مريض وسحب عينات</p>
                                </div>
                            </a>

                            <!-- Link 2 -->
                            <a href="{{ route('patients') }}" class="flex items-center gap-4 p-4 rounded-xl border border-slate-50 hover:border-blue-500/20 hover:bg-blue-50/10 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 transition-transform duration-300 group-hover:scale-110 shadow-sm flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 font-arabic">البحث في دليل المرضى</h4>
                                    <p class="text-xs text-slate-400 font-arabic mt-0.5">البحث عن السجل المرضي والتقارير</p>
                                </div>
                            </a>

                            <!-- Link 3 -->
                            <a href="{{ route('tests') }}" class="flex items-center gap-4 p-4 rounded-xl border border-slate-50 hover:border-amber-500/20 hover:bg-amber-50/10 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 transition-transform duration-300 group-hover:scale-110 shadow-sm flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 font-arabic">كتالوج الفحوصات والأسعار</h4>
                                    <p class="text-xs text-slate-400 font-arabic mt-0.5">تحديث أسعار التحاليل والعينات المعتمدة</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
