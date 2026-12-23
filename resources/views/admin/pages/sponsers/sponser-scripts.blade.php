<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>


<script>
    $(document).ready(function () {

        $('#form').validate({ 
            rules: {

                company_name:"required",
                company_logo:"required",
                company_website: {
                    url: true
                }

            },
            messages: {
                company_name: {
                    required: "Please Enter Company Name.",
                },
                company_logo: {
                    required: "Please Upload Logo",
                },
                company_website: {
                    url: "Please Enter Valid URL",
                },

            },
        });

    });

    $(document).ready(function () {

        $('#edit_form').validate({ 
            rules: {

                company_name:"required",
                company_website: {
                    url: true
                }

            },
            messages: {
                company_name: {
                    required: "Please Enter Company Name.",
                },
                company_website: {
                    url: "Please Enter Valid URL",
                },

            },
        });

    });
</script>

<script src="{{asset('backend/node_modules/summernote/dist/summernote-bs4.js')}}"></script>
<script>
    jQuery(function ($) {
        "use strict";

        $('#summernote').summernote({
            tabsize: 2,
            height: 200
        });

    });
</script>
