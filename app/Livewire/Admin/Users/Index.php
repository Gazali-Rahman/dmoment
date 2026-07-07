<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    public $isModalOpen = false;
    public $userId;
    public $name = '';
    public $email = '';
    public $password = '';
    public $selectedRoles = [];

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->userId,
            'password' => $this->userId ? 'nullable|min:8' : 'required|min:8',
            'selectedRoles' => 'nullable|array',
        ];
    }

    public function create()
    {
        $this->reset(['userId', 'name', 'email', 'password', 'selectedRoles']);
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = ''; // Kosongkan password agar tidak tertimpa kecuali diisi
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $user = User::updateOrCreate(
            ['id' => $this->userId],
            $data
        );

        // Jangan izinkan super admin kehilangan role-nya jika dia mengedit dirinya sendiri
        if ($user->hasRole('Super Admin') && !in_array('Super Admin', $this->selectedRoles)) {
            // Jika dia sebelumnya super admin, pastikan super admin tetap ada atau beri notif error (opsional)
            $this->selectedRoles[] = 'Super Admin';
        }

        $user->syncRoles($this->selectedRoles);

        $this->isModalOpen = false;
        $this->reset(['userId', 'name', 'email', 'password', 'selectedRoles']);
        session()->flash('message', 'Data User berhasil disimpan.');
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);
        if ($user->hasRole('Super Admin')) {
            session()->flash('error', 'User dengan role Super Admin tidak boleh dihapus.');
        } else {
            $user->delete();
            session()->flash('message', 'User berhasil dihapus.');
        }
    }

    public function render()
    {
        $users = User::with('roles')->latest()->get();
        $roles = Role::all();
        
        return view('livewire.admin.users.index', [
            'title' => 'Manajemen User Operasional',
            'users' => $users,
            'allRoles' => $roles,
        ]);
    }
}
