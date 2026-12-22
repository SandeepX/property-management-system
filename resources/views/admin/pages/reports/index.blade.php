@extends('admin.layout.master')

@section('title', 'Reports')

@section('content')
    <div class="dt-content">
        <div class="row dt-masonry">
            <div class="col-md-12 dt-masonry__item">
                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.reports.index') }}">Reports</a></li>
                </ol>
            </div>
        </div>

        <div class="dt-page__header mt-3">
            <h1 class="dt-page__title">Reports</h1>
        </div>

        @include('partials.messages')

        <div class="row">
            @php
                $cards = [
                    ['Properties', $overview['properties_total'], 'primary'],
                    ['Verified Properties', $overview['properties_verified'], 'success'],
                    ['Pending Verification', $overview['properties_pending_verification'], 'warning'],
                    ['Featured Properties', $overview['properties_featured'], 'info'],
                    ['Users', $overview['users_total'], 'primary'],
                    ['Managers', $overview['managers_total'], 'success'],
                    ['Pending Manager Requests', $overview['manager_requests_pending'], 'warning'],
                    ['Contact Messages', $overview['contact_messages_total'], 'secondary'],
                    ['Subscribers', $overview['subscribers_total'], 'info'],
                    ['Active Subscribers', $overview['subscribers_active'], 'success'],
                    ['Blogs', $overview['blogs_total'], 'primary'],
                    ['Published Blogs', $overview['blogs_published'], 'success'],
                ];
            @endphp

            @foreach ($cards as [$label, $value, $color])
                <div class="col-xl-3 col-md-4 col-sm-6">
                    <div class="dt-card">
                        <div class="dt-card__body">
                            <div class="h2 mb-1 text-{{ $color }}">{{ number_format($value) }}</div>
                            <div class="h6 mb-0">{{ $label }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Properties by Verification Status</h3>
                        </div>
                    </div>
                    <div class="dt-card__body">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                <tr>
                                    <th>Status</th>
                                    <th class="text-right">Properties</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($verificationSummary as $status => $total)
                                    <tr>
                                        <td>{{ ucfirst($status ?: 'Unknown') }}</td>
                                        <td class="text-right">{{ number_format($total) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-center">No records found.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Properties by Featured Status</h3>
                        </div>
                    </div>
                    <div class="dt-card__body">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                <tr>
                                    <th>Status</th>
                                    <th class="text-right">Properties</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($featuredSummary as $status => $total)
                                    <tr>
                                        <td>{{ ucfirst($status ?: 'Unknown') }}</td>
                                        <td class="text-right">{{ number_format($total) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-center">No records found.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading"><h3 class="dt-card__title">By Sale Status</h3></div>
                    </div>
                    <div class="dt-card__body">
                        <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead><tr><th>Status</th><th class="text-right">Total</th></tr></thead>
                            <tbody>
                            @forelse ($propertiesBySaleStatus as $row)
                                <tr><td>{{ $row->title }}</td><td class="text-right">{{ number_format($row->total) }}</td></tr>
                            @empty
                                <tr><td colspan="2" class="text-center">No records found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading"><h3 class="dt-card__title">By Category</h3></div>
                    </div>
                    <div class="dt-card__body">
                        <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead><tr><th>Category</th><th class="text-right">Total</th></tr></thead>
                            <tbody>
                            @forelse ($propertiesByCategory as $row)
                                <tr><td>{{ $row->name }}</td><td class="text-right">{{ number_format($row->total) }}</td></tr>
                            @empty
                                <tr><td colspan="2" class="text-center">No records found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading"><h3 class="dt-card__title">By Sub Category</h3></div>
                    </div>
                    <div class="dt-card__body">
                        <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead><tr><th>Sub Category</th><th class="text-right">Total</th></tr></thead>
                            <tbody>
                            @forelse ($propertiesBySubCategory as $row)
                                <tr><td>{{ $row->name }}</td><td class="text-right">{{ number_format($row->total) }}</td></tr>
                            @empty
                                <tr><td colspan="2" class="text-center">No records found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading"><h3 class="dt-card__title">Users by Role</h3></div>
                    </div>
                    <div class="dt-card__body">
                        <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead><tr><th>Role</th><th class="text-right">Users</th></tr></thead>
                            <tbody>
                            @forelse ($usersByRole as $row)
                                <tr><td>{{ $row['name'] }}</td><td class="text-right">{{ number_format($row['total']) }}</td></tr>
                            @empty
                                <tr><td colspan="2" class="text-center">No roles found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading"><h3 class="dt-card__title">Manager Requests by Type</h3></div>
                    </div>
                    <div class="dt-card__body">
                        <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead><tr><th>Type</th><th class="text-right">Total</th></tr></thead>
                            <tbody>
                            @forelse ($managerRequestsByType as $row)
                                <tr><td>{{ str_replace('_', ' ', ucfirst($row['request_type'])) }}</td><td class="text-right">{{ number_format($row['total']) }}</td></tr>
                            @empty
                                <tr><td colspan="2" class="text-center">No requests found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading"><h3 class="dt-card__title">Latest Properties</h3></div>
                    </div>
                    <div class="dt-card__body">
                        <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead><tr><th>Title</th><th>Verification</th><th>Created</th></tr></thead>
                            <tbody>
                            @forelse ($latestProperties as $property)
                                <tr>
                                    <td>{{ $property->title }}</td>
                                    <td>{{ ucfirst($property->verify_status) }}</td>
                                    <td>{{ optional($property->created_at)->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center">No records found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="dt-card">
                    <div class="dt-card__header">
                        <div class="dt-card__heading"><h3 class="dt-card__title">Latest Manager Requests</h3></div>
                    </div>
                    <div class="dt-card__body">
                        <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead><tr><th>Property</th><th>User</th><th>Type</th><th>Completed</th></tr></thead>
                            <tbody>
                            @forelse ($latestManagerRequests as $managerRequest)
                                <tr>
                                    <td>{{ $managerRequest->property->title ?? '' }}</td>
                                    <td>{{ $managerRequest->user->name ?? '' }}</td>
                                    <td>{{ $managerRequest->request_type }}</td>
                                    <td>{{ $managerRequest->isCompleted ? 'Yes' : 'No' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">No requests found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dt-card">
            <div class="dt-card__header">
                <div class="dt-card__heading"><h3 class="dt-card__title">Latest Contact Messages</h3></div>
            </div>
            <div class="dt-card__body">
                <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Received</th></tr></thead>
                    <tbody>
                    @forelse ($latestContactMessages as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->subject }}</td>
                            <td>{{ optional($message->created_at)->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">No messages found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
@endsection
