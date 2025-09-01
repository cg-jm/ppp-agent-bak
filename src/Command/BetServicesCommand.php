<?php
namespace App\Command;

use Cake\Console\Arguments;
use Cake\Command\Command;
use Cake\Console\ConsoleIo;
use Cake\Controller\ComponentRegistry;
use App\Controller\Component\BetServicesComponent;
use Cake\Console\ConsoleOptionParser;
use Cake\Http\Client;
use Cake\Log\Log;
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;
use Cake\Utility\Xml;

class BetServicesCommand extends Command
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
        

        if($command == 'get-customer-info')
        {
            $this->getCustomerInfo($params1, $params2);
        }

        if($command == 'post-ticket')
        {
            $this->postFreeFormTicket($params1, $params2);
        }

        if($command == 'post-wager')
        {
            $this->postFreeFormWager($params1, $params2);
        }

        if($command == 'repost-wager')
        {
            $this->repostFormWager();
        }

        if($command == 'grade-wager')
        {
            $this->gradeFreeFormWager($params1, $params2, $params3, $params4, $params5);
        }

    }


    public function setupConfig() {
        $systemId = Configure::read('MyBet.system_id');
        $systemPass = Configure::read('MyBet.system_password');
        $clerkId = Configure::read('MyBet.clerk_id');
        $baseUrl = Configure::read('MyBet.base_url');
        return [ 'system_id' => $systemId, 'system_password' => $systemPass, 'clerk_id' => $clerkId, 'base_url' => $baseUrl ];
    }

    
    public function getCustomerInfo($playerId, $customerId)
    {
        $config = $this->setupConfig(); 
        $this->Players  = TableRegistry::get('Players');
        if($playerId)
        {
            $player = $this->Players->find()->where(['id' => $playerId])->first();
            $customerId = $player->partner_id;
        }

        if($customerId)
        {
            $player = $this->Players->find()->where(['partner_id' => $customerId])->first();
            $playerId = $player->id;
        }
        
        $text = '<?xml version="1.0" encoding="utf-8"?>
                <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                        <GetCustomerInfo xmlns="www.extensionsoft.com/AsiInetSvcs">
                        <systemID>'.$config['system_id'].'</systemID>
                        <systemPassword>'.$config['system_password'].'</systemPassword>
                        <clerkID>'.$config['clerk_id'].'</clerkID>
                        <customerID>'.$customerId.'</customerID>
                        </GetCustomerInfo>
                    </soap12:Body>
                </soap12:Envelope>';
                $text2 = '<?xml version="1.0" encoding="utf-8"?>
                <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                  <soap12:Body>
                        <PostFreeFormTicket  xmlns="www.extensionsoft.com/AsiInetSvcs">
                        <systemID>'.$config['system_id'].'</systemID>
                        <systemPassword>'.$config['system_password'].'</systemPassword>
                        <clerkID>'.$config['clerk_id'].'</clerkID>
                        <customerID>'.$customerId.'</customerID>
                        <totalRisk>100</totalRisk>
                        </PostFreeFormTicket>
                    </soap12:Body>
                </soap12:Envelope>';
       
        $curl    = curl_init($config['base_url'].'/SvcGetCustomerInfo.asmx');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $text);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Accept: text/xml',
            'Content-Type: application/soap+xml'
        ));

        $result = curl_exec($curl);
        if (curl_errno($curl)) {
            $json['message'] = 'Curl Error:' . curl_error($curl);
            $this->log('Curl Error: '.json_encode(curl_error($curl)));
            return $json;
        }
        curl_close($curl);
        $result = Xml::toArray(Xml::build($result));

        $responseData = '';
        $response = $result['Envelope']['soap:Body']['GetCustomerInfoResponse']['GetCustomerInfoResult']['diffgr:diffgram']['NewDataSet']['Response']['RespSuccess'];
        $message = $result['Envelope']['soap:Body']['GetCustomerInfoResponse']['GetCustomerInfoResult']['diffgr:diffgram']['NewDataSet']['Response']['RespMessage'];
        
        if($response == 'true' && $message == 'OK')
        {
            $responseData = $result['Envelope']['soap:Body']['GetCustomerInfoResponse']['GetCustomerInfoResult']['diffgr:diffgram']['NewDataSet']['CustomerInfo'];
            
           
            $player->username = $responseData['CustomerID'];
            $player->first_name = $responseData['NameFirst'];
            $player->last_name = $responseData['NameLast'];
            $player->currency_display = $responseData['Currency'];
            $player->email = $responseData['Email'];
            $player->street = json_encode($responseData['Address']) == '{"@xml:space":"preserve"}' ? '' : $responseData['Address'];
            $player->city = json_encode($responseData['City']) == '{"@xml:space":"preserve"}' ? '' : $responseData['City'];
            $player->province = json_encode($responseData['State']) == '{"@xml:space":"preserve"}' ? '' : $responseData['State'];
            $player->country = json_encode($responseData['Country']) == '{"@xml:space":"preserve"}' ? '' : $responseData['Country'];
            $player->credits = $responseData['AvailableBalance'];
            $this->Players->save($player);
        
        }
        // $this->log('GetCustomerInfo');
        // $this->log(json_encode(['response' => $response, 'message' => $message, 'data' => $responseData]));
        // $this->log('==================');
        // return ['response' => $response, 'message' => $message, 'data' => $responseData];
    }

    public function postFreeFormTicket($customerId, $amount)
    {
        $config = $this->setupConfig(); 

        $text = '<?xml version="1.0" encoding="utf-8"?>
                <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                <soap12:Body>
                    <PostFreeFormTicket xmlns="www.extensionsoft.com/AsiInetSvcs">
                    <systemID>'.$config['system_id'].'</systemID>
                    <systemPassword>'.$config['system_password'].'</systemPassword>
                    <clerkID>'.$config['clerk_id'].'</clerkID>
                    <customerID>'.$customerId.'</customerID>
                    <totalRisk>'.$amount.'</totalRisk>
                    </PostFreeFormTicket>
                </soap12:Body>
                </soap12:Envelope>';
        $curl    = curl_init($config['base_url'].'/SvcPostFreeFormTicket.asmx?op=PostFreeFormTicket');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $text);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Accept: text/xml',
            'Content-Type: application/soap+xml'
        ));

        $result = curl_exec($curl);
        if (curl_errno($curl)) {
            $json['message'] = 'Curl Error:' . curl_error($curl);
            $this->log('Curl Error: '.json_encode(curl_error($curl)));
            return $json;
        }
        curl_close($curl);
        $result = Xml::toArray(Xml::build($result));
        $responseData = '';
        $response = $result['Envelope']['soap:Body']['PostFreeFormTicketResponse']['PostFreeFormTicketResult']['diffgr:diffgram']['NewDataSet']['Response']['RespSuccess'];
        $message = $result['Envelope']['soap:Body']['PostFreeFormTicketResponse']['PostFreeFormTicketResult']['diffgr:diffgram']['NewDataSet']['Response']['RespMessage'];
        if($response == 'true' && $message == 'OK')
        {
            $responseData = $result['Envelope']['soap:Body']['PostFreeFormTicketResponse']['PostFreeFormTicketResult']['diffgr:diffgram']['NewDataSet']['TicketNumber']['TicketNumber'];
            $this->getCustomerInfo(0, $customerId);
        }
        
        // $this->log('PostFreeFormTicket');
        // $this->log(json_encode(['response' => $response, 'message' => $message, 'data' => $responseData]));
        // $this->log('==================');
        return ['response' => $response, 'message' => $message, 'data' => $responseData];
    }

    public function postFreeFormWager($ticketNumber, $betId)
    {
        $response = 'false';
        $message = 'Bet #'.$betId.' was previoulsy posted';
        $responseData = '';
        $this->Bets  = TableRegistry::get('Bets');
        $betQ = $this->Bets->find()->where(['id' => $betId, 'wager_number IS' => NULL]);
        if($betQ->count())
        {

            $bet = $betQ->first();
            $amount = $bet->amount;
            $side = $bet->side;
            $eventName = $bet->event_name;
            $fightNo = $bet->fight_no;
            $playerId = $bet->player_id;
            $betDescription = 'Bet '.number_format($amount, 2).' to side '.$side.' in event '.$eventName.', fight no. '.$fightNo.'. Bet #'.$betId;
            $toWin = $amount * .6;
            $config = $this->setupConfig(); 

            $text = '<?xml version="1.0" encoding="utf-8"?>
                    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                        <PostFreeFormWager xmlns="www.extensionsoft.com/AsiInetSvcs">
                        <systemID>'.$config['system_id'].'</systemID>
                        <systemPassword>'.$config['system_password'].'</systemPassword>
                        <clerkID>'.$config['clerk_id'].'</clerkID>
                        <ticketNumber>'.$ticketNumber.'</ticketNumber>
                        <risk>'.$amount.'</risk>
                        <toWin>'.$toWin.'</toWin>
                        <betDescription>'.$betDescription.'</betDescription>
                        </PostFreeFormWager>
                    </soap12:Body>
                    </soap12:Envelope>';
           
            $curl    = curl_init($config['base_url'].'/SvcPostFreeFormWager.asmx');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $text);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 1);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                'Accept: text/xml',
                'Content-Type: application/soap+xml'
            ));

            $result = curl_exec($curl);
            if (curl_errno($curl)) {
                $json['message'] = 'Curl Error:' . curl_error($curl);
                $this->log('Curl Error: '.json_encode(curl_error($curl)));
                return $json;
            }
            curl_close($curl);
            $result = Xml::toArray(Xml::build($result));
            
            $response = $result['Envelope']['soap:Body']['PostFreeFormWagerResponse']['PostFreeFormWagerResult']['diffgr:diffgram']['NewDataSet']['Response']['RespSuccess'];
            $message = $result['Envelope']['soap:Body']['PostFreeFormWagerResponse']['PostFreeFormWagerResult']['diffgr:diffgram']['NewDataSet']['Response']['RespMessage'];
            if($response == 'true' && $message == 'OK')
            {
                $responseData = $result['Envelope']['soap:Body']['PostFreeFormWagerResponse']['PostFreeFormWagerResult']['diffgr:diffgram']['NewDataSet']['WagerNumber']['WagerNumber'];          
                $bet->ticket_number = $ticketNumber;
                $bet->wager_number = $responseData;
                if($this->Bets->save($bet))
                {
                    $this->getCustomerInfo($playerId, 0);
                }
            }
        }
        
        // $this->log('PostFreeFormWager');
        // $this->log(json_encode(['response' => $response, 'message' => $message, 'data' => $responseData]));
        // $this->log('==================');
        return ['response' => $response, 'message' => $message, 'data' => $responseData];
    }

    public function repostFormWager()
    {

    }

    public function gradeFreeFormWager($ticketNumber, $wagerNumber, $outcome, $winAmount, $lossAmount)
    {
        $response = 'false';
        $message = 'Bet #'.$wagerNumber.' was previoulsy posted';
        $responseData = '';
        $dateToday = date('Ymd');
            $config = $this->setupConfig(); 

            $text = '<?xml version="1.0" encoding="utf-8"?>
                    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                        <GradeFreeFormWager xmlns="www.extensionsoft.com/AsiInetSvcs">
                        <systemID>'.$config['system_id'].'</systemID>
                        <systemPassword>'.$config['system_password'].'</systemPassword>
                        <clerkID>'.$config['clerk_id'].'</clerkID>
                        <ticketNumber>'.$ticketNumber.'</ticketNumber>
                        <wagerNumber>'.$wagerNumber.'</wagerNumber>
                        <outcome>'.$outcome.'</outcome>
                        <dailyFigureDate_YYYYMMDD>'.$dateToday.'</dailyFigureDate_YYYYMMDD>
                        <adjustedWinAmount></adjustedWinAmount>
                        <adjustedLossAmount></adjustedLossAmount>
                        </GradeFreeFormWager>
                    </soap12:Body>
                    </soap12:Envelope>';
            if($outcome == 'W')
            {
                $text = '<?xml version="1.0" encoding="utf-8"?>
                    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                        <GradeFreeFormWager xmlns="www.extensionsoft.com/AsiInetSvcs">
                        <systemID>'.$config['system_id'].'</systemID>
                        <systemPassword>'.$config['system_password'].'</systemPassword>
                        <clerkID>'.$config['clerk_id'].'</clerkID>
                        <ticketNumber>'.$ticketNumber.'</ticketNumber>
                        <wagerNumber>'.$wagerNumber.'</wagerNumber>
                        <outcome>'.$outcome.'</outcome>
                        <dailyFigureDate_YYYYMMDD>'.$dateToday.'</dailyFigureDate_YYYYMMDD>
                        <adjustedWinAmount>'.$winAmount.'</adjustedWinAmount>
                        <adjustedLossAmount></adjustedLossAmount>
                        </GradeFreeFormWager>
                    </soap12:Body>
                    </soap12:Envelope>';
            }
            if($outcome == 'L')
            {
                $text = '<?xml version="1.0" encoding="utf-8"?>
                    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                        <GradeFreeFormWager xmlns="www.extensionsoft.com/AsiInetSvcs">
                        <systemID>'.$config['system_id'].'</systemID>
                        <systemPassword>'.$config['system_password'].'</systemPassword>
                        <clerkID>'.$config['clerk_id'].'</clerkID>
                        <ticketNumber>'.$ticketNumber.'</ticketNumber>
                        <wagerNumber>'.$wagerNumber.'</wagerNumber>
                        <outcome>'.$outcome.'</outcome>
                        <dailyFigureDate_YYYYMMDD>'.$dateToday.'</dailyFigureDate_YYYYMMDD>
                        <adjustedWinAmount></adjustedWinAmount>
                        <adjustedLossAmount>'.$lossAmount.'</adjustedLossAmount>
                        </GradeFreeFormWager>
                    </soap12:Body>
                    </soap12:Envelope>';
            }
            $curl    = curl_init($config['base_url'].'/SvcGradeFreeFormWager.asmx');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $text);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 1);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                'Accept: text/xml',
                'Content-Type: application/soap+xml'
            ));

            $result = curl_exec($curl);
            if (curl_errno($curl)) {
                $json['message'] = 'Curl Error:' . curl_error($curl);
                $this->log('Curl Error: '.json_encode(curl_error($curl)));
                return $json;
            }
            curl_close($curl);
            $result = Xml::toArray(Xml::build($result));  
            $response = $result['Envelope']['soap:Body']['GradeFreeFormWagerResponse']['GradeFreeFormWagerResult']['diffgr:diffgram']['NewDataSet']['Response']['RespSuccess'];
            $message = $result['Envelope']['soap:Body']['GradeFreeFormWagerResponse']['GradeFreeFormWagerResult']['diffgr:diffgram']['NewDataSet']['Response']['RespMessage'];
           
        // $this->log('GradeFreeFormWager');
        // $this->log(json_encode(['response' => $response, 'message' => $message, 'data' => $responseData]));
        // $this->log('==================');
        return ['response' => $response, 'message' => $message, 'data' => $responseData];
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