<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section class="font-arabic text-right" dir="rtl">
    <header class="border-b border-slate-100 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800">
            تحديث كلمة المرور
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            احرص على استخدام كلمة مرور قوية وغير متوقعة لحماية أمان الحساب.
        </p>
    </header>

    <form wire:submit="updatePassword" class="space-y-5">
        <div>
            <x-input-label for="update_password_current_password" value="كلمة المرور الحالية" class="font-bold text-slate-700 mb-1" />
            <x-text-input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full text-right" autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-2 text-right" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="كلمة المرور الجديدة" class="font-bold text-slate-700 mb-1" />
            <x-text-input wire:model="password" id="update_password_password" name="password" type="password" class="mt-1 block w-full text-right" autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-right" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="تأكيد كلمة المرور الجديدة" class="font-bold text-slate-700 mb-1" />
            <x-text-input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full text-right" autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-right" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button class="py-2.5 px-6 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-md text-sm">
                تحديث كلمة المرور
            </x-primary-button>

            <x-action-message class="text-sm font-bold text-emerald-600" on="password-updated">
                تم تحديث كلمة المرور بنجاح!
            </x-action-message>
        </div>
    </form>
</section>
