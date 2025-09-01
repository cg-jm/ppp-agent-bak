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
                url: '/players/ajax-agent-players',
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
                params: { agent_id: $('#agent-id').val() },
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
            autoHide: false,
        	sortable: false,
        	template: function(row) {
        		return '<a href="/players/profile/'+row.id+'" class="btn btn-sm btn-danger edit-btn"><span class="fas fa-external-link-square-alt"></span> &nbsp; DETAILS</a>';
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
            type:"text",
        },  {
        
            field: 'credits',
            title: 'Credits',
            textAlign: 'center',
            type:"num", 
            autoHide: false,
            template:function(t){ 
                return currencyFormatter.format(t.credits); 
            }
        },  {
            field: 'name',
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
     
            field: 'status',
            title: 'Status',
            textAlign: 'center',
            // callback function support for column rendering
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

$('#type').on('change', function() {
    datatable.search($(this).val(), 'type');
});

// $('#imageBtn').on('click', function() {
//     $('#screenshot').trigger('click');
// });

 


