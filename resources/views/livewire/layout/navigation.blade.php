<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;
use App\Models\Setting;

new class extends Component
{
    public string $labNameAr = '';
    public string $labNameEn = '';

    public function mount(): void
    {
        $this->labNameAr = Setting::get('lab_name_ar', 'معمل الرحمن');
        $this->labNameEn = Setting::get('lab_name_en', 'Al-Rahman Lab');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div x-data="{ 
    mobileSidebar: false, 
    desktopCollapsed: localStorage.getItem('sidebar-collapsed') === 'true',
    toggleSidebar() {
        this.desktopCollapsed = !this.desktopCollapsed;
        localStorage.setItem('sidebar-collapsed', this.desktopCollapsed);
    }
}" class="relative md:flex-shrink-0 z-40">

    <!-- 1. DESKTOP SIDEBAR (RTL: sits on the right side of the screen) -->
    <aside class="hidden md:flex flex-col justify-between min-h-screen bg-slate-900 border-l border-slate-800 text-white shadow-2xl sticky top-0 transition-all duration-300"
        :class="desktopCollapsed ? 'w-20 p-3' : 'w-64 p-6'">
        <div class="space-y-6">
            <!-- Brand Logo, Title & Collapse Trigger -->
            <div class="flex items-center border-b border-slate-800 pb-5" :class="desktopCollapsed ? 'flex-col gap-4 justify-center' : 'justify-between gap-3'">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 group" :class="desktopCollapsed ? 'justify-center' : ''">
                    <x-application-logo class="w-10 h-10 text-teal-400 transition-transform duration-300 group-hover:scale-110" />
                    <div class="flex flex-col text-right font-arabic" x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                        <span class="text-base font-extrabold text-white leading-none">{{ $this->labNameAr }}</span>
                        <span class="text-[10px] text-slate-400 font-semibold tracking-wider font-sans uppercase mt-1.5">{{ $this->labNameEn }}</span>
                    </div>
                </a>

                <button @click="toggleSidebar()" type="button" class="p-1.5 rounded-lg bg-slate-800/60 hover:bg-slate-800 border border-slate-800 text-slate-400 hover:text-white transition-all focus:outline-none" :title="desktopCollapsed ? 'توسيع القائمة' : 'تصغير القائمة'">
                    <svg class="w-4 h-4 transition-transform duration-300" :class="desktopCollapsed ? '' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                    </svg>
                </button>
            </div>

            <!-- Global Search Component inside Desktop Sidebar -->
            <div>
                <livewire:global-search />
            </div>

            <!-- Navigation Links (Arabic labels) -->
            <nav class="flex flex-col gap-1.5 font-arabic text-sm font-semibold">
                <a href="{{ route('dashboard') }}" wire:navigate
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-gradient-to-l from-teal-600 to-teal-500 text-white shadow-lg shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
                    :class="desktopCollapsed ? 'justify-center px-2' : ''"
                    title="لوحة التحكم">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path>
                    </svg>
                    <span x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">لوحة التحكم</span>
                </a>

                <a href="{{ route('visits.create') }}" wire:navigate
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('visits.create') ? 'bg-gradient-to-l from-teal-600 to-teal-500 text-white shadow-lg shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
                    :class="desktopCollapsed ? 'justify-center px-2' : ''"
                    title="حجز زيارة جديدة">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">حجز زيارة جديدة</span>
                </a>

                <a href="{{ route('patients') }}" wire:navigate
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('patients') || request()->routeIs('patients.timeline') ? 'bg-gradient-to-l from-teal-600 to-teal-500 text-white shadow-lg shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
                    :class="desktopCollapsed ? 'justify-center px-2' : ''"
                    title="دليل المرضى">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">دليل المرضى</span>
                </a>

                <a href="{{ route('tests') }}" wire:navigate
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('tests') ? 'bg-gradient-to-l from-teal-600 to-teal-500 text-white shadow-lg shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
                    :class="desktopCollapsed ? 'justify-center px-2' : ''"
                    title="التحاليل والأسعار">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">التحاليل والأسعار</span>
                </a>

                <a href="{{ route('offers') }}" wire:navigate
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('offers') ? 'bg-gradient-to-l from-teal-600 to-teal-500 text-white shadow-lg shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
                    :class="desktopCollapsed ? 'justify-center px-2' : ''"
                    title="العروض والخصومات">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7.464 1.218a5.5 5.5 0 117.778 7.778L12 18l-.314-.304a5.5 5.5 0 01-3.15-7.478z"></path>
                    </svg>
                    <span x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">العروض والخصومات</span>
                </a>

                <a href="{{ route('settings') }}" wire:navigate
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('settings') ? 'bg-gradient-to-l from-teal-600 to-teal-500 text-white shadow-lg shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}"
                    :class="desktopCollapsed ? 'justify-center px-2' : ''"
                    title="إعدادات المعمل">
                    <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">إعدادات المعمل</span>
                </a>
            </nav>
        </div>

        <!-- Footer / Profile actions -->
        <div class="border-t border-slate-800 pt-5">
            <div class="flex items-center gap-3 justify-between mb-4" :class="desktopCollapsed ? 'flex-col items-center' : ''">
                <div class="flex items-center gap-2" :class="desktopCollapsed ? 'flex-col gap-2' : ''">
                    <div class="w-8 h-8 rounded bg-teal-500/10 border border-teal-500/30 flex items-center justify-center text-teal-400 font-bold text-xs uppercase flex-shrink-0">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                    <div class="text-right" x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                        <div class="text-xs font-bold text-slate-200">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] text-slate-500">طبيب معتمد</div>
                    </div>
                </div>
            </div>
            <div class="flex flex-col gap-1.5">
                <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-2.5 text-xs text-slate-400 hover:text-white px-4 py-2 hover:bg-slate-800/40 rounded-xl transition-all"
                    :class="desktopCollapsed ? 'justify-center px-2' : ''"
                    title="الملف الشخصي">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">الملف الشخصي</span>
                </a>
                <button wire:click="logout" class="w-full text-right flex items-center gap-2.5 text-xs text-rose-400 hover:text-rose-300 px-4 py-2 hover:bg-rose-500/10 rounded-xl transition-all"
                    :class="desktopCollapsed ? 'justify-center px-2' : ''"
                    title="تسجيل الخروج">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span x-show="!desktopCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">تسجيل الخروج</span>
                </button>
            </div>
        </div>
    </aside>

    <!-- 2. MOBILE TOP-BAR HEADER -->
    <div class="md:hidden w-full h-16 bg-white border-b border-slate-100 px-6 flex justify-between items-center sticky top-0 z-30">
        <!-- Hamburger Icon (on the left side in RTL) -->
        <button @click="mobileSidebar = !mobileSidebar" class="p-2 rounded-xl text-slate-500 hover:bg-slate-50 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <!-- Search Icon and Brand Info on mobile -->
        <div class="flex items-center gap-3">
            <livewire:global-search :is-mobile="true" />

            <a href="/" class="flex items-center gap-2">
                <x-application-logo class="w-8 h-8 text-teal-600" />
                <span class="font-extrabold text-slate-800 font-arabic text-sm">{{ $this->labNameAr }}</span>
            </a>
        </div>
    </div>

    <!-- 3. MOBILE SIDEBAR DRAWER (Slide-in drawer) -->
    <div x-show="mobileSidebar" x-transition.opacity class="md:hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40" style="display: none;" @click="mobileSidebar = false"></div>

    <aside x-show="mobileSidebar"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="md:hidden fixed inset-y-0 right-0 w-64 bg-slate-900 text-white p-6 shadow-2xl z-50 flex flex-col justify-between"
        style="display: none;">

        <div class="space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-5">
                <div class="flex items-center gap-2">
                    <x-application-logo class="w-8 h-8 text-teal-400" />
                    <span class="font-bold text-white font-arabic text-sm">{{ $this->labNameAr }}</span>
                </div>
                <button @click="mobileSidebar = false" class="p-1 rounded-lg text-slate-400 hover:bg-slate-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Quick Search inside Mobile Drawer -->
            <div>
                <livewire:global-search wire:key="mobile-drawer-search" />
            </div>

            <!-- Navigation Links on mobile -->
            <nav class="flex flex-col gap-2 font-arabic text-sm font-semibold">
                <a href="{{ route('dashboard') }}" wire:navigate @click="mobileSidebar = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-teal-600 text-white' : 'text-slate-400 hover:text-white' }}">
                    <span>لوحة التحكم</span>
                </a>
                <a href="{{ route('visits.create') }}" wire:navigate @click="mobileSidebar = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('visits.create') ? 'bg-teal-600 text-white' : 'text-slate-400 hover:text-white' }}">
                    <span>حجز زيارة جديدة</span>
                </a>
                <a href="{{ route('patients') }}" wire:navigate @click="mobileSidebar = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('patients') || request()->routeIs('patients.timeline') ? 'bg-teal-600 text-white' : 'text-slate-400 hover:text-white' }}">
                    <span>دليل المرضى</span>
                </a>
                <a href="{{ route('tests') }}" wire:navigate @click="mobileSidebar = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('tests') ? 'bg-teal-600 text-white' : 'text-slate-400 hover:text-white' }}">
                    <span>التحاليل والأسعار</span>
                </a>
                <a href="{{ route('offers') }}" wire:navigate @click="mobileSidebar = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('offers') ? 'bg-teal-600 text-white' : 'text-slate-400 hover:text-white' }}">
                    <span>العروض والخصومات</span>
                </a>
                <a href="{{ route('settings') }}" wire:navigate @click="mobileSidebar = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('settings') ? 'bg-teal-600 text-white' : 'text-slate-400 hover:text-white' }}">
                    <span>إعدادات المعمل</span>
                </a>
            </nav>
        </div>

        <div class="border-t border-slate-800 pt-5">
            <a href="{{ route('profile') }}" wire:navigate @click="mobileSidebar = false" class="flex items-center gap-2.5 text-xs text-slate-400 hover:text-white px-4 py-2 rounded-xl mb-1">
                <span>الملف الشخصي</span>
            </a>
            <button wire:click="logout" class="w-full text-right flex items-center gap-2.5 text-xs text-rose-400 hover:text-rose-300 px-4 py-2 rounded-xl">
                <span>تسجيل الخروج</span>
            </button>
        </div>
    </aside>
</div>