@extends('admin.layout.master')

@section('title','Add NewsLetter')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('newsletter.index')}}">Newsletter</a> </li>
                    <li class="active breadcrumb-item"><a href="{{route('newsletter.create')}}">Create</a> </li>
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
                            <h3 class="dt-card__title">Add Newsletter</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('newsletter.store')}}" enctype="multipart/form-data">

                        {{ csrf_field()}}

                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter Title">
                                <span class="text-danger">{{ $errors->first('title') }}</span>
                            </div>

                            <div class="form-group">
                                <label for="answer">Body</label>
                                <textarea class="form-control" id="summernote" rows="5" name="body" placeholder="Content">{{ old('body') }}</textarea>
                            </div>


                            <div class="row">

                                <div class="col-xl-6">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Upload</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input upload_img" name="image" id="upload_img">
                                            <label class="custom-file-label" for="upload_img">Choose image</label>
                                        </div>
                                    </div>

                                    <div id="image_preview">

                                    </div>
                                </div>
                            </div>

                            <div class="form-group">

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" id="customcheckboxInline5"
                                           name="isPublished"
                                           class="custom-control-input">
                                    <label class="custom-control-label" for="customcheckboxInline5">Publish</label>
                                </div>
                            </div>

                            <button class="btn btn-primary" type="submit" name="save">Save</button>


                        </form>

                    </div>
                </div>
            </div>


        </div>

    </div>
@endsection

@push('scripts')
    @include('partials.image-preview-scripts')
    @include('admin.pages.newsletter.newsletter-scripts')

@endpush