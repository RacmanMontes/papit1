<?php

use App\Livewire\Forms\LoginForm;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $role = $this->form->authenticate();

        if ($role === 'admin') {
            $this->redirectRoute('admin.dashboard', navigate: true);
            return;
        }

        $this->redirectRoute('user.dashboard', navigate: true);
    }
};
?>


<div>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login">
        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input
                wire:model="form.email"
                id="email"
                type="email"
                class="block mt-1 w-full"
                required
                autofocus
            />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input
                wire:model="form.password"
                id="password"
                type="password"
                class="block mt-1 w-full"
                required
            />
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />

            <!-- Forgot Password Link -->
            @if (Route::has('password.request'))
                <div class="mt-2 text-right">
                    <a class="text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                </div>
            @endif
        </div>

        <!-- Remember -->
        <div class="mt-4">
            <label class="inline-flex items-center">
                <input wire:model="form.remember" type="checkbox" class="rounded border-gray-300">
                <span class="ml-2 text-sm text-gray-600">Remember me</span>
            </label>
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                Log in
            </x-primary-button>
        </div>
    </form>
</div>
