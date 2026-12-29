<?php

namespace App\Livewire;

use App\Models\Tool;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;
use Flux\Flux;

class Tools extends Component
{
    use WithPagination;

    public ?Tool $editing_tool = null;

    public ?Tool $deleting_tool = null;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|max:255')]
    public string $type = '';

    #[Validate('required|string|max:255')]
    public string $material = '';

    #[Validate('nullable|numeric')]
    public ?float $diameter = null;

    #[Validate('required|numeric')]
    public int $flutes = 1;

    #[Validate('nullable|string|max:255')]
    public string $insert_shape = '';

    #[Validate('nullable|string|max:255')]
    public string $insert_code = '';

    public function createTool()
    {
        $this->reset();
        $this->modal('create-tool')->show();
    }

    public function storeTool()
    {
        $validated = $this->validate();

        Tool::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'material' => $validated['material'],
            'diameter' => $validated['diameter'],
            'flutes' => $validated['flutes'],
            'insert_shape' => $validated['insert_shape'],
            'insert_code' => $validated['insert_code'],
        ]);

        $this->modal('create-tool')->close();
        Flux::toast(__('Tool has been successfully added.'), variant: 'success');
    }

    public function editTool(Tool $tool)
    {
        $this->editing_tool = $tool;

        $this->name = $tool->name;
        $this->type = $tool->type;
        $this->material = $tool->material;
        $this->diameter = $tool->diameter;
        $this->flutes = $tool->flutes;
        $this->insert_shape = $tool->insert_shape;
        $this->insert_code = $tool->insert_code;

        $this->modal('edit-tool')->show();
    }

    public function updateTool()
    {
        $validated = $this->validate();

        if ($validated['diameter'] === '') {
            $validated['diameter'] = null;
        }

        if ($validated['flutes'] === '') {
            $validated['flutes'] = null;
        }

        $this->editing_tool->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'material' => $validated['material'],
            'diameter' => $validated['diameter'],
            'flutes' => $validated['flutes'],
            'insert_shape' => $validated['insert_shape'],
            'insert_code' => $validated['insert_code'],
        ]);

        $this->modal('edit-tool')->close();
        Flux::toast(__('Tool has been successfully updated.'), variant: 'success');
    }

    public function showDeleteToolModal(Tool $tool)
    {
        $this->modal('delete-tool')->show();
        $this->deleting_tool = $tool;
    }

    public function deleteTool()
    {
        auth()->user()->tools()->where('id', $this->deleting_tool->id)->delete();
        $this->deleting_tool = null;
        $this->modal('delete-tool')->close();
        Flux::toast(__('Tool has been successfully deleted.'), variant: 'success');
    }

    public function render()
    {
        $tools = auth()->user()->tools()->paginate(10);

        return view('livewire.tools', compact('tools'));
    }
}
