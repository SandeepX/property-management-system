@extends('admin.layout.master')

@section('title','Roles')

@section('content')
    <div class="dt-content">

        <div class="dt-page__header">
            <h1 class="dt-page__title">Roles</h1>
        </div>

    @include('partials.messages')

        <div class="row">

            <div class="col-xl-5">

                <div class="dt-card" id="dynamic-content" data-alpine-edit>

                    <div class="dt-card__header">

                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Create Roles</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('roles.store')}}">

                        {{ csrf_field()}}

                            <div class="form-group">
                                <label for="name">Role</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter Role Name">
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control" id="description" rows="3" name="description">{{ old('description') }}</textarea>
                            </div>
                            <button class="btn btn-primary" type="submit">Create</button>


                        </form>

                    </div>

                </div>

            </div>

            <div class="col-xl-7">
                <div class="dt-card">

                    <div class="dt-card__body">

                        <div class="table-responsive">

                            <table id="data-table" class="table table-striped table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>Role Name</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($roles as $role)
                                    <tr class="gradeX">
                                        <td>{{$role->name}}</td>
                                        <td>
                                            {{\Illuminate\Support\Str::limit(strip_tags($role->description), 80) }}
                                        </td>

                                        <td style="">

                                         <div>
                                             <a  href="{{route('roles.edit',$role->id)}}"  type="button" class="edit-button btn btn-xs btn-warning mr-2 mb-2">Edit
                                             </a>
                                             <form action="{{route('roles.destroy',$role->id)}}" method="POST">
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