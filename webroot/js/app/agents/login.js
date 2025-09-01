var _csrfToken = $('input[name="_csrfToken"]').val();
var validator;
validator = $( "#loginForm" ).validate({
        rules: {
            username: {
                required: true
            },
            password: {
                required: true
            }
        },
        messages: {
            username: "Username is required",
            password: "Password is required",
        },
        submitHandler: function (form) {
            var submitBtn = $('#loginBtn');

         
            if (validator.form()) {
                submitBtn.find('.btn-spinner').removeClass('d-none');
                submitBtn.prop('disabled', true);
                var username = $('#username').val();
                var password = $('#password').val();
                $.ajax({
                    url: '/agents/ajax-login',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, username:username, password:password },
                    error: function() {
                        toastr["error"]("Form Security Token has been expired. App will reload to refresh.");
                            setTimeout(function(){
                            location.reload();
                        }, 3000);
                    },
                    success: function(result) {
                        var obj = jQuery.parseJSON(result);
                        if(obj.result == 'OK') {
                            toastr["success"](obj.message);
                            window.location.href = '/pages/home';
                            return;
                        } 

                        if(obj.result == 'FAILED') {
                            toastr["error"](obj.message);
                        }
                        if(obj.result == 'PENDING') {
                            window.location.href = '/agents/email-verification/'+obj.email;
                        }
                        submitBtn.prop('disabled', false);
                        submitBtn.find('.btn-spinner').addClass('d-none');
                    }
                });
            } 
            
        }
    });

    var toggle = 0;
    $('#view-password').on('click', function(){
        if(toggle == 0)
        {
            $('#password').prop('type', 'text');
            
            $('#view-password').html('<i class="bi bi-eye-slash"></i>');
            toggle = 1;
            return;
        }
        if(toggle == 1)
        {
            $('#password').prop('type', 'password');
            $('#view-password').html('<i class="bi bi-eye"></i>');
            toggle = 0;
        }
    });

    function onSubmit(token) {
        $("#loginForm").trigger('submit');
    }