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

                <div class="dt-card">

                    <div class="dt-card__header">

                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Property</h3>
                        </div>

                    </div>



                    <div class="dt-card__body tabs-container tabs-vertical">

                        <ul class="nav nav-tabs flex-column" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tab-pane-1" role="tab"
                                   aria-controls="tab-pane-1" aria-selected="true">Basic Information
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab-pane-2" role="tab"
                                   aria-controls="tab-pane-2" aria-selected="true">More Information
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab-pane-3" role="tab"
                                   aria-controls="tab-pane-3" aria-selected="true" >Map
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab-pane-4" role="tab"
                                   aria-controls="tab-pane-4" aria-selected="true">Gallery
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
                                                        <input type="number" min="1" class="form-control" id="area_size" name="area_size" value="{{old('area_size')}}"
                                                               placeholder="Enter area size">
                                                        <small  class="form-text">
                                                            Example Vlaue: 25000
                                                        </small>
                                                    </div>
                                                </div>

                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label for="area_size_postfix" class="label-color">Area Size Postfix</label>

                                                        <select name="area_size_postfix" id="area_size_postfix" class="form-control js-example-basic-single" >

                                                            <option selected disabled>Select Area Size Postfix</option>

                                                            @foreach($areaPostfix as $postfix)

                                                                <option value="{{$postfix}}"  {{ old('area_size_postfix') == $postfix? 'selected' : '' }}> {{$postfix}}</option>

                                                            @endforeach
                                                        </select>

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
                                                <div class="form-group">
                                                    <label for="front_face">Front Face</label>
                                                    <input type="text" class="form-control" id="garages" name="front_face" value="{{old('front_face')}}"
                                                           placeholder="Enter Front Face">
                                                </div>
                                            </div>

                                            <div class="col-xl-6">
                                                <div class="form-group">
                                                    <label for="back_face" class="label-color">Back Face</label>

                                                    <input id="back_face" type="text" value="{{old('back_face')}}" class="form-control" name="back_face"
                                                           placeholder="Enter Back Face">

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
                                                            <input type="file" class="custom-file-input upload_img1" name="featured_image" id="inputGroupFile01" accept="image/*">
                                                            <label class="custom-file-label" for="inputGroupFile01">Choose featured image</label>
                                                        </div>
                                                    </div>

                                                    <div id="image_preview1">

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




                                            <button class="btn btn-primary btn-back-next" data-btn-type="next" href="#tab-pane-2">Next</button>

                                    </div>
                                </div>


                                <div id="tab-pane-2" class="tab-pane">
                                    @include('admin.pages.property.property.more-info.new-info')
                                </div>

                                <div id="tab-pane-3" class="tab-pane">
                                    <div class="map_tab">
                                        <div class="google-map-div">
                                            <input id="pac-input" class="form-control controls google-search-input" type="text" placeholder="Search Address">
                                            <a href="#" class="search-loca-a"><i class="fa fa-search"></i></a>
                                        </div> 
                                        <div id="map"></div>

                                        <div class="card-body">

                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label for="address">Address</label>

                                                        <input id="address" name="address" value="{{old('address') ? old('address') : 'Kathmandu, Nepal'}}" class="form-control controls" type="text" placeholder="Enter Address">

                                                    </div>
                                                </div>

                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label for="province">Province</label>

                                                        <select class="form-control" name="province" id="province">
                                                            <option value="" selected disabled>Choose...</option>
                                                            @foreach($provinces as $province)
                                                                <option data-provinceurl="{{route('province.districts',$province->id)}}" value="{{$province->id}}" {{old('province') == $province->id ? 'selected' : ''}}>
                                                                    {{$province->province_name}}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label for="district">District*</label>

                                                        <select class="form-control"  name="district" id="district">
                                                            <option value="" selected disabled>Choose...</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label for="municipal">Municipality*</label>

                                                        <select class="form-control" name="municipal" id="municipal">
                                                            <option value="" selected disabled>Choose...</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label for="latitude">Latitude</label>
                                                        <input type="text" class="form-control lat-long" id="latitude" name="latitude" value="{{ old('latitude') ? old('latitude'): '28.3949' }}"
                                                               placeholder="Enter Latitude">
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group">
                                                        <label for="longitude">Longitude</label>
                                                        <input type="text" class="form-control lat-long" id="longitude" name="longitude" value="{{ old('longitude') ? old('longitude') : '84.1240' }}"
                                                               placeholder="Enter Longitude">
                                                    </div>
                                                </div>
                                            </div>

                                            <button class="btn btn-primary btn-back-next"  href="#tab-pane-2">Back</button>


                                            <button class="btn btn-primary btn-back-next" data-btn-type="next"  href="#tab-pane-4">Next</button>
                                        </div>
                                    </div>

                                </div>

                                <div id="tab-pane-4" class="tab-pane">
                                    <div class="card-body">

                                        <div class="image-upload-wrap">
                                            <input class="file-upload-input" type='file' id="upload_file" name="gallery_images[]" accept="image/*" multiple/>
                                            <div class="drag-text">
                                                <h3>Drag and drop a file or select add Image</h3>
                                            </div>
                                        </div>

                                        <div id="image_preview"></div>


                                        <button class="btn btn-primary btn-back-next" href="#tab-pane-3">Back</button>


                                        <button class="btn btn-primary float-right" type="submit">Create Property</button>

                                    </div>
                                </div>



                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@push('scripts')

   @include('admin.pages.property.property.property-scripts')




   <script>
       $(document).ready(function () {

           $('select').on('click',function () {
               $(this).removeClass('error');
           });
           $('.btn-back-next').on('click',function (e) {

               e.preventDefault();

               let form = $('#form');

               let isNextBtn= $(this).attr("data-btn-type");

               let hrefValue =  $(this).attr('href');

               let navSelector ='.nav-tabs li.nav-item a';

               if (isNextBtn==="next" && typeof isNextBtn !== typeof undefined && isNextBtn !== false ) {
                   if(form.valid() === true){



                       $(navSelector+'[href="' +hrefValue+ '"]').removeClass('disabled');

                       changeTab(navSelector,hrefValue);

                       $("html, body").animate({ scrollTop: 0 }, 100);
                   }
                   else {
                       $(this).removeAttr( "data-toggle");
                       $('select').removeClass('error');
                       $(this).attr( "data-toggle");
                   }
               }
               else{
                   changeTab(navSelector,hrefValue);
               }


           });

           function changeTab(navSelector,hrefValue) {
               $(navSelector+'[href="' +hrefValue+ '"]').tab('show');
               $(navSelector+'[href="' +hrefValue+ '"]').trigger('click');
           }

       });
   </script>

@endpush