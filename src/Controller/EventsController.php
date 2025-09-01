<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Http\Client;

/**
 * Events Controller
 *
 * @property \App\Model\Table\EventsTable $Events
 * @method \App\Model\Entity\Event[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class EventsController extends AppController
{
    
    public function data()
    {
        $this->autoRender = false;
        if ($this->request->is(['patch', 'post', 'put'])) {
            $eventId = $this->request->getData('id');
            //$contain = ['Arenas', 'MediaServers', 'Fights'];
            $event = $this->Events->find()->where(['Events.id' => $eventId])->where(['Events.status IN' => ['LIVE'] ])->contain(['MediaServers'])->first();
            echo json_encode(['result' => 'OK', 'event' => $event]);
        }
        exit;
    }
    
}
