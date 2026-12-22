{{-- Dynamic fields are handled by Alpine in resources/js/app-ui.js. --}}

<!--wysiwg scripts-->
<script src="{{asset('backend/node_modules/summernote/dist/summernote-bs4.js')}}"></script>
<script>
    jQuery(function ($) {
        "use strict";

        $('.summernote').summernote({
            tabsize: 2,
            height: 200
        });

    });
</script>
