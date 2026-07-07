<?php

namespace App\Livewire\Admin\Addons;

use App\Models\AddOn;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    public $isModalOpen = false;
    public $addonId;
    public $name = '';
    public $price = '';
    public $is_active = true;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ];
    }

    public function create()
    {
        $this->reset(['addonId', 'name', 'price', 'is_active']);
        $this->is_active = true;
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $addon = AddOn::findOrFail($id);
        $this->addonId = $addon->id;
        $this->name = $addon->name;
        $this->price = $addon->price;
        $this->is_active = $addon->is_active;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        AddOn::updateOrCreate(
            ['id' => $this->addonId],
            [
                'name' => $this->name,
                'price' => $this->price,
                'is_active' => $this->is_active,
            ]
        );

        $this->isModalOpen = false;
        $this->reset(['addonId', 'name', 'price', 'is_active']);
        session()->flash('message', 'Data Layanan Tambahan (Add-on) berhasil disimpan.');
    }

    public function render()
    {
        $addons = AddOn::latest()->get();
        return view('livewire.admin.addons.index', [
            'title' => 'Manajemen Add-ons',
            'addons' => $addons,
        ]);
    }
}
