@extends('admin.layout.master')

@section('title','Roles')

@section('content')
    <div class="dt-content">

        <div class="dt-page__header">
            <h1 class="dt-page__title">Roles</h1>
        </div>

    @include('partials.messages')

        <div class="row">

            <div class="col-xl-12">

                <div class="dt-card">

                    <div class="dt-card__header">

                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Edit Roles</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('roles.update',$role->id)}}">

                            {{ csrf_field()}}

                            <input type="hidden" name="_method" value="PUT">

                            <div class="form-group">
                                <label for="name">Role</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{$role->name}}"
                                       aria-describedby="emailHelp1"
                                       placeholder="Enter Role Name">
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control" id="description" rows="3" name="description">{{$role->description}}</textarea>
                            </div>
                            <button class="btn btn-primary" type="submit">Update</button>


                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@push('scripts')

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