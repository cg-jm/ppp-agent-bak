"use strict";
// Class definition

var formData = new FormData();

var _csrfToken = $('input[name="_csrfToken"]').val();

var houseDatatable = $('#ajaxHouseDt').KTDatatable({
    // datasource definition
    data: {
        type: 'remote',
        source: {
            read: {
                url: '/withdrawals/ajax-index',
                // sample custom headers
                headers: {'X-CSRF-Token': _csrfToken},
                map: function(raw) {
                    // sample data mapping
                    var dataSet = raw;
                    if (typeof raw.data !== 'undefined') {
                        dataSet = raw.data;
                    }
                    return dataSet;
                },
                //data: { _csrfToken: _csrfToken },
            },
        },
        pageSize: 10,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        webstorage: false,
    },

    // layout definition
    layout: {
        scroll: true,
        footer: false,
    },

    // column sorting
    sortable: false,
    responsive: false,
    pagination: true,

    search: {
        input: $('#h-general-search'),
    },
    
    // columns definition
    columns: [
        {
            field: 'no',
            title: 'Ticket #',
            sortable: 'desc',
            type: 'num',
            textAlign: 'center',
        }, {
            field: 'created',
            title: 'Date',
            sortable: 'asc',
            type: 'datetime',
            format: 'MM/DD/YYYY',
            textAlign: 'center',
            template:function(t){ 
                return moment(t.created).tz("America/Los_Angeles").format('DD/MM/YYYY hh:mm:ss A')
            }
        },  {
            field: 'bank_name',
            title: 'Bank',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.bank_name : ''; 
            }
        },  {
            field: 'bank_account_no',
            title: 'Account #',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.bank_account_number : t.account_no; 
            }
        },  {
            field: 'account_type',
            title: 'Account Type',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.account_type : ''; 
            }
        },  {
            field: 'bank_code',
            title: 'Bank Swift Code',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.bank_code : ''; 
            }
        },  {
            field: 'ach_routing_no',
            title: 'ACH (WIRE) Routing No.',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.ach_routing_no : ''; 
            }
        },  {
            field: 'bank_address',
            title: 'Bank Address',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.bank_address : ''; 
            }
        },  {
            field: 'bank_city',
            title: 'Bank City',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.bank_city : ''; 
            }
        },  {
            field: 'bank_country',
            title: 'Bank Country',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.bank_country : ''; 
            }
        },  {
            field: 'player_name',
            title: 'Player Name',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? escapeHtml(t.bank_withdrawal_detail.player_name) : escapeHtml(t.account_name); 
            }
        },  {
            field: 'player_email',
            title: 'Player Email',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? escapeHtml(t.bank_withdrawal_detail.player_email) : ''; 
            }
        },  {
            field: 'player_phone',
            title: 'Player Phone',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.player_phone : ''; 
            }
        },  {
            field: 'receiver_address',
            title: 'Receiver Address',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.receiver_address : ''; 
            }
        },  {
            field: 'receiver_city',
            title: 'Receiver City',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.receiver_city : ''; 
            }
        },  {
            field: 'receiver_state',
            title: 'Receiver State',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.receiver_state : ''; 
            }
        },  {
            field: 'receiver_country',
            title: 'Receiver Country',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.receiver_country : ''; 
            }
        },  {
            field: 'receiver_email',
            title: 'Receiver Email',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.receiver_email : ''; 
            }
        },  {
            field: 'receiver_phone',
            title: 'Receiver Phone',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.receiver_phone : ''; 
            }
        },  {
            field: 'amount',
            title: 'Amount',
            textAlign: 'center',
            type:"num", 
            autoHide: false,
            template:function(t){ 
                return t.amount ? currencyFormatter.format(t.amount) : 0; 
            }
        },  {
            field: 'currency',
            title: 'Currency',
            textAlign: 'center',
            template:function(t){ 
                return t.bank_withdrawal_detail ? t.bank_withdrawal_detail.currency : ''; 
            }
        },  {
            field: 'notes',
            title: 'Notes',
            type:"text",
            template:function(t){ 
                return escapeHtml(t.notes); 
            }
        },  {
            field: 'status',
            title: 'Status',
            textAlign: 'center',
            autoHide: false,
            // callback function support for column rendering
            template: function(row) {
                var status = {
                    'COMPLETED': {'title': 'COMPLETED', 'class': 'badge-success'},
                    'PENDING': {'title': 'PENDING', 'class': 'badge-warning'},
                    'REFUNDED': {'title': 'REFUNDED', 'class': 'badge-secondary'},
                    'FOR-APPROVAL': {'title': 'FOR-APPROVAL', 'class': 'badge-info'},
                    'FOR-DEPOSIT': {'title': 'FOR-DEPOSIT', 'class': 'badge-info'},
                    'APPROVED': {'title': 'APPROVED', 'class': 'badge-info'},
                    '': {'title': '', 'class': ' kt-badge--warning'},
                };
                return '<span class="badge badge-status ' + status[row.status].class + '">' + status[row.status].title + '</span>';
            },
        }
    ],

});

$('#h-date-from').on('change', function() {
    houseDatatable.search($(this).val(), 'date_from');
});

$('#h-date-to').on('change', function() {
    houseDatatable.search($(this).val(), 'date_to');
});

$('#h-status').on('change', function() {
    houseDatatable.search($(this).val(), 'status');
});

$('#h-status').val('PENDING');
$('#h-status').trigger('change');

$('#houseTab').on('click', function(){
    houseDatatable.reload();
});

var agentValidator;
    agentValidator = $( "#agentForm" ).validate({
            rules: {
                amount: {
                    required: true,
                    number: true,
                    min: function(element)
                    {
                        return $('#a-amount').prop('min');
                    }
                },
                account_name: {
                    required: true
                },
                // account_no: {
                //     required: true
                // },
                payment_method: {
                    required: true
                }
            },
            messages: {
                amount: {
                    required: "Amount is required",
                    min: "Minimum withdrawal is {0}"
                },
                payment_method: "Payment Method is required",
                //account_no: "Account no is required"
            },
            submitHandler: function (form) {
                var submitBtn = $('#agentSubmitBtn');
                if (agentValidator.form()) {
                    submitBtn.prop('disabled', true);
                    $('#btn-spinner').removeClass('d-none');
                    var amount = $('#a-amount').val();
                    var accountName = $('#a-account-name').val();
                    //var accountNo = $('#a-account-no').val();
                    var paymentMethod = $('#a-payment-method').val();
                    var notes = $('#a-notes').val();
                    var credits = $('#credits').val();
    
                    amount = amount.replace(/[a-z]/ig,'');
                    amount = amount.replace(/\,/g,'');
                    amount = parseFloat(amount);
    
                    if( parseFloat(credits) < parseFloat(amount) )
                    {
                        if(parseFloat(credits) == 0.00)
                        {
                            toastr('toast-c-auto-danger', 3000,'You have '+credits+' credits');
                        } else {
                            toastr('toast-c-auto-danger', 3000,'You are not allowed to withdraw more than '+credits);
                        }
                        $('#btn-spinner').addClass('d-none');
                        submitBtn.prop('disabled', false);
                        return;
                    }
                    $.ajax({
                        url: '/withdrawals/ajax-add',
                        type: 'post',
                        data: { 
                                _csrfToken:_csrfToken, 
                                amount:amount, 
                                account_name: accountName, 
                                //account_no:accountNo, 
                                payment_method:paymentMethod, 
                                notes:notes, 
                            },
                            error: function(result) {
                                toastr["error"]('Something went wrong. Please review your inputs and try again.');
                                submitBtn.prop('disabled', false);
                                $('#btn-spinner').addClass('d-none');
                            },
                        success: function(result) {
                        
                            var obj = jQuery.parseJSON(result);
                            if(obj.result == 'OK') {
                                toastr('toast-c-auto-success', 3000, obj.message);
                                $('#amount').val('');
                                $( "#agentForm" ).trigger('reset');
                                $('#playerCredits').text(obj.formatted_credit);
                                houseDatatable.reload();
                            } else {
                                toastr('toast-c-auto-danger', 3000, obj.message);
                            }
                            submitBtn.prop('disabled', false);
                            $('#btn-spinner').addClass('d-none');
                        }
                    });
                }
                
            }
        });


var emonixValidator;
    emonixValidator = $( "#emonixForm" ).validate({
            rules: {
                amount: {
                    required: true,
                    number: true,
                    min: function(element)
                    {
                        return $('#amount').prop('min');
                    }
                },
                account_name: {
                    required: true
                },
                account_no: {
                    required: true
                },
                bank_name: {
                    required: true
                },
                bank_code: {
                    required: true
                },
                account_type: {
                    required: true
                },
                bank_address: {
                    required: true
                },
                bank_city: {
                    required: true
                },
                bank_country: {
                    required: true
                },
                birthdate: {
                    required: true
                },
                address: {
                    required: true
                },
                city: {
                    required: true
                },
                state: {
                    required: true
                },
                post_code: {
                    required: true
                },
                country: {
                    required: true
                },
                mobile: {
                    required: true
                },
                email: {
                    required: true
                },
                currency: {
                    required: true
                }
            },
            messages: {
                amount: {
                    required: "Amount is required",
                    min: "Minimum withdrawal is {0}"
                }
            },
            submitHandler: function (form) {
                var submitBtn = $('#emonixSubmitBtn');
                if (emonixValidator.form()) {
                    submitBtn.prop('disabled', true);
                    $('#h-btn-spinner').removeClass('d-none');
                    var amount = $('#amount').val();
                    var accountName = $('#account-name').val();
                    var accountNo = $('#account-no').val();
                    var bankName = $('#bank-name').val();
                    var bankCode = $('#bank-code').val();
                    var accountType = $('#account-type').val();
                    var bankAddress = $('#bank-address').val();
                    var achRoutingNo = $('#ach-routing-no').val();
                    var bankCity = $('#bank-city').val();
                    var bankCountry = $('#bank-country').val();
                    var birthDate = $('#birth-date').val();
                    var address = $('#address').val();
                    var city = $('#city').val();
                    var state = $('#state').val();
                    var postCode = $('#post-code').val();
                    var country = $('#country').val();
                    var mobile = $('#mobile').val();
                    var email = $('#email').val();
                    var credits = $('#credits').val();
                    var currency = $('#currency').val();
                    var notes = $('#notes').val();
    
                    amount = amount.replace(/[a-z]/ig,'');
                    amount = amount.replace(/\,/g,'');
                    amount = parseFloat(amount);
    
                    if( parseFloat(credits) < parseFloat(amount) )
                    {
                        toastr('toast-c-auto-danger', 3000,'You are not allowed to withdraw more than '+credits);
                        $('#h-btn-spinner').addClass('d-none');
                        submitBtn.prop('disabled', false);
                        return;
                    }
                    $.ajax({
                        url: '/withdrawals/ajax-add-house',
                        type: 'post',
                        data: { 
                                _csrfToken:_csrfToken, 
                                amount:amount, 
                                account_name: accountName, 
                                account_no:accountNo, 
                                account_type:accountType, 
                                ach_routing_no:achRoutingNo, 
                                bank_name:bankName, 
                                bank_code:bankCode, 
                                bank_address:bankAddress, 
                                bank_city:bankCity, 
                                bank_state:bankCountry, 
                                birthdate:birthDate, 
                                address:address, 
                                city:city, 
                                state:state, 
                                post_code:postCode, 
                                country:country, 
                                mobile:mobile, 
                                email:email,
                                notes:notes,
                                currency:currency 
                            },
                        error: function(result) {
                            toastr["error"]('Something went wrong. Please review your inputs and try again.');
                            submitBtn.prop('disabled', false);
                            $('#h-btn-spinner').addClass('d-none')
                        },
                        success: function(result) {
                        
                            var obj = jQuery.parseJSON(result);
                            if(obj.result == 'OK') {
                                toastr('toast-c-auto-success', 3000, obj.message);
                                $('#emonix-amount').val('');
                                $( "#emonixForm" ).trigger('reset');
                                $('#playerCredits').text(obj.formatted_credit);
                                houseDatatable.reload();
                            } else {
                                toastr('toast-c-auto-danger', 3000, obj.message);
                            }
                            $('#h-btn-spinner').addClass('d-none');
                            submitBtn.prop('disabled', false);
                        }
                    });
                }
                
            }
        });


    $('#amount, #emonix-amount').on('change', function(){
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
        if(amount > 0)
        {
            var totalAmount = parseFloat(amount) + parseFloat( (amount * 0.23) + 35 );
            $('#totalAmount').text(totalAmount.toFixed(2)+' will be deducted to your wallet');
        }
      
    });



$('#birth-date').inputmask();
