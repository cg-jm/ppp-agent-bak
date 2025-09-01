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
                params: { _csrfToken: _csrfToken, player_id: $('#player-id').val() },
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
            field: 'fight_no',
            title: 'Fight #',
            textAlign: 'center',
            autoHide: false,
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
                return currencyFormatter.format(t.amount); 
            }
     
        },  {
            field: 'winning',
            title: 'Winning',
            textAlign: 'center',
            type:"num", 
            template:function(t){ 
                return currencyFormatter.format(t.winning); 
            }
     
        },  {
            field: 'pay_out',
            title: 'Pay Out',
            textAlign: 'center',
            type:"num", 
            autoHide: false,
            template:function(t){ 
                return currencyFormatter.format(t.pay_out); 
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
        },
        
    ],

});


$('#events').on('change', function() {
    betDatatable.search($(this).val(), 'event_id');
});