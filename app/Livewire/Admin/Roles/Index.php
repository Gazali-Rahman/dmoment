<?php

namespace App\Livewire\Admin\Roles;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    public $isModalOpen = false;
    public $roleId;
    public $name = '';
    public $selectedPermissions = [];

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:roles,name,' . $this->roleId,
            'selectedPermissions' => 'nullable|array',
        ];
    }

    public function create()
    {
        $this->reset(['roleId', 'name', 'selectedPermissions']);
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $this->roleId = $role->id;
        $this->name = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        $role = Role::updateOrCreate(
            ['id' => $this->roleId],
            ['name' => $this->name]
        );

        // Abaikan pembaruan permissions untuk Super Admin karena by default punya semua akses (jika diatur di AuthServiceProvider)
        if ($role->name !== 'Super Admin') {
            $role->syncPermissions($this->selectedPermissions);
        }

        $this->isModalOpen = false;
        $this->reset(['roleId', 'name', 'selectedPermissions']);
        session()->flash('message', 'Role berhasil disimpan.');
    }

    public function delete($id)
    {
        $role = Role::findOrFail($id);
        if ($role->name !== 'Super Admin') {
            $role->delete();
            session()->flash('message', 'Role berhasil dihapus.');
        } else {
            session()->flash('error', 'Super Admin tidak boleh dihapus.');
        }
    }

    public function render()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        
        return view('livewire.admin.roles.index', [
            'title' => 'Manajemen Role',
            'roles' => $roles,
            'allPermissions' => $permissions,
        ]);
    }
}
