<div>
    @if ($statusMessage)
        <div class="alert alert-success" role="alert">
            {{ $statusMessage }}
        </div>
    @endif

    <div class="form-group">
        <input
            type="search"
            class="form-control"
            placeholder="Search by title, description or address..."
            aria-label="Search properties"
            wire:model.live.debounce.300ms="search"
        >
        <small class="form-text text-muted">
            <span wire:loading wire:target="search" class="text-primary">Searching...</span>
        </small>
    </div>

    <div class="table-responsive">
        <table id="property-table" class="table table-striped table-bordered table-hover">
            <thead>
            <tr>
                <th>Id</th>
                <th>Title</th>
                <th>Property Type</th>
                <th>Property Subtype</th>
                <th>Address</th>
                <th>Verify Status</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse($properties as $property)
                <tr class="gradeX" wire:key="property-{{ $property->id }}">
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $property->title }}</td>
                    <td>{{ $property->property_category_id && $property->category ? $property->category->name : 'Undefined' }}</td>
                    <td>{{ $property->property_subcategory_id && $property->subCategory ? $property->subCategory->name : 'Undefined' }}</td>
                    <td>{{ $property->address ? $property->address->address : 'Undefined' }}</td>
                    <td>
                        @if($property->verify_status == 'verified')
                            <a href="{{ route('admin.request.verification.single', $property->id) }}" class="btn btn-sm btn-success pull-left mr-5">
                                Activated
                            </a>
                        @else
                            <a href="{{ route('admin.request.verification.single', $property->id) }}" class="btn btn-sm btn-danger pull-left mr-5">
                                Deactivated
                            </a>
                        @endif
                    </td>
                    <td>
                        <div>
                            <a href="{{ route('property.edit', $property->id) }}" class="edit-button btn btn-xs btn-warning mr-2 mb-2">
                                <i class="fa fa-pencil" aria-hidden="true"></i>
                            </a>
                            <button
                                type="button"
                                wire:click="deleteProperty({{ $property->id }})"
                                wire:confirm="Are you sure? You won't be able to revert this!"
                                wire:loading.attr="disabled"
                                wire:target="deleteProperty({{ $property->id }})"
                                class="btn btn-xs btn-danger mr-2 mb-2"
                            >
                                <i class="fa fa-trash" aria-hidden="true"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        No Records Found!
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $properties->links() }}
    </div>
</div>
