<x-layouts.centered-card title="Log In" subtitle="Enter your credentails to proceed">
    <form class="row g-3" wire:submit.prevent="submit">
        <div class="col-12">
            <x-form.input label="Email Address" wire:model="email" type="email" name="email" />
        </div>
        <div class="col-12">
            <x-form.input label="Password" wire:model="password" type="password" name="password" />
        </div>
        <div class="col-12">
            <x-action.button text="Log In" class="account-btn" type="submit" />
        </div>
    </form>

    <div class="mt-2 text-center">
        <p>Forgot password? <a href="{{ route('password.request') }}">Click here to reset.</a></p>
    </div>
</x-layouts.centered-card>
