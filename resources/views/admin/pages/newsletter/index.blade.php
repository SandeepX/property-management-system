@extends('admin.layout.master')

@section('title','All Newsletter')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('newsletter.index')}}">Newsletter</a> </li>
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
                                    <th>Title</th>
                                    <th>Body</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($newsLetters as $letter)
                                    <tr class="gradeX">
                                        <td>{{$loop->index +1}}</td>

                                        <td>
                                            {{$letter->title}}
                                        </td>


                                        <td>
                                            {{\Illuminate\Support\Str::limit(strip_tags($letter->body), 300) }}
                                        </td>

                                        <td>

                                            @if($letter->isPublished == 1)
                                                <span class="badge badge-success">Published</span>
                                            @else
                                                <a href="{{route('admin.newsletter.publish',$letter->id)}}"  type="button" class="btn btn-sm btn-danger pull-left mr-5">
                                                    Publish
                                                </a>
                                            @endif

                                        </td>

                                        <td style="">

                                            <div>
                                                <a  href="{{route('newsletter.show',$letter->id)}}" type="button" class="edit-button btn btn-xs  mr-2 mb-2">
                                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                                </a>
                                                <form class="confirm_delete{{$letter->id}}" action="{{route('newsletter.destroy',$letter->id)}}" method="POST">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <button type="submit" data-id="{{$letter->id}}" class="btn btn-xs btn-danger mr-2 mb-2 parameter-alert">
                                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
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
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.value) {
                        $(".confirm_delete"+dataId).off("submit").submit();
                    } else if (
                        result.dismiss === swal.DismissReason.cancel
                    ) {
                    }
                });
            });


        });
    </script>
@endpush