@extends('admin.layout.master')

@section('title','Add Property')

@section('content')
    <div class="dt-content">


        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Property</a></li>
                    <li class="active breadcrumb-item">Create</li>
                </ol>

            </div>

        </div>

        <div class="dt-page__header">
            <h1 class="dt-page__title"></h1>
        </div>

    @include('partials.messages')

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">

                    <div class="tabs-container">

                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="true">Profile</a>
                            </li>
                        </ul>

                        <div class="tab-content">

                            <div id="home" class="tab-pane active">
                                <div class="card-body">
                                    <div class="">


                                        <div class="tabs-container tabs-vertical">

                                            <ul class="nav nav-tabs flex-column" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" data-toggle="tab" href="#tab-pane-1" role="tab"
                                                       aria-controls="tab-pane-1" aria-selected="true">Basic Information
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-toggle="tab" href="#tab-pane-2" role="tab"
                                                       aria-controls="tab-pane-2" aria-selected="true" >Map
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-toggle="tab" href="#tab-pane-3" role="tab"
                                                       aria-controls="tab-pane-5" aria-selected="true">Gallery
                                                    </a>
                                                </li>
                                            </ul>

                                            <form id="form" method="post" action="{{route('property.store')}}" enctype="multipart/form-data">

                                            {{ csrf_field()}}

                                                <div class="tab-content">

                                                    <div id="tab-pane-1" class="tab-pane active">
                                                        <div class="card-body">


                                                            <div class="form-group">
                                                                <label for="title">Title</label>
                                                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}"
                                                                       placeholder="Enter Property Title">
                                                                <span class="text-danger">{{ $errors->first('title') }}</span>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="property_type">Property Type</label>

                                                                        <select name="property_type" id="property_type"  class="form-control js-example-basic-single"  >
                                                                            <option selected disabled>Select Property Type</option>

                                                                            @foreach($propertyCategories as $category)

                                                                                <optgroup label="{{$category->name}}">
                                                                                    @forelse($category->propertySubCategories as $subCategory)
                                                                                        <option value="{{$category->id}},{{$subCategory->id}}"  {{ old('property_type') === $category->id.','.$subCategory->id  ? 'selected' : '' }}> {{$category->name}} : {{$subCategory->name}}</option>
                                                                                    @empty
                                                                                        <p class="text-center">Zero Type</p>
                                                                                    @endforelse

                                                                                </optgroup>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="property_status">Property Status</label>

                                                                        <select name="property_status" id="property_status" class="form-control js-example-basic-single" >

                                                                            <option selected disabled>Select Property Status</option>

                                                                            @foreach($propertyStatus as $status)

                                                                                <option value="{{$status->id}}"  {{ old('property_status') == $status->id? 'selected' : '' }}> {{$status->title}}</option>

                                                                                <p class="text-center">Zero Type</p>


                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>



                                                            <div class="form-group">
                                                                <label for="description">Description</label>
                                                                <textarea class="form-control" id="summernote" rows="3" name="description" placeholder="Short Description">{{ old('description') }}</textarea>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="price">Sale or Rent Price (Only digits)</label>
                                                                        <input type="number" min="0" class="form-control" id="price" name="price" value="{{old('price')}}"
                                                                               placeholder="Enter Price">
                                                                        <small  class="form-text">
                                                                            Example Vlaue: 435000
                                                                        </small>
                                                                    </div>
                                                                </div>

                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="price_postfix" class="label-color">Price Postfix</label>

                                                                        <input id="price_postfix" type="text" value="{{old('price_postfix')}}" class="form-control" name="price_postfix"
                                                                               placeholder="Example: Per Month">

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="area_size">Area Size (Only digits)</label>
                                                                        <input type="number" min="0" class="form-control" id="area_size" name="area_size" value="{{old('area_size')}}"
                                                                               placeholder="Enter area size">
                                                                        <small  class="form-text">
                                                                            Example Vlaue: 25000
                                                                        </small>
                                                                    </div>
                                                                </div>

                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="area_size_postfix" class="label-color">Area Size Postfix</label>

                                                                        <input name="area_size_postfix" id="area_size_postfix" type="text" value="{{old('area_size_postfix')}}" class="form-control"
                                                                               placeholder="Example: sq ft">

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="lot_size">Lot Size (Only digits)</label>
                                                                        <input type="number" min="0" class="form-control" id="lot_size" name="lot_size" value="{{old('lot_size')}}"
                                                                               placeholder="Enter lot size">
                                                                        <small  class="form-text">
                                                                            Example Vlaue: 3000
                                                                        </small>
                                                                    </div>
                                                                </div>

                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="lot_size_postfix" class="label-color">Lot Size Postfix</label>

                                                                        <input id="lot_size_postfix" type="text" value="{{old('lot_size_postfix')}}" class="form-control" name="lot_size_postfix"
                                                                               placeholder="Example: sq ft">

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="bedrooms">Bedrooms</label>
                                                                        <input type="number" min="1" class="form-control" id="bedrooms" name="bedrooms" value="{{old('bedrooms')}}"
                                                                               placeholder="Enter Number Of Bedrooms">
                                                                        <small  class="form-text">
                                                                            Example Value: 4
                                                                        </small>
                                                                    </div>
                                                                </div>

                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="bathrooms" class="label-color">Bathrooms</label>

                                                                        <input id="bathrooms" type="number" min="1" value="{{old('bathrooms')}}" class="form-control" name="bathrooms"
                                                                               placeholder="Enter Number Of Bathrooms">

                                                                        <small  class="form-text">
                                                                            Example Value: 2
                                                                        </small>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="garages">Garages</label>
                                                                        <input type="number" min="1" class="form-control" id="garages" name="garages" value="{{old('garages')}}"
                                                                               placeholder="Enter Number Of Garages">
                                                                        <small  class="form-text">
                                                                            Example Value: 2
                                                                        </small>
                                                                    </div>
                                                                </div>

                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="year_built" class="label-color">Year Built</label>

                                                                        <input id="year_built" type="text" value="{{old('year_built')}}" class="form-control" name="year_built"
                                                                               placeholder="Enter year it was built">

                                                                        <small  class="form-text">
                                                                            Example Value: 2019 A.D
                                                                        </small>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">

                                                                <div class="col-xl-6">
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span class="input-group-text">Upload</span>
                                                                        </div>
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input" name="featured_image" id="inputGroupFile01">
                                                                            <label class="custom-file-label" for="inputGroupFile01">Choose featured image</label>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-xl-6">
                                                                    <div class="form-group">
                                                                        <label for="garage_num">Mark this property as featured?</label>

                                                                        <div class="custom-control custom-checkbox mb-3">
                                                                            <input type="checkbox" id="customcheckboxInline5"
                                                                                   name="isFeatured"
                                                                                   class="custom-control-input"  {{old('isFeatured') ? 'checked' : ''}}>
                                                                            <label class="custom-control-label" for="customcheckboxInline5">Featured</label>
                                                                        </div>
                                                                    </div>


                                                                </div>


                                                            </div>

                                                            @if($propertyFeatures->count() > 0)

                                                                <div class="form-group">
                                                                    <div class="row">
                                                                        <label>Property Features</label>
                                                                    </div>

                                                                @foreach($propertyFeatures as $propertyFeature)

                                                                        <div class="custom-control custom-checkbox custom-control-inline">
                                                                            <input type="checkbox"
                                                                                   name="property_features[]" id="{{$propertyFeature->title}}" value="{{$propertyFeature->id}}"
                                                                                   class="custom-control-input"
                                                                                   @if(is_array(old('property_features')) && in_array($propertyFeature->id,old('property_features'))) checked @endif
                                                                            >
                                                                            <label class="custom-control-label"  for="{{$propertyFeature->title}}">{{$propertyFeature->title}}</label>
                                                                        </div>
                                                                    @endforeach


                                                                </div>

                                                            @endif

                                                            <div class="form-group">
                                                                <label>Additional Features</label>



                                                                <div class="fields">
                                                                    @php($oldFields = session('oldFields'))

                                                                    @if(isset($oldFields) && count($oldFields)> 0 )

                                                                        @foreach($oldFields as $field)
                                                                            <div class="entry input-group col-xs-3">
                                                                                <input class="form-control" name="additional_features[]" value="{{$field}} " type="text" placeholder="Type something" />
                                                                                <span class="input-group-btn">
                                                                <button class="btn btn-danger btn-remove" type="button">
                                                                    <span class="fa fa-minus"></span>
                                                                </button>
                                                            </span>
                                                                            </div>
                                                                        @endforeach
                                                                    @endif

                                                                    <div class="entry input-group col-xs-3">
                                                                        <input class="form-control" name="additional_features[]" type="text" placeholder="Type something" />
                                                                        <span class="input-group-btn">
                                                            <button class="btn btn-success btn-add" type="button">
                                                                <span class="fa fa-plus"></span>
                                                            </button>
                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="form-group">
                                                                <label for="garage_num">Status</label>

                                                                <div class="custom-control custom-checkbox mb-3">
                                                                    <input type="checkbox" id="status"
                                                                           name="status"
                                                                           class="custom-control-input"  {{old('status') ? 'checked' : ''}}>
                                                                    <label class="custom-control-label" for="status">Active</label>
                                                                </div>
                                                            </div>

                                                            <button class="btn btn-primary btn-back-next" data-btn-type="next" data-toggle="tab" href="#tab-pane-2">Next</button>

                                                        </div>
                                                    </div>

                                                    <div id="tab-pane-2" class="tab-pane">
                                                        <div class="map_tab">
                                                            <div id="map"></div>

                                                            <div class="card-body">

                                                                <div class="form-group">
                                                                    <label for="name">Address</label>

                                                                    <input id="pac-input" name="address" value="{{old('address')}}" class="form-control controls" type="text" placeholder="Enter Address">

                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-xl-6">
                                                                        <div class="form-group">
                                                                            <label for="name">Latitude</label>
                                                                            <input type="text" class="form-control lat-long" id="latitude" name="latitude" value="{{ old('latitude') }}"
                                                                                   placeholder="Enter Latitude">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-6">
                                                                        <div class="form-group">
                                                                            <label for="name">Longitude</label>
                                                                            <input type="text" class="form-control lat-long" id="longitude" name="longitude" value="{{ old('longitude') }}"
                                                                                   placeholder="Enter Longitude">
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <button class="btn btn-primary btn-back-next" data-toggle="tab" href="#tab-pane-1">Back</button>


                                                                <button class="btn btn-primary btn-back-next" data-btn-type="next" data-toggle="tab" href="#tab-pane-3">Next</button>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div id="tab-pane-3" class="tab-pane">
                                                        <div class="card-body">

                                                            <div class="image-upload-wrap">
                                                                <input class="file-upload-input" type='file' id="upload_file" name="gallery_images[]" accept="image/*" multiple/>
                                                                <div class="drag-text">
                                                                    <h3>Drag and drop a file or select add Image</h3>
                                                                </div>
                                                            </div>

                                                            <div id="image_preview"></div>


                                                            <button class="btn btn-primary btn-back-next"  data-toggle="tab" href="#tab-pane-2">Back</button>


                                                            <button class="btn btn-primary float-right" type="submit">Create Property</button>

                                                        </div>
                                                    </div>




                                                </div>

                                            </form>

                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div id="profile" class="tab-pane">
                                <div class="card-body">
                                    <p class="card-text">
                                        <strong>Thousand unknown plants are noticed by me:</strong> when I
                                        hear the buzz
                                        of the little world among the stalks, and grow familiar with the
                                        countless indescribable forms of the insects and flies, then I
                                        feel the presence of the Almighty, who formed us in his.
                                    </p>
                                    <p class="card-text">I am alone, and feel the charm of existence in this
                                        spot, which
                                        was created for the bliss of souls like mine. I am so happy, my
                                        dear friend, so absorbed in the exquisite sense of mere tranquil
                                        existence, that I neglect my talents. I should be incapable of
                                        drawing.
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>


            </div>

        </div>
    </div>
@endsection

@push('scripts')

    @include('admin.pages.property.property.property-scripts')

@endpush