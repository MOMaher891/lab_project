<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="font-arabic text-right" dir="rtl">
    <header class="border-b border-slate-100 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800">
            البيانات الأساسية للمستخدم
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            تحديث اسم الحساب والبريد الإلكتروني المسجل في النظام.
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="space-y-5">
        <div>
            <x-input-label for="name" value="الاسم الكامل" class="font-bold text-slate-700 mb-1" />
            <x-text-input wire:model="name" id="name" name="name" type="text" class="mt-1 block w-full text-right" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 text-right" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" class="font-bold text-slate-700 mb-1" />
            <x-text-input wire:model="email" id="email" name="email" type="email" class="mt-1 block w-full text-right" required autocomplete="username" />
            <x-input-error class="mt-2 text-right" :messages="$errors->get('email')" />

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-amber-800">
                        بريدك الإلكتروني غير مفعّل.

                        <button wire:click.prevent="sendVerification" class="underline text-sm text-teal-600 hover:text-teal-800 font-bold focus:outline-none">
                            انقر هنا لإعادة إرسال رابط التفعيل.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-emerald-600">
                            تم إرسال رابط التفعيل بنجاح إلى بريدك الإلكتروني.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button class="py-2.5 px-6 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-md text-sm">
                حفظ التغييرات
            </x-primary-button>

            <x-action-message class="text-sm font-bold text-emerald-600" on="profile-updated">
                تم حفظ التغييرات بنجاح!
            </x-action-message>
        </div>
    </form>
</section>
