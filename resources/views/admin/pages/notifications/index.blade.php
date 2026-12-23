@extends('admin.layout.master')

@section('title','Notifications')

@section('content')
    <div class="dt-content" x-data="notificationReader">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('admin.notifications')}}">Notifications</a> </li>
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
                            <h3 class="dt-card__title">All Notifications</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">


                        <div class="col-md-12">

                            <div class="">

                                <div class="dt-card__body p-0 max-h-400 ps-custom-scrollbar">
                                    <div class="dt-widget dt-widget-hover">

                                    @foreach($unreadNotifications as $notification)
                                            <a href="{{isset($notification['data']['action']) ?$notification['data']['action'] : '' }}"
                                               data-id="{{route('admin.notifications.markAllRead.single',$notification['id'])}}" class="unread_notification d-block m-b-10" x-on:click="markRead($el.dataset.id)">
                                                <div class="dt-widget__item">

                                                    <div class="dt-widget__img">

                                                        @if(isset($notification['data']['user']) && isset($notification['data']['user']['user_image']))
                                                            <img class="dt-avatar size-35" src="{{file_url($notification['data']['user']['user_image'])}}" alt="User">

                                                        @else
                                                            <img class="dt-avatar size-35" src="{{asset('common/images/default-user.png')}}" alt="User">
                                                    @endif
                                                    </div>

                                                    <div class="dt-widget__info text-truncate">
                                                        <span class="media-body">
                                                    <span class="message">
                                                       @if(isset($notification['data']['user']))
                                                            <span class="user-name">{{$notification['data']['user']['name']}}</span>
                                                        @endif

                                                        @if(isset($notification['data']['message']))
                                                            {{$notification['data']['message']}}
                                                        @endif


                                                    </span>
                                                        <br>
                                                    <span class="meta-date"> {{ Carbon\Carbon::parse($notification['created_at'])->diffForHumans()}} </span>
                                                  </span>

                                                    </div>


                                                </div>

                                            </a>

                                    @endforeach

                                        @foreach($readNotifications as $notification)
                                            <a href="{{isset($notification['data']['action']) ?$notification['data']['action'] : '' }}"
                                               class="unread_notification" x-on:click="markRead($el.dataset.id)">
                                                <div class="dt-widget__item">

                                                    <div class="dt-widget__img">

                                                        @if(isset($notification['data']['user']) && isset($notification['data']['user']['user_image']))
                                                            <img class="dt-avatar size-35" src="{{file_url($notification['data']['user']['user_image'])}}" alt="User">

                                                        @else
                                                            <img class="dt-avatar size-35" src="{{asset('common/images/default-user.png')}}" alt="User">
                                                    @endif
                                                    </div>

                                                    <div class="dt-widget__info text-truncate">
                                                        <span class="media-body">
                                                    <span class="message">
                                                       @if(isset($notification['data']['user']))
                                                            <span class="user-name">{{$notification['data']['user']['name']}}</span>
                                                        @endif

                                                        @if(isset($notification['data']['message']))
                                                            {{$notification['data']['message']}}
                                                        @endif


                                                    </span>
                                                        <br>
                                                    <span class="meta-date"> {{ Carbon\Carbon::parse($notification['created_at'])->diffForHumans()}} </span>
                                                  </span>

                                                    </div>


                                                </div>

                                            </a>

                                        @endforeach


                                    </div>

                                    {{$readNotifications->links()}}
                                </div>

                            </div>

                        </div>

                    </div>
                </div>
            </div>


        </div>

    </div>
@endsection



