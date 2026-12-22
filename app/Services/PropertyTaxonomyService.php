<?php

namespace App\Services;

use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyFeature;
use App\Models\PropertyStatus;
use App\Models\PropertySubCategory;
use Illuminate\Support\Str;

class PropertyTaxonomyService
{
    /* ---------------------------------------------------------------------
     | Categories
     | -------------------------------------------------------------------*/

    public function storeCategory(array $data, bool $active): PropertyCategory
    {
        $category = new PropertyCategory;
        $this->fillCategory($category, $data, $active);
        $category->save();

        return $category;
    }

    public function updateCategory(PropertyCategory $category, array $data, bool $active): PropertyCategory
    {
        $this->fillCategory($category, $data, $active);
        $category->save();

        return $category;
    }

    public function deleteCategory(PropertyCategory $category): void
    {
        $category->propertySubCategories()->detach();
        Property::where('property_category_id', $category->id)->update(['property_category_id' => null]);
        $category->delete();
    }

    protected function fillCategory(PropertyCategory $category, array $data, bool $active): void
    {
        $category->name = $data['name'];
        $category->slug = Str::slug($data['name'], '-');
        $category->status = $active;
    }

    /* ---------------------------------------------------------------------
     | Subcategories
     | -------------------------------------------------------------------*/

    public function storeSubCategory(array $data, bool $active): PropertySubCategory
    {
        $subCategory = new PropertySubCategory;
        $this->fillSubCategory($subCategory, $data, $active);
        $subCategory->save();
        $subCategory->propertyCategories()->attach($data['category']);

        return $subCategory;
    }

    public function updateSubCategory(PropertySubCategory $subCategory, array $data, bool $active): PropertySubCategory
    {
        $this->fillSubCategory($subCategory, $data, $active);
        $subCategory->save();
        $subCategory->propertyCategories()->sync($data['category']);

        return $subCategory;
    }

    public function deleteSubCategory(PropertySubCategory $subCategory): void
    {
        $subCategory->propertyCategories()->detach();
        Property::where('property_subcategory_id', $subCategory->id)->update(['property_subcategory_id' => null]);
        $subCategory->delete();
    }

    protected function fillSubCategory(PropertySubCategory $subCategory, array $data, bool $active): void
    {
        $subCategory->name = $data['name'];
        $subCategory->slug = Str::slug($data['name'], '-');
        $subCategory->status = $active;
    }

    /* ---------------------------------------------------------------------
     | Sale statuses
     | -------------------------------------------------------------------*/

    public function storeStatus(array $data): PropertyStatus
    {
        $status = new PropertyStatus;
        $this->fillStatus($status, $data);
        $status->save();

        return $status;
    }

    public function updateStatus(PropertyStatus $status, array $data): PropertyStatus
    {
        $this->fillStatus($status, $data);
        $status->save();

        return $status;
    }

    public function deleteStatus(PropertyStatus $status): void
    {
        Property::where('property_status_id', $status->id)->update(['property_status_id' => null]);
        $status->delete();
    }

    protected function fillStatus(PropertyStatus $status, array $data): void
    {
        $status->title = $data['title'];
        $status->slug = Str::slug($data['title'], '-');
    }

    /* ---------------------------------------------------------------------
     | Features
     | -------------------------------------------------------------------*/

    public function storeFeature(array $data): PropertyFeature
    {
        $feature = new PropertyFeature;
        $this->fillFeature($feature, $data);
        $feature->save();

        return $feature;
    }

    public function updateFeature(PropertyFeature $feature, array $data): PropertyFeature
    {
        $this->fillFeature($feature, $data);
        $feature->save();

        return $feature;
    }

    public function deleteFeature(PropertyFeature $feature): void
    {
        $feature->properties()->detach();
        $feature->delete();
    }

    protected function fillFeature(PropertyFeature $feature, array $data): void
    {
        $feature->title = $data['title'];
        $feature->slug = Str::slug($data['title'], '-');
        $feature->description = $data['description'] ?? null;
    }
}
