@extends('admin.layout.master')

@section('title','All Pricing Plans')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('pricing.index')}}">Pricing Plans</a> </li>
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

                        <a class="btn btn-primary pull-right" href="{{route('pricing.create')}}" style="margin-bottom: 10px !important;" width="100%">
                            <i class="fa fa-plus"> </i>  Add
                        </a>
                        <div class="table-responsive">

                            <table id="data-table" class="table table-striped table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Plan</th>
                                    <th>Price</th>
                                    <th>Featured</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($pricingPlans as $plan)
                                    <tr class="gradeX">
                                        <td>{{$loop->index +1}}</td>

                                        <td>
                                            {{$plan->plan_name}}
                                        </td>

                                        <td>
                                            Rs.{{$plan->price}}/{{$plan->price_postfix}}
                                        </td>


                                        <td>
                                            <i class="fa {{$plan->isFeatured? 'fa-check' : 'fa-ban'}}" aria-hidden="true"></i>
                                        </td>


                                        <td>
                                            <i class="fa {{$plan->status? 'fa-check' : 'fa-ban'}}" aria-hidden="true"></i>
                                        </td>

                                        <td style="">

                                            <div>
                                                <a  href="{{route('pricing.edit',$plan->id)}}"  type="button" class="edit-button btn btn-xs btn-warning mr-2 mb-2">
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