<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Url;
use Livewire\Component;

class ForgotPassword extends Component
{
    #[Url()]
    public string $email;

    public array $rules = [
        'email' => 'required|string|email',
    ];

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }

    public function submit()
    {
        $this->validate();

        $status = Password::sendResetLink(
            ['email' => $this->email]
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(['message.success' => __($status)]);
        }

        $this->addError('email', __($status));
    }
}
