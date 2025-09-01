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
            field: 'load_type',
            title: 'Type',
            textAlign: 'center',
            type:"text", 
            template:function(t){ 
                return t.load_type == 'null' ? 'N/A' : t.load_type;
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
     
            field: 'status',
            title: 'Status',
            textAlign: 'center',
            autoHide: false,
            // callback function support for column rendering
            template: function(row) {
                var status = {
                    'COMPLETED': {'title': 'COMPLETED', 'class': 'badge-success'},
                    'PENDING': {'title': 'PENDING', 'class': 'badge-warning'},
                    'REVERSED': {'title': 'REVERSED', 'class': 'badge-secondary'},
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

// $('#imageBtn').on('click', function() {
//     $('#screenshot').trigger('click');
// });


$('#credit-btn').on('click', function() {
    $('#creditCardContainer').removeClass('d-none');
    $('#cryptoContainer').addClass('d-none');
});

$('#crypto-btn').on('click', function() {
    $('#cryptoContainer').removeClass('d-none');
    $('#creditCardContainer').addClass('d-none');
});


var validator;
validator = $( "#cardForm" ).validate({
        rules: {
                
            amount: {
                required: true
            }
        },
        messages: {
            amount: 'Amount is required'
        },
        submitHandler: function (form) {
            var submitBtn = $('#cardSubmitBtn');
            if (validator.form()) {
                $('#btn-spiner').removeClass('d-none');
                submitBtn.prop('disabled', true);
                var amount = $('#amount').val();
                $.ajax({
                    url: '/loadings/get-payment-url',
                    type: 'post',
                    data: { _csrfToken:_csrfToken, amount:amount },
                    success: function(result) {
                    
                        var obj = jQuery.parseJSON(result);
                        if(obj.result == 'OK') {
                            var win = window.open(obj.url, '_blank');
                            $('#creditCardContainer').addClass('d-none');
                            $('#cryptoContainer').addClass('d-none');
                            if (win) {
                                //Browser has allowed it to be opened
                                win.focus();
                            } else {
                                //Browser has blocked it
                                toastr["error"]('Please allow popups for this website');
                            }   
                        } else {
                            toastr["error"](obj.message);
                        }
                        $('#btn-spiner').addClass('d-none');
                        submitBtn.prop('disabled', false);
                    }
                });
            } 
            
        }
    });

    $('#amount').on('change', function(){
        var amount = $(this).val();
        amount = amount.replace(/[a-z]/ig,'');
        amount = amount.replace(/\,/g,'');
        amount = parseFloat(amount);
        $(this).val(currencyFormatter.format(amount) );
    });

    $('#amount').on('change', function(){
        this.value = this.value.replace (/(\.\d\d)\d+|([\d.]*)[^\d.]/, '$1$2');
        var amount =  $(this).val();

        $(this).val(parseFloat($(this).val()).toFixed(2));
        if(amount == 0)
        {
            $(this).val('');
        }
    });

    $('#crypto-wallet-address, #cryptoCopyBtn').on('click tap', function(){
        var thisInput = $('#crypto-wallet-address');
        thisInput.focus();
        thisInput.select();
        document.execCommand("copy");
        toastr('toast-c-auto-success', 3000, 'Copied!');
    });

