@extends('frontend.layouts.master')
@section('title','Home')

@section('og-des',\Illuminate\Support\Str::limit(strip_tags($setting->description),100))
@section('og-image',asset('frontend/img/real-state-logo.png'))
@section('content')


    @include('frontend.pages.home.sections.slider')

    @include('frontend.pages.home.sections.section-featured')

    @include('frontend.pages.home.sections.section-services')

    @include('frontend.pages.home.sections.section-newproperties')

    @include('frontend.pages.home.sections.section-midbanner')

    @include('frontend.pages.home.sections.section-trending')

    @include('frontend.pages.home.sections.section-subscribe')

    @include('frontend.pages.home.sections.section-blogs')

    @include('frontend.pages.home.sections.section-clients')



@endsection

@push('scripts')

    @include('frontend.pages.home.home-scripts')

   @include('frontend.partials.map')

   <script src="{{asset('common/js/mapMarkerCluster.js')}}"></script>
   <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCrPMYf0pq2cXXte1SxJOdMJR8F9dMxKdg&libraries=places&callback=initMap"
           async defer></script>
@endpush


