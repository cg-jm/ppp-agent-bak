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
                url: '/loyalty-transactions/ajax-index',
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
                
            field: 'created',
            title: 'Date',
            sortable: 'asc',
            type: 'datetime',
            format: 'MM/DD/YYYY',
            textAlign: 'center',
            template:function(t){ 
                return moment(t.created).tz("America/Los_Angeles").format('DD/MM/YYYY hh:mm:ss A');
            }
         
        },  {
            field: 'type',
            title: 'Type',
            textAlign: 'center',
            type:"text"
        },  {
            field: 'event_id',
            title: 'Event',
            textAlign: 'center', 
            template:function(t){ 
                return t.event_id ? t.local_event.name : ''; 
            }
        },  {
            field: 'points',
            title: 'Points',
            textAlign: 'center',
            type:"num", 
            autoHide: false,
            template:function(t){ 
                var points = t.points ? currencyFormatter.format(t.points) : 0
                if(t.type == 'DEBIT')
                {
                    points = '<label class="text-danger">'+points+'</label>';
                }
                if(t.type == 'CREDIT')
                {
                    points = '<label class="text-success">'+points+'</label>';
                }
                return points; 
            }
        },  {
            field: 'previous_points',
            title: 'Previous',
            textAlign: 'center',
            type:"num", 
            template:function(t){ 
                return t.previous_points ? currencyFormatter.format(t.previous_points) : 0; 
            }
        },  {
            field: 'current_points',
            title: 'Current',
            textAlign: 'center',
            type:"num", 
            template:function(t){ 
                return t.current_points ? currencyFormatter.format(t.current_points) : 0; 
            }
        },  {
            field: 'description',
            title: 'Description',
            textAlign: 'center',
            type:"text"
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

$('#submitBtn').on('click', function() {
    var amount = $('#amount').val();
    $('#convertMessage').html('<span class="text-white font-25 font-weight-bold">Convert '+amount+' Loyalty Points into Chips?</span>');
    $('#convertConfirm').modal('show');
});

$('#cancelConverttBtn').on('click', function() {
    $('#convertConfirm').modal('hide');
});

$('#confirmConverttBtn').on('click', function() {
    $( "#loyaltyForm" ).trigger('submit');
    $('#convertConfirm').modal('hide');
});

var validator;
    validator = $( "#loyaltyForm" ).validate({
            rules: {
                amount: {
                    required: true,
                    min: 100
                }
            },
            messages: {
                amount: {
                    required: "Amount is required",
                    max:  '{0} is the minimum amount'
                },
            },
            submitHandler: function (form) {
                var submitBtn = $('#submitBtn');
                
                if (validator.form()) {
                    submitBtn.prop('disabled', true);
                    $('#btn-spinner').removeClass('d-none');
                    var amount = $('#amount').val();
    
                    amount = amount.replace(/[a-z]/ig,'');
                    amount = amount.replace(/\,/g,'');
                    amount = parseFloat(amount);
    
                    $.ajax({
                        url: '/loyalty-transactions/convert',
                        type: 'post',
                        data: { 
                                _csrfToken:_csrfToken
                            },
                        success: function(result) {
                        
                            var obj = jQuery.parseJSON(result);
                            if(obj.result == 'OK') {
                                $('#amount').val(0);
                                toastr["success"](obj.message);
                                $('#dialog-title-success').text('Success');
                                datatable.reload();
                            } else {
                                toastr["error"](obj.message);
                            }
                            submitBtn.prop('disabled', false);
                            $('#btn-spinner').addClass('d-none');
                        }
                    });
                }
                
            }
        });

  