<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="font-arabic space-y-4 text-right" dir="rtl">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="البريد الإلكتروني" class="text-right font-bold text-slate-700 mb-1" />
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full text-right" type="email" name="email" required autofocus autocomplete="username" placeholder="admin@alrahman.com" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2 text-right" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="كلمة المرور" class="text-right font-bold text-slate-700 mb-1" />

            <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full text-right"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2 text-right" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember" class="inline-flex items-center cursor-pointer">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-slate-300 text-teal-600 shadow-sm focus:ring-teal-500" name="remember">
                <span class="me-2 text-sm text-slate-600 font-medium">تذكرني</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs text-teal-600 hover:text-teal-700 font-bold transition-colors" href="{{ route('password.request') }}" wire:navigate>
                    هل نسيت كلمة المرور؟
                </a>
            @endif
        </div>

        <div class="pt-3">
            <x-primary-button class="w-full justify-center py-3 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-bold rounded-xl shadow-lg shadow-teal-700/20 text-base">
                تسجيل الدخول
            </x-primary-button>
        </div>
    </form>
</div>
