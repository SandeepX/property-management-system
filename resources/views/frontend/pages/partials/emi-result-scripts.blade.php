<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>

<script>

    $(document).ready(function () {

        $('#emi_form').validate({ 
            rules: {
                total_amount: {
                    required: true
                },
                interest_rate:"required",
                period: "required",
                down_payment:"required",
            },
        });

    });
</script>

