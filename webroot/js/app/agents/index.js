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
                url: '/agents/ajax-index',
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
        	field: 'action',
        	title: 'Action',
        	textAlign: 'center',
        	sortable: false,
        	template: function(row) {
        		return '<a href="/agents/view/'+row.id+'" class="btn btn-sm btn-danger edit-btn mt-1"><span class="fa fa-eye"></span> &nbsp; VIEW</a> <a href="/agents/edit/'+row.id+'" class="btn btn-sm btn-primary edit-btn mt-1"><span class="fas fa-edit"></span> &nbsp; EDIT</a>';
        	},
        }, {
            field: 'account_no',
            title: 'Account #',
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
            title: 'Created',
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
            field: 'username',
            title: 'Username',
            textAlign: 'center',
            autoHide: false,
            type:"text"
        },  {
        
            field: 'total_loaded',
            title: 'Total Loaded',
            textAlign: 'center',
            type:"text", 
            autoHide: false,
            template:function(t){ 
                var totalLoaded = currencyFormatter.format(t.total_loaded);
                return totalLoaded; 
            }
        },  {
            field: 'commission_credit',
            title: 'Commission',
            textAlign: 'center',
            type:"text", 
            autoHide: false,
            template:function(t){ 
                return currencyFormatter.format(t.commission_credit); 
            }
        },  {
            field: 'first_name',
            title: 'Name',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.first_name+' '+t.last_name; 
            }
        },  {
            field: 'mobile',
            title: 'Mobile',
            textAlign: 'center',
            type:"text"
        },  {
            field: 'email',
            title: 'Email',
            textAlign: 'center',
            type:"text",
        },  {
            field: 'level',
            title: 'Level',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                var levelName = 'MASTER AGENT';
                if(t.level == 2) {
                    levelName = 'AGENT';
                }
                if(t.level == 3) {
                    levelName = 'SUB AGENT';
                }
                return levelName;
            }
        },  {
            field: 'commission_rate',
            title: 'Rate',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                var comRate = t.commission_rate;
                if(comRate == null)
                {
                    comRate = 'No rate assigned';
                } else {
                    comRate = comRate+"%";
                }
                return comRate;
            }
        },  {
     
            field: 'status',
            title: 'Status',
            textAlign: 'center',
            template: function(row) {
                var status = {
                    'ACTIVE': {'title': 'ACTIVE', 'class': 'badge-success'},
                    'PENDING': {'title': 'PENDING', 'class': 'badge-warning'},
                    'INACTIVE': {'title': 'INACTIVE', 'class': 'badge-secondary'},
                    'FOR-APPROVAL': {'title': 'FOR-APPROVAL', 'class': 'badge-info'},
                    'FOR-TRANSFER': {'title': 'FOR-TRANSFER', 'class': 'badge-info'},
                    '': {'title': '', 'class': ' kt-badge--warning'},
                };
                return '<span class="badge ' + status[row.status].class + '">' + status[row.status].title + '</span>';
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

$('#status').on('change', function() {
    datatable.search($(this).val(), 'status');
});

$('#default-agent-status').on('change', function() {
    var status = $(this).val();
    $.ajax({
        url: '/agents/ajax-update-default-agent-status',
        type: 'post',
        data: { _csrfToken:_csrfToken, status:status },
        success: function(result) {
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') {
                toastr["success"](obj.message);
            } else {
                toastr["error"](obj.message);
            }
        }
    });
});


$('#genReport').on('click', function() {
   var thisBtn = $(this);
    thisBtn.prop('disabled', true);
    $('#btnSpinner').removeClass('d-none');
   $.ajax({
        url: '/agents/email-agent-report',
        type: 'post',
        data: { _csrfToken:_csrfToken },
        success: function(result) {
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') {
                toastr["success"](obj.message);
            } else {
                toastr["error"](obj.message);
            }
            thisBtn.prop('disabled', false);
            $('#btnSpinner').addClass('d-none');
        }
    });
});

$('#newAgentBtn').on('click', function(){
    $('#newAgentModal').modal('show');
});

 
var validator;
validator = $( "#newAgentForm" ).validate({
    rules: {
        agent_no: {
            required: true
            //max: $('#players-no').prop('max')
        },
        commission_rate: {
            required: true
        },
        weekly_max_load: {
            required: true
        },
    },
    messages: {
        agent_no: {
            required: 'No. of Agent is required',
            max: 'No. of Agent creation is less than or equal to '+$('#m-no-agents').prop('max')
        },
        weekly_max_load: 'Weekly Max Load is required',
    },
    submitHandler: function (form) {
        var submitBtn = $('#createAgentBtn');
        if (validator.form()) {
            submitBtn.prop('disabled', true);
            var noAgents = $('#m-no-agents').val();
            var weeklyMaxLoad = $('#weekly-max-load').val();
            var status = $('#m-new-status').val();
            var comRate = $('#com-rate').val();
            $.ajax({
                url: '/agents/ajax-batch-create',
                type: 'post',
                data: { _csrfToken:_csrfToken, no:noAgents, max_load_threshold:weeklyMaxLoad, commission_rate:comRate, status:status },
                success: function(result) {
                
                    var obj = jQuery.parseJSON(result);
                    if(obj.result == 'OK') {
                        toastr["success"](obj.message);
                        $('#newAgentModal').modal('hide');
                        datatable.reload();
                        $( "#newAgentForm" ).trigger('reset');
                        $('#listContainer').html(obj.agent_list);
                        $('#agentListModal').modal('show');
                    } else {
                        toastr["error"](obj.message);
                    }
                    submitBtn.prop('disabled', false);
                }
            });
        } 
        
    }
});

$('#max-load-threshold').on('change', function(){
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

$('#copyBtn').on('click tap', function(){
var thisInput = $('#listContainer');
    thisInput.focus();
    thisInput.select();
    document.execCommand("copy");
    toastr["success"]('Copied!');
});

