
  
jQuery.validator.addMethod("alphanumeric", function(value, element) {
    return this.optional(element) || /^[\w._]+$/i.test(value);
});


var _csrfToken = $('input[name="_csrfToken"]').val();
var validator;
validator = $( "#activateForm" ).validate({
        rules: {
            com_rate: {
                required: true
            },
            allow_emonix_withdrawal:  {
                required: true
            },	 
            
        },
        messages: {
            first_name: "First name is required",
            last_name: "Last name is required",
            status: "Status is required",
        },
        submitHandler: function (form) {
            var submitBtn = $('#activateBtn');
            if (validator.form()) {
                $('#btn-spinner').removeClass('d-none');
                submitBtn.prop('disabled', true);
                var id = $('#id').val();
                var comRate = $('#com-rate').val();
                var status = $('#status').val();
                var emonixWithdrawal = $('#allow-emonix-withdrawal').val();

                $.ajax({
                    url: '/agents/ajax-activate',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, id:id, commission_rate:comRate, status:status, allow_emonix_withdrawal:emonixWithdrawal },
                    error: function (request, error) {
                        $('#btn-spinner').addClass('d-none');
                        submitBtn.prop('disabled', false);
                    },
                    success: function(result) {
                    
                        var obj = jQuery.parseJSON(result);
                        if(obj.result == 'OK') {
                            toastr["success"](obj.message);
                          
                            window.location.href = '/agents/edit/'+obj.agent_id;
                        } else {
                            toastr["error"](obj.message);
                        }
                        $('#btn-spinner').addClass('d-none');
                        submitBtn.prop('disabled', false);
                        
                    }
                });
            } 
            
        }
    });



   
