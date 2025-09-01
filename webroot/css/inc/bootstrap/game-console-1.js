

var side = '';
var currentAmount = 0;
var credits = 0;
var convertedCredits = 0;
var currencyRate = 0;
var playerData = '';

var userData = '';
var playerId = $('#player-id').val();

var eventData = '';

var eventId = $('#event-id').val();

var bettingStatus = 'CLOSE';
var minLoadReq = 0;
var hasActiveBet = 0;

var fightId = '';
var fightNo = '';
var disabledBettingSide = '';

var dacastPlayer  = 0;

var bannerMessage = '';
var username = '';
var currencyDisplay = 'USD';


var notifSound = $("#jplayer_announcement").jPlayer({
    swfPath: "/js/plugins/jplayer/jquery.jplayer",
    wmode: "window"
    });


var winSound = $("#jplayer_win_sound").jPlayer({
    swfPath: "/js/plugins/jplayer/jquery.jplayer",
    wmode: "window"
    });

$('.remove').remove();

function notifSoundPlay() {
    notifSound.jPlayer("setMedia", {mp3:"/notifications/score-interface.wav"});
    notifSound.jPlayer("supplied", "mp3");
    notifSound.jPlayer("play");
}

function winSoundPlay() {
    winSound.jPlayer("setMedia", {mp3:"/notifications/winner.mp3"});
    winSound.jPlayer("supplied", "mp3");
    winSound.jPlayer("play");
}
// notifSoundPlay();
// winSoundPlay();

function is_dacast_initialized(dacastPlayer) {
    var initialized = false;
    if(dacastPlayer) {
        initialized = true;
    }
    return initialized;
}
//toastbox('toast-c-auto');
var playerOther = null;
function loadMediaServer(){
    
    checkInternetConnection();
    if(!rtmp)
    {
        return;
    }

    if (rtmp.indexOf("iframe") >= 0) {
        var iframe = $('<iframe src="'+rtmp+'"  height="288" frameborder="0" webkit-playsinline playsinline scrolling="no" ></iframe>'); //allowfullscreen webkitallowfullscreen mozallowfullscreen oallowfullscreen msallowfullscreen

        iframe.insertBefore('#mediaServer');
        $('#mediaServer').hide();
    } else if (rtmp.indexOf("wowza_player") >= 0) {
        $('#mediaBox').remove();
        // $('#mediaContainer').html(rtmp);
        
    } else {
        //$('#mediaServer').show();
        //console.log(rtmp)
        if($('#mediaServer').length == 0) {
            return;
        }
        if($('#mediaBox').length == 0) {
            return;
        }
        
        playerOther = videojs('#mediaServer', { 
                                                controls: true, 
                                                autoplay: true, 
                                                muted: true,
                                                preload: "auto",
                                                // plugins: {
                                                //     videoJsResolutionSwitcher: {
                                                //       default: 'low', // Default resolution [{Number}, 'low', 'high'],
                                                //     }
                                                //   } 
                                            });

        playerOther.load();

        playerOther.ready(function() {

            playerOther.src({
                src: rtmp,
                type: 'application/x-mpegURL',
                //withCredentials: true
            });

            playerOther.play();

        });

    }

}



$(document).on('click  tap', '.side-select', function()
{
    side = $(this).data('side');
    if(disabledBettingSide == side)
    {
        return;
    }
    if(bettingStatus != 'OPEN')
    {
        toastr["error"]('BETTING IS CLOSED');
        return;
    }
    if(credits <= 0)
    {
        toastr["error"]('You have no credits. Please load.');
        return;
    }
    $('#actionSheet').modal('show');

    
    $('#titleSide').text(side);
    if(side == 'MERON')
    {
        $('.btn-all').removeClass('btn-primary').addClass('btn-red');
        $('.btn-bet').removeClass('btn-primary').addClass('btn-red');
        $( '.btn-amount' ).each(function() {
            var dataAmount = $( this ).data( 'amount' );
            $( this ).prop('src', '/img/chips/'+dataAmount+'_meron.svg');
        });
    }
    if(side == 'WALA')
    {
        $('.btn-all').removeClass('btn-red').addClass('btn-primary');
        $('.btn-bet').removeClass('btn-red').addClass('btn-primary');
        $( '.btn-amount' ).each(function() {
            var dataAmount = $( this ).data( 'amount' );
            $( this ).prop('src', '/img/chips/'+dataAmount+'_wala.svg');
        });
        
    }
});

function preloadAmountBtn()
{
    $( '.btn-amount' ).each(function() {
        var dataAmount = $( this ).data( 'amount' );
        $( this ).prop('src', '/img/chips/'+dataAmount+'_meron.svg');
        $( this ).prop('src', '/img/chips/'+dataAmount+'_wala.svg');
    });
}

preloadAmountBtn();

$(document).on('click tap', '.btn-amount', function()
{
    
    var amount = $(this).data('amount');
    currentAmount = $('#amountInput').val();
    
    if(currentAmount == '')
    {
        currentAmount = 0;
    }
    if(amount == 'all')
    {
        currentAmount = parseFloat(credits);
    } else {
        currentAmount = parseFloat(currentAmount) + parseFloat(amount); 
    }
    $('#amountInput').val(currentAmount.toString().toLocaleString("en"));

});

$(document).on('focus change', '#amountInput', function()
{
    this.value = this.value.replace (/(\.\d\d)\d+|([\d.]*)[^\d.]/, '$1$2');
    var amount =  $(this).val();

    $(this).val(parseFloat($(this).val()).toFixed(2));
    if(amount == 0)
    {
        $('#amountInput').val('');
    }
})

$(document).on('click tap', '#clearBtn', function()
{
    $('#amountInput').val(0);
});

// $(document).on("unfocus change", "#amountInput", function(){
    
// });

$(document).on('click tap', '#betBtn', function()
{   
    checkInternetConnection();
    $('#actionSheet').modal('hide');
    currentAmount = $('#amountInput').val();
    if(side == 'MERON')
    {
        $('#modal-content').removeClass('bg-wala').addClass('bg-meron');
    }
    if(side == 'WALA')
    {
        $('#modal-content').removeClass('bg-meron').addClass('bg-wala');  
    }
    $('#betMessage').html('<span class="text-white font-25 font-weight-bold">Place '+currentAmount.toString().toLocaleString("en")+' to '+side+' SIDE?</span>');
    $('#betConfirm').modal('show');
});

$(document).on('click tap', '#cancelBetBtn', function()
{
    $('#actionSheet').modal('show');
});

$(document).on('click tap', '#confirmBetBtn', function()
{
    checkInternetConnection();
    currentAmount = $('#amountInput').val();
    currentAmount = parseFloat(currentAmount);

    if(isNaN(currentAmount)) {
        $('#betConfirm').modal('hide');
        toastr["error"]('Invalid amount format');
        return;
    }

    $('#amountInput').val(currentAmount);
    if(bettingStatus != 'OPEN')
    {   
        $('#betConfirm').modal('hide');
        toastr["error"]('BETTING IS CLOSED');
        return;
    }

    if(currentAmount == 0)
    {
        $('#betConfirm').modal('hide');
        toastr["error"]('Amount is required to bet');
        return;
    }
    
    if( currentAmount > parseFloat(credits) )
    {
        $('#betConfirm').modal('hide');
        toastr["error"]('No enought funds');
        return;
    }
    $('#confirmBetBtn').prop('disabled', true);
    //toastbox('toast-t-tap-primary');
    $.ajax({
        url: '/bets/add',
        type: 'post',
        data: { _csrfToken:_csrfToken, amount: currentAmount, event_id:eventId, fight_id:fightId, side:side },
        error: function() {
            toastr["error"]("Your session has bee expired. Please re-login.");
                setTimeout(function(){
                location.reload();
            }, 3000);
        },
        success: function(result) {
        
            try {
                var obj = jQuery.parseJSON(result);
                if(obj.result == 'OK') {
                    getBettingTable();
                    activeBets();
                    credits = obj.credits;
                    getPlayerData();
                    $('#amountInput').val(0);
                } else {
                    
                    toastr["error"](obj.message);
                }
                $('#confirmBetBtn').prop('disabled', false);
                $('.close-placing-btn').trigger('click');
            } catch(error) {
                toastr["error"]("Your session has bee expired. Please re-login.");
                    setTimeout(function(){
                    location.reload();
                }, 3000);
            } 
        }
    });

    $('#betConfirm').modal('hide');
});


function checkActiveBet()
{
    if(fightId == 0)
    {
        return;
    }
    $.ajax({
        url: '/bets/has-active-bet',
        type: 'post',
        data: { _csrfToken:_csrfToken, event_id:eventId, fight_id:fightId },
        success: function(result) {
        
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') {
                credits = obj.credits;
                hasActiveBet = obj.hasActiveBet;
                if(parseFloat(credits) < parseFloat(minLoadReq) && hasActiveBet == 0 ) {
                    $('#video-message').removeClass('d-none');
                    $('#video-message').text('Minimum load of '+currencyFormatter.format(minLoadReq)+' is required to watch on this event.');
                    $('#mediaBox').addClass('d-none');
                    playerOther.pause();
                } else {
                    $('#video-message').addClass('d-none');
                    $('#mediaBox').removeClass('d-none');
                    playerOther.play();
                }

            } else {
                toastr["error"]('Need to swipe down to update your data');
            }
        }
    });
}


function getPlayerData()
{
    $.ajax({
        url: '/players/player-data',
        type: 'post',
        data: { _csrfToken:_csrfToken},
        success: function(result) {
        
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') {
                playerData = obj.player;
                credits = obj.credits;
                convertedCredits = obj.converted_credits;
                username = playerData.username;
                currencyDisplay = playerData.currency_display ? playerData.currency_display : 'USD';
                currencyRate = obj.currency_rate;
                console.log(currencyDisplay)
                $('.player-credits').html(currencyFormatter.format(credits));
                var playerCreditsGame = "<div class='col-12 lh-1'>CHIPS "+currencyFormatter.format(credits)+"</div>";
                if(currencyDisplay)
                {
                    playerCreditsGame += "<div class='col-12 lh-1 font-14 pb-1'> "+currencyDisplay+' '+convertedCredits+"</div>";
                }
                $('.player-credits-game').html(playerCreditsGame);

                //checkActiveBet();

            } else {
                toastr["error"]('Need to swipe down to update your data');
            }
        }
    });
}

var vidCtr = 0;
function getEventData()
{ 
    $.ajax({
        url: '/events/data',
        type: 'post',
        data: { _csrfToken:_csrfToken, id:eventId },
        success: function(result) {
        
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') {
                eventData = obj.event;
                //bettingStatus = eventData.betting_status;
                minLoadReq = eventData.minimum_load;
                //updateBettingStatusDisplay(bettingStatus);
                bannerMessage = eventData.banner_message;
                displayBannerMessage();
                rtmp = eventData.media_server.stream_url;
                //loadMediaServer();
                checkActiveBet();
                
            } else {
                toastr["error"]('Need to swipe down to update your data');
            }
        }
    });
}

function displayBannerMessage()
{
    clearInterval(interval);
    $('#bannerMessage').removeClass('last-call');
    $('#bannerMessage').text(bannerMessage);
    $('#bannerMessage').marquee({duration: 12000});
}

function updateBettingStatusDisplay(bettingStatus)
{
    var badgeColor = 'kt-badge--warning';
    var textColor = 'text-warning';
    var statusIcon = 'fa-exclamation';
    var borderColor = '2px #ffc107 solid';
    var statusDisplay = bettingStatus;
    if(bettingStatus == 'OPEN')
    {
        badgeColor = 'kt-badge--success';
        textColor = 'text-success';
        statusIcon = 'fa-check';
        borderColor = '2px #28a745 solid';
        $('#bettingStatusText').removeClass('bg-danger');
        $('#bettingStatusText').addClass('bg-success');
    }

    if(bettingStatus == 'CLOSED')
    {
        badgeColor = 'kt-badge--danger';
        textColor = 'text-danger';
        statusIcon = 'fa-times';
        borderColor = '2px #dc3545 solid';   
        $('#bettingStatusText').removeClass('bg-success');
        $('#bettingStatusText').addClass('bg-danger');
        $('#walaEntryDiv').removeClass("pulse-wala");
        $('#meronEntryDiv').removeClass("pulse-meron");
    }

    var statusText = statusDisplay+' FOR BETTING';
    if(fightNo)
    {
        statusText = 'FIGHT #'+fightNo+' IS '+statusText;
    }
    if(bettingStatus == 'INACTIVE')
    {
        statusText = 'STANDBY FOR THE NEXT FIGHT' ; 
        $('#bettingStatusText').removeClass('bg-success');
        $('#bettingStatusText').addClass('bg-danger');
        $('#walaEntryDiv').removeClass("pulse-wala");
        $('#meronEntryDiv').removeClass("pulse-meron");
    }
    
    notifSoundPlay();
    $('#bettingStatusText').text(statusText);
    flashStatus('#bettingStatusText');
}

function updateFinished(message)
{
    $('#bettingStatusText').removeClass('bg-success');
    $('#bettingStatusText').addClass('bg-danger');
    notifSoundPlay();
    $('#bettingStatusText').text(message);
    flashStatus('#bettingStatusText');
}


var interval = null;
var isLastCall = 0;
function flashStatus(elem) {
    $(elem).fadeIn('slow');
   // notification_play();
   isLastCall = 0;
    interval =  setInterval(function(){
        $( elem).fadeOut('slow');
        $( elem ).fadeIn('slow');
    }, 1000);
    setTimeout(function(){
        clearInterval(interval);
        $(elem).fadeIn('slow');
    }, 5000);
}

function flashLastCall(elem) {
    isLastCall = 1;
    $(elem).fadeIn('slow');
    $(elem).addClass('last-call');
    interval =  setInterval(function(){
        if(isLastCall)
        {
            $( elem).fadeOut('slow');
            $( elem ).fadeIn('slow');
        }
    }, 1000);
}

function getFightData()
{
    $.ajax({
        url: '/fights/data',
        type: 'post',
        data: { _csrfToken:_csrfToken, event_id:eventId },
        success: function(result) {
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') { 
                var fightData = obj.fight;
                fightId = fightData.id;
                fightNo = fightData.no;
                bettingStatus = fightData.betting_status;
                disabledBettingSide = fightData.disabled_side;
                updateBettingStatusDisplay(bettingStatus);
                var meronEntryName = fightData.meron_entry_name ? fightData.meron_entry_name : 'MERON';
                var walaEntryName = fightData.wala_entry_name ? fightData.wala_entry_name : 'WALA';
                updateEntryName(meronEntryName, walaEntryName);
                getBettingTable();
                activeBets();
                
            } else {
                toastr["error"]('No Active fight');
                updateEntryName('MERON', 'WALA');
            }
            return fightId;
        }
    });
}

function updateEntryName(nameMeron, nameWala)
{
    $('#meronEntryName').text(nameMeron);
    $('#walaEntryName').text(nameWala);
}


function disableBettingBtn(disabledBettingSide)
{
    $('button.side-select [data-side='+disabledBettingSide+']').attr('disabled', true);
}

var betTableReloaded = 0;
var hasBetTableRequest = 0;
function startBetTableCounter()
{
    setTimeout(
        function() 
        {
            betTableReloaded = 0;
            if(hasBetTableRequest)
            {
                getBettingTable();
            }
        }, 8000);

}


function getBettingTable()
{
    
    $.ajax({
        method: "POST",
        url: '/bets/betting-table',
        data: { _csrfToken:_csrfToken, event_id:eventId, fight_id:fightId }
      })
    .done(function( result ) {
        var obj = jQuery.parseJSON(result);
        if(obj.result == 'OK') {
            $('#meronOdds').text('0');
            $('#walaOdds').text('0');
            $('#meronAmount').text('0');
            $('#walaAmount').text('0');
            $('#playerMeronBet').text('0');
            $('#playerWalaBet').text('0');
            $('#meronPayout').text( '0' );
            $('#walaPayout').text( '0');

            if( obj.meron_odds || obj.wala_odds )
            {
                $('#meronOdds').text(obj.meron_odds);
                $('#walaOdds').text(obj.wala_odds);
                $('#oddsRow').removeClass('d-none');
                var meronPayout = parseFloat(obj.meron_odds) * parseFloat(obj.player_meron_amount);
                var walaPayout = parseFloat(obj.wala_odds) * parseFloat(obj.player_wala_amount);
                
                if(currencyRate)
                {
                    var meronPayoutC = meronPayout * parseFloat(currencyRate);
                    var walaPayoutC = walaPayout * parseFloat(currencyRate);
                    $('#payoutMRate').html(currencyDisplay+' '+currencyFormatter.format(meronPayoutC.toString()));
                    $('#payoutWRate').html(currencyDisplay+' '+currencyFormatter.format(walaPayoutC.toString()));
                }
                $('#meronPayout').text( currencyFormatter.format(meronPayout.toString()) );
                $('#walaPayout').text( currencyFormatter.format(walaPayout.toString()) );

                if( parseFloat(obj.meron_amount) > parseFloat(obj.wala_amount) )
                {
                    $('#meronEntryDiv').addClass("pulse-meron");
                    $('#walaEntryDiv').removeClass("pulse-wala");
                }

                
                if( parseFloat(obj.meron_amount) < parseFloat(obj.wala_amount) )
                {
                    $('#walaEntryDiv').addClass("pulse-wala");
                    $('#meronEntryDiv').removeClass("pulse-meron");
                }

                if( parseFloat(obj.meron_amount) == parseFloat(obj.wala_amount) )
                {
                    $('#walaEntryDiv').removeClass("pulse-wala");
                    $('#meronEntryDiv').removeClass("pulse-meron");
                }

            } else {
                $('#meronOdds').text(0);
                $('#walaOdds').text(0);
                $('#oddsRow').addClass('d-none');
            }
            

            
            
            $('#meronAmount').text(currencyFormatter.format(obj.meron_amount));
            $('#walaAmount').text(currencyFormatter.format(obj.wala_amount));
            $('#playerMeronBet').text(currencyFormatter.format(obj.player_meron_amount));
            $('#playerWalaBet').text(currencyFormatter.format(obj.player_wala_amount));

            if(currencyRate)
            {
                var meronC = obj.meron_amount * parseFloat(currencyRate);
                var walaC = obj.wala_amount * parseFloat(currencyRate);
                $('#meronTRate').html(currencyDisplay+' '+currencyFormatter.format(meronC.toString()));
                $('#walaTRate').html(currencyDisplay+' '+currencyFormatter.format(walaC.toString()));
                
                var payoutMRate = obj.player_meron_amount * parseFloat(currencyRate);
                var payoutWRate = obj.player_wala_amount * parseFloat(currencyRate);
                $('#playerMRate').html(currencyDisplay+' '+currencyFormatter.format(payoutMRate.toString()));
                $('#playerWRate').html(currencyDisplay+' '+currencyFormatter.format(payoutWRate.toString()));
            }

        }
     });
}

function updateBettingTable(data)
{   
    if( data.meron_odds || data.wala_odds )
    {
        $('#meronOdds').text(data.meron_odds);
        $('#walaOdds').text(data.wala_odds);
        $('#oddsRow').removeClass('d-none');

        var playerMeronBet = $('#playerMeronBet').text();
        var playerWalaBet = $('#playerWalaBet').text();
        playerMeronBet = playerMeronBet.replace('$', '');
        playerMeronBet = playerMeronBet.replace(',', '');

        playerWalaBet = playerWalaBet.replace('$', '');
        playerWalaBet = playerWalaBet.replace(',', '');

        var meronPayout = parseFloat(data.meron_odds) * parseFloat(playerMeronBet);
        var walaPayout = parseFloat(data.wala_odds) * parseFloat(playerWalaBet);
        $('#meronPayout').text( currencyFormatter.format(meronPayout.toString()) );
        $('#walaPayout').text( currencyFormatter.format(walaPayout.toString()) );

        
        if(currencyRate)
        {
            var meronPayoutC = meronPayout * parseFloat(currencyRate);
            var walaPayoutC = walaPayout * parseFloat(currencyRate);
            $('#payoutMRate').html(currencyDisplay+' '+currencyFormatter.format(meronPayoutC.toString()));
            $('#payoutWRate').html(currencyDisplay+' '+currencyFormatter.format(walaPayoutC.toString()));
        }
        

        if( parseFloat(data.meron_amount) > parseFloat(data.wala_amount) )
        {
            $('#meronEntryDiv').addClass("pulse-meron");
            $('#walaEntryDiv').removeClass("pulse-wala");
        }

        if( parseFloat(data.meron_amount) < parseFloat(data.wala_amount) )
        {
            $('#walaEntryDiv').addClass("pulse-wala");
            $('#meronEntryDiv').removeClass("pulse-meron");
        }

        if( parseFloat(data.meron_amount) == parseFloat(data.wala_amount) )
        {
            $('#walaEntryDiv').removeClass("pulse-wala");
            $('#meronEntryDiv').removeClass("pulse-meron");
        }

        if(bettingStatus == 'CLOSED')
        {
            $('#walaEntryDiv').removeClass("pulse-wala");
            $('#meronEntryDiv').removeClass("pulse-meron");
        }

    } else {
        $('#meronOdds').text(0);
        $('#walaOdds').text(0);
        $('#oddsRow').addClass('d-none');
    }
    
    $('#meronAmount').text(currencyFormatter.format(data.meron_amount));
    $('#walaAmount').text(currencyFormatter.format(data.wala_amount));

    if(currencyRate)
    {
        var meronC = data.meron_amount * parseFloat(currencyRate);
        var walaC = data.wala_amount * parseFloat(currencyRate);
        $('#meronTRate').html(currencyDisplay+' '+currencyFormatter.format(meronC.toString()));
        $('#walaTRate').html(currencyDisplay+' '+currencyFormatter.format(walaC.toString()));
    }
}

function clearBettingTable()
{   
    $('#meronOdds').text(0);
    $('#walaOdds').text(0);
    $('#oddsRow').addClass('d-none');
    $('#meronAmount').text('0.00');
    $('#walaAmount').text('0.00');
    $('#playerMeronBet').text('0.00');
    $('#playerWalaBet').text('0.00');
    $('#meronPayout').text('0.00');
    $('#walaPayout').text('0.00'); 
    $('#meronEntryDiv').removeClass("pulse-meron");
    $('#walaEntryDiv').removeClass("pulse-wala");
}



// function fightResults()
// {
//     $( "#fightResultsA" ).load( '/fights/fight-results', { _csrfToken:_csrfToken, event_id:eventId } );
//     $('#fightResultsA').scrollLeft( 5000 );
//     setTimeout(
//         function() 
//         {
//             $('#fightResultsA').scrollLeft( 5000 );
//         }, 3000
//     );
// }

function fightResults()
{
    $.ajax({
        url: '/fights/fight-results',
        type: 'post',
        data: { _csrfToken:_csrfToken, event_id:eventId },
        success: function(result) {
            var obj = jQuery.parseJSON(result);
            if(obj.result == 'OK') { 
                var bacarat = obj.bacarat;
                var defaultData = obj.default_data;
                var fightResultADOM = '';
                var fightResultBDOM = '';
                var scrollLeftCount = 50;
                $('.meron-legend').text(obj.meron);
                $('.wala-legend').text(obj.wala);
                $('.cancel-legend').text(obj.cancel);
                $('.draw-legend').text(obj.draw);
                if(bacarat[0] == '') { 
                    fightResultADOM = '<table class="table table-bordered fight-box" style="width:10%;">';
                    for (tr = 0; tr < 6; tr++) {
                        fightResultADOM += '<tr>';
                        for (i = 0; i < 8; i++) {
                            fightResultADOM += '<td class=""><span class="badge"> &nbsp; &nbsp; &nbsp; </span></td>';
                            scrollLeftCount += 5;
                        }
                        fightResultADOM += '</tr>';
                       
                    }
                    fightResultADOM += '</table>';
                } else {
                    fightResultADOM = '<table class="table table-bordered fight-box" style="width:10%;">';
                    var row = 0;
                   
                    var remainingRow = 0;
                    $.each(bacarat, function(i, data) {
                        hasBadge = false;
                        var tempR = '';
                        var currentCol = 0;
                        tempR += '<tr>';
                        $.each(data, function(i, item) {
                            if(item.badge)
                            {
                                hasBadge = true;
                                tempR += '<td class="'+item.border+'"><span class="badge '+item.badge+' shadow">&nbsp;</span></td>';
                            } else {
                                tempR += '<td class="'+item.border+'"><span class="badge">&nbsp;</span></td>';
                            }
                            scrollLeftCount += 5;
                            currentCol++;
                        });
                        var remaining = 0;
                        if(currentCol < obj.max_col)
                        {
                            remaining = 8 + (obj.max_col - currentCol);
                        } else {
                            remaining = 8;
                        }
                      
                        for (i = 0; i < remaining; i++) {
                            tempR += '<td class=""><span class="badge"> &nbsp; &nbsp; &nbsp; </span></td>';
                            scrollLeftCount += 5;
                        }
                      
                        tempR += '</tr>';

                        if(hasBadge == true)
                        {
                            fightResultADOM += tempR;
                            row++;
                        }
                        
                    });

                    if(row < 6)
                    {
                        var remainingRow = 6 - row;
                        for (tr = 0; tr < remainingRow; tr++) {
                            fightResultADOM += '<tr>';
                            var remainingTd = obj.max_col+8;
                            for (i = 0; i < remainingTd; i++) {
                                fightResultADOM += '<td class=""><span class="badge"> &nbsp; &nbsp; &nbsp; </span></td>';
                                scrollLeftCount += 5;
                            }
                            fightResultADOM += '</tr>';
                        }
                    }
                    fightResultADOM += '</table>';
                }
                $('#fightResultsA').html( fightResultADOM );
                $('#fightResultsAMobile').html( fightResultADOM );
               
                var defaultRow = 0;
                var currentColB = 0;
                if(defaultData[0] == '') { 
                    fightResultBDOM = '<table class="table table-bordered fight-box" style="width:10%;">';
                        for (tr = 0; tr < 5; tr++) {
                            fightResultBDOM += '<tr>';
                            for (i = 0; i < 8; i++) {
                                fightResultBDOM += '<td class=""><span class="badge"> &nbsp; &nbsp; &nbsp; </span></td>';
                            }
                            fightResultBDOM += '</tr>';
                           
                        }
                    fightResultBDOM += '</table>';
                } else {
                    fightResultBDOM = '<table class="table table-bordered fight-box" style="width:10%;">';
                    $.each(defaultData, function(i, data) {
                        fightResultBDOM += '<tr>';
                        defaultRow++;
                        $.each(data, function(i, item) {
                            if(item.badge)
                            {
                                fightResultBDOM += '<td class="'+item.border+'"><span class="badge '+item.badge+' badge-fight shadow">'+item.no+'</span></td>';
                                currentColB++;
                            } 
                            
                        });

                        var remaining = 0;
                        if(currentColB < obj.max_col_b)
                        {
                            remaining = 8 + (obj.max_col_b - currentColB);
                        } else {
                            remaining = 8;
                        }
                        currentColB = 0;
                        for (i = 0; i < remaining; i++) {
                            fightResultBDOM += '<td class=""><span class="badge"> &nbsp; &nbsp; &nbsp; </span></td>';
                        }
                        fightResultBDOM += '</tr>';
                    });

                    if(defaultRow < 5)
                    {
                        var remainingRow = 5 - defaultRow;
                        for (tr = 0; tr < remainingRow; tr++) {
                            fightResultBDOM += '<tr>';
                            var remainingTd = obj.max_col_b+8;
                            for (i = 0; i < remainingTd; i++) {
                                fightResultBDOM += '<td class=""><span class="badge"> &nbsp; &nbsp; &nbsp; </span></td>';
                            }
                            fightResultBDOM += '</tr>';
                        }
                    }
                    fightResultBDOM += '</table>';

                }

                $('#fightResultsB').html( fightResultBDOM );
                $('#fightResultsBMobile').html( fightResultBDOM );
                
                $('.fightResults').scrollLeft( scrollLeftCount );
            } else {
                toastr["error"]('Need to swipe down to update your data');
            }
            return fightId;
        }
    });
}

$('.fightResultTabA').on('click', function() {
    $('.baccarat-legend').removeClass('d-none');
    $('.standard-legend').addClass('d-none');
});

$('.fightResultTabB').on('click', function() {
    $('.baccarat-legend').addClass('d-none');
    $('.standard-legend').removeClass('d-none');
});

function activeBets()
{  
    $( "#activeBets" ).load( '/bets/active-bets', {_csrfToken:_csrfToken,  event_id:eventId, fight_id:fightId  } );
    
}

function betHistory()
{  
    $( "#betHistory" ).load( '/bets/bet-history', {_csrfToken:_csrfToken,  event_id:eventId, fight_id:fightId  } );
    
}

function displayCatcher(type, message)
{
    var positionArr = ['catcher', 'catcher-top', 'catcher-bottom'];
    var randomNumber = Math.floor(Math.random()*positionArr.length);
    $('#mediaBox').append('<div class="alert alert-'+type+' mb-2 alert-dismissible fade show '+positionArr[randomNumber]+'  text-center"  role="alert"><div id="message-catcher">'+message+'</div></div>');
    setTimeout(
        function() 
        {
            $('.catcher').remove();
            $('.catcher-top').remove();
            $('.catcher-bottom').remove();
        }, 8000
    );
}

function reloadGameConsole()
{
    //window.location.href = '/pages/game-console/'+eventId;
    checkInternetConnection();
    getPlayerData();
    getEventData();
    getFightData();
    fightResults();
    loadMediaServer();
  
    setTimeout(
        function() 
        {
            betHistory();
        }, 3000);
}

//reloadGameConsole();

var reloadMedia = 0;
function reloadData()
{
    clearBettingTable();
    checkInternetConnection();
    getPlayerData();
    getEventData();
    getFightData();
    fightResults();
    if(reloadMedia == 0)
    {
        loadMediaServer();
        reloadMedia = 1;
    }
    setTimeout(
        function() 
        {
            betHistory();
        }, 3000);
}

reloadData();


function gameReload()
{
    if($('#eventId').length)
    {
        reloadGameConsole();
    }
}

function dropConfetti()
{
    $.confetti.restart();
    setTimeout(
        function() 
        {
            $.confetti.stop();
        }, 3000);
}


if(screen.availHeight < screen.availWidth){
    $('#mobile-thread').addClass('d-none');
    $('#desktop-thread').removeClass('d-none');
}

$( window ).on( "orientationchange", function( event ) {
    if (window.matchMedia("(orientation: portrait)").matches) {
        $('#mobile-thread').addClass('d-none');
        $('#desktop-thread').removeClass('d-none');
    }
    
    if (window.matchMedia("(orientation: landscape)").matches) {
        $('#desktop-thread').addClass('d-none');
        $('#mobile-thread').removeClass('d-none');
    }
});


// if(!$('#mediaServer').playing){
//     // Do anything you want to
//     console.log('NOT PLAYING streamPH');
//     //playerOther.hasStarted(false);
// } 

// var videoObj = videojs("#mediaServer");

// if (videoObj.paused()) {
//     console.log("Video is paused");
//     videoObj.bigPlayButton.show();
// } 