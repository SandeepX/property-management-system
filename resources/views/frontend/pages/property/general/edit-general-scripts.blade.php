
<script>
    $(document).ready(function () {

        $('.btn-back-next').on('click',function (e) {

            e.preventDefault();

            let form = $('#property_edit_form');

            let isNextBtn= $(this).attr("data-btn-type");

            let hrefValue =  $(this).attr('href');

            let navSelector ='.nav-pills a';


            if (isNextBtn==="next" && typeof isNextBtn !== typeof undefined && isNextBtn !== false ) {
                if(form.valid() === true){

                    $(navSelector+'[href="' +hrefValue+ '"]').removeClass('disabled');

                    changeTab(navSelector,hrefValue);


                    $("html, body").animate({ scrollTop: 0 }, 100);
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
