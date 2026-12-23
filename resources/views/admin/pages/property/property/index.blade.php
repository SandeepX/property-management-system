@extends('admin.layout.master')

@section('title','Property')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('property.index')}}">Property</a></li>
                </ol>

            </div>

        </div>


        <div class="dt-page__header mt-3">
            <h1 class="dt-page__title">All Property </h1>
        </div>

    @include('partials.messages')

        <div class="row">

            <div class="col-xl-12">
                <div class="dt-card">

                    <div class="dt-card__body">

                        <livewire:admin.property-table />

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
