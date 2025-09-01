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
                url: '/players/ajax-index',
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
    responsive: true,
    pagination: true,

    search: {
        input: $('#general-search'),
    },
    
    // columns definition
    columns: [
        {
            field: 'id',
        	title: '',
        	textAlign: 'center',
        	sortable: false,
            autoHide: false,
            selector: true,
            selector: {
                class: 'checkbox-inline'
            },
        	// template: function(row) {
        	// 	return '<label class="checkbox checkbox-lg checkbox-inline"><input type="checkbox" value="'+row.id+'" data-id="'+row.id+'"><span></span></label>';
        	// },
        }, {
        	field: 'action',
        	title: 'Action',
        	textAlign: 'center',
        	sortable: false,
        	template: function(row) {
        		return '<a href="javascript:void(0);"' +
                        ' data-id="'+row.id+'" data-account_no="'+row.account_no+'" data-username="'+row.username+'"'+ 
                        ' data-daily_limit="'+row.daily_bet_limit+'"'+ 
                        //' data-weekly_limit="'+row.weekly_bet_limit+'"'+ 
                        ' data-daily_win_limit="'+row.daily_win_limit+'" data-weekly_win_limit="'+row.weekly_win_limit+'"'+ 
                        ' data-daily_loss_limit="'+row.daily_loss_limit+'" data-weekly_loss_limit="'+row.weekly_loss_limit+'"'+ 
                        ' data-status="'+row.status+'" class="btn btn-sm btn-primary edit-btn mt-1"><span class="fas fa-edit"></span> &nbsp; EDIT</a>';
        	},
        }, {
        //     field: 'account_no',
        //     title: 'Account #',
        //     sortable: 'desc',
        //     type: 'num',
        //     textAlign: 'center',
        // },  {
            field: 'username',
            title: 'Username',
            textAlign: 'center',
            type:"text",
            autoHide: false,
        },  {
            field: 'credits',
            title: 'Credits',
            textAlign: 'center',
            type:"text", 
            autoHide: false,
            template:function(t){ 
                return currencyFormatter.format(t.credits); 
            }
        },  {
     
            field: 'status',
            title: 'Status',
            textAlign: 'center',
            // callback function support for column rendering
            template: function(row) {
                var status = {
                    'ACTIVE': {'title': 'ACTIVE', 'class': 'badge-success'},
                    'PENDING': {'title': 'PENDING', 'class': 'badge-warning'},
                    'INACTIVE': {'title': 'INACTIVE', 'class': 'badge-danger'},
                    '': {'title': '', 'class': ' kt-badge--warning'},
                };
 
                return '<span class="badge badge-status ' + status[row.status].class + '">' + status[row.status].title + '</span>';
            },
        
        },  {
            field: 'daily_bet_limit',
            title: 'Fight Wager Limit',
            textAlign: 'center',
            type:"text", 
            template:function(t){ 
                return currencyFormatter.format(t.daily_bet_limit); 
            }
        // },  {
        //     field: 'weekly_bet_limit',
        //     title: 'Weekly Bet Limit',
        //     textAlign: 'center',
        //     type:"text", 
        //     template:function(t){ 
        //         return currencyFormatter.format(t.weekly_bet_limit); 
        //     }
        },  {
            field: 'daily_win_limit',
            title: 'Daily Win Limit',
            textAlign: 'center',
            type:"text", 
            template:function(t){ 
                return currencyFormatter.format(t.daily_win_limit); 
            }
        },  {
            field: 'weekly_win_limit',
            title: 'Weekly Win Limit',
            textAlign: 'center',
            type:"text", 
            template:function(t){ 
                return currencyFormatter.format(t.weekly_win_limit); 
            }
        },  {
            field: 'daily_loss_limit',
            title: 'Daily Loss Limit',
            textAlign: 'center',
            type:"text", 
            template:function(t){ 
                return currencyFormatter.format(t.daily_loss_limit); 
            }
        },  {
            field: 'weekly_loss_limit',
            title: 'Weekly Loss Limit',
            textAlign: 'center',
            type:"text", 
            template:function(t){ 
                return currencyFormatter.format(t.weekly_loss_limit); 
            }
            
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
        },  {
            field: 'first_name',
            title: 'First Name',
            textAlign: 'center',
            type:"text"
        },  {
            field: 'last_name',
            title: 'Last Name',
            textAlign: 'center',
            type:"text"
        },  {
            field: 'mobile',
            title: 'Mobile',
            textAlign: 'center',
            type:"text"
        },  {
            field: 'email',
            title: 'Email',
            textAlign: 'center',
            type:"text"
        
        }
    ],

});

datatable.on("kt-datatable--on-click-checkbox kt-datatable--on-layout-updated", function(e, args) {
    var ids = datatable.checkbox().getSelectedId();
    if(ids.length)
    {
        $('#batchUpdatePlayerBtn').prop('disabled', false);
        $('#selectedText').text(ids.length+' player record selected.');
    } else {
        $('#batchUpdatePlayerBtn').prop('disabled', true);
        $('#selectedText').text('');
    }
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


var playerId = 0;
$(document).on('click', '.edit-btn', function(){
    playerId = $(this).data('id');
    var username  = $(this).data('username');
    var accountNo = $(this).data('account_no');
    var status = $(this).data('status');
    var dailyBetLimit = $(this).data('daily_limit');
    // var weeklyBetLimit = $(this).data('weekly_limit');
    var dailyWinLimit = $(this).data('daily_win_limit');
    var weeklyWinLimit = $(this).data('weekly_win_limit');
    var dailyLossLimit = $(this).data('daily_loss_limit');
    var weeklyLossLimit = $(this).data('weekly_loss_limit');
    $('#m-username').val(username);
    $('#m-account').val(accountNo);
    $('#m-daily-bet-limit').val(dailyBetLimit);
    // $('#m-weekly-bet-limit').val(weeklyBetLimit);
    $('#m-daily-win-limit').val(dailyWinLimit);
    $('#m-weekly-win-limit').val(weeklyWinLimit);
    $('#m-daily-loss-limit').val(dailyLossLimit);
    $('#m-weekly-loss-limit').val(weeklyLossLimit);
    if(status == 'PENDING')
    {
        status = 'ACTIVE';
    }
    $('#m-status').val(status);
    $('#updateModal').modal('show');
});

$(document).on('click', '#updatePlayerBtn', function(){
    var thisBtn = $(this);
    runSpinner(thisBtn, 'SUBMIT');
    var dailyBetLimit = $('#m-daily-bet-limit').val();
    // var weeklyBetLimit = $('#m-weekly-bet-limit').val();
    var dailyWinLimit = $('#m-daily-win-limit').val();
    var weeklyWinLimit = $('#m-weekly-win-limit').val();
    var dailyLossLimit = $('#m-daily-loss-limit').val();
    var weeklyLossLimit = $('#m-weekly-loss-limit').val();
    var status = $('#m-status').val();
    $.ajax({
        url: '/players/ajax-update-status',
        type: 'post',
        data: { _csrfToken:_csrfToken, 
                player_id:playerId, 
                daily_bet_limit:dailyBetLimit, 
                // weekly_bet_limit:weeklyBetLimit, 
                daily_win_limit:dailyWinLimit, 
                weekly_win_limit:weeklyWinLimit, 
                daily_loss_limit:dailyLossLimit, 
                weekly_loss_limit:weeklyLossLimit, 
                status:status 
            },
        success: function(result) {
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') {
                toastr["success"](obj.message);
                $('#updateModal').modal('hide');
                datatable.reload();
            } else {
                toastr["error"](obj.message);
            }
            stopSpinner(thisBtn, 'SUBMIT');
        }
    });
});

$(document).on('click', '#updateBatchPlayerBtn', function(){
    var thisBtn = $(this);
    runSpinner(thisBtn, 'SUBMIT');
    var ids = datatable.checkbox().getSelectedId();
    var selectedPlayerIds = '';
    for (var i = 0; i < ids.length; i++) {
        selectedPlayerIds += ','+ids[i];
    }
    var updateDailyLimit = 0;
    // var updateWeeklyLimit = 0;
    var updateDWinLimit = 0;
    var updateWWinLimit = 0;
    var updateDLossLimit = 0;
    var updateWLossLimit = 0;
    var updateStatus = 0;
    if( $('#select-daily-limit').is(':checked') )
    {
        updateDailyLimit = 1;
    }
    // if( $('#select-weekly-limit').is(':checked') )
    // {
    //     updateWeeklyLimit = 1;
    // }
    if( $('#select-d-win-limit').is(':checked') )
    {
        updateDWinLimit = 1;
    }
    if( $('#select-w-win-limit').is(':checked') )
    {
        updateWWinLimit = 1;
    }
    if( $('#select-d-loss-limit').is(':checked') )
    {
        updateDLossLimit = 1;
    }
    if( $('#select-w-loss-limit').is(':checked') )
    {
        updateWLossLimit = 1;
    }
    if( $('#select-status').is(':checked') )
    {
        updateStatus = 1;
    }

     //updateWeeklyLimit == 0 && 
    if( updateDailyLimit == 0 && updateDWinLimit == 0 && updateWWinLimit == 0 && updateDLossLimit == 0 && updateWLossLimit == 0 && updateStatus == 0)
    {
        toastr["error"]('Please select field to update');
        return;
    }
    var dailyBetLimit = $('#b-daily-bet-limit').val();
    // var weeklyBetLimit = $('#b-weekly-bet-limit').val();
    var dailyWinLimit = $('#b-daily-win-limit').val();
    var weeklyWinLimit = $('#b-weekly-win-limit').val();
    var dailyLossLimit = $('#b-daily-loss-limit').val();
    var weeklyLossLimit = $('#b-weekly-loss-limit').val();
    var status = $('#b-status').val();
    $.ajax({
        url: '/players/ajax-batch-update',
        type: 'post',
        data: { _csrfToken:_csrfToken, 
                daily_bet_limit:dailyBetLimit, 
                // weekly_bet_limit:weeklyBetLimit, 
                daily_win_limit:dailyWinLimit, 
                weekly_win_limit:weeklyWinLimit, 
                daily_loss_limit:dailyLossLimit, 
                weekly_loss_limit:weeklyLossLimit, 
                status:status, update_status:updateStatus, 
                update_daily_limit:updateDailyLimit, 
                // update_weekly_limit:updateWeeklyLimit, 
                update_d_win_limit:updateDWinLimit, 
                update_w_win_limit:updateWWinLimit, 
                update_d_loss_limit:updateDLossLimit, 
                update_w_loss_limit:updateWLossLimit, 
                selected:selectedPlayerIds },
        success: function(result) {
        
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') {
                toastr["success"](obj.message);
                $('#batchUpdateModal').modal('hide');
                datatable.reload();
                $('#b-daily-bet-limit').val('0');
                //$('#b-weekly-bet-limit').val('0');
                $('#b-status').val('ACTIVE');
                $('#select-limit').prop('checked', true);
                $('#select-status').prop('checked', true);
            } else {
                toastr["error"](obj.message);
            }
            stopSpinner(thisBtn, 'SUBMIT');
        }
    });

});

$(document).on('change', '#select-limit', function(){
    if( $('#select-limit').is(':checked') )
    {
        $('#b-daily-bet-limit').prop('disabled', false).prop('readonly', false);
    } else {
        $('#b-daily-bet-limit').prop('disabled', true).prop('readonly', true).val('0');
    }
});


// $(document).on('change', '#select-weekly-limit', function(){
//     if( $('#select-weekly-limit').is(':checked') )
//     {
//         $('#b-weekly-bet-limit').prop('disabled', false).prop('readonly', false);
//     } else {
//         $('#b-weekly-bet-limit').prop('disabled', true).prop('readonly', true).val('0');
//     }
// });
$(document).on('change', '#select-status', function(){
    if( $('#select-status').is(':checked') )
    {
        $('#b-status').prop('disabled', false).prop('readonly', false).val('ACTIVE');
    } else {
        $('#b-status').prop('disabled', true).prop('readonly', true).val('');
    }
});



$('#batchUpdatePlayerBtn').on('click', function(){

    var ids = datatable.checkbox().getSelectedId();
    if(ids.length == 0)
    {
        toastr["error"]('No player selected');
        return;
    }
    $('#batchUpdatePlayerForm').trigger('reset');
    $('#update-selected-players').val(ids.length);
    $('#update-selected-players').trigger('change');
    $('#batchUpdateModal').modal('show');
}); 

$('#m-daily-bet-limit, #b-daily-bet-limit, #m-weekly-bet-limit, #b-weekly-bet-limit, #m-daily-win-limit, #b-daily-win-limit, #m-weekly-win-limit, #b-weekly-win-limit, #m-daily-loss-limit, #b-daily-loss-limit, #m-weekly-loss-limit, #b-weekly-loss-limit').on('change', function(){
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


