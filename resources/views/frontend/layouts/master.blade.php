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

<div class="modal fade" id="phnhover" tabindex="-1" role="dialog" aria-labelledby="phnhover" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content"> 
            <form id="phone_form" action="{{route('user.updateContact')}}" method="post">
            <div class="modal-body">

                @if( session('phone') == 'phone')
                    @include('partials.messages')
                @endif
                    {{ csrf_field()}}
                    <p class="add-phn-load">Add your phone number</p>
                    <div class="form-group">
                        <input type="text" name="phone" value="{{old('phone')}}" class="form-control add-phn-input" placeholder="Phone Number">
                    </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-load-number">Save Number</button>
            </div>
            </form>
        </div>
    </div>
</div>


<header id="topheader">
    @include('frontend.partials.header')
</header>

@yield('content')


@include('frontend.partials.footer')

@include('frontend.partials.scripts')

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
