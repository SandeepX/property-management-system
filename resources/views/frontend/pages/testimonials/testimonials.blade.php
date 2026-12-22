@extends('frontend.layouts.master')
@section('title','Testimonials')
@section('content')

    <section class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-12">
                    <h2>Testimonials</h2>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <ul class="breadcrumb-ul">
                        <li><a href="{{route('fe.home')}}">Home</a></li>
                        <li><i class="fas fa-chevron-right"></i></li>
                        <li class="active"><a href="{{route('fe.testimonials')}}">Testimonials</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="index-property bg-grey">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="featured-prop-title">What Our Clients Say</h3>
                    <div class="bod-bot-div"></div>
                </div>

                <div class="col-lg-12">
                    <div class="row">
                        @forelse($testimonials as $testimonial)
                            <div class="col-lg-4 col-md-6 m-b-30">
                                <div class="index-testimonial">
                                    <div class="text">{!! \Illuminate\Support\Str::limit(strip_tags($testimonial->client_message), 400) !!}</div>
                                    <div class="author">
                                        @if(!is_null($testimonial->client_image))
                                            <img src="{{asset('common/images/'.$testimonial->client_image)}}" alt="{{$testimonial->client_name}}" class="img-fluid">
                                        @else
                                            <img src="{{asset('common/images/default-user.png')}}" alt="{{$testimonial->client_name}}" class="img-fluid">
                                        @endif
                                    </div>
                                    <h5 class="name">{{$testimonial->client_name}}</h5>
                                    <h5 class="desg">{{$testimonial->client_position}}</h5>
                                </div>
                            </div>
                        @empty
                            <div class="col-lg-12">
                                <p>No testimonials yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
