<x-layouts.centered-card title="Reset Password" subtitle="Enter your new password">
    <form class="row g-3" wire:submit.prevent="submit">
        <div class="col-12">
            <x-form.input label="Email Address" wire:model="email" type="email" name="email" />
        </div>
        <div class="col-12">
            <x-form.input label="Password" wire:model="password" type="password" name="password" />
        </div>
        <div class="col-12">
            <x-form.input label="Confirm Password" wire:model="password_confirmation" type="password" name="password_confirmation" />
        </div>
        <div class="col-12">
            <x-action.button text="Reset Password" class="account-btn" type="submit" />
        </div>
    </form>

    <div class="mt-2 text-center">
        <p>Remember your password? <a href="{{ route('login') }}">Log In</a></p>
    </div>
</x-layouts.centered-card>
