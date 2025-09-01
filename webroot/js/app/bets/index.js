var betDatatable = $('#betDt').KTDatatable({
    // datasource definition
    data: {
        type: 'remote',
        source: {
            read: {
                url: '/bets/ajax-index',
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
                params: { _csrfToken: _csrfToken, event_id: $('#events').val() },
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
        input: $('#bet-general-search'),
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
            field: 'wager_number',
            title: 'Wager #',
            textAlign: 'center'
        },  {
           
            field: 'fight_no',
            title: 'Fight',
            textAlign: 'center'
        },  {
            field: 'side',
            title: 'Side',
            textAlign: 'center',
            type:"text",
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
            field: 'winning',
            title: 'Winning',
            textAlign: 'center',
            type:"num", 
            template:function(t){ 
                return t.winning ? currencyFormatter.format(t.winning) : 0; 
            }
     
        },  {
            field: 'pay_out',
            title: 'Pay Out',
            textAlign: 'center',
            type:"num", 
            template:function(t){ 
                return t.pay_out ? currencyFormatter.format(t.pay_out) : 0; 
            }
        },  {
            field: 'declaration',
            title: 'Declaration',
            textAlign: 'center',
            type:"text",
        },  {
            field: 'result',
            title: 'Result',
            textAlign: 'center',
            type:"text",
            autoHide: false,
        },
        
    ],

});

// $('#bet-date-from').on('change', function() {
//     betDatatable.search($(this).val(), 'date_from');
// });

// $('#bet-date-to').on('change', function() {
//     betDatatable.search($(this).val(), 'date_to');
// });

$('#events').on('change', function() {
    betDatatable.search($(this).val(), 'event_id');
});


$('#betTab').on('click', function(){
    betDatatable.reload();
});

