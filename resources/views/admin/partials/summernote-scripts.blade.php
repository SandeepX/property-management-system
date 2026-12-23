<script src="{{asset('backend/node_modules/summernote/dist/summernote-bs4.js')}}"></script>
<script>
    jQuery(function ($) {
        "use strict";

        $('.summernote, #summernote').each(function () {
            var $editor = $(this);

            if ($editor.data('summernote')) {
                return;
            }

            $editor.summernote({
                tabsize: 2,
                height: 200,
                fontNames: ['Poppins', 'Arial', 'Arial Black', 'Comic Sans MS', 'Courier New',
                    'Helvetica', 'Impact', 'Tahoma', 'Times New Roman', 'Verdana', 'Roboto'],
                fontNamesIgnoreCheck: ['Poppins', 'Roboto'],
            });

            $editor.summernote('fontName', 'Poppins');
        });
    });
</script>