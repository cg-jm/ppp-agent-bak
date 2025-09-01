"use strict";
// Class definition

var formData = new FormData();

var _csrfToken = $('input[name="_csrfToken"]').val();
var datatable = $('#ajaxDt').KTDatatable({
    // datasource definition
    data: {
        type: 'remote',
        source: {
            read: {
                url: '/loadings/ajax-index',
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
        input: $('#general-search'),
    },
    
    // columns definition
    columns: [
        {
        // 	field: 'action',
        // 	title: 'Action',
        // 	textAlign: 'center',
            
        // 	sortable: false,
        // 	template: function(row) {
        // 		var data = 'data-id="'+row.id+'" data-sku="'+row.sku+'" data-name="'+row.name+'" data-branch_id="'+row.branch_id+'" data-category_id="'+row.category_id+'" data-sub_category_id="'+row.sub_category_id+'" data-cost="'+row.cost+'" data-price="'+row.price+'" data-details="'+row.details+'"  data-receiving_quantity="'+row.receiving_quantity+'" data-reorder_level="'+row.reorder_level+'" data-quantity="'+row.quantity+'" data-size="'+row.size+'" data-image="'+row.image+'" data-status="'+row.status+'"';
        // 		return '<button '+data+' class="btn btn-sm btn-warning edit-btn"><span class="os-icon os-icon-pencil-1"></span> EDIT</button>';
        // 	},
        // }, {
            field: 'no',
            title: 'Ticket #',
            sortable: 'desc',
            type: 'num',
            textAlign: 'center',
            //autoHide: false,
            // template:function(t){ 
            //     var amount = t.amount ? t.amount.toLocaleString("en") : 0;
            //     var leftHtml = '<div>'+t.ticket_no+'</div><div>'+amount+'</div>'
            //     return leftHtml;
            // }
        },  {
                
            field: 'created',
            title: 'Date',
            sortable: 'asc',
            type: 'datetime',
            format: 'MM/DD/YYYY',
            textAlign: 'center',
            template:function(t){ 
                return moment(t.created).tz("America/Los_Angeles").format('DD/MM/YYYY hh:mm:ss A'); 
            }
        // },  {
        //     field: 'wallet',
        //     title: 'Wallet',
        //     textAlign: 'center',
        //     //autoHide: false,
        //     template:function(t){ 
        //         var wallet = t.player_id ? 'Player' : 'Agent';
        //         return wallet;
        //     }
        // }, {
        //     field: 'username',
        //     title: 'Username',
        //     type: 'num',
        //     textAlign: 'center',
        //     //autoHide: false,
        //     template:function(t){ 
        //         var mobile = t.player_id ? t.player.username : t.agent.username;
        //         return mobile;
        //     }
         
        },  {
            field: 'payment_method',
            title: 'Payment Method',
            textAlign: 'center',
            type:"text"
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
            field: 'notes',
            title: 'Notes',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.notes; 
            }
        },  {
            field: 'comment',
            title: 'Comment',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return escapeHtml(t.comment); 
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
                    'DECLINED': {'title': 'DECLINED', 'class': 'badge-secondary'},
                    'FOR-APPROVAL': {'title': 'FOR-APPROVAL', 'class': 'badge-info'},
                    'FOR-TRANSFER': {'title': 'FOR-TRANSFER', 'class': 'badge-info'},
                    '': {'title': '', 'class': ' kt-badge--warning'},
                };
                return '<span class="badge badge-status ' + status[row.status].class + '">' + status[row.status].title + '</span>';
            },
        }
    ],

});

$('#date-from').on('change', function() {
    datatable.search($(this).val(), 'date_from');
});

$('#date-to').on('change', function() {
    datatable.search($(this).val(), 'date_to');
});

$('#type').on('change', function() {
    datatable.search($(this).val(), 'type');
});

$('#status').on('change', function() {
    datatable.search($(this).val(), 'status');
});

$('#status').val('PENDING');
$('#status').trigger('change');


$('#credit-btn').on('click', function() {
    $('#creditCardContainer').removeClass('d-none');
    $('#cryptoContainer').addClass('d-none');
});

$('#crypto-btn').on('click', function() {
    $('#cryptoContainer').removeClass('d-none');
    $('#creditCardContainer').addClass('d-none');
});



var merchantRefId = '';
var bankValidator;
    bankValidator = $( "#bankForm" ).validate({
            rules: {
                amount: {
                    required: true
                },
                payment_method: {
                    required: true
                },
                note: {
                    required: true
                },
            },
            messages: {
                amount: "Amount is required",
                payment_method: "Payment Method is required",
                note: "Note is required. Input ex. Bank name, remittance name, transaction reference.. etc"
            },
            submitHandler: function (form) {
                var submitBtn = $('#submitBtn');
                if (bankValidator.form()) {
                    submitBtn.prop('disabled', true);
                    $('#btn-spinner').removeClass('d-none');
                    var amount = $('#amount').val();
                    var paymentMethod = $('#payment-method').val();
                    var transactionReference = $('#transaction-reference').val();
                    var notes = $('#notes').val();
    
                    amount = amount.replace(/[a-z]/ig,'');
                    amount = amount.replace(/\,/g,'');
                    amount = parseFloat(amount);
    
                    $.ajax({
                        url: '/loadings/ajax-add',
                        type: 'post',
                        data: { 
                                _csrfToken:_csrfToken, 
                                amount:amount, 
                                payment_method: paymentMethod, 
                                transaction_reference:transactionReference, 
                                notes:notes 
                            },
                            error: function(result) {
                                toastr('toast-c-auto-danger', 3000, 'Something went wrong');
                                submitBtn.prop('disabled', false);
                                $('#btn-spinner').addClass('d-none');
                            },
                            success: function(result) {
                            
                                var obj = jQuery.parseJSON(result);
                                if(obj.result == 'OK') {
                                    toastr('toast-c-auto-success', 3000, obj.message);
                                    $( "#bankForm" ).trigger('reset');
                                    datatable.reload();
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

var url = '/loadings/ajax-add-voucher';
var voucherUrl = '';
var paymentType = '';
var hasRedirect = true;

var emonixValidator;
    emonixValidator = $( "#emonixForm" ).validate({
            rules: {
                amount: {
                    required: true,
                    max: function(element) { 
                        //console.log(paymentType)
                        if(paymentType == 'invoice')
                        {
                            return 10000
                        }
                        if(paymentType == 'voucher')
                        {
                            return 1000
                        }
                    }
                },
                first_name: {
                    required: true
                },
                last_name: {
                    required: true
                },
                // address: {
                //     required: true
                // },
                // city: {
                //     required: true
                // },
                // state: {
                //     required: true
                // },
                // post_code: {
                //     required: true
                // },
                // countries: {
                //     required: true
                // },
                // mobile: {
                //     required: true
                // },
                // email: {
                //     required: true,
                //     email: true
                // }
            },
            messages: {
                amount: {
                    required: "Amount is required",
                    max:  '{0} is the maximum amount for this payment option'
                },
                email: "Email is required. Invoice will be sent to these email"
            },
            submitHandler: function (form) {
                var submitBtn = $('#cardSubmitBtn');
                if (emonixValidator.form()) {
                    submitBtn.prop('disabled', true);
                    $('#emonix-btn-spinner').removeClass('d-none');
                    var amount = $('#e-amount').val();
                    var address = $('#address').val();
                    var city = $('#city').val();
                    var state = $('#state').val();
                    var postCode = $('#post-code').val();
                    var countryId = $('#countries').val();
                    var mobile = $('#mobile').val();
                    var email = $('#email').val();
                    var notes = $('#e-notes').val();
    
                    amount = amount.replace(/[a-z]/ig,'');
                    amount = amount.replace(/\,/g,'');
                    amount = parseFloat(amount);
    
                   
                    $.ajax({
                        url: url,
                        type: 'post',
                        data: { 
                                _csrfToken:_csrfToken, 
                                amount:amount, 
                                address:address, 
                                city:city, 
                                state:state, 
                                post_code:postCode, 
                                country:countryId, 
                                mobile:mobile, 
                                email:email,
                                notes:notes 
                            },
                        success: function(result) {
                        
                            var obj = jQuery.parseJSON(result);
                            if(obj.result == 'OK') {
                                merchantRefId = obj.merchant_reference;
                                voucherUrl = obj.url
                                toastr["success"](obj.message);
                                $('#dialog-title-success').text('Proceed to Pay');
                            } else {
                                //toastr('toast-c-auto-danger', 3000, obj.message);
                                toastr["error"](obj.message);
                               
                            }
                            submitBtn.prop('disabled', false);
                            $('#emonix-btn-spinner').addClass('d-none');
                        }
                    });
                }
                
            }
        });

    // $('#amount').on('change', function(){
    //     var amount = $(this).val();
    //     amount = amount.replace(/[a-z]/ig,'');
    //     amount = amount.replace(/\,/g,'');
    //     amount = parseFloat(amount);
    //     $(this).val(currencyFormatter.format(amount) );
    // });

    $('#amount').on('change', function(){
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

    $('#crypto-wallet-address, #cryptoCopyBtn').on('click tap', function(){
        var thisInput = $('#crypto-wallet-address');
        thisInput.focus();
        thisInput.select();
        document.execCommand("copy");
        toastr('toast-c-auto-success', 3000, 'Copied!');
    });

   

    if($('#voucher-btn').length)
    {
        paymentType = 'voucher';
        $('#voucher-btn').addClass('voucher-selected');
    }

    if($('#voucher-btn').length == 0 && $('#invoice-btn').length)
    {
        paymentType = 'invoice';
        $('#invoice-btn').trigger('click');
        $('#invoice-btn').addClass('invoice-selected');
    }

    $('#invoice-btn').on('click', function() {
        $('#invoice-btn').addClass('invoice-selected');
        $('#voucher-btn').removeClass('voucher-selected');
        paymentType = 'invoice';
        url = '/loadings/ajax-add-invoice';
        $('#amount').valid();
        hasRedirect = false;
    });
    
    $('#voucher-btn').on('click', function() {
        $('#invoice-btn').removeClass('invoice-selected');
        $('#voucher-btn').addClass('voucher-selected');
        paymentType = 'voucher';
        url = '/loadings/ajax-add-voucher';
        $('#amount').valid();
        hasRedirect = true;
    });



// var url = '';
// var hasRedirect = false;
// var playerChannel = pusher.subscribe(pusherDomain+'-buy-channel');
// playerChannel.bind('update-url', function(data) {
//     if(data.action == 'display-url' && merchantRefId == data.merchant_reference) {
//         url = data.url;
//         var msg = 'You will be redirected to payment form page.';
//         if(hasRedirect == false)
//         {
//             toastr["success"](msg);
//             $('#dialog-title-success').text('Proceed to Pay');
//             $('#dialogSuccessBtn').text('Continue');
//         }
//         $('#submitBtn').prop('disabled', false);
//         $('#btn-spinner').addClass('d-none');
//         $('#amount').val('');
//     }

// });

$("#DialogSuccess").on("hidden.bs.modal", function () {
    if(hasRedirect == false)
    {
        return;
    }
    var win = window.open(voucherUrl, '_blank');
    if (win) {
        //Browser has allowed it to be opened
        win.focus();
    } else {
        //Browser has blocked it
        toastr["error"]('Please allow popups for this website');
    }  
});