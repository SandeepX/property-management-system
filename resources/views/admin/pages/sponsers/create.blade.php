@extends('admin.layout.master')

@section('title','Add Sponser')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('sponsers.index')}}">Sponsers</a> </li>
                    <li class="active breadcrumb-item"><a href="{{route('sponsers.create')}}">Create</a> </li>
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
                            <h3 class="dt-card__title">Add Sponser</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('sponsers.store')}}" enctype="multipart/form-data">

                        {{ csrf_field()}}

                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                                <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name') }}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter company name">
                                <span class="text-danger">{{ $errors->first('company_name') }}</span>
                            </div>

                            <div class="form-group">
                                <label for="company_website">Company Website</label>
                                <input type="url" class="form-control" id="company_website" name="company_website" value="{{ old('company_website') }}"
                                       placeholder="https://example.com"
                                       pattern="https://.*" size="30">
                            </div>


                            <div class="row">

                                <div class="col-xl-6">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Upload</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input upload_img" name="company_logo" id="upload_img">
                                            <label class="custom-file-label" for="upload_img">Choose company's logo</label>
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
    @include('admin.pages.sponsers.sponser-scripts')

@endpush