<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Http\Client;
use Cake\Log\Log;
use Cake\Core\Configure;
use Cake\I18n\FrozenTime;
use Cake\Mailer\Mailer;
use Firebase\JWT\JWT;
use Cake\View\ViewBuilder;

/**
 * Players Controller
 *
 * @property \App\Model\Table\PlayersTable $Players
 * @method \App\Model\Entity\Player[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class AgentsController extends AppController
{

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('RequestHandler');
        $this->loadComponent('App'); 
    }


    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['login', 'ajaxLogin', 'forgotPassword', 'ajaxForgotPassword', 'emailVerification', 'ajaxVerifyEmail', 'ajaxResendEmail', 'agentReport']);
    }


    public function logout()
    {
        $result = $this->Authentication->getResult();
        // regardless of POST or GET, redirect if user is logged in
        if ($result->isValid()) {
            $this->Authentication->logout();
            return $this->redirect(['controller' => 'Agents', 'action' => 'login']);
        }
    }

    public function login()
    {
        $this->viewBuilder()->setLayout('blank');

        $this->loadModel('Settings');
        $setting = $this->Settings->find()->where(['name' => 'LOGIN'])->first();
        $loginStatus = $setting->value;
        if($loginStatus == 'DISABLED')
        {
            $this->Flash->error(__('Login is disabled'));
        }

        $result = $this->Authentication->getResult();
        if ($result->isValid()) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'home']);
        }
        $reCaptchaKey = Configure::read('APP.RECAPTCHA_KEY');
        $this->set(['loginStatus' => $loginStatus, 'reCaptchaKey' => $reCaptchaKey]);
    }

    public function ajaxLogin()
    {
        $this->autoRender = false;
        if ( $this->request->is('post') ) 
        {

            try {
                // prior to actually verifying data
                $bruteConfig = new \Ali1\BruteForceShield\Configuration();
                $bruteConfig->setTimeWindow(600); 
                $bruteConfig->setTotalAttemptsLimit(8);
                $bruteConfig->setStricterLimitOnKey('username', 5);
                $bruteConfig->addUnencryptedKey('username');

                $attempts = $this->Bruteforce->validate(
                    'login', // unique name for this BruteForce action
                    ['username' => $this->request->getData('username'), 'password' => $this->request->getData('password')],
                    $bruteConfig,
                    'default'
                );
            } catch (\Bruteforce\Exception\TooManyAttemptsException $e) {
                $json = [
                    'message' => 'Further verification attempts have been blocked. Please try again after 10 minutes',
                    'result' => 'FAILED'
                ];
                echo json_encode($json);
                exit;
            }

            $error = false;
            $result = 'FAILED';
            $message = '';
            $username = $this->request->getData('username');
            $password = $this->request->getData('password');

            if(empty($username)) {
                $error =  true;
                $message .= 'Username is required.';
            }

            if(empty($password)) {
                $error =  true;
                $message .= ' Password is required.';
            }
            if($error == false) {
                
                $result = $this->Authentication->getResult();
                
                if ($result->isValid()) {
                    $agent = $result->getData();
                    

                    if($agent->status == 'ACTIVE' || $agent->status == 'PENDING' )
                    {

                        $dateTimeNow = new \DateTime();
                      
                        $passwordExpired = true;
                        if($agent->password_code_expire != NULL)
                        {
                            $passwordExpiration = $agent->password_code_expire;
                            if($passwordExpiration->format('Y-m-d H:i:s') < date('Y-m-d H:i:s') )
                            {
                                $error = true;
                                $message .= 'Your password is now expired, reset you password';
                            } else {
                                $passwordExpired = false;
                                $agent->password_code_expire = NULL;
                            }
                        } else {
                            $passwordExpired = false;
                        }
                        if($passwordExpired == false )
                        {
                            $json = [
                                'result'    => 'OK',
                                'message' => 'Welcome Back! '
                            ];
        
                            $this->request->trustProxy = true;
                            $agent->last_login = date('Y-m-d H:i:s');
                            $agent->last_login_ip = $this->request->clientIp();
                            $this->Agents->save($agent);

                            $this->getRequest()->getSession()->write('Auth', $agent);
                            $levelName = 'SUPPORT';

                            if($agent->level == 1)
                            {
                                $levelName = 'SUPER AGENT';
                            }

                            if($agent->level == 2)
                            {
                                $levelName = 'LEAD AGENT';
                            }
                            if($agent->level == 3)
                            {
                                $levelName = 'AGENT';
                            }
                            $this->getRequest()->getSession()->write('level_name', $levelName);
                            if($agent->upline_id)
                            {
                                $upline = $this->Agents->get($agent->upline_id);
                                $this->getRequest()->getSession()->write('Upline', $upline);

                            }
                            
                        } else {
                            $this->Authentication->logout();
                            $json = [
                                    'result'    => 'FAILED',
                                    'message' => $message
                            ];
                        }
                    } 
  
                    if($agent->status == 'INACTIVE')
                    {
                        $this->Authentication->logout();
                        $json = [
                            'result'    => 'FAILED',
                            'message' => 'Account is not active. Please contact your agent or support. '
                        ];
                    }
                    
                } else {
                    $json = [
                                'result'    => 'FAILED',
                                'message' => 'Invalid username or password.'
                            ];
                }
            }
            echo json_encode($json);
            exit;
        }
    }



    public function validateAlphanumericUnderscore($str) 
    {
        return preg_match('/^[A-Za-z][A-Za-z0-9]*(?:_[A-Za-z0-9]+)*$/',$str);
    }

    public function emailVerification($email = null)
    {
        $this->viewBuilder()->setLayout('blank');
        if($email == null)
        {
            return $this->redirect(array('controller' => 'Agents', 'action' => 'login'));
        }
        $this->set(['email' => $email]);
    }

    public function ajaxVerifyEmail()
    {
        $this->autoRender = false;
        if ($this->request->is('post')) {
            $error = false;
            $message = '';
            $result = 'FAILED';
            
            $code = trim($this->request->getData('code'));
            $email = trim($this->request->getData('email'));
            
            if(strlen($code) != 6)
            {
                $error =  true;
                $message .= ' Verification code must be 6 digits. Please check and try again.';
            }

            if(empty($email) )
            {
                $error =  true;
                $message .= ' A valid email is required.';
            }
            
            $validCodeEmail = false;
            if ( $email ) {
                $agentQ = $this->Agents->find()->where(['email' => $email, 'email_code' => $code ]);
                if($agentQ->count())
                {
                    $agent = $agentQ->first();
                    $validCodeEmail = true;

                    if( date('Y-m-d H:i') > date('Y-m-d H:i', strtotime((string)$agent->email_code_expiration)) )
                    {
                        $error =  true;
                        $message .= ' Verification code has been expired. Please request a new one.';
                    }
                } 
            }

            if($validCodeEmail == false)
            {
                $error =  true;
                $message .= ' Verification code is invalid. Please  request a new one.';
            }
           
            if($error == false)
            {
                if($validCodeEmail){
                    $agent->email_verified = 'YES';
                    $agent->status         = 'ACTIVE';
                    if ($this->Agents->save($agent)) {
                        $message = 'Awesome! Your email is now verified.';
                        $result = 'OK';
                        if(Configure::read('DevelopersMode.windows')){
                            shell_exec('cd '.APP.' && ..'. DS .'bin'. DS .'cake app create-crypto-address '.$agent->account_no);
                        } else {
                            shell_exec('cd '.APP.' && ..'. DS .'bin'. DS .'cake app create-crypto-address '.$agent->account_no.' > /dev/null 2>/dev/null &');
                        }
                    } else {
                        $errorMessages = $agent->getErrors();
                        foreach($errorMessages as $key => $errorMessage){
                            $key = str_replace('_', ' ', $key);
                            $message .= ucwords($key).' :';
                            foreach($errorMessage as $invalidMessage) {
                                $message .= $invalidMessage.'.';
                            }
                        } 
                    }
                }
            
            }
            echo json_encode(['result' => $result, 'message' => $message]);
        }
        exit;
    }

    public function ajaxResendEmail()
    {
        $this->autoRender = false;
        if ($this->request->is('post')) {
            $error = false;
            $message = '';
            $result = 'FAILED';
            $email = trim($this->request->getData('email'));
            
            if($email)
            {
               $message = ' Email is required';
            }

            if($email)
            {
                $agentQ = $this->Agents->find()->where(['email' => $email ]);
                if($agentQ->count())
                {
                    $agent = $agentQ->first();
                } else {
                    $error =  true;
                    $message = " We can't find your account. Please make sure that your email address is correct then try again. Or you may contact us at support@247sabong.io";
                }
            }

            if($error == false)
            { 
                $verificationCode = $this->App->generateCode(0,6);
                $agent->email_code = $verificationCode;
                $agent->email_code_expiration = date('Y-m-d H:i', strtotime('+10 minutes'));
                if($this->Agents->save($agent))
                {
                    $domain = Configure::read('APP.AGENT_URL');
                    $siteName = Configure::read('APP.SITE_NAME');

                    $result = 'OK';
                    $message = "New verification code was sent to your email.";
                    $emailSupport = Configure::read('APP.EMAIL_NOREPLY');
                    $emailProcess = new Mailer('default');
                    $emailProcess->setViewVars(['name' => $agent->username, 'email' => $agent->email, 'code' => $verificationCode, 'domain' => $domain, 'siteName' => $siteName ]);
                    $emailProcess->viewBuilder()->setTemplate('verification', 'custom');
                    $emailProcess
                        ->setEmailFormat('html')
                        ->setFrom([$emailSupport => $siteName])
                        ->setSender($emailSupport, $siteName)
                        ->setTo([$agent->email])
                        ->setSubject('Verify your email address on '.$siteName)
                        ->deliver();
                   
                }
                 
            }
            echo \json_encode(['result' => $result, 'message' => $message ]);
            exit;
        }
    }

    public function forgotPassword()
    {
        $this->viewBuilder()->setLayout('blank');
    }

    public function ajaxForgotPassword()
    {
        $this->autoRender = false;
        if ($this->request->is('post')) {
            $error = false;
            $message = '';
            $result = 'FAILED';
            $email = trim($this->request->getData('email'));
            $username = trim($this->request->getData('username'));

            if(empty($username) || empty($email))
            {
               
                $error =  true;
                $message = " Username and email are required";
            }

            $agentQ = $this->Agents->find()->where(['username' => $username, 'email' => $email]);
            if($agentQ->count())
            {
                $agent = $agentQ->first();
            } else {
                $error = true;
                $message .= 'Email or username is incorrect';
            }
            if($error == false)
            {
                $newPassword = $this->App->generateCode(3,3);
                $agent->password = $newPassword;
                $agent->password_code_expire = date('Y-m-d H:i:s', strtotime('+1 day'));  
                if ($this->Agents->save($agent)) 
                {
                    $domain = Configure::read('APP.AGENT_URL');
                    $siteName = Configure::read('APP.SITE_NAME');

                    $emailSupport = Configure::read('APP.EMAIL_NOREPLY');
                    $emailProcess = new Mailer('default');
                    $emailProcess->setViewVars(['name' => $agent->username, 'email' => $agent->email, 'code' => $newPassword, 'domain' => $domain, 'siteName' => $siteName]);
                    $emailProcess->viewBuilder()->setTemplate('forgot_password', 'custom');
                    $emailProcess
                        ->setEmailFormat('html')
                        ->setFrom([$emailSupport => $siteName])
                        ->setSender($emailSupport, $siteName)
                        ->setTo([$agent->email])
                        ->setSubject($siteName.' password reset')
                        ->deliver();
                    $message = 'Cool! Password recovery instruction has been sent to your email.';
                    $result = 'OK';
                    
                } else {
                    $errorMessages = $agent->getErrors();
                    foreach($errorMessages as $key => $errorMessage){
                        $key = str_replace('_', ' ', $key);
                        $message .= ucwords($key).' :';
                        foreach($errorMessage as $invalidMessage) {
                            $message .= $invalidMessage.'.';
                        }
                    } 
                } 
            
            }
            echo \json_encode(['result' => $result, 'message' => $message ]);
            exit;
        }
    }

    public function agentData()
    {
        $this->autoRender = false;
        if ($this->request->is(['patch', 'post', 'put'])) {
            $agentId = $this->request->getAttribute('identity')->get('id');
            $agent = $this->Agents->find()->where(['id' => $agentId])->first();
            echo json_encode(['result' => 'OK', 'agent' => $agent, 'credits' => $agent->credits ]);
        }
        exit;
    }

    public function profile()
    {
        $id = $this->request->getAttribute('identity')->get('id');
        $agent = $this->Agents->get($id);
        $this->loadModel('Countries');
        $countries = $this->Countries->find()->all();
        $countryId = 0;
        $countryQ = $this->Countries->find()->where(['country_name IS' => $agent->country]);
        if($countryQ->count())
        {
            $country = $countryQ->first();
            $countryId = $country->id;
        }
        
        $this->loadModel('Currencies');
        $currencies = $this->Currencies->find()->group(['code'])->select(['code'])->all();
        $this->set([ 'agent' => $agent, 'countryId' => $countryId, 'countries' => $countries ]);
    }


    public function ajaxUpdateEmail()
    {
        $this->autoRender = false;
        if ($this->request->is(['patch', 'post', 'put'])) {
            
            $agentId = $this->request->getAttribute('identity')->get('id');
            $isNew = 'NO';
            
            $email = $this->App->xssClean( trim($this->request->getData('email')) );

            $error = false;
            $message = 'The email could not be updated. Please, try again.';
            $result = 'FAILED';
            $verificationCode = '';

            $agent = $this->Agents->get($agentId);
            $oldEmail = $agent->email;

            if(empty($email) )
            {
                $error =  true;
                $message .= ' A valid email is required.';
            }

            if(empty($agent->email) && $email)
            {
                $agent->email = $email;
            }

            if(!empty($email))
            {
                $this->loadModel('Players');
                $isExistEmail = $this->Agents->find()->where(['email IS' => $email, 'id !=' => $agentId ])->count();
                $isExistPlayerEmail = $this->Players->find()->where(['email IS' => $email ])->count();
            
                if($isExistEmail || $isExistPlayerEmail)
                {
                    $error =  true;
                    $message = ' This email is already in use to an existing account.';
                } else {
                    if($oldEmail != $email || $agent->email_verified == 'NO')
                    {
                        $verificationCode = $this->App->generateCode(0,6);
                        $agent->email_code = $verificationCode;
                        $agent->email_code_expiration = date('Y-m-d H:i', strtotime('+10 minutes'));
                        $agent->email_verified = 'NO'; 
                        $agent->email = $email;
                        $isNew = 'YES';
                    } 
                }
            }

            if($error == false)
            {
                if ($this->Agents->save($agent)) {
                    $message = 'The email has been updated.';
                    $result = 'OK';
                    
                    if($agent->email_verified != 'YES')
                    {
                        $result = 'OK';
                        $message = "New verification code was sent to your email.";
                        $domain = Configure::read('APP.AGENT_URL');
                        $siteName = Configure::read('APP.SITE_NAME');

                        $emailSupport = Configure::read('APP.EMAIL_NOREPLY');
                        $emailProcess = new Mailer('default');
                        $emailProcess->setViewVars(['name' => $agent->username, 'email' => $agent->email, 'code' => $verificationCode, 'domain' => $domain, 'siteName' => $siteName ]);
                        $emailProcess->viewBuilder()->setTemplate('verification', 'custom');
                        $emailProcess
                            ->setEmailFormat('html')
                            ->setFrom([$emailSupport => $siteName])
                            ->setSender($emailSupport, $siteName)
                            ->setTo([$agent->email])
                            ->setSubject('Verify your email address on '.$siteName)
                            ->deliver();
                    }
                    $this->getRequest()->getSession()->write('Auth', $agent);
                }
            }

            echo \json_encode(['result' => $result, 'message' => $message, 'is_new' => $isNew ]);
            exit;
        }
    }

    public function ajaxUpdatePassword()
    {
        $this->autoRender = false;
        if ($this->request->is(['patch', 'post', 'put'])) {
            $error = false;
            $message = 'Password could not be updated. Please, try again.';
            $result = 'FAILED';
            $id = $this->request->getAttribute('identity')->get('id');
            $agent = $this->Agents->get($id);
            $password = trim($this->request->getData('password'));
            $newPassword = trim($this->request->getData('new_password'));
            $confirmPassword = trim($this->request->getData('confirm_password'));

            $isCorrect = $this->Agents->checkPassword($password, $agent);
            if ($isCorrect) {
                
                if($newPassword != $confirmPassword)
                {
                    $error =  true;
                    $message = ' Password must be the same with confirm password.';
                }

                if($password == $newPassword)
                {
                    $error =  true;
                    $message .= ' Password must not be the same with the old password';
                }
                
            } else {
                $error =  true;
                $message = 'Wrong current password.';
            }

            if($error == false)
            {
                $agent->password = $newPassword;
                $agent->password_changed = 1;
                if ($this->Agents->save($agent)) {
                    $message = 'Password has been updated.';
                    $result = 'OK';
                }
            }
            echo \json_encode(['result' => $result, 'message' => $message ]);
            exit;
        }
    }


}
