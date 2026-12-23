@extends('admin.layout.master')

@section('title','Edit Designation')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('designations.index')}}">Designations</a> </li>
                    <li class="active breadcrumb-item"><a href="{{route('designations.edit',$designation->id)}}">Edit</a> </li>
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
                            <h3 class="dt-card__title">Edit Designation</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('designations.update',$designation->id)}}">

                        {{ csrf_field()}}

                            <input type="hidden" name="_method" value="PUT">

                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ $designation->title }}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter Title">
                            </div>

                            <div class="form-group">
                                <label for="sorting_order">Sorting Order</label>
                                <input type="number" class="form-control" min="1" id="sorting_order" name="sorting_order" value="{{$designation->sorting_order }}"
                                       placeholder="Enter Sorting Order">
                                <small class="form-text">
                                    1 is a top order.
                                </small>

                            </div>

                            <div class="form-group">

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" id="customcheckboxInline5"
                                           name="status"
                                           class="custom-control-input" {{$designation->status ==1 ? 'checked' : ''}}>
                                    <label class="custom-control-label" for="customcheckboxInline5">Active</label>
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
    @include('admin.pages.teams.designations.designations-scripts')

@endpush