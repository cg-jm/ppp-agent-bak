
  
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


var _csrfToken = $('input[name="_csrfToken"]').val();
var validator;
validator = $( "#editForm" ).validate({
        rules: {
            maximum_load_threshold: {
                required: true
            },
            status: {
                required: true
            },
        },
        messages: {
            maximum_load_threshold: "Maximum Load Threshold is required",
            // last_name: "Last Name is required",
            // email: {
            //     required: "Please enter working email address",
            //     email: "Please enter working email address",
            // },
            // contact_email: {
            //     required: "Please enter working email address",
            //     email: "Please enter working email address",
            // },
            // birth_date: {
            //     required: "Please enter you date of birth.",
            //     minAge: "You must be at least 18 years old"
            // },
        },
        submitHandler: function (form) {
            var submitBtn = $('#submitBtn');
            if (validator.form()) {
                $('#btn-spinner').removeClass('d-none');
                submitBtn.prop('disabled', true);
                var id = $('#id').val();
                var firstName = $('#first-name').val();
                var lastName = $('#last-name').val();
                var building = $('#building').val();
                var street = $('#street').val();
                var province = $('#province').val();
                var country = $('#country').val();
                var city = $('#zip-code').val();
                var zipCode = $('#city').val();
                //var email = $('#email').val();
                var mobile = $('#mobile').val();
                //var birthdate = $('#birth-date').val();

                var status = $('#status').val();

                var maxLoadThreshold = $('#max-load-threshold').val();
                var contactEmail = $('#contact-email').val();
                var contactNo = $('#contact-no').val();
                var fbUrl = $('#contact-fb-url').val();


                $.ajax({
                    url: '/agents/ajax-edit',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, id:id, status:status,
                            first_name:firstName, last_name:lastName, mobile:mobile, maximum_load_threshold:maxLoadThreshold,
                            building:building, street:street, city:city, country:country, province:province, zip_code:zipCode,
                            contact_email: contactEmail, contact_no:contactNo, contact_fb_url:fbUrl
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
                          
                           // window.location.href = '/agents/index';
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



var comRateForm;
comRateForm = $( "#comRateForm" ).validate({
        rules: {
            com_rate: {
                required: true
            },
            
        },
        messages: {
            com_rate: "Com rate is required"
        },
        submitHandler: function (form) {
            var submitBtn = $('#submitBtn');
            if (validator.form()) {
                $('#btn-spinner').removeClass('d-none');
                submitBtn.prop('disabled', true);
                var agentId = $('#agent-id').val();
                var comRate = $('#com-rate').val();

                $.ajax({
                    url: '/agents/ajax-comrate-update',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, agent_id:agentId, com_rate:comRate },
                    error: function (request, error) {
                        $('#btn-com-spinner').addClass('d-none');
                        submitBtn.prop('disabled', false);
                    },
                    success: function(result) {
                    
                        var obj = jQuery.parseJSON(result);
                        if(obj.result == 'OK') {
                            toastr["success"](obj.message);
                        } else {
                            toastr["error"](obj.message);
                        }
                        $('#btn-com-spinner').addClass('d-none');
                        submitBtn.prop('disabled', false);
                        
                    }
                });
            } 
            
        }
    });

   
