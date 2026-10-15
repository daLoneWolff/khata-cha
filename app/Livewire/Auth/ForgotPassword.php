<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class ForgotPassword extends Component
{
    public string $email = '';

    public ?string $status = null;

    public function sendLink()
    {
        $this->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(['email' => $this->email]);

        if ($status === Password::RESET_LINK_SENT) {
            $this->status = 'If an account exists for this email, a reset link has been sent.';
        } else {
            $this->addError('email', 'We could not send a reset link to that email.');
        }
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
