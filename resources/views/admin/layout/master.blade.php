<!DOCTYPE html>
<html lang="en">
<head>

    @include('admin.partials.head')

</head>
<body class="dt-sidebar--fixed dt-header--fixed"
      x-data="appUI"
      x-on:click="onClick($event)"
      x-on:change="onChange($event)"
      x-on:input="onInput($event)"
      x-on:submit="onSubmit($event)">

<div class="dt-loader-container">
    <div class="dt-loader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10"></circle>
        </svg>
    </div>
</div>
<div class="dt-root">
    <div class="dt-root__inner">

        @include('admin.partials.navbar')

        <main class="dt-main">

           @include('admin.partials.sidebar')

            <div class="dt-content-wrapper">

                @yield('content')

                @include('admin.partials.footer')

            </div>




        </main>
    </div>
</div>

@include('admin.partials.scripts')

@stack('scripts')

@livewireScripts

</body>
</html>

