<?php

namespace App\Models;

use App\Enums\PropertyFeaturedStatus;
use App\Enums\PropertyVerificationStatus;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    public function category()
    {
        return $this->belongsTo('App\Models\PropertyCategory', 'property_category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo('App\Models\PropertySubCategory', 'property_subcategory_id');
    }

    public function saleStatus()
    {
        return $this->belongsTo('App\Models\PropertyStatus', 'property_status_id');
    }

    public function propertyFeatures()
    {
        return $this->belongsToMany('App\Models\PropertyFeature', 'property_propertyfeature',
            'property_id', 'feature_id')->withTimestamps();
    }

    public function images()
    {
        return $this->hasMany('App\Models\PropertyGallery', 'property_id');
    }

    public function address()
    {
        return $this->hasOne('App\Models\PropertyAddress', 'property_id');
    }

    public function floors()
    {
        return $this->hasMany('App\Models\PropertyFloorPlan', 'property_id');
    }

    public function information()
    {
        return $this->hasOne('App\Models\PropertyMoreInformation', 'property_id')->withDefault();
    }

    public function document()
    {
        return $this->hasOne('App\Models\PropertyDocument', 'property_id');
    }

    public function reviews()
    {
        return $this->hasMany('App\Models\PropertyReview', 'property_id');
    }

    public function managerRequests()
    {
        return $this->hasMany('App\Models\ManagerRequest', 'property_id');
    }

    public function favPropertyUsers()
    {
        return $this->belongsToMany('App\Models\User', 'user_fav_properties',
            'property_id', 'user_id')->withTimestamps();
    }

    public function verificationStatus(): PropertyVerificationStatus
    {
        return PropertyVerificationStatus::tryFrom((string) $this->verify_status)
            ?? PropertyVerificationStatus::Unverified;
    }

    public function featuredStatus(): PropertyFeaturedStatus
    {
        return PropertyFeaturedStatus::tryFrom((string) $this->feature_status)
            ?? PropertyFeaturedStatus::Unfeatured;
    }


    public function scopeVerified($query)
    {
        return $query->where('verify_status', PropertyVerificationStatus::Verified->value);
    }

    public function scopeUnverified($query)
    {
        return $query->where('verify_status', PropertyVerificationStatus::Unverified->value);
    }

    public function scopePendingVerification($query)
    {
        return $query->where('verify_status', PropertyVerificationStatus::Pending->value);
    }

    public function scopeFeatured($query)
    {
        return $query->where('feature_status', PropertyFeaturedStatus::Featured->value);
    }

    public function scopeUnfeatured($query)
    {
        return $query->where('feature_status', PropertyFeaturedStatus::Unfeatured->value);
    }

    public function scopePendingFeature($query)
    {
        return $query->where('feature_status', PropertyFeaturedStatus::Pending->value);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopePublished($query)
    {
        return $query->where('status', true);
    }

    public function scopeRecent($query)
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    public function scopeBySaleStatus($query, $statusId)
    {
        return $statusId === null || $statusId === ''
            ? $query
            : $query->where('property_status_id', $statusId);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $categoryId === null || $categoryId === ''
            ? $query
            : $query->where('property_category_id', $categoryId);
    }

    public function scopeBySubCategory($query, $subCategoryId)
    {
        return $subCategoryId === null || $subCategoryId === ''
            ? $query
            : $query->where('property_subcategory_id', $subCategoryId);
    }

    public function scopeWithBedrooms($query, $bedrooms)
    {
        return $bedrooms === null || $bedrooms === ''
            ? $query
            : $query->where('bedrooms', $bedrooms);
    }

    public function scopeWithBathrooms($query, $bathrooms)
    {
        return $bathrooms === null || $bathrooms === ''
            ? $query
            : $query->where('bathrooms', $bathrooms);
    }

    public function scopePriceBetween($query, $min = null, $max = null)
    {
        return $query
            ->when($min !== null && $min !== '', fn ($q) => $q->where('price', '>=', $min))
            ->when($max !== null && $max !== '', fn ($q) => $q->where('price', '<=', $max));
    }

    public function scopeAreaBetween($query, $min = null, $max = null)
    {
        return $query
            ->when($min !== null && $min !== '', fn ($q) => $q->where('area_size', '>=', $min))
            ->when($max !== null && $max !== '', fn ($q) => $q->where('area_size', '<=', $max));
    }

    public function scopeInMunicipality($query, $municipalityId)
    {
        if ($municipalityId === null || $municipalityId === '') {
            return $query;
        }

        return $query->whereHas('address', function ($addressQuery) use ($municipalityId) {
            $addressQuery->where('municipality_id', $municipalityId);
        });
    }

    public function scopeWithFeatures($query, $features)
    {
        $features = array_filter((array) $features);
        if (empty($features)) {
            return $query;
        }

        foreach ($features as $feature) {
            $query->whereHas('propertyFeatures', function ($featureQuery) use ($feature) {
                $featureQuery->where('feature_id', $feature);
            });
        }

        return $query;
    }

    public function scopeSearch($query, ?string $term)
    {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $like = '%'.$term.'%';
            $q->where('title', 'LIKE', $like)
                ->orWhere('description', 'LIKE', $like)
                ->orWhereHas('address', function ($addressQuery) use ($like) {
                    $addressQuery->where('address', 'LIKE', $like)
                        ->orWhereHas('province', fn ($p) => $p->where('province_name', 'LIKE', $like))
                        ->orWhereHas('district', fn ($d) => $d->where('district_name', 'LIKE', $like))
                        ->orWhereHas('municipal', fn ($m) => $m->where('municipal_name', 'LIKE', $like));
                });
        });
    }

    public function scopeTitleLike($query, ?string $keyword)
    {
        return $keyword === null || $keyword === ''
            ? $query
            : $query->where('title', 'LIKE', '%'.$keyword.'%');
    }

    public function scopeTrending($query)
    {
        return $query->orderBy('view_count', 'desc');
    }

    public function scopeLatestFirst($query)
    {
        return $query->latest();
    }

    public function scopeOwnedBy($query, $userId)
    {
        return $query->whereHas('information', function ($infoQuery) use ($userId) {
            $infoQuery->where('user_id', $userId);
        });
    }

    public function scopeManagedBy($query, $managerId, bool $approvedOnly = false)
    {
        return $query->whereHas('information', function ($infoQuery) use ($managerId, $approvedOnly) {
            $infoQuery->where('manager_id', $managerId);
            if ($approvedOnly) {
                $infoQuery->where('isApprovedManager', true);
            }
        });
    }

    public function scopeHasManager($query)
    {
        return $query->whereHas('information', function ($infoQuery) {
            $infoQuery->whereNotNull('manager_id');
        });
    }

    public function scopeWithoutManager($query)
    {
        return $query->whereHas('information', function ($infoQuery) {
            $infoQuery->whereNull('manager_id');
        });
    }

    public function generatePropertyId()
    {
        $limit = 20;

        return 'incognito-'.substr(base_convert(sha1(time().date('Y-m-d').uniqid(mt_rand())), 16, 36), 0, $limit);
    }

    public function getPropertyImages()
    {
        $images = $this->images->pluck('image')->map(function ($item, $key) {
            return photoToUrl($item, '/common/images/');
        });

        return $images;
    }

    public function isLiked($bearerToken, $property_id)
    {
        $user = User::where('api_token', $bearerToken)->first();

        $liked = FavouriteProperty::where('property_id', $property_id)->where('user_id', $user->id);

        if ($liked->count() > 0) {
            return true;
        } else {
            return false;
        }
    }
}
