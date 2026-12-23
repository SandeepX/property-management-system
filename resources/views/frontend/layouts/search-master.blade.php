<!doctype html>
<html class="no-js" lang="">

<head>
    @include('frontend.partials.head')
</head>

<body x-data="appUI"
      x-on:click="onClick($event)"
      x-on:change="onChange($event)"
      x-on:input="onInput($event)"
      x-on:submit="onSubmit($event)">

<header id="topheader" class="fixed-header">
    @include('frontend.partials.header')
</header>

@yield('content')



@include('frontend.partials.search-scripts')

@include('frontend.partials.header-search-scripts')


<script src="{{asset('frontend/js/jquery.magnific-popup.min.js')}}"></script>
<script>
    $('.property-magnify-gallery').each(function() {
        $(this).magnificPopup({
            delegate: 'a',
            type: 'image',
            gallery:{enabled:true}


        });
    });
</script>


@stack('scripts')

@livewireScripts

</body>
</html>
