{{-- Province/district/municipal cascade is handled by Alpine in resources/js/app-ui.js. --}}

<!--multi step form scripts-->
<script>
    $(document).ready(function () {

        //tab change..multi step form
        $('.btn-back-next').on('click',function (e) {

            e.preventDefault();

            let form = $('#property_edit_form');

            let isNextBtn= $(this).attr("data-btn-type");

            let hrefValue =  $(this).attr('href');

            let navSelector ='.nav-pills a';

            // $('.nav-pills a[href="#user-location-id"]').tab('show');

            if (isNextBtn==="next" && typeof isNextBtn !== typeof undefined && isNextBtn !== false ) {
                if(form.valid() === true){

                    $(navSelector+'[href="' +hrefValue+ '"]').removeClass('disabled');

                    //tab change
                    changeTab(navSelector,hrefValue);


                    //scrolltop
                    $("html, body").animate({ scrollTop: 0 }, 100);
                    // $( "html, body" ).scrollTop(300);
                }
            }
            else{

                changeTab(navSelector,hrefValue);
            }


        });

        function changeTab(navSelector,hrefValue) {
            $(navSelector+'[href="' +hrefValue+ '"]').tab('show');
            $(navSelector+'[href="' +hrefValue+ '"]').trigger('click');
        }

    });
</script>
