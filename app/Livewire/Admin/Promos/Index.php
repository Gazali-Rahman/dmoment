<?php

namespace App\Livewire\Admin\Promos;

use App\Models\Promo;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    public $isModalOpen = false;
    public $promoId;
    public $code = '';
    public $discount_type = 'percentage';
    public $discount_amount = '';
    public $valid_until = null;
    public $is_active = true;
    public $description = '';

    protected function rules()
    {
        return [
            'code' => 'required|string|max:50|unique:promos,code,' . $this->promoId,
            'discount_type' => 'required|in:percentage,fixed',
            'discount_amount' => 'required|numeric|min:0',
            'valid_until' => 'nullable|date',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ];
    }

    public function updatedCode($value)
    {
        $this->code = Str::upper(str_replace(' ', '', $value));
    }

    public function create()
    {
        $this->reset(['promoId', 'code', 'discount_amount', 'valid_until', 'description']);
        $this->discount_type = 'percentage';
        $this->is_active = true;
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        $this->promoId = $promo->id;
        $this->code = $promo->code;
        $this->discount_type = $promo->discount_type;
        $this->discount_amount = $promo->discount_amount;
        $this->valid_until = $promo->valid_until ? $promo->valid_until->format('Y-m-d') : null;
        $this->is_active = $promo->is_active;
        $this->description = $promo->description;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->code = Str::upper(str_replace(' ', '', $this->code)); // Pastikan kembali uppercase dan tanpa spasi sebelum save
        $this->validate();

        Promo::updateOrCreate(
            ['id' => $this->promoId],
            [
                'code' => $this->code,
                'discount_type' => $this->discount_type,
                'discount_amount' => $this->discount_amount,
                'valid_until' => $this->valid_until ? $this->valid_until : null,
                'is_active' => $this->is_active,
                'description' => $this->description,
            ]
        );

        $this->isModalOpen = false;
        $this->reset(['promoId', 'code', 'discount_type', 'discount_amount', 'valid_until', 'is_active', 'description']);
        session()->flash('message', 'Data Promo berhasil disimpan.');
    }

    public function render()
    {
        $promos = Promo::latest()->get();
        return view('livewire.admin.promos.index', [
            'title' => 'Manajemen Promo',
            'promos' => $promos,
        ]);
    }
}
