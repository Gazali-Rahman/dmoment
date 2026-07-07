<?php

namespace App\Livewire\Admin\Permissions;

use Spatie\Permission\Models\Permission;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    public $isModalOpen = false;
    public $permissionId;
    public $name = '';

    protected $rules = [
        'name' => 'required|string|max:255|unique:permissions,name',
    ];

    public function create()
    {
        $this->reset(['permissionId', 'name']);
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        $this->permissionId = $permission->id;
        $this->name = $permission->name;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $rules = $this->rules;
        if ($this->permissionId) {
            $rules['name'] = 'required|string|max:255|unique:permissions,name,' . $this->permissionId;
        }

        $this->validate($rules);

        Permission::updateOrCreate(
            ['id' => $this->permissionId],
            ['name' => $this->name]
        );

        $this->isModalOpen = false;
        $this->reset(['permissionId', 'name']);
        session()->flash('message', 'Permission berhasil disimpan.');
    }

    public function delete($id)
    {
        Permission::findOrFail($id)->delete();
        session()->flash('message', 'Permission berhasil dihapus.');
    }

    public function render()
    {
        $permissions = Permission::latest()->get();
        return view('livewire.admin.permissions.index', [
            'title' => 'Manajemen Permission',
            'permissions' => $permissions,
        ]);
    }
}
