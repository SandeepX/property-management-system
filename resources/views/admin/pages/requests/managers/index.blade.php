@extends('admin.layout.master')

@section('title','All Requests')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('admin.request.index')}}">Requests</a> </li>
                </ol>

            </div>

        </div>

        <div class="dt-page__header">
            <h1 class="dt-page__title"></h1>
        </div>

    @include('partials.messages')

        <div class="row dt-masonry">


            <div class="col-md-12 dt-masonry__item">
                <div class="dt-card">

                    <div class="dt-card__body">

                        <div class="table-responsive">

                            <table id="data-table" class="table table-striped table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Property</th>
                                    <th>Manager</th>
                                    <th>Request</th>
                                    <th>View</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($managerRequests as $request)
                                    <tr class="gradeX">
                                        <td>{{$loop->index +1}}</td>

                                        <td>

                                            @if($request->user_id && $request->user->user_image)
                                                <img class="size-60 dt-avatar mb-6 mb-sm-0 mr-sm-10" src="{{file_url($request->user->user_image)}}">
                                            @else
                                                <img class="size-60 dt-avatar mb-6 mb-sm-0 mr-sm-10" src="{{asset('common/images/default-user.png')}}">
                                            @endif
                                                {{$request->user_id? $request->user->name : 'NULL'}}
                                        </td>
                                        <td>
                                            {{$request->property_id ? $request->property->title : 'NULL'}}
                                        </td>

                                        <td>

                                            @if($request->manager_id && $request->manager->user_image)
                                                <img class="size-60 dt-avatar mb-6 mb-sm-0 mr-sm-10" src="{{file_url($request->manager->user_image)}}">
                                            @else
                                                <img class="size-60 dt-avatar mb-6 mb-sm-0 mr-sm-10" src="{{asset('common/images/default-user.png')}}">
                                            @endif

                                            {{$request->manager_id? $request->manager->name : 'NULL'}}
                                        </td>
                                        <td>
                                            {{$request->request_type}}
                                        </td>

                                        <td style="">

                                            <div>
                                                <a  href="{{route('admin.request.single',$request->id)}}"  type="button" class="edit-button btn btn-xs btn-warning mr-2 mb-2">
                                                    <i class="fa fa-pencil" aria-hidden="true"></i>
                                                </a>

                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </div>

                    </div>

                </div>
            </div>


        </div>

    </div>
@endsection

@push('scripts')

    <script src="{{asset('backend/node_modules/datatables.net/js/jquery.dataTables.js')}}"></script>
    <script src="{{asset('backend/assets/js/custom/data-table.js')}}"></script>


@endpush