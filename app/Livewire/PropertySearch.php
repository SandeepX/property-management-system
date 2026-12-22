<?php

namespace App\Livewire;

use App\Models\Municipal;
use App\Models\PropertyFeature;
use App\Models\PropertyStatus;
use App\Models\PropertySubCategory;
use App\Services\PropertyService;
use Livewire\Component;
use Livewire\WithPagination;

class PropertySearch extends Component
{
    use WithPagination;

    public string $saleStatus = '';

    public string $propertyType = '';

    public string $municipal = '';

    public string $bedrooms = '';

    public string $bathrooms = '';

    /** @var array<int, string> */
    public array $features = [];

    public string $minPrice = '0';

    public string $maxPrice = '70000000';

    public string $minArea = '0';

    public string $maxArea = '1000000';

    public string $sortBy = '';

    public function mount(): void
    {
        $request = request();

        $this->saleStatus = (string) $request->input('sale_status', '');
        $this->propertyType = (string) $request->input('property_type', '');
        $this->municipal = (string) $request->input('municipal', '');
        $this->bedrooms = (string) $request->input('bedrooms', '');
        $this->bathrooms = (string) $request->input('bathrooms', '');
        $this->features = array_values(array_map('strval', array_filter((array) $request->input('features', []))));
        $this->minPrice = (string) $request->input('min_price', '0');
        $this->maxPrice = (string) $request->input('max_price', '70000000');
        $this->minArea = (string) $request->input('min_area', '0');
        $this->maxArea = (string) $request->input('max_area', '1000000');
        $this->sortBy = (string) $request->input('sort_by', '');
    }

    public function updated(string $property): void
    {
        // Any filter change starts a new result set.
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset([
            'saleStatus',
            'propertyType',
            'municipal',
            'bedrooms',
            'bathrooms',
            'features',
            'sortBy',
        ]);

        $this->minPrice = '0';
        $this->maxPrice = '70000000';
        $this->minArea = '0';
        $this->maxArea = '1000000';

        $this->resetPage();
    }

    public function render()
    {
        $feProperties = app(PropertyService::class)->advanceSearch([
            'features' => array_filter($this->features),
            'municipal' => $this->municipal,
            'sale_status' => $this->saleStatus,
            'property_type' => $this->propertyType,
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'min_price' => $this->minPrice,
            'max_price' => $this->maxPrice,
            'min_area' => $this->minArea,
            'max_area' => $this->maxArea,
            'sort_by' => $this->sortBy,
        ]);

        return view('livewire.property-search', [
            'feProperties' => $feProperties,
            'title' => 'Advance Search Property',
            'propertyStatuses' => PropertyStatus::all(),
            'propertyTypes' => PropertySubCategory::where('status', 1)->get(),
            'propertyFeatures' => PropertyFeature::latest()->get(),
            'municipals' => Municipal::get(),
        ]);
    }
}
