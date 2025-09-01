<?php
namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

class CreditManagerComponent extends Component
{
    


    // add credit logs
    public function credit($playerId = null, $description = null, $activityType = null, $activityId = null, $amount = null, $agentId = null, $role) {
        

        $this->Transactions = TableRegistry::get('Transactions');
        $transactions = $this->Transactions->newEmptyEntity();

        if($role == 'Player') {
            $this->Players  = TableRegistry::get('Players');
            $player = $this->Players->findById($playerId)->first();
            $currentCredit = $player->credits;
            $transactions->player_id = $playerId;
        }

        if($role == 'Agent') {
            $this->Agents  = TableRegistry::get('Agents');
            $agent = $this->Agents->findById($agentId)->first();
            $currentCredit = $agent->credits;
            $transactions->agent_id = $agentId;
        }
      
        $transactions->created = date('Y-m-d H:i:s');
        $transactions->description = $description;
        $transactions->type = 'CREDIT';
        if($activityType == 'LOADING') {
            $transactions->loading_id = $activityId;
        }
        
        $transactions->no = $this->generateNo();
        $transactions->previous_credit = $currentCredit;
        $transactions->current_credit = $currentCredit + $amount;
        $transactions->amount = $amount;
        if( $this->Transactions->save($transactions) ) {
            $this->update($playerId, 'CREDIT', $amount, $agentId, $role);
        } else {
            $message = 'Transactions - ';
            $errorMessages = $transactions->getErrors();
            foreach($errorMessages as $key => $errorMessage){
                $key = str_replace('_', ' ', $key);
                $message .= ucwords($key).': ';
                foreach($errorMessage as $invalidMessage) {
                    $message .= $invalidMessage.'.';
                }
            } 
            $this->log('CREDIT MANAGER CREDIT: '.$message);
        }
    }

    // add debit logs
    public function debit($playerId = null, $description = null,  $activityType = null, $activityId = null, $amount = null, $agentId = null, $role = null) {
   

        $this->Transactions = TableRegistry::get('Transactions');
        $transactions = $this->Transactions->newEmptyEntity();
        $transactions->created = date('Y-m-d H:i:s');

        if($role == 'Player') {
            $this->Players  = TableRegistry::get('Players');
            $player = $this->Players->findById($playerId)->first();
            $currentCredit = $player->credits;
            $transactions->player_id = $playerId;
        }
        if($role == 'Agent') {
            $this->Agents  = TableRegistry::get('Agents');
            $agent = $this->Agents->findById($agentId)->first();
            $currentCredit = $agent->credits;
            $transactions->agent_id = $agentId;
        }

        $transactions->description = $description;
        $transactions->type = 'DEBIT';
        if($activityType == 'LOADING') {
            $transactions->loading_id = $activityId;
        }
        
        if($activityType == 'BETTING') {
            $transactions->bet_id = $activityId;
        }
        // if($activityType == 'EVENT') {
        //     $transactions->event_id = $activityId;
        // }
        
        $transactions->no = $this->generateNo();
        $transactions->previous_credit = $currentCredit;
        $transactions->current_credit = $currentCredit - $amount;
        $transactions->amount = $amount;
        if( $this->Transactions->save($transactions) ) {
            if($role == 'Player') {
                $this->update($playerId, 'DEBIT', $amount, '', $role);
            }
            if($role == 'Agent') {
                $this->update('', 'DEBIT', $amount, $agentId, $role);
            }
        } else {
            $message = 'Transactions - ';
            $errorMessages = $transactions->getErrors();
            foreach($errorMessages as $key => $errorMessage){
                $key = str_replace('_', ' ', $key);
                $message .= ucwords($key).': ';
                foreach($errorMessage as $invalidMessage) {
                    $message .= $invalidMessage.'.';
                }
            } 
            $this->log('CREDIT MANAGER DEBIT: '.$message);
        }
    }

    // update total player credits
    public function update($playerId = null, $type = null, $amount = null, $agentId = null, $role) {
     
        if ($role == 'Agent') {
	    	$this->Agents  = TableRegistry::get('Agents');
            $agent = $this->Agents->find()->where(['id' => $agentId])->first();
            if($type == 'CREDIT') {
                $agent->credits = $agent->credits + $amount;
	        }
	        if($type == 'DEBIT') {
                $agent->total_loaded = $agent->total_loaded + $amount;
	        }
	        $this->Agents->save($agent);	
    	}
    	if ($role == 'Player') {
	    	$this->Players  = TableRegistry::get('Players');
	        $player = $this->Players->find()->where(['Players.id' => $playerId])->first();
	        if($type == 'CREDIT') {
                $player->credits = $player->credits + $amount;
	        }
	        if($type == 'DEBIT') {
	        	$currentCredit = $player->credits - $amount;
                $player->credits = $currentCredit;
	        }
	        $this->Players->save($player);	
    	}
    	
	}


    public function generateNo(){
        $this->Transactions = TableRegistry::get('Transactions');
        $dateToday  = date('Y-m-d');
        $this->Model = TableRegistry::get('Transactions');
        $ticketCount = $this->Model->find()->where(['DATE(created)' => $dateToday])->count();

        $ticketCountToday = 1;
        if($ticketCount >= 1){
            $ticketCountToday = $ticketCount + 1;
        }      
        $countLength       = strlen($ticketCountToday);
        $ticketNo          = 'T'.date('ymd').substr('00000000', 0, -$countLength).$ticketCountToday;
        return $ticketNo;
    }



}