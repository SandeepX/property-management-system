@extends('admin.layout.master')

@section('title','Add Terms & Conditions')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('conditions.index')}}">Terms And Conditions</a> </li>
                    <li class="active breadcrumb-item"><a href="{{route('conditions.create')}}">Add</a> </li>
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
                            <h3 class="dt-card__title">Add Terms & Conditions</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('conditions.store')}}" >

                            {{ csrf_field()}}

                            <div class="fields">


                                @php
                                    $topics = session('topics');
                                    $descriptions = session('descriptions');
                                @endphp

                                @if(isset($topics) && count($topics)> 0 )

                                    @foreach($topics as $index=>$topic)
                                        <div class="entry">

                                            @if($loop->last)
                                                <span class="input-group-btn pull-right m-b-10">
                                                        <button class="btn btn-success btn-add" type="button">
                                                            <span class="fa fa-plus"></span>
                                                        </button>
                                                    </span>
                                            @else
                                                <span class="input-group-btn pull-right m-b-10">
                                                                <button class="btn btn-danger btn-remove" type="button">
                                                                    <span class="fa fa-minus"></span>
                                                                </button>
                                                            </span>
                                            @endif

                                            <div class="form-group">
                                                <input type="text" class="form-control" id="topic" name="topics[]" value="{{ $topic }}"
                                                       placeholder="Enter Topic" required>
                                            </div>

                                            <div class="form-group">

                                                <textarea rows="4"  class="form-control" name="descriptions[]"  placeholder="Type something" required >{{count($descriptions) > $index ? $descriptions[$index] : '' }}</textarea>

                                            </div>


                                        </div>
                                    @endforeach
                                @else
                                    <div class="entry">
                                          <span class="input-group-btn pull-right m-b-10">
                                                        <button class="btn btn-success btn-add" type="button">
                                                            <span class="fa fa-plus"></span>
                                                        </button>
                                                    </span>

                                        <div class="form-group">
                                            <input type="text" class="form-control" id="topic" name="topics[]"
                                                   placeholder="Enter Topic" required>
                                        </div>

                                        <div class="form-group">

                                            <textarea rows="4"  class="form-control" name="descriptions[]"  placeholder="Type something" required></textarea>

                                        </div>


                                    </div>
                                @endif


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

    @include('admin.pages.terms.terms-scripts')

@endpush