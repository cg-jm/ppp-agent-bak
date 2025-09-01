<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Http\Client;
use Cake\Core\Configure;
use MailSlurp;
use Cake\Mailer\Mailer;
use Cake\Utility\Hash;

/**
 * Static content controller
 *
 * This controller will render views from templates/Pages/
 *
 * @link https://book.cakephp.org/4/en/controllers/pages-controller.html
 */
class PagesController extends AppController
{

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['privacy', 'playerProtection', 'termsOfUse', 'cookiePolicy', 'getRates']);
    }
    
    /**
     * Displays a view
     *
     */
    public function home()
    {
        $agentId = $this->request->getAttribute('identity')->get('id');
        $token = $this->request->getAttribute('identity')->get('token');
        $username = $this->request->getAttribute('identity')->get('username');
        $refId = $this->request->getAttribute('identity')->get('referral_id');
        $passwordChanged = $this->request->getAttribute('identity')->get('password_changed');
        if(!$passwordChanged)
        {
            $this->Flash->error(__('Please change your default password for your accounts protection'));
        }

        $this->loadModel('Events');
        $events = $this->Events->find()->where(['Events.status IN' => ['LIVE', 'SOON']])->order(['DATE(Events.date)' => 'ASC', 'TIME(Events.time)' => 'ASC'])->contain(['Arenas'])->all();

        $event = $this->Events->find()->where(['Events.status IN' => ['LIVE']])->order(['DATE(Events.date)' => 'ASC', 'TIME(Events.time)' => 'ASC' ])->contain(['Arenas'])->first();
        $this->loadModel('Agents');
        $agent      = $this->Agents->get($agentId);
       
        $this->loadModel('Transactions');

        $transactions = $this->Transactions->find()->where([
                                                            'agent_id' => $agentId, 
                                                            'OR'    => [
                                                                        ['bet_id IS NOT' => NULL], 
                                                                        ['loading_id IS NOT' => NULL]
                                                                    ]
                                                            ])
                                                            ->order(['id' => 'desc'])
                                                            ->limit(5)->all();

        $this->set(compact('events', 'transactions'));
        $this->set(['agent' => $agent, 'username' => $username ]);
        
    }

    public function faq()
    {
        $this->set('faqs', []);
    }

    public function privacy()
    {
        $this->viewBuilder()->setLayout('blank');
        $this->loadModel('Policies');
        $policies = $this->Policies->find()->where(['type' => 'PRIVACY'])->first();
        $this->set('policies', $policies);
    }

    public function playerProtection()
    {
        $this->viewBuilder()->setLayout('blank');
        $this->loadModel('Policies');
        $policies = $this->Policies->find()->where(['type' => 'PLAYER_PROTECTION'])->first();
        $this->set('policies', $policies);
    }

    public function termsOfUse()
    {
        $this->viewBuilder()->setLayout('blank');
        $this->loadModel('Policies');
        $policies = $this->Policies->find()->where(['type' => 'TERMS_OF_USE'])->first();
        $this->set('policies', $policies);
    }

    public function cookiePolicy()
    {
        $this->viewBuilder()->setLayout('blank');
        $this->loadModel('Policies');
        $policies = $this->Policies->find()->where(['type' => 'COOKIE'])->first();
        $this->set('policies', $policies);
    }


}
