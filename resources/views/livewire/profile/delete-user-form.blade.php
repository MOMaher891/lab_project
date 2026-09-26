<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="font-arabic text-right space-y-5" dir="rtl">
    <header class="border-b border-slate-100 pb-4">
        <h2 class="text-xl font-bold text-rose-700">
            حذف الحساب
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            بمجرد حذف حسابك، سيتم حذف جميع البيانات والموارد المرتبطة به نهائياً وبلا رجعة.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="py-2.5 px-6 font-bold rounded-xl shadow-md text-sm"
    >حذف الحساب نهائياً</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="deleteUser" class="p-6 text-right font-arabic" dir="rtl">

            <h2 class="text-lg font-bold text-slate-900">
                هل أنت متأكد تماماً من رغبتك في حذف الحساب؟
            </h2>

            <p class="mt-2 text-sm text-slate-600">
                بمجرد حذف حسابك، سيتم إزالة جميع بياناتك نهائياً. يرجى إدخال كلمة المرور لتأكيد الحذف النهائي.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="كلمة المرور" class="sr-only" />

                <x-text-input
                    wire:model="password"
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full text-right"
                    placeholder="أدخل كلمة المرور الحالية للتأكيد"
                />

                <x-input-error :messages="$errors->get('password')" class="mt-2 text-right" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')" class="py-2 px-5 rounded-xl font-bold text-sm">
                    إلغاء
                </x-secondary-button>

                <x-danger-button class="py-2 px-5 rounded-xl font-bold text-sm">
                    تأكيد حذف الحساب
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
