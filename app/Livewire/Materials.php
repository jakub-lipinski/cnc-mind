<?php

namespace App\Livewire;

use App\Models\Material;
use Flux\Flux;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Materials extends Component
{
    use WithPagination;

    public ?Material $editing_material = null;

    public ?Material $deleting_material = null;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|max:255')]
    public string $category = '';

    #[Validate('nullable|string|max:255')]
    public ?string $sub_category = '';

    #[Validate('nullable|string|in:hb,hrc,hv')]
    public string $hardness_unit = '';

    #[Validate('nullable|numeric')]
    public ?float $hardness_value = null;

    #[Validate('nullable|string|max:1000')]
    public ?string $notes = '';

    public function createMaterial()
    {
        $this->reset();
        $this->modal('create-material')->show();
    }

    public function storeMaterial()
    {
        $validated = $this->validate();

        Material::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'category' => $validated['category'],
            'sub_category' => $validated['sub_category'],
            'hardness_unit' => $validated['hardness_unit'],
            'hardness_value' => $validated['hardness_value'],
            'notes' => $validated['notes'],
        ]);

        $this->modal('create-material')->close();
        Flux::toast(__('Material has been successfully added.'), variant: 'success');
    }

    public function editMaterial(Material $material)
    {
        $this->editing_material = $material;

        $this->name = $material->name;
        $this->category = $material->category;
        $this->sub_category = $material->sub_category;
        $this->hardness_unit = $material->hardness_unit;
        $this->hardness_value = $material->hardness_value;
        $this->notes = $material->notes;

        $this->modal('edit-material')->show();
    }

    public function updateMaterial()
    {
        $validated = $this->validate();

        if ($validated['hardness_value'] === '') {
            $validated['hardness_value'] = null;
        }

        $this->editing_material->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'sub_category' => $validated['sub_category'],
            'hardness_unit' => $validated['hardness_unit'],
            'hardness_value' => $validated['hardness_value'],
            'notes' => $validated['notes'],
        ]);

        $this->modal('edit-material')->close();
        Flux::toast(__('Material has been successfully updated.'), variant: 'success');
    }

    public function showDeleteMaterialModal(Material $material)
    {
        $this->modal('delete-material')->show();
        $this->deleting_material = $material;
    }

    public function deleteMaterial(Material $material)
    {
        auth()->user()->materials()->where('id', $material->id)->delete();
        $this->deleting_material = null;
        $this->modal('delete-material')->close();
        Flux::toast(__('Material has been successfully deleted.'), variant: 'success');
    }

    public function render()
    {
        $materials = auth()->user()->materials()->paginate(10);

        return view('livewire.materials', compact('materials'));
    }
}
