<div>
    <div class="row">
        <div class="col-lg-4">
            <div class="list-property-left-header">
                <h4>
                    Property Advance Search
                </h4>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="list-property-right-header">
                <div class="col-lg-8">
                    <div class="form-group sort-div">
                        <label for="sort_by">Sort By: </label>
                        <select id="sort_by" class="form-control" wire:model.live="sortBy">
                            <option value="">Newest Property</option>
                            <option value="newest">Newest Property</option>
                            <option value="oldest">Oldest Property</option>
                            <option value="high_to_low">high price to low</option>
                            <option value="low_to_high">low price to high</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <form id="advance_search_form" class="w-100" wire:submit.prevent>
                <div class="list-prop-filter">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <select id="sale_status" class="form-control" wire:model.live="saleStatus">
                                <option value="" selected>All Status</option>

                                @foreach ($propertyStatuses as $status)
                                    <option value="{{ $status->id }}">{{ $status->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group">
                            <select id="property_type" class="form-control" wire:model.live="propertyType">
                                <option value="" selected>All Type</option>

                                @foreach ($propertyTypes as $propertyType)
                                    <option value="{{ $propertyType->id }}">{{ $propertyType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group">
                            {{-- Select2 is a jQuery plugin. Keep the element out of Livewire
                                 morphing and sync its value into Livewire with Alpine. --}}
                            <select
                                id="municipal"
                                class="form-control"
                                wire:ignore
                                x-data
                                x-init="$($el).select2(); $($el).on('change', () => $wire.set('municipal', $el.value));"
                            >
                                <option value="" selected>Location</option>

                                @foreach ($municipals as $municipal)
                                    <option value="{{ $municipal->id }}">{{ $municipal->municipal_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row m-l-r-0">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <select id="bedrooms" class="form-control" wire:model.live="bedrooms">
                                    <option value="" selected>Bedrooms</option>
                                    @foreach (range(1, 10) as $count)
                                        <option value="{{ $count }}">{{ $count }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <select id="bathrooms" class="form-control" wire:model.live="bathrooms">
                                    <option value="" selected>Bathroom</option>
                                    @foreach (range(1, 10) as $count)
                                        <option value="{{ $count }}">{{ $count }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 m-b-10">
                        <div class="price-range-list-prop" wire:ignore>
                            <label>Price</label>
                            <input type="hidden" id="property_min_price" wire:model="minPrice" value="0">
                            <input type="hidden" id="property_max_price" wire:model="maxPrice" value="70000000">
                            <div class="range_28"></div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="col-lg-12 m-t-10">
                        <div class="price-range-list-prop" wire:ignore>
                            <label>Area</label>
                            <input type="hidden" id="min_area" wire:model="minArea" value="0">
                            <input type="hidden" id="max_area" wire:model="maxArea" value="1000000">
                            <div class="area_range"></div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="col-lg-12">
                        <div class="facility-show-div" x-data="{ open: false }">
                            <a class="show-more-options" href="#" x-on:click.prevent="open = ! open" :aria-expanded="open.toString()">
                                <i class="fa fa-plus-circle"></i> Other Features
                            </a>
                            <div id="options-content" class="facility-list-prop" x-show="open" x-cloak>
                                <div class="row">
                                    @foreach ($propertyFeatures as $feature)
                                        <div class="col-lg-6">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" wire:model.live="features" value="{{ $feature->id }}">
                                                    {{ $feature->title }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" id="search_btn" class="btn list-prop-btn">Search</button>
                        <button type="button" class="btn list-prop-btn" wire:click="clearFilters">Clear</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-8">
            <div class="dynamic_content" wire:loading.class="opacity-50">
                <div wire:loading wire:target="saleStatus,propertyType,municipal,bedrooms,bathrooms,features,minPrice,maxPrice,minArea,maxArea,sortBy,clearFilters" class="text-center mb-2">
                    Searching...
                </div>

                @include('frontend.pages.view-property.includes-properties')
            </div>
        </div>
    </div>
</div>
