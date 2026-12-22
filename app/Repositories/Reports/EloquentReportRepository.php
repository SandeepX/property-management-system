<?php

namespace App\Repositories\Reports;

use App\Models\Blog;
use App\Models\ContactMessage;
use App\Models\ManagerRequest;
use App\Models\Property;
use App\Models\PropertyRequest;
use App\Repositories\Reports\Contracts\ReportRepositoryInterface;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class EloquentReportRepository implements ReportRepositoryInterface
{
    public function overview(): array
    {
        return [
            'properties_total' => Property::count(),
            'properties_verified' => Property::verified()->count(),
            'properties_unverified' => Property::unverified()->count(),
            'properties_pending_verification' => Property::pendingVerification()->count(),
            'properties_featured' => Property::featured()->count(),
            'properties_pending_featured' => Property::pendingFeature()->count(),
            'properties_unfeatured' => Property::unfeatured()->count(),
            'users_total' => User::count(),
            'managers_total' => User::whereHas('roles', function ($query) {
                $query->where('name', 'Manager');
            })->count(),
            'manager_requests_total' => ManagerRequest::count(),
            'manager_requests_pending' => ManagerRequest::incomplete()->count(),
            'manager_requests_completed' => ManagerRequest::completed()->count(),
            'contact_messages_total' => ContactMessage::count(),
            'subscribers_total' => Subscriber::count(),
            'subscribers_active' => Subscriber::where('status', true)->count(),
            'blogs_total' => Blog::count(),
            'blogs_published' => Blog::published()->count(),
            'blogs_draft' => Blog::draft()->count(),
            'property_requests_total' => PropertyRequest::count(),
            'favourites_total' => DB::table('user_fav_properties')->count(),
        ];
    }

    public function propertyVerificationSummary(): array
    {
        return Property::query()
            ->select('verify_status', DB::raw('COUNT(*) as total'))
            ->groupBy('verify_status')
            ->pluck('total', 'verify_status')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    public function propertyFeaturedSummary(): array
    {
        return Property::query()
            ->select('feature_status', DB::raw('COUNT(*) as total'))
            ->groupBy('feature_status')
            ->pluck('total', 'feature_status')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    public function propertiesBySaleStatus(): Collection
    {
        return DB::table('properties')
            ->join('property_statuses', 'properties.property_status_id', '=', 'property_statuses.id')
            ->select(
                'property_statuses.id',
                'property_statuses.title',
                DB::raw('COUNT(properties.id) as total')
            )
            ->groupBy('property_statuses.id', 'property_statuses.title')
            ->orderByDesc('total')
            ->get();
    }

    public function propertiesByCategory(): Collection
    {
        return DB::table('properties')
            ->join('property_categories', 'properties.property_category_id', '=', 'property_categories.id')
            ->select(
                'property_categories.id',
                'property_categories.name',
                DB::raw('COUNT(properties.id) as total')
            )
            ->groupBy('property_categories.id', 'property_categories.name')
            ->orderByDesc('total')
            ->get();
    }

    public function propertiesBySubCategory(): Collection
    {
        return DB::table('properties')
            ->join('property_sub_categories', 'properties.property_subcategory_id', '=', 'property_sub_categories.id')
            ->select(
                'property_sub_categories.id',
                'property_sub_categories.name',
                DB::raw('COUNT(properties.id) as total')
            )
            ->groupBy('property_sub_categories.id', 'property_sub_categories.name')
            ->orderByDesc('total')
            ->get();
    }

    public function usersByRole(): Collection
    {
        return Role::query()
            ->orderBy('name')
            ->get()
            ->map(function (Role $role) {
                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'total' => User::whereHas('roles', function ($query) use ($role) {
                        $query->where('id', $role->id);
                    })->count(),
                ];
            })
            ->values();
    }

    public function managerRequestsByType(): Collection
    {
        return ManagerRequest::query()
            ->select('request_type', DB::raw('COUNT(*) as total'))
            ->groupBy('request_type')
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) {
                return [
                    'request_type' => $row->request_type,
                    'total' => (int) $row->total,
                ];
            })
            ->values();
    }

    public function latestProperties(int $limit = 5): Collection
    {
        return Property::with(['category', 'subCategory', 'information'])
            ->latest()
            ->take($limit)
            ->get();
    }

    public function latestManagerRequests(int $limit = 5): Collection
    {
        return ManagerRequest::with(['property', 'user', 'manager'])
            ->latest()
            ->take($limit)
            ->get();
    }

    public function latestContactMessages(int $limit = 5): Collection
    {
        return ContactMessage::latest()
            ->take($limit)
            ->get();
    }

    public function latestUsers(int $limit = 5): Collection
    {
        return User::with('roles')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function latestPropertyRequests(int $limit = 5): Collection
    {
        return PropertyRequest::with('property')
            ->latest()
            ->take($limit)
            ->get();
    }
}
