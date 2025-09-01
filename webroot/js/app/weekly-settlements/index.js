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
                url: '/weekly-settlements/ajax-index',
                // sample custom headers
                headers: {'X-CSRF-Token': _csrfToken},
                // map: function(raw) {
                //     // sample data mapping
                //     var dataSet = raw;
                //     if (typeof raw.data !== 'undefined') {
                //         dataSet = raw.data;
                //     }
                //     return dataSet;
                // },
                //data: { _csrfToken: _csrfToken },
            },
        },
        pageSize: 10,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        saveState: {
            cookie: false,
            webstorage: false
        },
    },

    // layout definition
    layout: {
        scroll: true,
        footer: false,
    },
    extensions: {
        checkbox: {
            vars: {
            selectedAllRows: 'selectedAllRows',
            requestIds: 'requestIds',
            rowIds: 'meta.rowIds',
            },
        },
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
            field: 'week_range',
            title: 'Week',
            sortable: 'asc',
            type: 'datetime',
            format: 'MM/DD/YYYY',
            textAlign: 'center',
            template:function(t){ 
                return moment(t.week_start_date).tz("America/Los_Angeles").format('DD/MM/YYYY')+' - '+moment(t.week_end_date).tz("America/Los_Angeles").format('DD/MM/YYYY');
            }
        },  {
            field: 'settlement_date',
            title: 'Settlement Date',
            sortable: 'asc',
            type: 'datetime',
            format: 'MM/DD/YYYY',
            textAlign: 'center',
            template:function(t){ 
                return moment(t.settlement_date).tz("America/Los_Angeles").format('DD/MM/YYYY');
            }
        },  {
            field: 'advance_load_total',
            title: 'Advance Load',
            textAlign: 'center',
            type:"text", 
            template:function(t){ 
                return currencyFormatter.format(t.advance_load_total); 
            }
        },  {
            field: 'total_player_wallet',
            title: 'Player Wallet',
            textAlign: 'center',
            type:"text", 
            template:function(t){ 
                return currencyFormatter.format(t.total_player_wallet); 
            }
        },  {
            field: 'final_advance_load',
            title: 'Total Advance',
            textAlign: 'center',
            type:"text", 
            autoHide: false,
            template:function(t){ 
                return currencyFormatter.format(t.final_advance_load); 
            }
        },  {
            field: 'payout_total',
            title: 'Payout Load',
            textAlign: 'center',
            type:"text", 
            autoHide: false,
            template:function(t){ 
                return currencyFormatter.format(t.payout_total); 
            }
        },  {
            field: 'status',
            title: 'Status',
            textAlign: 'center',
            autoHide: false,
            template: function(row) {
                var status = {
                    'SETTLED': {'title': 'SETTLED', 'class': 'badge-success'},
                    'UNSETTLED': {'title': 'UNSETTLED', 'class': 'badge-danger'},
                    'IN-PROCESS': {'title': 'IN-PROCESS', 'class': 'badge-warning'},
                    '': {'title': '', 'class': ' badge-secondary'},
                };
 
                return '<span class="badge badge-status ' + status[row.status].class + '">' + status[row.status].title + '</span>';
            },
        }
    ],

});

// datatable.on("kt-datatable--on-click-checkbox kt-datatable--on-layout-updated", function(e, args) {
//     var ids = datatable.checkbox().getSelectedId();
//     if(ids.length)
//     {
//         $('#loadPlayerBtn').prop('disabled', false);
//     } else {
//         $('#loadPlayerBtn').prop('disabled', true);
//     }
// });




$('#date-from').on('change', function() {
    datatable.search($(this).val(), 'date_from');
});

$('#date-to').on('change', function() {
    datatable.search($(this).val(), 'date_to');
});

$('#status').on('change', function() {
    datatable.search($(this).val(), 'status');
});
