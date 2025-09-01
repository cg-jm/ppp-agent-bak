<?php
namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\ORM\TableRegistry;
use Cake\Network\Request;
use Cake\Http\Client;
use Cake\Core\Configure;
use Cake\Utility\Xml;

class BetServicesComponent extends Component
{
    public $components = ['Auth'];
     
    public function setupConfig() {
        $systemId = Configure::read('MyBet.system_id');
        $systemPass = Configure::read('MyBet.system_password');
        $clerkId = Configure::read('MyBet.clerk_id');
        $baseUrl = Configure::read('MyBet.base_url');
        return [ 'system_id' => $systemId, 'system_password' => $systemPass, 'clerk_id' => $clerkId, 'base_url' => $baseUrl ];
    }

    public function generateCode($s_length = null, $n_length = null) {

        $str='';
        $num='';
        $total_length = $s_length + $n_length ;
        $continue = true;
        do {

            if ($s_length) {
                $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";    
                $str = '';
                $size = strlen( $chars );
                for( $i = 0; $i < $s_length; $i++ ) {
                    $str .= $chars[ rand( 0, $size - 1 ) ];
                }
                $str = strtoupper($str);
            } else {
                $str = '';
            }   

            if ($n_length) {
                $nums = "123456789";
                $num = '';
                $size = strlen($nums);
                for( $i = 0; $i < $n_length; $i++ ) {
                    $num .= $nums[ rand( 0, $size - 1 ) ];
                }
                $num = strtoupper($num);
            } else {
                $num = '';
            }
    
                $gen_string = strlen($str) + strlen($num);
                
                if ($total_length == $gen_string) {
                    $continue = false;
                }
        
        } while  ($continue);
        
        return $str.$num;

    }

    public function generateToken($length = null) {
        return $activationToken = substr(str_shuffle( 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@$' ), 0, $length);
    }

    

    public function getCustomerInfo($customerId)
    {
        $config = $this->setupConfig(); 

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
        // $xml = Xml::build($text);
        // $text = Xml::toArray($xml);
        // $this->log('Curl array: '.json_encode($text));
        $curl    = curl_init($config['base_url'].'/SvcGetCustomerInfo.asmx');
        //$curl    = curl_init($config['base_url'].'/SvcPostFreeFormTicket.asmx?op=PostFreeFormTicket');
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
            
            $this->Players  = TableRegistry::get('Players');
            $player = $this->Players->find()->where(['partner_id' => $customerId])->first();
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
        return ['response' => $response, 'message' => $message, 'data' => $responseData];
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
                    // $this->Players  = TableRegistry::get('Players');
                    // $player = $this->Players->get($playerId);
                    // $this->getCustomerInfo($player->partner_id);
                }
            }
        }
        
        // $this->log('PostFreeFormWager');
        // $this->log(json_encode(['response' => $response, 'message' => $message, 'data' => $responseData]));
        // $this->log('==================');
        return ['response' => $response, 'message' => $message, 'data' => $responseData];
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


  

   

    public function generateNo($model){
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
        $json = $prefix.$ticketNo;
        return $json;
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

    

   

    function xssClean($data)
    {
        // Fix &entity\n;
        $data = str_replace(array('&amp;','&lt;','&gt;'), array('&amp;amp;','&amp;lt;','&amp;gt;'), $data);
        $data = preg_replace('/(&#*\w+)[\x00-\x20]+;/u', '$1;', $data);
        $data = preg_replace('/(&#x*[0-9A-F]+);*/iu', '$1;', $data);
        $data = html_entity_decode($data, ENT_COMPAT, 'UTF-8');
        
        // Remove any attribute starting with "on" or xmlns
        $data = preg_replace('#(<[^>]+?[\x00-\x20"\'])(?:on|xmlns)[^>]*+>#iu', '$1>', $data);

        // Remove javascript: and vbscript: protocols
        $data = preg_replace('#([a-z]*)[\x00-\x20]*=[\x00-\x20]*([`\'"]*)[\x00-\x20]*j[\x00-\x20]*a[\x00-\x20]*v[\x00-\x20]*a[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2nojavascript...', $data);
        $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*v[\x00-\x20]*b[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2novbscript...', $data);
        $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*-moz-binding[\x00-\x20]*:#u', '$1=$2nomozbinding...', $data);

        // Only works in IE: <span style="width: expression(alert('Ping!'));"></span>
        $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?expression[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
        $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?behaviour[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
        $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:*[^>]*+>#iu', '$1>', $data);

        // Remove namespaced elements (we do not need them)
        $data = preg_replace('#</*\w+:\w[^>]*+>#i', '', $data);
        $data = strip_tags($data,
                            ['p', 'b']
                            );
        // do
        // {
        //     // Remove really unwanted tags
        //     $old_data = $data;
        //     $data = preg_replace('#</*(?:applet|b(?:ase|gsound|link)|embed|frame(?:set)?|i(?:frame|layer)|l(?:ayer|ink)|meta|object|s(?:cript|tyle)|title|xml)[^>]*+>#i', '', $data);
        // }
        // while ($old_data !== $data);

        // we are done...
        return $data;
    }

    

}