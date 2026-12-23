<script>

    $(document).ready(function () {

        $('#document_form').validate({ 
            rules: {
                document:{
                    required: true,

                },

            },
            messages: {
                document: {
                    required: "Minimum one file is required.",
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

