@extends('admin.layout.master')

@section('title', 'Dashboard')

@section('content')
    <div class="dt-content admin-dashboard">
        <div class="row dt-masonry">
            <div class="col-md-12 dt-masonry__item">
                <ol class="mb-0 breadcrumb">
                    <li class="active breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                </ol>
            </div>
        </div>

        <div class="dt-page__header d-flex flex-wrap align-items-center justify-content-between">
            <div class="mb-2 mb-md-0">
                <h1 class="dt-page__title mb-1">Dashboard</h1>
                <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}. Here is the latest activity on Incognito.</p>
            </div>
            <div class="dashboard-header-actions">
                <a href="{{ route('property.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus mr-1"></i> Add Property</a>
                <a href="{{ route('blogs.create') }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-pencil mr-1"></i> Add Blog</a>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa fa-bar-chart mr-1"></i> Reports</a>
            </div>
        </div>

        @include('partials.messages')

        @php
            $statCards = [
                ['label' => 'Total Properties', 'value' => $overview['properties_total'], 'icon' => 'fa-building', 'tone' => 'blue', 'link' => route('property.index')],
                ['label' => 'Verified Properties', 'value' => $overview['properties_verified'], 'icon' => 'fa-check-circle', 'tone' => 'green', 'link' => route('admin.properties.verified')],
                ['label' => 'Pending Verification', 'value' => $overview['properties_pending_verification'], 'icon' => 'fa-clock-o', 'tone' => 'orange', 'link' => route('admin.request.verification')],
                ['label' => 'Featured Properties', 'value' => $overview['properties_featured'], 'icon' => 'fa-star', 'tone' => 'purple', 'link' => route('admin.properties.featured')],
                ['label' => 'Total Users', 'value' => $overview['users_total'], 'icon' => 'fa-users', 'tone' => 'sky', 'link' => route('users.index')],
                ['label' => 'Managers', 'value' => $overview['managers_total'], 'icon' => 'fa-user', 'tone' => 'teal', 'link' => route('users.index')],
                ['label' => 'Contact Messages', 'value' => $overview['contact_messages_total'], 'icon' => 'fa-envelope', 'tone' => 'pink', 'link' => route('admin.messages')],
                ['label' => 'Subscribers', 'value' => $overview['subscribers_total'], 'icon' => 'fa-rss', 'tone' => 'amber', 'link' => route('admin.subscribers')],
            ];
            $propertiesTotal = max((int) $overview['properties_total'], 1);
            $verificationRows = [
                ['label' => 'Verified', 'value' => (int) ($verificationSummary['verified'] ?? 0), 'class' => 'success'],
                ['label' => 'Pending', 'value' => (int) ($verificationSummary['pending'] ?? 0), 'class' => 'warning'],
                ['label' => 'Unverified', 'value' => (int) ($verificationSummary['unverified'] ?? 0), 'class' => 'secondary'],
            ];
            $featuredRows = [
                ['label' => 'Featured', 'value' => (int) ($featuredSummary['featured'] ?? 0), 'class' => 'success'],
                ['label' => 'Pending', 'value' => (int) ($featuredSummary['pending'] ?? 0), 'class' => 'warning'],
                ['label' => 'Unfeatured', 'value' => (int) ($featuredSummary['unfeatured'] ?? 0), 'class' => 'secondary'],
            ];
            $pendingSubscribers = max(0, (int) $overview['subscribers_total'] - (int) $overview['subscribers_active']);
        @endphp

        <div class="row">
            @foreach ($statCards as $card)
                <div class="col-xl-3 col-md-4 col-sm-6">
                    <a href="{{ $card['link'] }}" class="dt-card dashboard-stat-card">
                        <div class="dt-card__body">
                            <span class="dashboard-stat-icon dashboard-stat-icon--{{ $card['tone'] }}">
                                <i class="fa {{ $card['icon'] }}"></i>
                            </span>
                            <span>
                                <span class="dashboard-stat-value">{{ number_format($card['value']) }}</span>
                                <span class="dashboard-stat-label">{{ $card['label'] }}</span>
                            </span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-xl-8">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Latest Properties</h3>
                        </div>
                        <div class="dt-card__tools">
                            <a href="{{ route('property.index') }}" class="f-12">View all</a>
                        </div>
                    </div>
                    <div class="dt-card__body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 dashboard-table">
                                <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Verification</th>
                                    <th>Featured</th>
                                    <th>Created</th>
                                    <th class="text-right">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($latestProperties as $property)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($property->featured_image)
                                                    <img class="dashboard-property-thumb mr-3" src="{{ asset('common/images/medium/'.$property->featured_image) }}" alt="{{ $property->title }}">
                                                @else
                                                    <img class="dashboard-property-thumb mr-3" src="{{ asset('common/images/no-photo.png') }}" alt="{{ $property->title }}">
                                                @endif
                                                <div>
                                                    <a class="font-weight-500" href="{{ route('property.edit', $property->id) }}">{{ $property->title }}</a>
                                                    <div class="f-12 text-muted">
                                                        {{ optional($property->category)->name }}
                                                        @if ($property->subCategory)
                                                            / {{ $property->subCategory->name }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($property->verify_status === 'verified')
                                                <span class="badge badge-success">Verified</span>
                                            @elseif ($property->verify_status === 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @else
                                                <span class="badge badge-secondary">Unverified</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($property->feature_status === 'featured')
                                                <span class="badge badge-success">Featured</span>
                                            @elseif ($property->feature_status === 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @else
                                                <span class="badge badge-light">Unfeatured</span>
                                            @endif
                                        </td>
                                        <td class="f-13">{{ optional($property->created_at)->format('M j, Y') }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('property.edit', $property->id) }}" class="btn btn-sm btn-light">Edit</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No properties have been listed yet.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Action Required</h3>
                        </div>
                    </div>
                    <div class="dt-card__body p-0">
                        <div class="dashboard-action-list">
                            <a href="{{ route('admin.request.verification') }}" class="dashboard-action-item">
                                <span class="dashboard-action-icon"><i class="fa fa-shield"></i></span>
                                <span class="flex-grow-1">Pending property verification</span>
                                <span class="badge badge-warning">{{ number_format($overview['properties_pending_verification']) }}</span>
                            </a>
                            <a href="{{ route('admin.request.featured') }}" class="dashboard-action-item">
                                <span class="dashboard-action-icon"><i class="fa fa-star"></i></span>
                                <span class="flex-grow-1">Pending feature requests</span>
                                <span class="badge badge-warning">{{ number_format($overview['properties_pending_featured']) }}</span>
                            </a>
                            <a href="{{ route('admin.request.index') }}" class="dashboard-action-item">
                                <span class="dashboard-action-icon"><i class="fa fa-user-plus"></i></span>
                                <span class="flex-grow-1">Pending manager requests</span>
                                <span class="badge badge-warning">{{ number_format($overview['manager_requests_pending']) }}</span>
                            </a>
                            <a href="{{ route('admin.notifications') }}" class="dashboard-action-item">
                                <span class="dashboard-action-icon"><i class="fa fa-bell"></i></span>
                                <span class="flex-grow-1">Unread admin notifications</span>
                                <span class="badge badge-primary">{{ number_format($unreadNotifications) }}</span>
                            </a>
                            <a href="{{ route('admin.subscribers') }}" class="dashboard-action-item">
                                <span class="dashboard-action-icon"><i class="fa fa-envelope-o"></i></span>
                                <span class="flex-grow-1">Pending subscribers</span>
                                <span class="badge badge-secondary">{{ number_format($pendingSubscribers) }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Portfolio Overview</h3>
                        </div>
                    </div>
                    <div class="dt-card__body">
                        <h6 class="dashboard-section-label">Verification</h6>
                        @foreach ($verificationRows as $row)
                            <div class="dashboard-progress-row">
                                <div class="d-flex justify-content-between f-13 mb-1">
                                    <span>{{ $row['label'] }}</span>
                                    <span>{{ $row['value'] }}</span>
                                </div>
                                <div class="progress dashboard-progress">
                                    <div class="progress-bar bg-{{ $row['class'] }}" role="progressbar" style="width: {{ round(($row['value'] / $propertiesTotal) * 100) }}%" aria-valuenow="{{ $row['value'] }}" aria-valuemin="0" aria-valuemax="{{ $propertiesTotal }}"></div>
                                </div>
                            </div>
                        @endforeach

                        <h6 class="dashboard-section-label mt-4">Featured</h6>
                        @foreach ($featuredRows as $row)
                            <div class="dashboard-progress-row">
                                <div class="d-flex justify-content-between f-13 mb-1">
                                    <span>{{ $row['label'] }}</span>
                                    <span>{{ $row['value'] }}</span>
                                </div>
                                <div class="progress dashboard-progress">
                                    <div class="progress-bar bg-{{ $row['class'] }}" role="progressbar" style="width: {{ round(($row['value'] / $propertiesTotal) * 100) }}%" aria-valuenow="{{ $row['value'] }}" aria-valuemin="0" aria-valuemax="{{ $propertiesTotal }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-7">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Latest Manager Requests</h3>
                        </div>
                        <div class="dt-card__tools">
                            <a href="{{ route('admin.request.index') }}" class="f-12">View all</a>
                        </div>
                    </div>
                    <div class="dt-card__body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 dashboard-table">
                                <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Owner</th>
                                    <th>Manager</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($latestManagerRequests as $managerRequest)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.request.single', $managerRequest->id) }}">
                                                {{ optional($managerRequest->property)->title ?? 'Removed property' }}
                                            </a>
                                        </td>
                                        <td>{{ optional($managerRequest->user)->name ?? '—' }}</td>
                                        <td>{{ optional($managerRequest->manager)->name ?? 'Unassigned' }}</td>
                                        <td>{{ str_replace('_', ' ', ucfirst((string) $managerRequest->request_type)) }}</td>
                                        <td>
                                            @if ($managerRequest->isCompleted)
                                                <span class="badge badge-success">Completed</span>
                                            @else
                                                <span class="badge badge-warning">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No manager requests yet.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Latest Contact Messages</h3>
                        </div>
                        <div class="dt-card__tools">
                            <a href="{{ route('admin.messages') }}" class="f-12">View all</a>
                        </div>
                    </div>
                    <div class="dt-card__body p-0">
                        <div class="dashboard-feed">
                            @forelse ($latestContactMessages as $message)
                                <a href="{{ route('admin.messages.single', $message->id) }}" class="dashboard-feed-item">
                                    <div class="dashboard-feed-avatar">{{ strtoupper(substr($message->name ?: '?', 0, 1)) }}</div>
                                    <div class="flex-grow-1 min-width-0">
                                        <div class="d-flex justify-content-between">
                                            <span class="font-weight-500 text-truncate">{{ $message->name }}</span>
                                            <span class="f-12 text-muted ml-2">{{ optional($message->created_at)->diffForHumans() }}</span>
                                        </div>
                                        <div class="f-13 text-muted text-truncate">{{ $message->subject }}</div>
                                        <div class="f-12 text-muted text-truncate">{{ $message->email }}</div>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center text-muted py-4">No contact messages yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Latest Users</h3>
                        </div>
                        <div class="dt-card__tools">
                            <a href="{{ route('users.index') }}" class="f-12">View all</a>
                        </div>
                    </div>
                    <div class="dt-card__body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 dashboard-table">
                                <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($latestUsers as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img class="dashboard-user-avatar mr-2" src="{{ asset('common/images/'.($user->user_image ?: 'default-user.png')) }}" alt="{{ $user->name }}">
                                                <div>
                                                    <a class="font-weight-500" href="{{ route('users.edit', $user->id) }}">{{ $user->name }}</a>
                                                    <div class="f-12 text-muted">{{ $user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $user->getRoleNames()->first() ?? 'User' }}</td>
                                        <td>
                                            @if ($user->status)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="f-13">{{ optional($user->created_at)->format('M j, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No users yet.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Latest Property Enquiries</h3>
                        </div>
                    </div>
                    <div class="dt-card__body p-0">
                        <div class="dashboard-feed">
                            @forelse ($latestPropertyRequests as $propertyRequest)
                                <div class="dashboard-feed-item dashboard-feed-item--static">
                                    <div class="dashboard-feed-avatar">{{ strtoupper(substr($propertyRequest->name ?: '?', 0, 1)) }}</div>
                                    <div class="flex-grow-1 min-width-0">
                                        <div class="d-flex justify-content-between">
                                            <span class="font-weight-500 text-truncate">{{ $propertyRequest->name }}</span>
                                            <span class="f-12 text-muted ml-2">{{ optional($propertyRequest->created_at)->diffForHumans() }}</span>
                                        </div>
                                        <div class="f-13 text-muted text-truncate">
                                            @if ($propertyRequest->property)
                                                <a href="{{ route('property.edit', $propertyRequest->property->id) }}">{{ $propertyRequest->property->title }}</a>
                                            @else
                                                Removed property
                                            @endif
                                            · {{ $propertyRequest->email }}
                                        </div>
                                        <div class="f-12 text-muted text-truncate">{{ \Illuminate\Support\Str::limit($propertyRequest->message, 70) }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">No property enquiries yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
