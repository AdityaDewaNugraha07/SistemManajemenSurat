<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
// #[Layout('components.layouts.authentication.app-login-layout')]

class LoginLivewire extends Component
{
    // #[Layout('components.layouts.authentication.app-login-layout')]
    #[Validate('required', message: 'username_system tidak boleh kosong!')]
    public string $username_system = '';

    #[Validate('required', message: 'Kata sandi tidak boleh kosong!')]
    public string $password = '';

    public string $input_type = 'password';
    public string $icon = 'bi bi-eye-fill';
    public string $input_title = 'Tampilkan kata sandi';

    /**
     * Toggle password visibility
     */
    public function togglePasswordVisibility(): void
    {
        $this->input_type = $this->input_type === 'text' ? 'password' : 'text';
        $this->icon = $this->input_type === 'text' ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill';
        $this->input_title = $this->input_type === 'text' ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
    }

    public function authenticate()
    {
        $this->validate(); 

        if (Auth::attempt([
            'username_system' => $this->username_system, 
            'password' => $this->password])) {
            session()->regenerate();
            
            return redirect()->to('/dashboard'); // Ubah redirect ke .to()

        }

        session()->flash('error', 'Username atau kata sandi salah!');
        $this->reset('password');
    }

    /**
     * Logout pengguna
     */
    public function logout() // ❌ Hapus ": void"
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login'); // ✅ Tidak error lagi
    }

    /**
     * Render tampilan
     */
    public function render()
    {
        return view('livewire.login-livewire');
    }

}