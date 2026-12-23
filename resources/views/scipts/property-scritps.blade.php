<script>
    $(document).ready(function() {

        $('#property_type').on('change', function () {

            var propertySubCategory = $(this).find("option:selected").data('subcat');



            if (propertySubCategory == 'land'){
               $('.land_hide').hide();
            }
            else{
                $('.land_hide').show();
            }

        });
    });
</script>