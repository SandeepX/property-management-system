<!DOCTYPE html>
<html lang="en">
<head>

    @include('admin.partials.head')

</head>
<body class="dt-sidebar--fixed dt-header--fixed">

<div class="dt-loader-container">
    <div class="dt-loader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10"></circle>
        </svg>
    </div>
</div>
<div class="dt-root">
    <div class="dt-root__inner">
        <div class="dt-login--container">

            <div class="dt-login__content-wrapper">



                <div class="dt-login__bg-section">

                    <div class="dt-login__bg-content">
                        <h1 class="dt-login__title">Login</h1>

                        <p class="f-16">Sign in to manage properties, users, and reports with Incognito.</p>
                    </div>



                    <div class="dt-login__logo">
                        <a class="dt-brand__logo-link" href="{{ route('fe.home') }}">
                            <img class="dt-brand__logo-img" src="{{asset('backend/assets/images/incognito-logo-white.png')}}" alt="Incognito">
                        </a>
                    </div>

                </div>

                <div class="dt-login__content">

                    <div class="dt-login__content-inner">

                    @include('partials.messages')
                        <form method="POST" action="{{ route('login') }}">
                        @csrf

                            <div class="form-group">
                                <label class="sr-only" for="email-1">Email address</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" id="email-1" aria-describedby="email-1"
                                       placeholder="Enter email">
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="sr-only" for="password-1">Password</label>
                                <input type="password" name="password" class="form-control" id="password-1" placeholder="Password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="dt-checkbox d-block mb-6">
                                <input type="checkbox"  name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="dt-checkbox-content" for="remember">
                                    Keep me login on this device
                                </label>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary text-uppercase">Login</button>

                            </div>



                        </form>

                    </div>

                    <div class="dt-login__content-footer">

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">
                                {{ __('Forgot Your Password?') }}
                            </a>
                        @endif

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

@include('admin.partials.scripts')

@stack('scripts')

</body>
</html>