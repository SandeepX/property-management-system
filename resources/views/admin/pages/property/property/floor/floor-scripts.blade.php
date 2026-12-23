<script>

    $(document).ready(function () {

        $('#floor_form').validate({ 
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

            },
            onfocusout: false,
            invalidHandler: function(form, validator) {
                var errors = validator.numberOfInvalids();
                if (errors) {
                    validator.errorList[0].element.focus();
                }
            }
        });


        $('#floor_edit_form').validate({ 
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

