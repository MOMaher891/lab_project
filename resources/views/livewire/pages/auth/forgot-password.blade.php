<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div class="font-arabic text-right" dir="rtl">
    <div class="mb-4 text-sm text-slate-600 leading-relaxed">
        هل نسيت كلمة المرور؟ ليس هناك مشكلة. أدخل بريدك الإلكتروني المسجل وسنرسل لك رابطاً لإعادة تعيين كلمة المرور واختيار كلمة مرور جديدة.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="space-y-4">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="البريد الإلكتروني" class="font-bold text-slate-700 mb-1" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full text-right" type="email" name="email" required autofocus placeholder="admin@alrahman.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-right" />
        </div>

        <div class="flex items-center justify-between pt-3">
            <a class="text-xs text-teal-600 hover:text-teal-700 font-bold" href="{{ route('login') }}" wire:navigate>
                العودة لتسجيل الدخول
            </a>

            <x-primary-button class="py-2.5 px-5 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-bold rounded-xl shadow-lg shadow-teal-700/20 text-sm">
                إرسال رابط استعادة كلمة المرور
            </x-primary-button>
        </div>
    </form>
</div>
