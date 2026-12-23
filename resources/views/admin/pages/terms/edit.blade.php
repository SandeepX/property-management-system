@extends('admin.layout.master')

@section('title','Edit Terms And Conditions')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('conditions.index')}}">Terms And Conditions</a> </li>
                    <li class="active breadcrumb-item"><a href="{{route('conditions.edit',$term->id)}}">Edit</a> </li>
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
                            <h3 class="dt-card__title">Edit Terms And Conditions</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('conditions.update',$term->id)}}" >

                            {{ csrf_field()}}

                            <input type="hidden" name="_method" value="PUT">


                            <div class="form-group">
                                <input type="text" class="form-control" id="topic" name="topic" value="{{$term->topic }}"
                                       placeholder="Enter Topic" required>
                            </div>

                            <div class="form-group">

                                <textarea rows="4" class="form-control" name="description"  placeholder="Type something" required >{{$term->description}}</textarea>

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
    <script src="{{asset('backend/node_modules/summernote/dist/summernote-bs4.js')}}"></script>
    <script>
        jQuery(function ($) {
            "use strict";

            $('#summernote').summernote({
                tabsize: 2,
                height: 200
            });

        });
    </script>
@endpush