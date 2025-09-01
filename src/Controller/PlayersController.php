<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Http\Client;
use Cake\Log\Log;
use Cake\Core\Configure;
use Cake\I18n\FrozenTime;
use Cake\Mailer\Mailer;
use Cake\Utility\Hash;
use Cake\View\ViewBuilder;

/**
 * Players Controller
 *
 * @property \App\Model\Table\PlayersTable $Players
 * @method \App\Model\Entity\Player[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class PlayersController extends AppController
{

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('RequestHandler');

    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions([ 'ajaxVerifyEmail', 'ajaxResendEmail', 'playerReport']);
    }

    public function index()
    {
        $agentId = $this->request->getAttribute('identity')->get('id');
        $this->loadModel('Agents');
        $agent = $this->Agents->get($agentId);

        $this->loadModel('Settings');
        $batchMaxPlayer = $this->Settings->find()->where(['name' => 'BATCH_MAX_PLAYER'])->first();
        $batchMaxPlayer = $batchMaxPlayer->value;
        $this->set([ 'batchMaxPlayer' => $batchMaxPlayer ]);
    }

    public function ajaxIndex()
    {
        $this->autoRender = false;
        if($this->request->is('post'))
        {
            $agentId = $this->request->getAttribute('identity')->get('id');
           
            $playersQ = $this->Players->find(); 
            $query = $this->request->getData('query');

           
            $playersQ->where([ 'Players.agent_id' => $agentId]);
            
            if($query)
            {
                if(isset($query['status'])) 
                {
                    $playersQ->where(['Players.status' => $query['status']]);
                }

                if(isset($query['date_from'])) 
                {
                    $playersQ->where(['DATE(Players.created) >=' => date('Y-m-d', strtotime( trim($query['date_from']) )) ]);
                }

                if(isset($query['date_to'])) 
                {
                    $playersQ->where(['DATE(Players.created) <=' => date('Y-m-d', strtotime( trim($query['date_to']) )) ]);
                }


                if(isset($query['general_search'])) 
                {
                    if($query['general_search'])
                    {
                        $generalSearch = $query['general_search'];
                        $playersQ->where(['OR' => [
                                                ['Players.username LIKE ' => '%'.$generalSearch.'%'],
                                                ['Players.first_name LIKE ' => '%'.$generalSearch.'%'],
                                                ['Players.last_name LIKE ' => '%'.$generalSearch.'%'],
                                                ['Players.account_no LIKE ' => '%'.$generalSearch.'%'],
                                                ['Players.mobile LIKE ' => '%'.$generalSearch.'%'],
                                                ['Players.email LIKE ' => '%'.$generalSearch.'%']
                                        ]
                                ]);
                    }
                    
                }

            }
         
            $field = 'Players.credits';
            $sortType = 'DESC';

            $total = $playersQ->count();

            $page = $this->request->getData('pagination')['page'];
            $perPage = $this->request->getData('pagination')['perpage'];
            
            if(empty($perPage))
            {
                $perPage = 10;
            }
            $pageCount = ceil($total / $perPage);
            if($total == 0 || $pageCount < $page)
            {
                $page = 1;
            }
            $players = $playersQ->all();
            $playerArr = $players->toArray();
            $playerIds = Hash::extract($playerArr, '{n}.id');

            $data = $this->paginate($playersQ, ['page' => $page, 'limit' => $perPage, 'order' => [$field => $sortType] ]);

            $meta = [
                        'page' => (int)$page,
                        'pages'  => (int)number_format($total / $perPage),
                        'perpage' => (int)$perPage,
                        'total' => $total,
                        'sort'  => $sortType,
                        'field' => $field,
                        'rowIds' => $playerIds
                    ];

            echo json_encode(['meta' => $meta, 'data' => $data]);
            exit;
        }
    }


    public function ajaxUpdateStatus()
    {
        $this->autoRender = false;
        if ($this->request->is(['patch', 'post', 'put'])) {
            $error = false;
            $message = 'Status could not be updated. Please, try again.';
            $result = 'FAILED';
            
            $playerId = $this->request->getData('player_id');
            $dailyBetLimit = $this->request->getData('daily_bet_limit');
            // $weeklyBetLimit = $this->request->getData('weekly_bet_limit');
            $dailyWinLimit = $this->request->getData('daily_win_limit');
            $weeklyWinLimit = $this->request->getData('weekly_win_limit');
            $dailyLossLimit = $this->request->getData('daily_loss_limit');
            $weeklyLossLimit = $this->request->getData('weekly_loss_limit');
            $status = $this->request->getData('status');
            if($status == '')
            {
                $message = 'Status is required';
                $error = true;
            }
            if($error == false)
            {
                $player = $this->Players->get($playerId);
                $agentId = $this->request->getAttribute('identity')->get('id');
                if($player->agent_id != $agentId)
                {
                    echo \json_encode(['result' => 'FAILED', 'message' => 'Error' ]);
                    exit;
                }
                $player->daily_bet_limit = $dailyBetLimit;
                // $player->weekly_bet_limit = $weeklyBetLimit;
                $player->daily_win_limit = $dailyWinLimit;
                $player->weekly_win_limit = $weeklyWinLimit;
                $player->daily_loss_limit = $dailyLossLimit;
                $player->weekly_loss_limit = $weeklyLossLimit;
                $player->status = $status;
                if ($this->Players->save($player)) {
                    $message = 'The player status has been updated.';
                    $result = 'OK';
                    if($player->status == 'INACTIVE')
                    {
                        $this->loadModel('Sessions');
                        $this->Sessions->destroy($playerId);
                    }
                    // $this->request->trustProxy = true;
                    // $agentId = $this->request->getAttribute('identity')->get('id');
                    // $ip = $this->request->clientIp();
                    // $environment = $this->request->getHeaderLine('User-Agent'); 
                    // $action = 'PLAYER';
                    // $logDetails = 'Player '.$player->username.' has been updated to '.$status;
                    // shell_exec('cd '.APP.' && ..'. DS .'bin'. DS .'cake app create-logs '.$agentId.' "'.$action.'" '.$ip.' "'.$environment.'" "'.$logDetails.'" > /dev/null 2>/dev/null &');
                }
            }
            echo \json_encode(['result' => $result, 'message' => $message ]);
            exit;
        }
    }


    public function myPlayers()
    {
        $this->autoRender = false;
        $agentId = $this->request->getAttribute('identity')->get('id');
        $term = $this->request->getQuery('term');
        $players = $this->Players->find()->where(['agent_id' => $agentId,  'username LIKE ' => '%'.$term.'%'])->select(['username'])->limit(5)->all();
        $players = $players->toArray();
        $players = Hash::extract($players, '{n}.username');
        echo json_encode($players);
    }

   
    public function view($id)
    {
        $player = $this->Players->get($id);
        $this->set(['player' => $player]);
        $this->loadModel('Events');
        $events = $this->Events->find()->where(['status IN' => ['FINISHED', 'LIVE'] ])->order([ 'date' => 'DESC'])->all();
        $this->set(compact('events'));
    }

    public function ajaxBatchUpdate()
    {
        $this->autoRender = false;
        if($this->request->is('post'))
        {
            $message = 'Something went wrong.';
            $result = 'FAILED';
            $error = false;

            $agentId = $this->request->getAttribute('identity')->get('id');
          
            $this->loadModel('Agents');
            $agent = $this->Agents->get($agentId);
          
            $selectedIds = $this->request->getData('selected');
            $selectedIds = explode(',', substr($selectedIds, 1));

            $updateStatus = $this->request->getData('update_status');
            $status = $this->request->getData('status');

            $updateDailyLimit = $this->request->getData('update_daily_limit');
            $dailyBetLimit = $this->request->getData('daily_bet_limit');
            // $updateWeeklyLimit = $this->request->getData('update_weekly_limit');
            // $weeklyBetLimit = $this->request->getData('weekly_bet_limit');

            $updateDWinLimit = $this->request->getData('update_d_win_limit');
            $updateWWinLimit = $this->request->getData('update_w_win_limit');
            $dailyWinLimit = $this->request->getData('daily_win_limit');
            $weeklyWinLimit = $this->request->getData('weekly_win_limit');

            $updateDLossLimit = $this->request->getData('update_d_loss_limit');
            $updateWLossLimit = $this->request->getData('update_w_loss_limit');
            $dailyLossLimit = $this->request->getData('daily_loss_limit');
            $weeklyLossLimit = $this->request->getData('weekly_loss_limit');

            if($error == false)
            {
                $this->loadModel('Players');
                $this->loadModel('WeeklySettlements');
                $this->loadComponent('CreditManager');

                $count = 0;
                foreach($selectedIds as $playerId)
                {
                    $player = null;   
                    $playerQ = $this->Players->find()->where(['id' => $playerId, 'agent_id' => $agentId ]);

                    if($playerQ->count() == 0)
                    {
                        continue;
                    } else {
                        $player = $playerQ->first();
                    }

                    if($updateDailyLimit)
                    {
                        $player->daily_bet_limit = $dailyBetLimit;
                    }
                    // if($updateWeeklyLimit)
                    // {
                    //     $player->weekly_bet_limit = $weeklyBetLimit;
                    // }
                    if($updateDWinLimit)
                    {
                        $player->daily_win_limit = $dailyWinLimit;
                    }
                    if($updateWWinLimit)
                    {
                        $player->weekly_win_limit = $weeklyWinLimit;
                    }
                    if($updateDLossLimit)
                    {
                        $player->daily_loss_limit = $dailyLossLimit;
                    }
                    if($updateWLossLimit)
                    {
                        $player->weekly_loss_limit = $weeklyLossLimit;
                    }

                    if($updateStatus)
                    {
                        $player->status = $status;
                    }
                    if($this->Players->save($player))
                    {
                        $count++;

                        if($player->status == 'INACTIVE')
                        {
                            $this->loadModel('Sessions');
                            $this->Sessions->destroy($playerId);
                        }
                        // $this->request->trustProxy = true;
                        // $agentId = $this->request->getAttribute('identity')->get('id');
                        // $ip = $this->request->clientIp();
                        // $environment = $this->request->getHeaderLine('User-Agent'); 
                        // $action = 'PLAYER';
                        // $logDetails = 'Player '.$player->username.' has been updated daily bet limit to '.$dailyBetLimit.' and status to '.$status;
                        // shell_exec('cd '.APP.' && ..'. DS .'bin'. DS .'cake app create-logs '.$agentId.' "'.$action.'" '.$ip.' "'.$environment.'" "'.$logDetails.'" > /dev/null 2>/dev/null &');
                    }
                }   
                $result = 'OK';
                $message = $count.' player account has been updated';
                
            }
            
            echo json_encode(['result' => $result, 'message' => $message ]);
            exit;
        }
    }

    public function generateLoadingNo(){
        $json = [
            'result'    => true,
            'message'   => '',
            'ticket_no' => ''
        ];
        $dateToday        = date('Y-m-d');
        $ticketCount = $this->Loadings->find()->where(['DATE(created)' => $dateToday])->count();

        $ticketCountToday = 1;
        if($ticketCount >= 1){
            $ticketCountToday = $ticketCount + 1;
        }
       
        $countLength       = strlen((string)$ticketCountToday);
        $ticketNo          = date('ymd').substr('00000000', 0, -$countLength).$ticketCountToday;
        $json              = 'LA'.$ticketNo;
        return $json;
    }


    public function emailPlayerReport()
    {
        $this->autoRender = false;
        if($this->request->is('post'))
        {
            $agentId = $this->request->getAttribute('identity')->get('id');
            $fullName = $this->request->getAttribute('identity')->get('first_name').' '.$this->request->getAttribute('identity')->get('last_name');
            $email = $this->request->getAttribute('identity')->get('email');
            $level = $this->request->getAttribute('identity')->get('level');
            $username = $this->request->getAttribute('identity')->get('username');
            if(empty($email))
            {
                echo json_encode(['result' => 'FAILED', 'message' => 'You have no email setup in your profile.']);
                return;
            }
          
            $players = $this->Players->find()->where([ 'agent_id' => $agentId])->all();

            $header = ['USERNAME', 'FIRST NAME', 'LAST NAME', 'CREDITS', 'STATUS'];

            $data = [];
            foreach($players as $player)
            {
                $tempData = [  
                    $player->username,
                    $player->first_name,
                    $player->last_name,
                    number_format((float)$player->credits,2),
                    $player->status
                ];
                array_push($data, $tempData);
            }

            $fileRef = substr(str_shuffle( 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789' ), 0, 50);
            $fileName = 'agents-'.$agentId.'-'.date('Ymd-His').'-'.$fileRef.'.csv';

            $reference = substr(str_shuffle( 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@$' ), 0, 40);
            $reference = $reference.date('YmdHis');

            $domain = Configure::read('APP.AGENT_URL');
            $downloadLink = $domain.'/player-report?reference='.$reference;

            $builder = new ViewBuilder();
            $builder
                ->setLayout(null)
                ->setClassName('CsvView.Csv')
                ->setOptions([
                    'serialize' => 'data',
                    'header' => $header,
                ]);

            $view = $builder->build($data);
            $view->set(compact('data'));

            $siteName = Configure::read('APP.SITE_NAME');

            $reportFilesDirectory = Configure::read('APP.REPORT_FILES_DIR');
            if(is_dir($reportFilesDirectory))
            {
                // And Save the file
                file_put_contents($reportFilesDirectory.$fileName, $view->render());
            } else {
                mkdir($reportFilesDirectory, 0775, true);
                file_put_contents($reportFilesDirectory.$fileName, $view->render());
            }
            $this->loadModel('ReportFiles');
            $comReport = $this->ReportFiles->newEmptyEntity();
            $comReport->file_name = $fileName;
            $comReport->agent_id = $agentId;
            $comReport->level = $level;
            $comReport->date_from = date('Y-m-d');
            $comReport->date_to = date('Y-m-d');
            $comReport->general_search = '';
            $comReport->reference = $reference;
            $this->ReportFiles->save($comReport);

            $emailSupport = Configure::read('APP.EMAIL_NOREPLY');
            $emailProcess = new Mailer('default');
            $emailProcess->setViewVars(['name' => $username, 'email' => $email, 'downloadLink' => $downloadLink, 'type' => 'TRANSACTIONS', 'domain' => $domain, 'siteName' => $siteName ]);
            $emailProcess->viewBuilder()->setTemplate('report', 'custom');
            $emailProcess
                ->setEmailFormat('html')
                ->setFrom([$emailSupport => $siteName])
                ->setSender($emailSupport, $siteName)
                ->setTo([$email])
                ->setSubject($siteName.' PLAYER SUMMARY')
                ->deliver();

            echo json_encode(['result' => 'OK', 'message' => 'Summary will be send to your email']);
            //exit;
        }
    }


    public function playerReport()
    {
        $this->autoRender = false;
        ini_set('memory_limit', '1024M');
        $reference = $this->request->getQuery('reference');
        
        $this->loadModel('ReportFiles');
        $comReportQ = $this->ReportFiles->find()->where(['reference' => $reference]);

        if($comReportQ->count() == 0)
        {
            die;
        } else {
            $comReport = $comReportQ->first();
        }
        
        $agentId = $comReport->agent_id;
        $generalSearch = $comReport->general_search;
        $fileName = $comReport->file_name;
        $module = $comReport->module;
        $type = $comReport->type;
        $date = $comReport->date_from;

        $reportFilesDirectory = Configure::read('APP.REPORT_FILES_DIR');
        $filePath = $reportFilesDirectory.$fileName;
        if (file_exists($filePath)) {
            $response = $this->response->withFile(
                $filePath,
                ['download' => true, 'name' => $fileName]
            );
            return $response;
        }

        $players = $this->Players->find()->where([ 'agent_id' => $agentId])->all();

        $header = ['USERNAME', 'FIRST NAME', 'LAST NAME', 'CREDITS', 'STATUS'];

        $data = [];
        foreach($players as $player)
        {
            $tempData = [  
                $player->username,
                $player->first_name,
                $player->last_name,
                number_format((float)$player->credits,2),
                $player->status
            ];
            array_push($data, $tempData);
        }
    
        $builder = new ViewBuilder();
        $builder
            ->setLayout(null)
            ->setClassName('CsvView.Csv')
            ->setOptions([
                'serialize' => 'data',
                'header' => $header,
            ]);

        $view = $builder->build($data);
        $view->set(compact('data'));

        if(is_dir($reportFilesDirectory))
        {
            // And Save the file
            file_put_contents($filePath, $view->render());
        } else {
            mkdir($reportFilesDirectory, 0775, true);
            file_put_contents($filePath, $view->render());
        }
        
        if (file_exists($filePath)) {
            $response = $this->response->withFile(
                $filePath,
                ['download' => true, 'name' => $fileName]
            );
            return $response;
        }

    }



}
