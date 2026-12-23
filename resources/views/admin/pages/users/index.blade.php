@extends('admin.layout.master')

@section('title','Users')

@section('content')
    <div class="dt-content">

        <div class="dt-page__header">
            <h1 class="dt-page__title">Users</h1>
        </div>

    @include('partials.messages')

        <div class="row">

            <div class="col-xl-12">
                <div class="dt-card">

                    <div class="dt-card__body">

                        <div class="table-responsive">

                            <table id="data-table1" class="table table-striped table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Contact</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($users as $user)
                                    <tr class="gradeX">
                                        <td>
                                            @if($user->user_image)
                                                <img width="60" height="60" class="img-responsive" src="{{file_url($user->user_image)}}">
                                            @else
                                                <img width="60" height="60" class="img-responsive" src="{{asset('common/images/default-user.png')}}">
                                            @endif
                                        </td>
                                        <td>{{$user->name}}</td>
                                        <td>

                                            @forelse($user->getRoleNames() as $role)
                                                {{$role}}
                                            @empty
                                                Role Not Assigned
                                            @endforelse

                                        </td>

                                        <td>
                                            phone: {{$user->phone}},
                                            mobile: {{$user->mobile}}
                                        </td>

                                        <td>
                                            @if(auth::id() === $user->id)
                                                <div class="dash-user-action">
                                                    <a href="{{route('admin.editProfile')}}"  type="button" class="btn btn-xs btn-success">
                                                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            @else

                                                <div class="dash-user-action">
                                                    <a type="button" class="btn btn-primary btn-xs" data-toggle="modal"
                                                            data-target="#myModal{{$user->id}}">
                                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="{{route('users.edit',$user->id)}}"  type="button" class="btn btn-success btn-xs">
                                                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                    </a>
                                                    <form action="{{route('users.destroy',$user->id)}}" method="POST">
                                                        <input type="hidden" name="_method" value="DELETE">
                                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                        <button type="submit"  class="btn btn-xs btn-danger "  onclick="return confirm('Are you sure you want to delete this item?');">
                                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                        </button>
                                                    </form>
                                                </div>

                                            @endif


                                        </td>

                                    </tr>

                                    <div class="modal fade" id="myModal{{$user->id}}" tabindex="-1" role="dialog"
                                         aria-labelledby="model-8"
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">

                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h3 class="modal-title" id="model-8">{{$user->title}} {{$user->name}} Details</h3>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body">
                                                    <p>Name : {{$user->name}}</p>
                                                    <p>Email : {{$user->email}}</p>
                                                    <p>Phone : {{$user->phone}}</p>
                                                    <p>Address : {{!is_null($user->address) ? $user->address : ''}}</p>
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
    <script src="{{asset('backend/assets/js/custom/data-table.js')}}"> </script>

    @include('admin.partials.dataTable-script')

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