@extends('admin.layout.master')

@section('title','Add Pricing Plan')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('pricing.index')}}">Pricing Plans</a> </li>
                    <li class="active breadcrumb-item"><a href="{{route('pricing.create')}}">Create</a> </li>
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
                            <h3 class="dt-card__title">Add Pricing Plan</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('pricing.store')}}" >

                        {{ csrf_field()}}

                            <div class="form-group">
                                <label for="plan_name">Plan Name</label>
                                <input type="text" class="form-control" id="plan_name" name="plan_name" value="{{ old('plan_name') }}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter Plan Name">
                                <span class="text-danger">{{ $errors->first('plan_name') }}</span>
                            </div>

                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="form-group">
                                        <label for="price">Price (Only digits)</label>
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
                                               placeholder="Example: Per Year">

                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Features</label>



                                <div class="fields">
                                    @php($oldFields = session('oldFields'))

                                    @if(isset($oldFields) && count($oldFields)> 0 )

                                        @foreach($oldFields as $field)
                                            <div class="entry input-group col-xs-3">
                                                <input class="form-control" name="features[]" value="{{$field}} " type="text" placeholder="Type something" />
                                                <span class="input-group-btn">
                                                                <button class="btn btn-danger btn-remove" type="button">
                                                                    <span class="fa fa-minus"></span>
                                                                </button>
                                                            </span>
                                            </div>
                                        @endforeach
                                    @endif

                                    <div class="entry input-group col-xs-3">
                                        <input class="form-control" name="features[]" type="text" placeholder="Type something" />
                                        <span class="input-group-btn">
                                                            <button class="btn btn-success btn-add" type="button">
                                                                <span class="fa fa-plus"></span>
                                                            </button>
                                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" name="isFeatured"  id="isFeatured"
                                           class="custom-control-input" {{old('isFeatured')  ? 'checked' : ''}}>
                                    <label class="custom-control-label" for="isFeatured">Featured</label>
                                </div>

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" id="customcheckboxInline5"
                                           name="status"
                                           class="custom-control-input"  {{old('status') ? 'checked' : ''}}>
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

    @include('admin.pages.pricing.pricing-scripts')

@endpush