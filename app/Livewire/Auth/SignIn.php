<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;

class SignIn extends Component
{
    public string $email;

    public string $password;

    #[Url]
    public ?string $user_type;

    public ?string $pageTitle;

    public function mount()
    {
        $this->pageTitle = match ($this->user_type ?? '') {
            'partner' => 'Partner Log In',
            default => 'Log In'
        };
    }

    public function render()
    {
        return view('livewire.auth.sign-in');
    }

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    public function submit()
    {
        $fields = $this->validate();

        if (! Auth::attempt($fields)) {
            $this->addError('email', 'Invalid email or password');

            return;
        }

        session()->regenerate();

        return redirect()->route('account.profile');
    }
}
