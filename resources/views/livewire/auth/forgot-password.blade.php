<x-layouts.centered-card title="Reset Password" subtitle="Enter your email to get a password reset link ">
    <form class="row g-3" wire:submit.prevent="submit">
        <div class="col-12">
            <x-form.input label="Email Address" wire:model="email" type="email" name="email" />
        </div>
        <div class="col-12">
            <x-action.button text="Send Me The Reset Email" class="account-btn" type="submit" />
        </div>
    </form>

    <div class="mt-2 text-center">
        <p>Remember your password? <a href="{{ route('login') }}">Log In</a></p>
    </div>
</x-layouts.centered-card>
