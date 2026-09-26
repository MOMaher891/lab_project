<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="font-arabic text-right" dir="rtl">
    <form wire:submit="register" class="space-y-4">
        <!-- Name -->
        <div>
            <x-input-label for="name" value="الاسم بالكامل" class="font-bold text-slate-700 mb-1" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full text-right" type="text" name="name" required autofocus autocomplete="name" placeholder="د. الاسم بالكامل" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-right" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="البريد الإلكتروني" class="font-bold text-slate-700 mb-1" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full text-right" type="email" name="email" required autocomplete="username" placeholder="doctor@alrahman.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-right" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="كلمة المرور" class="font-bold text-slate-700 mb-1" />

            <x-text-input wire:model="password" id="password" class="block mt-1 w-full text-right"
                            type="password"
                            name="password"
                            required autocomplete="new-password" placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-right" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="تأكيد كلمة المرور" class="font-bold text-slate-700 mb-1" />

            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full text-right"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-right" />
        </div>

        <div class="flex items-center justify-between pt-3">
            <a class="text-xs text-teal-600 hover:text-teal-700 font-bold" href="{{ route('login') }}" wire:navigate>
                لديك حساب بالفعل؟ تسجيل الدخول
            </a>

            <x-primary-button class="py-2.5 px-6 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-bold rounded-xl shadow-lg shadow-teal-700/20 text-sm">
                إنشاء الحساب
            </x-primary-button>
        </div>
    </form>
</div>
