<?php

namespace App\Livewire\Profile;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Show extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $phone = '';

    public $avatar;

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount()
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->phone = (string) ($user->phone ?? '');
    }

    public function saveProfile()
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'unique:users,phone,'.auth()->id()],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $update = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?: null,
        ];

        if ($this->avatar) {
            $update['avatar_path'] = $this->avatar->store('avatars', 'public');
        }

        auth()->user()->update($update);

        session()->flash('profile_saved', 'Profile updated.');
    }

    public function savePassword()
    {
        $user = auth()->user();

        $this->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($this->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        $user->update(['password' => $this->password]);
        $this->reset('current_password', 'password', 'password_confirmation');

        session()->flash('password_saved', 'Password changed.');
    }

    public function render()
    {
        return view('livewire.profile.show', [
            'user' => auth()->user(),
        ]);
    }
}
