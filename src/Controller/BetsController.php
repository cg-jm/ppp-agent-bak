<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\Log\Log;
/**
 * Bets Controller
 *
 * @property \App\Model\Table\BetsTable $Bets
 * @method \App\Model\Entity\Bet[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class BetsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->loadModel('Events');
        $events = $this->Events->find()->where(['status IN' => ['FINISHED', 'LIVE'] ])->order([ 'date' => 'DESC'])->all();
        $this->set(compact('events'));
    }

    public function ajaxIndex()
    {
        $this->autoRender = false;
        if($this->request->is('post'))
        {
            $agentId = $this->request->getAttribute('identity')->get('id');
            $eventId = 0; //$this->request->getData('event_id');
            $playerId = $this->request->getData('player_id') ? $this->request->getData('player_id') : 0;
            $query = $this->request->getData('query');
            
            $this->loadModel('Events');
            if($query)
            {
                if(isset($query['event_id'])) 
                {
                    $eventId = $query['event_id'];
                }
            }
            
            $isBetMigrated = 'NO'; 
            $eventQ = $this->Events->find()->where(['id' => $eventId]);
            
            if($eventQ->count())
            {
                $event = $eventQ->first();
                $isBetMigrated = $event->is_bet_migrated ; 
            }

            $betsQ = null;
            if($isBetMigrated == 'YES'){
                $this->loadModel('BetArchives');
                $betsQ = $this->ArchiveBets->find()->where(['BetArchives.agent_id' => $agentId, 'BetArchives.event_id' => $eventId])->contain(['Players']); 
                if($query)
                {
                    
                    if($playerId)
                    {
                        $betsQ->where(['Bets.player_id' => $query['player_id']]);
                        
                    }

                    if(isset($query['general_search'])) 
                    {
                        if($query['general_search'])
                        {
                            $generalSearch = $query['general_search'];
                            $betsQ->where(['OR' => [
                                                    ['BetArchives.fight_no' => (int)$generalSearch],
                                                    ['BetArchives.declaration LIKE ' => '%'.$generalSearch.'%'],
                                                    ['BetArchives.result LIKE ' => '%'.$generalSearch.'%'],
                                                    ['Players.username LIKE ' => '%'.$generalSearch.'%']
                                            ]
                                    ]);
                        }
                        
                    }
                }
            
                $field = 'BetArchives.id';
    

            } else {
                $betsQ = $this->Bets->find()->where(['Bets.agent_id' => $agentId, 'Bets.event_id' => $eventId ])->contain(['Players', 'Events']); 
                
                if($query)
                {

                    if($playerId)
                    {
                        $this->log($playerId);
                        $betsQ->where(['Bets.player_id' => $playerId]);
                    }

                    if(isset($query['general_search'])) 
                    {
                        if($query['general_search'])
                        {
                            $generalSearch = $query['general_search'];
                            $betsQ->where(['OR' => [
                                                    ['Events.name LIKE ' => '%'.$generalSearch.'%'],
                                                    ['Bets.fight_no' => (int)$generalSearch],
                                                    ['Bets.declaration LIKE ' => '%'.$generalSearch.'%'],
                                                    ['Bets.side LIKE ' => '%'.$generalSearch.'%'],
                                                    ['Bets.result LIKE ' => '%'.$generalSearch.'%'],
                                                    ['Players.username LIKE ' => '%'.$generalSearch.'%']
                                            ]
                                    ]);
                        }
                        
                    }

                }
                $field = 'Bets.id';
            }
            
            $sort = $this->request->getData('sort');
            
            $sortType = 'DESC';
            // if($sort) {
            //     $field = 'Bets.'.$sort['field'];
            //     $sortType = $sort['sort'];
            //     $betsQ->order([$field => $sortType]);
            // }

            $total = $betsQ->count();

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
            

            $data = $this->paginate($betsQ, ['page' => $page, 'limit' => $perPage, 'order' => [$field => $sortType] ]);

            $meta = [
                        'page' => (int)$page,
                        'pages'  => (int)number_format($total / $perPage),
                        'perpage' => (int)$perPage,
                        'total' => $total,
                        'sort'  => $sortType,
                        'field' => $field
                    ];

            echo json_encode(['meta' => $meta, 'data' => $data]);
            exit;
        }
    }

    /**
     * View method
     *
     * @param string|null $id Bet id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $bet = $this->Bets->get($id, [
            'contain' => ['Players', 'Events', 'Fights', 'Odds', 'BetMatchings', 'Transactions'],
        ]);

        $this->set(compact('bet'));
    }




    public function ajaxPlayerBets()
    {
        $this->autoRender = false;
        if($this->request->is('post'))
        {
            $agentId = $this->request->getData('agent_id');
            $this->loadModel('Players');
            $betsQ = $this->Bets->find()->where(['Bets.agent_id IS' => $agentId])->contain(['Players'])->group(['Bets.player_id']); 
            // $meronAmount = $betsQ->newExpr()
            //                             ->addCase(
            //                                 $betsQ->newExpr()->add(['Bets.side' => 'MERON']),
            //                                 'Bets.amount',
            //                                 'float'
            //                             );
            //$betsQ->select(['meron' => $betsQ->func()->sum('Bets.amount')]);
            //$betsQ->select(['meron' => $betsQ->func()->sum('Bets.amount')]);
            //$betsQ->select($this->Bets);
            //$betsQ->select($this->Players);
            $query = $this->request->getData('query');
            if($query)
            {
                if(isset($query['event_id'])) 
                {
                    $betsQ->where(['Bets.event_id' => $query['event_id'] ]);
                }

                // if(isset($query['date_from'])) 
                // {
                //     $betsQ->where(['DATE(Bets.created) >=' => date('Y-m-d', strtotime( trim($query['date_from']) )) ]);
                // }

                // if(isset($query['date_to'])) 
                // {
                //     $betsQ->where(['DATE(Bets.created) <=' => date('Y-m-d', strtotime( trim($query['date_to']) )) ]);
                // }

                if(isset($query['general_search'])) 
                {
                    if($query['general_search'])
                    {
                        $generalSearch = $query['general_search'];
                        $betsQ->where(['OR' => [
                                                ['Players.username LIKE ' => '%'.$generalSearch.'%']
                                        ]
                                ]);
                    }
                    
                }

            }
         
            $sort = $this->request->getData('sort');
            $field = 'Bets.id';
            $sortType = 'DESC';
            // if($sort) {
            //     $field = 'Bets.'.$sort['field'];
            //     $sortType = $sort['sort'];
            //     $betsQ->order([$field => $sortType]);
            // }

            $total = $betsQ->count();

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

            $data = $this->paginate($betsQ, ['page' => $page, 'limit' => $perPage, 'order' => [$field => $sortType] ]);

            $meta = [
                        'page' => (int)$page,
                        'pages'  => (int)number_format($total / $perPage),
                        'perpage' => (int)$perPage,
                        'total' => $total,
                        'sort'  => $sortType,
                        'field' => $field
                    ];

            echo json_encode(['meta' => $meta, 'data' => $data]);
            exit;
        }
    }

   
}
