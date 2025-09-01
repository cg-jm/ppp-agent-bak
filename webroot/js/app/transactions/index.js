var datatable = $('#transactionDt').KTDatatable({
    // datasource definition
    data: {
        type: 'remote',
        source: {
            read: {
                url: '/transactions/ajax-index',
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
            autoHide: false,
            template:function(t){ 
                return moment(t.created).tz("America/Los_Angeles").format('DD/MM/YYYY hh:mm:ss A');
            }
        },  {
            field: 'no',
            title: 'Ticket #',
            textAlign: 'center',
        },  {
            field: 'type',
            title: 'Type',
            textAlign: 'center',
        },  {
            field: 'module',
            title: 'Module',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                var module = '';
                if(t.bet_id)
                {
                    module = 'BETS';
                }
                if(t.loading_id)
                {
                    module = 'LOAD';
                }
                if(t.withdrawal_id)
                {
                    module = 'WITHDRAWAL';
                }

                return module; 
            }
        },  {
            
            field: 'amount',
            title: 'Amount',
            textAlign: 'center',
            type:"num", 
            autoHide: false,
            template:function(t){ 
                var amount = t.amount ? currencyFormatter.format(t.amount) : 0
                if(t.type == 'DEBIT')
                {
                    amount = '<label class="text-danger">'+amount+'</label>';
                }
                if(t.type == 'CREDIT')
                {
                    amount = '<label class="text-success">'+amount+'</label>';
                }
                return amount; 
            }
     
        },  {
            field: 'previous_credit',
            title: 'Previous Credit',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.previous_credit ? currencyFormatter.format(t.previous_credit) : 0; 
            }
        },  {
            field: 'current_credit',
            title: 'Current Credit',
            textAlign: 'center',
            type:"text",
            template:function(t){ 
                return t.current_credit ? currencyFormatter.format(t.current_credit) : 0; 
            }
        },  {
            field: 'description',
            title: 'Details',
            textAlign: 'center'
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

$('#module').on('change', function() {
    datatable.search($(this).val(), 'module');
});

