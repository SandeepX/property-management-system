@extends('admin.layout.master')

@section('title','Edit About')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('admin.editAbout')}}">About-Us</a> </li>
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
                            <h3 class="dt-card__title">Edit About</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('admin.updateAbout')}}" enctype="multipart/form-data">

                            {{ csrf_field()}}

                            <input type="hidden" name="_method" value="PUT">

                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{$about->title}}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter Title">
                                <span class="text-danger">{{ $errors->first('title') }}</span>
                            </div>

                            <div class="form-group">
                                <label for="summernote">Message From CEO</label>
                                <textarea class="form-control summernote"  name="ceo_message" placeholder="">{{$about->ceo_message}}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="summernote">Overview</label>
                                <textarea class="form-control summernote"   name="overview" placeholder="">{{$about->overview}}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="summernote">Our Mission</label>
                                <textarea class="form-control summernote" name="our_mission" placeholder="">{{$about->our_mission}}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="summernote">Our Vision</label>
                                <textarea class="form-control summernote"  name="our_vision" placeholder="">{{$about->our_vision}}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="summernote">Our Statement</label>
                                <textarea class="form-control summernote" name="our_statements" placeholder="">{{$about->our_statements}}</textarea>
                            </div>


                            <div class="row">

                                <div class="col-xl-6">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Upload</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input upload_img" name="ceo_image" id="ceo_image">
                                            <label class="custom-file-label" for="ceo_image">Choose CEO's image</label>
                                        </div>
                                    </div>

                                    <div id="image_preview">

                                    </div>

                                    @if(isset($about->ceo_image))
                                        <div class="db_images">

                                            <a class='parent_images'>
                                                <i data-url="{{route('about.images.destroy','ceo_image')}}" class='remove-db-img fa fa-times' ></i>
                                                <img class='img'  src="{{file_url($about->ceo_image)}}">
                                            </a>

                                        </div>

                                    @endif

                                </div>

                                <div class="col-xl-6">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Upload</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input upload_img1" name="bg_image" id="bg_image">
                                            <label class="custom-file-label" for="bg_image">Choose background image</label>
                                        </div>
                                    </div>

                                    <div id="image_preview1">

                                    </div>

                                    @if(isset($about->bg_image))
                                        <div class="db_images">

                                            <a class='parent_images'>
                                                <i data-url="{{route('about.images.destroy','bg_image')}}" class='remove-db-img fa fa-times' ></i>
                                                <img class='img'  src="{{file_url($about->bg_image)}}">
                                            </a>

                                        </div>

                                    @endif

                                </div>
                            </div>


                            <button class="btn btn-primary" type="submit">Update</button>


                        </form>

                    </div>
                </div>
            </div>


        </div>

    </div>
@endsection

@push('scripts')

    @include('partials.image-preview-scripts')
    @include('admin.pages.about.about-scripts')

@endpush