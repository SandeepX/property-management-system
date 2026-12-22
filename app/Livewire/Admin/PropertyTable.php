<?php

namespace App\Livewire\Admin;

use App\Models\Property;
use App\Services\PropertyService;
use Livewire\Component;
use Livewire\WithPagination;

class PropertyTable extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusMessage = '';

    public function updatedSearch(): void
    {
        $this->statusMessage = '';
        $this->resetPage();
    }

    public function deleteProperty(int $id): void
    {
        $property = Property::findOrFail($id);

        app(PropertyService::class)->deleteWebProperty($property);

        $this->statusMessage = 'Property Has Been deleted!';

        $this->resetPage();
    }

    public function render()
    {
        $properties = Property::with(['category', 'subCategory', 'address'])
            ->search($this->search)
            ->latest()
            ->paginate(15);

        return view('livewire.admin.property-table', [
            'properties' => $properties,
        ]);
    }
}
