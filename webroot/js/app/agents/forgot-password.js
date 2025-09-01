var validator;
validator = $( "#forgotPasswordForm" ).validate({
    rules: {
        username: {
            required: true
        },   
        email: {
            required: true,
            email:true,
        }
    },
    messages: {
        username: "Username is required",
        email: {
            required: "Email is required",
        },
    },
    submitHandler: function (form) {
        var submitBtn = $('#forgotBtn');
        if (validator.form()) {
            submitBtn.prop('disabled', true);
            var email = $('#email').val();
            var username = $('#username').val();
            $.ajax({
                url: '/agents/ajax-forgot-password',
                type: 'post',
                data: { _csrfToken:_csrfToken, email:email, username:username },
                success: function(result) {
                
                    var obj = jQuery.parseJSON(result);
                    if(obj.result == 'OK') {
                        toastr["success"](obj.message);
                        setTimeout(
                            function() 
                            {
                                window.location.href="/agents/login";
                            }, 4000);
                        
                    } else {
                        toastr["error"](obj.message);
                    }
                    submitBtn.prop('disabled', false);
                }
            });
        } 
        
    }
});