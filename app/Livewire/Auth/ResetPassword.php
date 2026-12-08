<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Url;
use Livewire\Component;
use Str;

class ResetPassword extends Component
{
    #[Url()]
    public ?string $email;

    public ?string $password;

    public ?string $password_confirmation;

    public ?string $token;

    public array $rules = [
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ];

    public function mount(string $token)
    {
        $this->token = $token;
    }

    public function render()
    {
        return view('livewire.auth.reset-password');
    }

    public function submit()
    {
        $fields = $this->validate();

        $status = Password::reset(
            [
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'token' => $this->token,
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->password_invalidated_at = null;
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('message.success', __($status));
        }

        $this->addError('email', __($status));
    }
}
