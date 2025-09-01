<?php
namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\ORM\TableRegistry;
use Cake\Network\Request;
use Cake\Http\Client;
use Cake\Core\Configure;

class AppComponent extends Component
{
    public $components = ['Auth'];
     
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

    public function agentCredits($identity)
    {
        $id = $identity->get('id');
        $credits = 0;
        $this->Agents  = TableRegistry::get('Agents');
        $player = $this->Agents->find()->where(['id' => $id])->select(['credits'])->first();
        
        return $player['credits'];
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

    public function getAccessCode(){

        $esUrl    = Configure::read('E-Snapped.url');
        $esKey    = Configure::read('E-Snapped.key');
        $esSecret = Configure::read('E-Snapped.secret');

        $json = [
            'error'   => true,
            'message' => 'Invalid Credentials'
        ];

        $curl    = curl_init($esUrl.'/esws/api/connect');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Accept: application/json',
            'Key: '.$esKey,
            'Secret: '.$esSecret,
            'Content-Type: application/json',
        ));

        $result = curl_exec($curl);
        if (curl_errno($curl)) {
            $json['message'] = 'Curl Error:' . curl_error($curl);
            $this->log('Curl Error: '.json_encode(curl_error($curl)));
            return $json;
        }
        curl_close($curl);

        $data = json_decode($result);

        if(empty($data)){
            $this->log('Empty result: '.json_encode($data));
            $json['message'] = 'Empty result, please contact provider.';
            return $json;
        }

        if($data->code == 'OK.02'){
            $json['error']   = false;
            $json['message'] = 'Authentication Success';
            $json['token']   = $data->token;
            return $json;
        }else{
            $json['message'] = $data->message;
            // $this->log('Invalid Credentials: '.json_encode($data));
        }
        return $json;
    }

    public function generateInvoice($token, $data){
        $esUrl    = Configure::read('E-Snapped.url');

        $curl = curl_init($esUrl.'/esws/api/invoice/new?s=true');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Accept: application/json',
            'Authorization: '.$token,
            'Content-Type: application/json',
        ));
        $json = json_decode(curl_exec($curl));
        curl_close($curl);
        $this->log('EMONIX RESULT: '.json_encode($json));
        return $json;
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
        do
        {
            // Remove really unwanted tags
            $old_data = $data;
            $data = preg_replace('#</*(?:applet|b(?:ase|gsound|link)|embed|frame(?:set)?|i(?:frame|layer)|l(?:ayer|ink)|meta|object|s(?:cript|tyle)|title|xml)[^>]*+>#i', '', $data);
        }
        while ($old_data !== $data);
        // we are done...
        return $data;
    }

    

}