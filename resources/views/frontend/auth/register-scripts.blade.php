<!--jquery validation-->
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>

<script>

    $(document).ready(function () {

        $('#registerForm').validate({ // initialize the plugin
            rules: {
                name: {
                    required: true
                },
                email:{
                    required:true,
                    email: true
                },
                password: {
                  required:true,
                    minlength: 6,
                },
                password_confirmation: {
                    required:true,
                    minlength: 6,
                    equalTo: "#password"
                },
                phone: "required",
                province: "required",
                district: "required",
                municipal: "required",
                address:"required",
            },
            messages: {
                name: {
                    required: "Please Enter Your Full Name.",
                },
                email: {
                    required: "Please Enter Your Email.",
                    email:"Please Enter Valid Email."
                },
                password: {
                    required: "Please Enter Password.",
                    minlength:'Your password must be at least 6 characters long.'
                },
                password_confirmation: {
                    required: "Please Confirm Password.",
                    minlength:'Your password must be at least 6 characters long.',
                    equalTo: "Password Confirmation Do Not Match."
                },
                phone: {
                    required: "Please Enter Your Phone Number",
                },
                province: {
                    required: "Please Select Your Province",
                },
                district: {
                    required: "Please Select Your District",
                },
                municipal: {
                    required: "Please Select Your Municipality",
                },
                address: {
                    required: "Please Enter Your Address",
                },

            },
        });

    });
</script>

{{-- Terms toggle and province/district/municipal cascade are handled by Alpine in resources/js/app-ui.js. --}}
