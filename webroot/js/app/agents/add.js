
  
jQuery.validator.addMethod("alphanumeric", function(value, element) {
    return this.optional(element) || /^[\w._]+$/i.test(value);
});

$.validator.addMethod("minAge", function(value, element, min) {
    var today = new Date();
    var birthDate = new Date(value);
    var age = today.getFullYear() - birthDate.getFullYear();
 
    if (age > min+1) {
        return true;
    }
 
    var m = today.getMonth() - birthDate.getMonth();
 
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
 
    return age >= min;
}, "You must be at least 18 and up.");


var redirect = false;
var _csrfToken = $('input[name="_csrfToken"]').val();
var validator;
validator = $( "#addForm" ).validate({
        rules: {
            first_name: {
                required: true
            },
            last_name: {
                required: true
            },
            email: {
                required: true,
                email: true,
            },
            commission_rate: {
                required: true
            },
            max_load_threshold: {
                required: true
            },
            username: {
                required: true,
                rangelength: [5, 20],
                alphanumeric: true,
                remote: {
                    url: '/agents/ajax-validate-username',
                    type: "post",
                    data: {
                            username: function() {
                                return $( "#username" ).val();
                            },
                            _csrfToken: _csrfToken
                        }
                    }
            }		 
            
        },
        messages: {
            first_name: "First name is required",
            last_name: "Last name is required",
            username: {
                required: "Username is required",
                rangelength: "Required number of characters is from 6 to 20.",
                alphanumeric: "Invalid username. Characters allowed are alphabet, numbers and underscore",
                //remote: "This username is already registered to an existing account"
            },
            email: {
                required: "Please enter working email address",
                email: "Please enter working email address",
            },
            // contact_email: {
            //     required: "Please enter working email address",
            //     email: "Please enter working email address",
            // },
        },
        submitHandler: function (form) {
            var submitBtn = $('#addBtn');
            if (validator.form()) {
                $('#btn-spinner').removeClass('d-none');
                submitBtn.prop('disabled', true);
                var firstName = $('#first-name').val();
                var lastName = $('#last-name').val();
                var username = $('#username').val();
                var building = $('#building').val();
                var street = $('#street').val();
                var province = $('#province').val();
                var country = $('#country').val();
                var city = $('#zip-code').val();
                var zipCode = $('#city').val();
                var email = $('#email').val();
                var mobile = $('#mobile').val();
                //var comRateType = $('#commission-rate-type').val();
                var comRate = $('#com-rate').val();
                var emonixWithdrawal = $('#allow-emonix-withdrawal').val();

                var initialLoad = $('#initial-load').val();
                var maxLoadThreshold = $('#max-load-threshold').val();
                var contactEmail = $('#contact-email').val();
                var contactNo = $('#contact-no').val();
                var fbUrl = $('#contact-fb-url').val();
                
                $.ajax({
                    url: '/agents/ajax-add',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, 
                            first_name:firstName, last_name:lastName, email:email, mobile:mobile, username:username, commission_rate:comRate, 
                            building:building, street:street, city:city, country:country, province:province, zip_code:zipCode, allow_emonix_withdrawal:emonixWithdrawal,
                            initial_load:initialLoad, max_load_threshold:maxLoadThreshold, contact_email: contactEmail, contact_no:contactNo, contact_fb_url:fbUrl
                        },
                    error: function (request, error) {
                        $('#btn-spinner').addClass('d-none');
                        submitBtn.prop('disabled', false);
                        toastr["error"]('Something went wrong. Please review your inputs and try again.');
                    },
                    success: function(result) {
                    
                        var obj = jQuery.parseJSON(result);
                        if(obj.result == 'OK') {
                            toastr["success"](obj.message);
                          
                            window.location.href = '/agents/edit/'+obj.agent_id;
                            // return;
                        } else {
                            //toastr["error"](obj.message);
                            toastr["error"](obj.message);
                        }
                        $('#btn-spinner').addClass('d-none');
                        submitBtn.prop('disabled', false);
                        
                    }
                });
            } 
            
        }
    });


    function onSubmit(token) {
        $("#addForm").trigger('submit');
    }

   $("#addForm").trigger('submit');
    //2196089093

    $("#DialogSuccess").on("hidden.bs.modal", function () {
        if(redirect == true)
        {
            window.location.href = '/agents/login';
        }
    });

    $('#initial-load, #min-load-threshold').on('change', function(){
        this.value = this.value.replace (/(\.\d\d)\d+|([\d.]*)[^\d.]/, '$1$2');
        var amount =  $(this).val();
        amount = parseFloat($(this).val()).toFixed(2);
        $(this).val(amount);
        if(amount == 0)
        {
            $(this).val('');
        }
        if(amount == 'NaN')
        {
            $(this).val('');
        }
    });

   
