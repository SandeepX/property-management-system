@extends('frontend.layouts.master')
@section('title',$title)
@section('content')

    <section class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-12">
                    <h2>{{$title}}</h2>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <ul class="breadcrumb-ul">
                        <li><a href="{{route('fe.home')}}">Home</a></li>
                        <li><i class="fas fa-chevron-right"></i></li>
                        <li class="active">{{$title}}</li>
                    </ul>
                </div>
            </div>
        </div> 
    </section> 

    <section class="index-property bg-grey">
        <div class="container">
            <livewire:property-search />
        </div>
    </section>
@endsection
