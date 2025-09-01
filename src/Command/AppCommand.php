<?php
namespace App\Command;

use Cake\Console\Arguments;
use Cake\Command\Command;
use Cake\Console\ConsoleIo;
use Cake\Controller\ComponentRegistry;
use App\Controller\Component\PusherComponent;
use App\Controller\Component\CreditManagerComponent;
use Cake\Console\ConsoleOptionParser;
use Cake\Http\Client;
use Cake\Log\Log;
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;

class AppCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser->addArgument('command', ['help' => 'What your command?']);
        $parser->addArgument('params_1', ['help' => 'What your first parameter?']);
        $parser->addArgument('params_2', ['help' => 'What your second parameter?']);
        $parser->addArgument('params_3', ['help' => 'What your third parameter?']);
        $parser->addArgument('params_4', ['help' => 'What your fourth parameter?']);
        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io)
    {
        $command = $args->getArgument('command');
        $params1 = $args->getArgument('params_1');
        $params2 = $args->getArgument('params_2');
        $params3 = $args->getArgument('params_3');
        $params4 = $args->getArgument('params_4');
        if($command == 'send-sms')
        {
            $this->sendSms($params1);
        }

        if($command == 'sum-total-loaded')
        {
            $this->sumTotaLoaded($params1);
        }

        if($command == 'add-online-player')
        {
            $this->addOnlinePlayer($params1, $params2, $params3, $params4);
        }

        if($command == 'push-betting-table')
        {
            $this->pushBettingTable($params1, $params2, $params3);
        }

        if($command == 'background-push')
        {
            $this->backgroundPush();
        }
 
        if($command == 'transfer-crypto-to-loading')
        {
            $this->transferCryptoToLoading($params1);
        }

        if($command == 'delete-unnecessary-session')
        {
            $this->deleteUnnecessarySession();
        }

        if($command == 'add-withdrawal')
        {
            $this->addWithdrawal();
        }

        if($command == 'update-total-bets-today')
        {
            $this->updateTotalBetsToday($params1);
        }
    }


    public function sumTotaLoaded($playerId)
    {
        $this->loadModel('PlayerDatas');
        $this->loadModel('Loadings');
        $loading = $this->Loadings->find()
            ->where([
                'Loadings.type IN'   => ['LOAD REQUEST', 'AGENT LOAD'],
                'Loadings.status'    => 'COMPLETED',
                'Loadings.player_id' => $playerId
            ]);

        $totalLoad = $loading->sumOf(function ($f) {
            return ($f->final_amount > 0) ? $f->final_amount : $f->amount ;
        });

        $playerData = $this->PlayerDatas->find()->where(['player_id' => $playerId])->first();
        $playerData->total_loaded = $totalLoad;
        $this->PlayerDatas->save($playerData);
        exit;
    }

    public function addOnlinePlayer($eventId, $playerId, $username, $fullName)
    {
        $this->loadModel('OnlinePlayers');
        $onlinePlayerQ = $this->OnlinePlayers->find()->where([ 'event_id' => $eventId, 'player_id' => $playerId ]);
        if($onlinePlayerQ->count()) {
            $onlinePlayer = $onlinePlayerQ->first();
        } else {
            $onlinePlayer = $this->OnlinePlayers->newEmptyEntity();
        }
        $onlinePlayer->event_id = $eventId;
        $onlinePlayer->player_id = $playerId;
        $onlinePlayer->username = $username;
        $onlinePlayer->full_name = $fullName;
        if ($this->OnlinePlayers->save($onlinePlayer)) {
            $this->OnlinePlayers->deleteAll(['event_id IS NOT' => $eventId, 'player_id' => $playerId]);
        } 
    }

    public function numberFormat($value){
        $pieces = explode(".", $value);
        $n = 0;
        if($pieces[0]){
           $n = $pieces[0];
        }
        if(isset($pieces[1])){
            $t = $pieces[1];
            $c = strlen($t);
            if($c > 2){
                $n .= '.'.substr($t, 0, 2);
            }
            if($c == 2){
                $n .= '.'.$t;
            }
            if($c == 1){
                $n .= '.'.$t.'0';
            }
           
        }else{
                   $n .= '.00';
        }
        return $n;
    }

    public function pushBettingTable($eventId, $fightId, $playerId) 
    {
        $this->loadModel('Events');
        $event = $this->Events->get($eventId, ['select' => ['status'] ]);

        $this->loadModel('Fights');
        $fight = $this->Fights->get($fightId, ['select' => ['betting_status'] ]);

        $this->loadModel('Settings');
        $systemSetting = $this->Settings->find()->where(['name' => 'RAKE_PERCENTAGE'])->select(['value'])->first();
        
        $this->loadModel('Bets');
        $meron = $this->Bets->find('TotalSideBets', array($eventId, $fightId, 'MERON'))->first();
        $wala = $this->Bets->find('TotalSideBets', array($eventId, $fightId, 'WALA'))->first(); 
        
        $meronAmount = $meron->total ? $meron->total: 0;
        $walaAmount = $wala->total ? $wala->total: 0;
        $totalBets = $meronAmount + $walaAmount;
        $subtractor = $totalBets * $systemSetting->value;

        $meronOdds = 0;
        $walaOdds = 0;
        if( $meronAmount - $subtractor > 0 &&  $walaAmount - $subtractor > 0 )
        {
            if($meronAmount > 0 && $walaAmount > 0)
            {
                $walaOdds = ( ( ( $meronAmount - $subtractor ) / $walaAmount ) + 1 ) ;
                $meronOdds = ( ( ( $walaAmount - $subtractor ) / $meronAmount ) + 1 ) ;
            }
        }
        
        if($meronOdds)
        {
            $meronOdds = $this->numberFormat($meronOdds);
        }
        
        if($walaOdds)
        {
            $walaOdds = $this->numberFormat($walaOdds);
        }
        
        $pusherData =     [   
                        'action'            => 'update-bettingTable', 
                        'uid'               =>  $playerId,
                        'betting_status'    =>  $fight['betting_status'],
                        'camera_side'       =>  '',
                        'meron_odds'        =>  $meronOdds,
                        'wala_odds'         =>  $walaOdds,
                        'meron_amount'      =>  $meronAmount,
                        'wala_amount'       =>  $walaAmount,
                        'result'            =>  'OK'
                    ];
        if($pusherData)
        {
            $this->Pusher = new PusherComponent(new ComponentRegistry()); 
            $pusherResult = $this->Pusher->trigger('betting-channel', 'update-event-'.$eventId, $pusherData);
        }
    }

    public function backgroundPush()
    {
        $this->loadModel('Events');
        $this->loadModel('Fights');
        $this->loadModel('Bets');
        $this->loadModel('Settings');

        $events = $this->Events->find()->where(['status' => 'LIVE'])->select(['id', 'status' ])->all();
        foreach($events as $event)
        {
            $eventId = $event->id;
            $fightQ = $this->Fights->find()->where([ 'event_id' => $eventId, 'betting_status' => 'OPEN' ]);
            if($fightQ->count())
            {
                $fight = $fightQ->first();
                $fightId = $fight->id;

                $systemSetting = $this->Settings->find()->where(['name' => 'RAKE_PERCENTAGE'])->select(['value'])->first();
                
                $meron = $this->Bets->find('TotalSideBets', array($eventId, $fightId, 'MERON'))->first();
                $wala = $this->Bets->find('TotalSideBets', array($eventId, $fightId, 'WALA'))->first(); 
                
                $meronAmount = $meron->total ? $meron->total: 0;
                $walaAmount = $wala->total ? $wala->total: 0;
                $totalBets = $meronAmount + $walaAmount;
                $subtractor = $totalBets * $systemSetting->value;

                $meronOdds = 0;
                $walaOdds = 0;
                if( $meronAmount - $subtractor > 0 &&  $walaAmount - $subtractor > 0 )
                {
                    if($meronAmount > 0 && $walaAmount > 0)
                    {
                        $walaOdds = ( ( ( $meronAmount - $subtractor ) / $walaAmount ) + 1 ) ;
                        $meronOdds = ( ( ( $walaAmount - $subtractor ) / $meronAmount ) + 1 ) ;
                    }
                }
                
                if($meronOdds)
                {
                    $meronOdds = $this->numberFormat($meronOdds);
                }
                
                if($walaOdds)
                {
                    $walaOdds = $this->numberFormat($walaOdds);
                }
                
                $pusherData =     [   
                                'action'            => 'update-bettingTable', 
                                'uid'               =>  null,
                                'betting_status'    =>  'OPEN',
                                'camera_side'       =>  '',
                                'meron_odds'        =>  $meronOdds,
                                'wala_odds'         =>  $walaOdds,
                                'meron_amount'      =>  $meronAmount,
                                'wala_amount'       =>  $walaAmount,
                                'result'            =>  'OK'
                            ];
                if($pusherData)
                {
                    $this->Pusher = new PusherComponent(new ComponentRegistry()); 
                    $pusherResult = $this->Pusher->trigger('betting-channel', 'update-event-'.$eventId, $pusherData);
                }
                
            }
        }
    }

   
    public function generateNo($model){
        $json = [
            'result'    => true,
            'message'   => '',
            'ticket_no' => ''
        ];
        $dateToday        = date('Y-m-d');
        $prefix = substr($model,0,1);
        $this->Model = TableRegistry::get($model);
        $ticketCount = $this->Model->find()->where(['DATE(created)' => $dateToday])->count();

        $ticketCountToday = 1;
        if($ticketCount >= 1){
            $ticketCountToday = $ticketCount + 1;
        }
       
        $countLength       = strlen($ticketCountToday);
        $ticketNo          = date('ymd').substr('00000000', 0, -$countLength).$ticketCountToday;
        $json              = $prefix.$ticketNo;
        return $json;
    }

    function deleteUnnecessarySession()
    {
        $this->loadModel('Sessions');

        $sessions = $this->Sessions->find()->where(['user_id IS' => NULL, 'player_id IS' => NULL])->all();
        foreach($sessions as $session)
        {
            $this->Sessions->delete($session);
        }
        $this->updateOnlinePlayer();
    }

    function updateOnlinePlayer()
    {
        $this->loadModel('OnlinePlayers');
        $this->loadModel('Sessions');
        $sessions = $this->Sessions->find()->where(['player_id IS NOT' => NULL])->all();
        foreach($sessions as $session)
        {

            $onlinePlayers = $this->OnlinePlayers->find()->where([ 'player_id IS NOT' => $session->player_id ])->all();
            foreach($onlinePlayers as $onlinePlayer)
            {
                $date = new \DateTime();
                $date->setTimestamp($session->expires);
                if($date->format('Y-m-d H:i:s') >= date('Y-m-d H:i:s'))
                {
                    $this->OnlinePlayers->delete($onlinePlayer);
                } 
            }
        }
    }

  
    public function updateTotalBetsToday($playerId)
    {
        $this->loadModel('Bets');
        $bet = $this->Bets->find('TotalPlayerBetsToday', array($playerId))->first();
        $totalBetToday = $bet->total;
        if($totalBetToday)
        {
            $this->loadModel('Players');
            $player = $this->Players->get($playerId);
            $player->total_bets_today = $totalBetToday;
            $this->Players->save($player);
        }
    }

}