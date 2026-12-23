@extends('admin.layout.master')

@section('title','Add Testimonial')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('testimonials.index')}}">Testimonials</a> </li>
                    <li class="active breadcrumb-item"><a href="{{route('testimonials.create')}}">Create</a> </li>
                </ol>

            </div>

        </div>

        <div class="dt-page__header">
            <h1 class="dt-page__title"></h1>
        </div>

    @include('partials.messages')

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item ">
                <div class="dt-card">

                    <div class="dt-card__header">

                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Add Testimonial</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('testimonials.store')}}" enctype="multipart/form-data">

                        {{ csrf_field()}}

                            <div class="form-group">
                                <label for="client_name">Client Name</label>
                                <input type="text" class="form-control" id="client_name" name="client_name" value="{{ old('client_name') }}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter client full name">
                                <span class="text-danger">{{ $errors->first('client_name') }}</span>
                            </div>

                            <div class="form-group">
                                <label for="client_name">Client Company</label>
                                <input type="text" class="form-control" id="client_company" name="client_company" value="{{ old('client_company') }}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter client company name">
                                <span class="text-danger">{{ $errors->first('client_company') }}</span>
                            </div>

                            <div class="form-group">
                                <label for="client_position">Client Position</label>
                                <input type="text" class="form-control" id="client_position" name="client_position" value="{{ old('client_position') }}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter client designation">
                                <span class="text-danger">{{ $errors->first('client_position') }}</span>
                            </div>

                            <div class="form-group">
                                <label for="summernote">Client's Message</label>
                                <textarea class="form-control" id="summernote" rows="5" name="client_message" placeholder="">{{ old('client_message') }}</textarea>
                            </div>


                            <div class="row">

                                <div class="col-xl-6">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Upload</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input upload_img" name="client_image" id="inputGroupFile01">
                                            <label class="custom-file-label" for="inputGroupFile01">Choose client's image</label>
                                        </div>
                                    </div>

                                    <div id="image_preview">

                                    </div>

                                </div>
                            </div>

                            <div class="form-group">

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" id="customcheckboxInline5"
                                           name="status"
                                           class="custom-control-input">
                                    <label class="custom-control-label" for="customcheckboxInline5">Active</label>
                                </div>
                            </div>

                            <button class="btn btn-primary" type="submit">Add</button>


                        </form>

                    </div>
                </div>
            </div>


        </div>

    </div>
@endsection

@push('scripts')

    @include('partials.image-preview-scripts')

    @include('admin.pages.testimonials.testimonial-scripts')

@endpush