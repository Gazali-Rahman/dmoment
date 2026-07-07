<?php

namespace App\Livewire\Admin\Packages;

use App\Models\Package;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    public $isModalOpen = false;
    public $packageId;
    public $name = '';
    public $description = '';
    public $base_price = '';
    public $edited_photo_limit = 0;
    public $is_active = true;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'edited_photo_limit' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ];
    }

    public function create()
    {
        $this->reset(['packageId', 'name', 'description', 'base_price', 'edited_photo_limit', 'is_active']);
        $this->is_active = true;
        $this->edited_photo_limit = 0;
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        $this->packageId = $package->id;
        $this->name = $package->name;
        $this->description = $package->description;
        $this->base_price = $package->base_price;
        $this->edited_photo_limit = $package->edited_photo_limit;
        $this->is_active = $package->is_active;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        Package::updateOrCreate(
            ['id' => $this->packageId],
            [
                'name' => $this->name,
                'description' => $this->description,
                'base_price' => $this->base_price,
                'edited_photo_limit' => $this->edited_photo_limit,
                'is_active' => $this->is_active,
            ]
        );

        $this->isModalOpen = false;
        $this->reset(['packageId', 'name', 'description', 'base_price', 'edited_photo_limit', 'is_active']);
        session()->flash('message', 'Data Paket berhasil disimpan.');
    }

    public function render()
    {
        $packages = Package::latest()->get();
        return view('livewire.admin.packages.index', [
            'title' => 'Manajemen Paket',
            'packages' => $packages,
        ]);
    }
}
