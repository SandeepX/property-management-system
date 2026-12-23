@extends('admin.layout.master')

@section('title',$user->name)

@section('content')
    <div class="dt-content">

        <div class="dt-page__header">
            <h1 class="dt-page__title">{{$user->name}}</h1>
        </div>

    @include('partials.messages')

        <div class="row">

            <div class="col-xl-12">

                <div class="dt-card">

                    <div class="dt-card__header">

                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Update Password</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('admin.updatePassword')}}">

                            {{ csrf_field()}}

                            <input type="hidden" name="_method" value="PUT">

                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="form-group">
                                        <label for="current_password">Current Password</label>
                                        <input type="password"  name="current_password" class="form-control" id="current_password"
                                               placeholder="Enter Current Password" required>

                                        <span id="error-tag" class="error d-none">Current Password Do Not Match</span>

                                        @if ($errors->has('current_password'))
                                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('current_password') }}</strong>
                                    </span>
                                        @endif

                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <input type="password" name="password" class="form-control" id="password"
                                               placeholder="Enter New Password" required>

                                        @if ($errors->has('password'))
                                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                        @endif

                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="form-group">
                                        <label for="password-confirm" class="label-color">{{ __('Confirm Password') }}</label>

                                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                                               placeholder="Confirm Password" required>

                                    </div>
                                </div>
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

    <script src="{{asset('backend/assets/js/my-scripts/select2.min.js')}}"></script>

    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();


        });
    </script>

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