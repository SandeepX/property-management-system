@extends('admin.layout.master')

@section('title','Property Features')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Property</a></li>
                    <li class="breadcrumb-item"><a href="{{route('features.index')}}">Features</a></li>
                </ol>

            </div>

        </div>


        <div class="dt-page__header mt-3">
            <h1 class="dt-page__title">All Property Features</h1>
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
                                    <th>Title</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($propertyFeatures as $feature)
                                    <tr class="gradeX">

                                        <td>{{$feature->title}}</td>


                                        <td>

                                            <div>
                                                <a href="{{route('features.edit',$feature->id)}}"  type="button" class="btn btn-xs btn-warning mr-2 mb-2">Edit
                                                </a>
                                                <form action="{{route('features.destroy',$feature->id)}}" method="POST">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <button type="submit"  class="btn btn-xs btn-danger mr-2 mb-2"  onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>
                                                </form>
                                            </div>

                                        </td>

                                    </tr>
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


    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>

    <script>

        $(document).ready(function () {

            $('#form').validate({ 
                rules: {
                    name: {
                        required: true
                    }
                }
            });
        });
    </script>
@endpush