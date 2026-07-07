<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Login - Dmoment')]
class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    public function login()
    {
        $credentials = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $this->remember)) {
            session()->regenerate();
            
            $user = Auth::user();
            if ($user->hasAnyRole(['Super Admin', 'Admin', 'Fotografer']) || !$user->hasRole('client')) {
                return redirect()->intended(route('admin.dashboard'));
            }
            
            return redirect()->intended('/');
        }

        $this->addError('email', 'Kredensial tidak cocok dengan data kami.');
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('components.layouts.app');
    }
}
