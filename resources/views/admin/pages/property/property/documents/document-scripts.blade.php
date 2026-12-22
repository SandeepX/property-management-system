{{--validation scripts--}}
<script>

    $(document).ready(function () {

        $('#document_form').validate({ // initialize the plugin
            rules: {
                document:{
                    required: true,
                   /* accept:'doc/docx/odt/pdf/rtf/txt/7z/rar/z/zip',

                    extension: "doc,docx,odt,pdf,rtf,txt,7z,rar,z,zip",*/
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

{{-- Document preview and delete are handled by Alpine in resources/js/app-ui.js. --}}
