<?php

namespace Tests\Concerns;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\District;
use App\Models\ManagerRequest;
use App\Models\Municipal;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyMoreInformation;
use App\Models\PropertyStatus;
use App\Models\PropertySubCategory;
use App\Models\Province;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

trait CreatesDomainData
{
    protected function seedRoles(): void
    {
        $this->seed(RoleSeeder::class);
    }

    /**
     * @return array{province: Province, district: District, municipal: Municipal}
     */
    protected function makeLocation(): array
    {
        $suffix = Str::lower(Str::random(6));

        $province = new Province;
        $province->province_name = 'Province '.$suffix;
        $province->save();

        $district = new District;
        $district->province_id = $province->id;
        $district->district_name = 'District '.$suffix;
        $district->save();

        $municipal = new Municipal;
        $municipal->district_id = $district->id;
        $municipal->municipal_name = 'Municipal '.$suffix;
        $municipal->save();

        return compact('province', 'district', 'municipal');
    }

    protected function makeUser(array $attributes = [], ?string $role = null): User
    {
        $suffix = Str::lower(Str::random(8));
        $password = $attributes['password'] ?? 'password123';
        unset($attributes['password']);

        $user = new User;
        $user->name = $attributes['name'] ?? 'User '.$suffix;
        $user->email = $attributes['email'] ?? $suffix.'@example.test';
        $user->status = $attributes['status'] ?? 1;

        unset($attributes['name'], $attributes['email'], $attributes['status']);

        foreach ($attributes as $key => $value) {
            $user->{$key} = $value;
        }

        $user->password = Hash::make($password);
        $user->save();

        if ($role !== null) {
            $this->giveRole($user, $role);
        }

        return $user;
    }

    protected function giveRole(User $user, string $roleName): User
    {
        if (! $user->hasRole($roleName)) {
            $user->assignRole(Role::findOrCreate($roleName, 'web'));
        }

        return $user;
    }

    protected function makeProperty(
        array $attributes = [],
        ?User $owner = null,
        array $information = []
    ): Property {
        $suffix = Str::lower(Str::random(8));

        $category = new PropertyCategory;
        $category->name = 'Category '.$suffix;
        $category->slug = 'category-'.$suffix;
        $category->status = 1;
        $category->save();

        $subCategory = new PropertySubCategory;
        $subCategory->name = 'Subcategory '.$suffix;
        $subCategory->slug = 'subcategory-'.$suffix;
        $subCategory->status = 1;
        $subCategory->save();

        $status = new PropertyStatus;
        $status->title = 'Sale '.$suffix;
        $status->slug = 'sale-'.$suffix;
        $status->save();

        $defaults = [
            'property_id' => 'prop-'.$suffix,
            'title' => 'Property '.$suffix,
            'slug' => 'property-'.$suffix,
            'property_category_id' => $category->id,
            'property_subcategory_id' => $subCategory->id,
            'property_status_id' => $status->id,
            'status' => 1,
            'description' => 'Property description '.$suffix,
            'price' => 100000,
            'price_postfix' => 'Rs',
            'area_size' => 1000,
            'area_size_postfix' => 'Sq Ft',
            'verify_status' => 'verified',
            'feature_status' => 'unfeatured',
            'view_count' => 0,
        ];

        $property = new Property;
        foreach (array_merge($defaults, $attributes) as $key => $value) {
            $property->{$key} = $value;
        }
        $property->save();

        if ($owner !== null) {
            $info = new PropertyMoreInformation;
            $info->property_id = $property->id;
            $info->user_id = $owner->id;
            $info->owner_name = 'Owner '.$suffix;
            foreach ($information as $key => $value) {
                $info->{$key} = $value;
            }
            $info->save();
        }

        return $property;
    }

    protected function makeBlog(array $attributes = []): Blog
    {
        $suffix = Str::lower(Str::random(8));
        $category = new BlogCategory;
        $category->title = 'Blog category '.$suffix;
        $category->slug = 'blog-category-'.$suffix;
        $category->status = 1;
        $category->save();

        $defaults = [
            'title' => 'Blog '.$suffix,
            'slug' => 'blog-'.$suffix,
            'category_id' => $category->id,
            'subtitle' => 'Subtitle '.$suffix,
            'author' => 'Author',
            'description' => 'Blog description '.$suffix,
            'isPublished' => 1,
        ];

        $blog = new Blog;
        foreach (array_merge($defaults, $attributes) as $key => $value) {
            $blog->{$key} = $value;
        }
        $blog->save();

        return $blog;
    }

    protected function makeManagerRequest(Property $property, User $user, ?User $manager = null, array $attributes = []): ManagerRequest
    {
        $request = new ManagerRequest;
        $request->property_id = $property->id;
        $request->user_id = $user->id;
        $request->manager_id = $manager?->id;
        $request->request_type = $attributes['request_type'] ?? 'create_manager';
        $request->isCompleted = $attributes['isCompleted'] ?? false;

        foreach ($attributes as $key => $value) {
            $request->{$key} = $value;
        }

        $request->save();

        return $request;
    }

    /**
     * @return array{category: PropertyCategory, subcategory: PropertySubCategory, status: PropertyStatus}
     */
    protected function makeTaxonomy(): array
    {
        $suffix = Str::lower(Str::random(6));

        $category = new PropertyCategory;
        $category->name = 'House '.$suffix;
        $category->slug = 'house-'.$suffix;
        $category->status = 1;
        $category->save();

        $subCategory = new PropertySubCategory;
        $subCategory->name = 'Bungalow '.$suffix;
        $subCategory->slug = 'bungalow-'.$suffix;
        $subCategory->status = 1;
        $subCategory->save();

        $status = new PropertyStatus;
        $status->title = 'For Sale '.$suffix;
        $status->slug = 'for-sale-'.$suffix;
        $status->save();

        return [
            'category' => $category,
            'subcategory' => $subCategory,
            'status' => $status,
        ];
    }

    protected function apiPayload(int $categoryId, int $subCategoryId, int $statusId, array $overrides = []): array
    {
        $location = $this->makeLocation();

        return array_merge([
            'title' => 'api garden house',
            'category_id' => $categoryId,
            'sub_category_id' => $subCategoryId,
            'property_status_id' => $statusId,
            'price' => 250000,
            'price_postfix' => 'rs',
            'description' => 'A nice garden house.',
            'area_size' => 500,
            'area_size_postfix' => 'sq ft',
            'address' => 'Street 1',
            'latitude' => '27.7172',
            'longitude' => '85.3240',
            'province_id' => $location['province']->id,
            'district_id' => $location['district']->id,
            'municipality_id' => $location['municipal']->id,
            'status' => '1',
            'additional_features' => ['Parking', 'Garden'],
            'owner_name' => 'Owner Name',
            'owner_address' => 'Owner Address',
            'owner_contact' => '9800000000',
        ], $overrides);
    }

    protected function webPayload(array $taxonomy, array $overrides = []): array
    {
        $location = $this->makeLocation();

        return array_merge([
            'title' => 'web family house',
            'property_type' => $taxonomy['category']->id.','.$taxonomy['subcategory']->id,
            'property_status' => $taxonomy['status']->id,
            'description' => 'Web property description',
            'price' => 500000,
            'price_postfix' => 'rs',
            'area_size' => 1200,
            'area_size_postfix' => 'sq ft',
            'owner_name' => 'Web Owner',
            'owner_address' => 'Web Owner Address',
            'owner_contact' => '9811111111',
            'additional_features' => ['Solar', ''],
            'address' => 'Web Street',
            'latitude' => '27.7',
            'longitude' => '85.3',
            'province' => $location['province']->id,
            'district' => $location['district']->id,
            'municipal' => $location['municipal']->id,
            'bedrooms' => 3,
            'bathrooms' => 2,
            'garages' => 1,
            'year_built' => 2020,
        ], $overrides);
    }
}
