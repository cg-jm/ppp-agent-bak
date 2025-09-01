var _csrfToken = $('input[name="_csrfToken"]').val();

var validatorProf;
validatorProf = $( "#profileForm" ).validate({
        rules: {
           
        },
        messages: {
            first_name: "First Name is required",
            last_name: "Last Name is required",
            street: "Street is required",
            city: "City is required",
            province: "State / Province / Region is required",
            country: "Country is required",
            zip_code: "Zip Code is required",
        },
        submitHandler: function (form) {
            var submitBtn = $('#save-profile-btn');
            
            if (validatorProf.form()) {
                submitBtn.prop('disabled', true);
                submitBtn.find('#profileSpinner').removeClass('d-none');
                var _csrfToken = $('input[name="_csrfToken"]').val();
                
                var firstName = $('#first-name').val();
                var lastName = $('#last-name').val();
                var mobile = $('#mobile').val();
                var building = $('#building').val();
                var street = $('#street').val();
                var city = $('#city').val();
                var province = $('#province').val();
                var country = $('#country').val();
                var zipCode = $('#zip-code').val();
                //var birthdate = $('#birth-date').val();
                
                $.ajax({
                    url: '/agents/ajax-update-profile',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, first_name:firstName, last_name:lastName, mobile:mobile, building:building, street:street, city:city, province:province, country:country, zip_code:zipCode },
                    success: function(result) {
                    
                        var obj = jQuery.parseJSON(result);
                        if(obj.result == 'OK') {
                            //toastr["success"](obj.message);
                            toastr["success"](obj.message);
                        } else {
                            //toastr["error"](obj.message);
                            toastr["error"](obj.message);
                        }
                        submitBtn.prop('disabled', false);
                        submitBtn.find('#profileSpinner').addClass('d-none');
                    }
                });
            }
            
        }
    });


    var validatorEmail;
    validatorEmail = $( "#emailForm" ).validate({
            rules: {
                email: {
                    required: true,
                    email:true
                },
                email_code: {
                    required: $("#email-code").length <= 0
                },
            },
            submitHandler: function (form) {
                var submitBtn = $('#save-email-btn');
                var btnLabel = submitBtn.find('#email-btn-label').text();
                if (validatorEmail.form()) {
                    submitBtn.prop('disabled', true);
                    submitBtn.find('#emailSpinner').removeClass('d-none');
                    var _csrfToken = $('input[name="_csrfToken"]').val();
                    
                    var email = $('#email').val();
                    if(btnLabel == 'Update')
                    {    
                        $.ajax({
                            url: '/agents/ajax-update-email',
                            type: 'post',
                            data: { _csrfToken:_csrfToken, email:$.trim(email) },
                            success: function(result) {
                            
                                var obj = jQuery.parseJSON(result);
                                if(obj.result == 'OK') {
                                    //toastr["success"](obj.message);
                                    toastr["success"](obj.message);
                                } 
                                if(obj.is_new == 'YES') {
                                    //toastr["success"](obj.message);
                                    toastr["success"](obj.message);
                                    $(".verify-email").removeClass('d-none');
                                    $('#email-btn-label').text('Verify');
                                    runCountdown();
                                }
                                
                                if(obj.result == 'FAILED') {
                                    //toastr["error"](obj.message);
                                    toastr["error"](obj.message);
                                }
                                submitBtn.prop('disabled', false);
                                submitBtn.find('#emailSpinner').addClass('d-none');
                            }
                        });
                    }

                    if(btnLabel == 'Verify')
                    {    
                        var code = $('#email-code').val();
                        $.ajax({
                            url: '/agents/ajax-verify-email',
                            type: 'post',
                            data: { _csrfToken:_csrfToken, email:$.trim(email), code:code },
                            success: function(result) {
                            
                                var obj = jQuery.parseJSON(result);
                                if(obj.result == 'OK') {
                                    $('.alert').remove();
                                    toastr["success"](obj.message);
                                    $(".verify-email").addClass('d-none');
                                    $('#email-btn-label').text('Update');
                                    $('#email-code').val('');
                                } else {
                                    //toastr["error"](obj.message);
                                    toastr["error"](obj.message);
                                }
                                submitBtn.prop('disabled', false);
                                submitBtn.find('#emailSpinner').addClass('d-none');
                            }
                        });
                    }
                }
                
            }
        });

    
        

function runCountdown()
{
    $("#resend-count").removeClass('d-none');
    $("#resendCodeBtn").prop('disabled', true);
    var timeleft = 60 * 5;
    var countTimer = setInterval(function(){
    if(timeleft <= 0){
        clearInterval(countTimer);
        $("#resend-count").addClass('d-none');
        $("#resendCodeBtn").prop('disabled', false);
    } else {
        $("#resend-count").text(timeleft);
    }
    timeleft -= 1;
    }, 1000);
}

if($("#email-code").length)
{
    $("#resend-count").addClass('d-none');
    $("#resendCodeBtn").prop('disabled', false);
}

$("#resendCodeBtn").on('click', function(){
    $("#resendCodeBtn").prop('disabled', true);
    var email = $('#email').val();
    $.ajax({
        url: '/agents/ajax-update-email',
        type: 'post',
        data: { _csrfToken:_csrfToken, email:email },
        success: function(result) {
        
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') {
                toastr["success"](obj.message);
                runCountdown();
            } else {
                toastr["error"](obj.message);
                $("#resendCodeBtn").prop('disabled', false);
            }
            
        }
    });
});






  $('#crypto-wallet-address').on('click tap', function(){
    var thisInput = $('#crypto-wallet-address');
    thisInput.focus();
    thisInput.select();
    document.execCommand("copy");
    toastr["success"]('Copied!');
  });

  $('#ref-link, #ref-link-help').on('click tap', function(){
    var thisInput = $('#ref-link');
    thisInput.focus();
    thisInput.select();
    //thisInput.setSelectionRange(0, 99999);
    document.execCommand("copy");
    toastr["success"]('Copied!');
  });

  $('#referral-id, #referral-id-help').on('click tap', function(){
    var thisInput = $('referral-id');
    thisInput.focus();
    thisInput.select();
    //thisInput.setSelectionRange(0, 99999);
    document.execCommand("copy");
    toastr["success"]('Copied!');
  });

var validatorPass;
validatorPass = $( "#passwordForm" ).validate({
        rules: {
            password: {
                required: true
            },
            new_password: {
                required: true
            },		 
            confirm_password: {
                required: true,
                equalTo: "#new-password"
            },
        },
        messages: {
            password: "Current password is required",
            new_password: "New password is required",
            confirm_password: {
                required: "Confirm password is required",
                equalTo: "Must be same with new password"
            },
        },
        submitHandler: function (form) {
            var submitBtn = $('#save-password-btn');
            
            if (validatorPass.form()) {
                submitBtn.prop('disabled', true);
                submitBtn.find('#passBtn').removeClass('d-none');
                var _csrfToken = $('input[name="_csrfToken"]').val();
                
                var mobile = $('#hidden-mobile').val();
                var password = $('#password').val();
                var newPassword = $('#new-password').val();
                var confirmPassword = $('#confirm-password').val();

                $.ajax({
                    url: '/agents/ajax-update-password',
                    type: 'post',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, password:password, new_password:newPassword, confirm_password:confirmPassword },
                    //data: { _csrfToken:_csrfToken, first_name:firstName, middle_name:middleName, last_name:lastName, gender:gender, birthday:birthday,  email:email, mobile:mobile },
                    success: function(result) {
                    
                        var obj = jQuery.parseJSON(result);
                        if(obj.result == 'OK') {
                            toastr["success"](obj.message);
                            setTimeout( function(){ 
                                window.location.href = '/agents/logout';
                            }  , 3000 );
                        } else {
                            toastr["error"](obj.message);
                        }
                        submitBtn.prop('disabled', false);
                        submitBtn.find('#passBtn').addClass('d-none');
                    }
                });
            }
            
        }
    });


    var validatorBank;
    validatorBank = $( "#bankForm" ).validate({
        rules: {
           
        },
        submitHandler: function (form) {
            var submitBtn = $('#save-bank-details-btn');
            
            if (validatorBank.form()) {
                submitBtn.prop('disabled', true);
                submitBtn.find('#bankSpinner').removeClass('d-none');
                var _csrfToken = $('input[name="_csrfToken"]').val();
                
                var bankName = $('#bank-name').val();
                var bankAddress = $('#bank-address').val();
                var bankAccountNo = $('#bank-account-no').val();
                var bankSwiftIbanCode = $('#bank-swift-iban-code').val();
                var bankCurrency = $('#bank-currency').val();
                
                $.ajax({
                    url: '/agents/ajax-update-bank',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, bank_name:bankName, bank_address:bankAddress, bank_account_no:bankAccountNo, bank_swift_iban_code:bankSwiftIbanCode, bank_currency:bankCurrency },
                    success: function(result) {
                    
                        var obj = jQuery.parseJSON(result);
                        if(obj.result == 'OK') {
                            //toastr["success"](obj.message);
                            toastr["success"](obj.message);
                        } else {
                            //toastr["error"](obj.message);
                            toastr["error"](obj.message);
                        }
                        submitBtn.prop('disabled', false);
                        submitBtn.find('#bankSpinner').addClass('d-none');
                    }
                });
            }
            
        }
    });


    var validatorContact;
    validatorContact = $( "#contactForm" ).validate({
        rules: {
           
        },
        submitHandler: function (form) {
            var submitBtn = $('#save-contact-btn');
            
            if (validatorContact.form()) {
                submitBtn.prop('disabled', true);
                submitBtn.find('#contactSpinner').removeClass('d-none');
                var _csrfToken = $('input[name="_csrfToken"]').val();
                
                var contactEmail = $('#contact-email').val();
                var contactNo = $('#contact-no').val();
                var fbUrl = $('#contact-fb-url').val();
                
                $.ajax({
                    url: '/agents/ajax-update',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, contact_email: contactEmail, contact_no:contactNo, contact_fb_url:fbUrl },
                    success: function(result) {
                    
                        var obj = jQuery.parseJSON(result);
                        if(obj.result == 'OK') {
                            //toastr["success"](obj.message);
                            toastr["success"](obj.message);
                        } else {
                            //toastr["error"](obj.message);
                            toastr["error"](obj.message);
                        }
                        submitBtn.prop('disabled', false);
                        submitBtn.find('#contactSpinner').addClass('d-none');
                    }
                });
            }
            
        }
    });

   





    