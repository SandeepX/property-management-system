@extends('admin.layout.master')

@section('title','Property')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('admin.request.verification')}}">Verification Requests</a></li>
                </ol>

            </div>

        </div>


        <div class="dt-page__header mt-3">
            <h1 class="dt-page__title">All Verification Requests</h1>
        </div>

    @include('partials.messages')

        <div class="row">

            <div class="col-xl-12">
                <div class="dt-card">

                    <div class="dt-card__body">

                        <div class="table-responsive">

                            <table id="data-table" class="table table-striped table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Title</th>
                                    <th>Property Type</th>
                                    <th>Property Subtype</th>
                                    <th>Address</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($properties as $property)
                                    <tr class="gradeX">

                                        <td>{{$loop->index +1}}</td>

                                        <td>
                                            <a href="{{route('property.edit',$property->id)}}" target="_blank">
                                                {{$property->title}}
                                            </a>
                                        </td>
                                        <td>{{$property->property_category_id ? $property->category->name : 'Undefined'}}</td>
                                        <td>{{$property->property_subcategory_id ? $property->subCategory->name : 'Undefined'}}</td>
                                        <td>{{$property->address ? $property->address->address : 'Undefined'}}</td>

                                        <td>

                                            <div>
                                                <a type="button" class="btn btn-primary btn-xs" data-toggle="modal"
                                                   data-target="#myModal{{$property->id}}">
                                                    View
                                                </a>

                                                <a href="{{route('admin.request.verification.single',$property->id)}}" data-id="{{$property->id}}" type="button" class="parameter-alert edit-button btn btn-xs btn-success mr-2 mb-2">
                                                   Verify
                                                </a>

                                            </div>

                                        </td>

                                    </tr>
                                    <div class="modal fade" id="myModal{{$property->id}}" tabindex="-1" role="dialog"
                                         aria-labelledby="model-8"
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">

                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h3 class="modal-title" id="model-8">{{$property->title}} {{$property->information->user->name}} Details</h3>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body">
                                                    <p>Name : {{$property->information->user->name}}</p>
                                                    <p>Email : {{$property->information->user->email}}</p>
                                                    <p>Phone : {{$property->information->user->phone}}</p>
                                                    <p>Mobile : {{$property->information->user->mobile}}</p>
                                                    <p>Address : {{!is_null($property->information->user->address) ? $property->information->user->address : ''}}</p>
                                                </div>

                                            </div>

                                        </div>
                                    </div>

                                @empty
                                    <p class="text-center">
                                        No Records Found!
                                    </p>
                                @endforelse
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

    <script src="{{asset('backend/node_modules/sweetalert2/dist/sweetalert2.js')}}"></script>
    <script>
        $(document).ready(function () {

            $('.parameter-alert').on("click", function (e) {

                e.preventDefault();
                let dataId = $(this).data('id');
                console.log(dataId);
                const swalWithBootstrapButtons = swal.mixin({
                    confirmButtonClass: 'btn btn-success mb-2',
                    cancelButtonClass: 'btn btn-danger mr-2 mb-2',
                    buttonsStyling: false,
                });

                swalWithBootstrapButtons({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, verify it!',
                    cancelButtonText: 'No, cancel!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.value) {
                        $(this).unbind('click');

                        e.currentTarget.click();
                    } else if (
                        result.dismiss === swal.DismissReason.cancel
                    ) {
                        swalWithBootstrapButtons(
                            'Cancelled',
                        )
                    }
                });
            });


        });
    </script>

@endpush