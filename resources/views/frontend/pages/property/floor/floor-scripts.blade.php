{{--validation scripts--}}
<script>

    $(document).ready(function () {

        $('#floor_form').validate({ // initialize the plugin
            rules: {
                floor_title:{
                    required: true,
                },
                floor_description:"required",
                floor_price:"required",
                floor_area_size:"required",
                floor_area_size_postfix:"required",
                floor_bedrooms : "required",
                floor_bathrooms : "required",

            },
            messages: {
                floor_title: {
                    required: "Floor title is required.",
                },
                floor_description: {
                    required: "Floor Description is required.",
                },
                floor_price: {
                    required: "Floor Price is required.",
                },
                floor_area_size: {
                    required: "Floor Area Size is required.",
                },
                floor_area_size_postfix: {
                    required: "Floor Area Size Postfix is required.",
                },
                floor_bedrooms: {
                    required: "Floor Bedrooms is required.",
                },
                floor_bathrooms: {
                    required: "Floor Bathrooms is required.",
                },

            },
            onfocusout: false,
            invalidHandler: function(form, validator) {
                var errors = validator.numberOfInvalids();
                if (errors) {
                    validator.errorList[0].element.focus();
                }
            }
        });


    });
</script>

{{-- Floor edit loading and tab toggles are handled by Alpine in resources/js/app-ui.js. --}}
