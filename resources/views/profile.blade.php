<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight font-arabic text-right">
            الملف الشخصي للطبيب
        </h2>
    </x-slot>

    <div class="py-6 sm:py-10 px-4 sm:px-6 lg:px-8 text-right">
        <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6">
            <div class="p-5 sm:p-8 bg-white border border-slate-100 rounded-2xl shadow-sm">
                <div class="max-w-xl ml-auto">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="p-5 sm:p-8 bg-white border border-slate-100 rounded-2xl shadow-sm">
                <div class="max-w-xl ml-auto">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="p-5 sm:p-8 bg-white border border-slate-100 rounded-2xl shadow-sm">
                <div class="max-w-xl ml-auto">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
