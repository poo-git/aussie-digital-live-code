<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\Mailer\Email;
use Cake\Routing\Router;
use Cake\Utility\Security;
use Cake\Utility\Text;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Core\Configure;
use Google\Authenticator\GoogleAuthenticator;

class UsersController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->loadComponent('Currency');
        $this->viewBuilder()->autoLayout(false);
        $this->Auth->allow(["twoFactor","forgetPassword", "resetPassword"]);
    }

    /**
     * Render the login page, if login successfully redirect t the dashboard
     * @param string $username
     * @param string  $password
     *
     * @return View
     */
    public function login() {
        if ($this->Auth->user()) {
            $this->redirect("admin/dashboard");
        }
        if ($this->request->is('post')) {
          $inputHashedPassword = (new DefaultPasswordHasher)->hash($this->request->data['password']);
          
          $users = $this->Users->find('all', ['conditions' => [
            'username' => $this->request->data['username'],
            'user_type' => "A",

        ]])->first();
        
// $users = $this->Users->query('select * from users');
//            $user_data=Set::extract("/Users/.",$users);
//            dd($user_data);
          //for username
            if($users){
              $user = $this->Users->get($users->id);
              if($user){
                $user = $this->Users->patchEntity($user, [
                    'old_password' => $this->request->data['password']
                        ], ['validate' => 'password']
                );
              $pass = $this->Users->patchEntity($user, ['password' => $this->request->data['password']],['validate' => 'password']);
              if($pass->errors('old_password')){
                $this->Flash->error('Invalid username or password, try again');
                return;
              }
            }
          }else{//for email
            $users = $this->Users->find('all', ['conditions' => [
            'email' => $this->request->data['username'],
            'user_type' => "A",

            ]])->first();
            if($users){
              $user = $this->Users->get($users->id);
              if($user){
                $user = $this->Users->patchEntity($user, [
                    'old_password' => $this->request->data['password']
                        ], ['validate' => 'password']
                );
              $pass = $this->Users->patchEntity($user, ['password' => $this->request->data['password']],['validate' => 'password']);
              if($pass->errors('old_password')){
                $this->Flash->error('Invalid username or password, try again');
                return;
              }
            }
          }
          }



            
            $this->Auth->setUser($users);
           //$user = $this->Auth->identify();
            $user = $this->Auth->user();

            if ($user) {
              //for two factor authentication
                // if ($user['user_type'] == "A" && $user['second_verification'] != 'Y') {
                if ($user['user_type'] == "A") {
                    $this->Auth->setUser($user);
                    if ($this->request->getData('rememberMe') == "on") {
                        $cookie = array();
                        $cookie['username'] = $this->request->data['username'];
                        $cookie['password'] = $this->request->data['password'];
                        $this->Cookie->config('path', '/admin/login');
                        $this->Cookie->write('rememberMe', $cookie, true, "1 week");
                        unset($this->request->data['rememberMe']);
                    } else {
                        $this->Cookie->config('path', '/admin/login');
                        $this->Cookie->delete('rememberMe');
                    }

                    /*maintain login logs */
                    $this->loadModel('LoginLogs');
                    $loginLogs = $this->LoginLogs->newEntity();
                    $loginLogs->user_id = $this->Auth->user('id');
                    $loginLogs->ip_address = $this->request->clientIp();
                    $this->LoginLogs->save($loginLogs);
                    /*end here */

                    return $this->redirect($this->Auth->redirectUrl());
                }else if($user['user_type'] == "A" && $user['second_verification'] == 'Y'){

                  $content['rand'] = mt_rand(100000, 999999);
                  $content['username'] = $user['username'];
                  $userdetail = $this->Users->get($user['id']);
                  $userdetail->two_step_code = $content['rand'];
                  $this->Users->save($userdetail);

                  $email = new Email('default');
                  $email
                          ->viewVars(['content' => $content])
                          ->template('second_step')
                          ->emailFormat('html')
                          ->from(Configure::read('Emails.admin'))
                          ->to($user['email'])
                          ->subject("2-step Verification")
                          ->send();
                  $this->Flash->success('We have sent you otp on your email.');
                  $this->redirect("admin/two-step?index=".$user['id']);
                  // $this->requestAction('admin/two-step',array('return','user_id'=>$user['id']));
                }else {
                    $this->Flash->error('Invalid username or password, try again');
                }
            } else {
                if(!empty($this->request->data['username'])){
                $this->Flash->error('Invalid username or password, try again');
                }
            }
        }
        $this->set("rememberMe", $this->Cookie->read('rememberMe'));
    }


    /**
     * Burn Token
     *
     * @return View
     */
    public function BurnToken()
    {
        $this->loadModel('BurnTokenHistory');
        $this->viewBuilder()->autoLayout('admin');
        if ($this->request->is('post')) {

            // print_r($this->request->data());die;
            $token_to_burn = $this->request->data['number_of_token'];
            $token_type = $this->request->data['token_type'];
            $resp_from_web3 =  $this->Currency->burn($token_to_burn,$token_type);
            if($resp_from_web3['status']){
                $this->Flash->success('Token has been burned successfully.');
                $BurnToken = $this->BurnTokenHistory->newEntity();
                $BurnToken->token_type = $token_type;
                $BurnToken->amount = $token_to_burn;
                $BurnToken->user_id = $this->Auth->user('id');
                $this->BurnTokenHistory->save($BurnToken);
            }else{
                // $this->Flash->error('Some Errors Occurred.');
                $this->Flash->error($resp_from_web3['Message']);
                // $this->render('burn_token');
            }

        }
        $this->autoRender = true;
        $this->set("token-burn", $user);

    }

    public function sendBurnToken()
    {
        if ($this->request->is('post')) {

            // print_r($this->request->data());die;
            $token_to_burn = $this->request->data['number_of_token'];
            $resp_from_web3 =  $this->Currency->burn($token_to_burn);
            if($resp_from_web3){
                $this->Flash->success('Token has been burned successfully.');
                $this->render('burn_token');
            }else{
                $this->Flash->error('Some Errors Occurred.');
                $this->render('burn_token');
            }

        }
    }
  

    /**
     * Change the account password
     *
     * @param string $old_password
     * @param string $new_password
     * @param string $confirm_password
     *
     * @return View
     */
    public function changePassword() {
        $this->viewBuilder()->autoLayout('admin');
        if ($this->request->is('post')) {
            $user = $this->Users->get($this->Auth->user('id'));
            if ($user) {
                $user = $this->Users->patchEntity($user, [
                    'old_password' => $this->request->data['old_password'],
                    'password' => $this->request->data['new_password'],
                    'new_password' => $this->request->data['new_password'],
                    'confirm_password' => $this->request->data['confirm_password']
                        ], ['validate' => 'password']
                );
                if ($this->Users->save($user)) {
                    $this->Flash->success('Your password has been updated.');
                } else {

                    if ($user->errors('old_password')) {
                        $error = $user->errors('old_password');
                        $this->Flash->error($error['custom_error']);
                    } else {
                        $this->Flash->error('Some Errors Occurred.');
                    }
                }
            } else {
                $this->Flash->error('Not logged in');
            }
        }
    }

    /**
     * send the reset password link to the email
     * @param string email
     *
     * @return View
     */
    public function forgetPassword() {
        if ($this->request->is('post')) {
            $user = $this->Users->findByEmail($this->request->data['email']);
            if ($user && ($user->user_type == "A")) {
                $user = $this->Users->patchEntity($user, [
                    'email' => $this->request->data['email']], ['validate' => 'email']
                );
                if (!$user->errors()) {
                    $key = Security::hash(Text::uuid(), 'sha512', true);
                    $user->reset_code = $key;
                    $content['username'] = $user->username;
                    $content['reset_url'] = Router::url("admin/reset", true) . "/" . $user->reset_code;

                    $email = new Email('default');
                    $email
                            ->viewVars(['content' => $content])
                            ->template('reset_password')
                            ->emailFormat('html')
                            ->subject("Forget Password")
                            ->from(Configure::read('Emails.admin'))
                            ->to($this->request->getData('email'));
                    if ($email->send()) {
                        $this->Users->save($user);
                        $this->Flash->success('Reset link has been sent.Please check your email .');
                    } else {
                        $this->Flash->error('Email server not configured!.');
                    }
                } else {
                    $this->Flash->error('Enter valid email format.');
                }
            } else {
                $this->Flash->error('This email is not correct!.');
            }
        }
    }

    /**
     * Rest the account password
     * @param string $token
     * @param string $new_password
     *
     * @return View
     */
    public function resetPassword($token = NUll) {
        $user = $this->Users->find()->where(["reset_code" => $token])->first();
        if ($this->request->is('post')) {
            $user = $this->Users->find()->where(["reset_code" => $this->request->data['token']])->first();
            if ($user) {
                $user->password = $this->request->data['new_password'];
                $user->reset_code = "";
                $this->Users->save($user);
                $this->render('reset_success');
            } else {
                $this->render('expire_reset_link');
            }
        }
        if ($user) {
            $this->set("token", $token);
        } else {
            $this->render('expire_reset_link');
        }
    }

    /**
     * Logout the user
     *
     * @return View
     */
    public function logout() {
        return $this->redirect($this->Auth->logout());
    }


    public function changeSecondVerification(){
        if ($this->request->is('post')) {
          $verificationStatus = $this->request->data['verification_status'];
          if (in_array($verificationStatus, ["Y", "N"])) {
              $user = $this->Users->get($this->Auth->User("id"));
              $user->second_verification = $verificationStatus;
              if ($this->Users->save($user)) {
                  if ($verificationStatus == "Y") {
                      $data = ['qr' => $user->g_auth_qr, 'success' => 1];
                  } else {
                      $data = ['qr' => "", 'success' => 0];
                  }
              } else {
                  $data = ['qr' => "", 'success' => 0];
              }
          } else {
              $data = ['qr' => "", 'success' => 0];
          }
          echo json_encode($data);
          die;
        }
    }

    public function twoFactor(){
      // code...
      if ($this->Auth->user()) {
          $this->redirect("admin/dashboard");
      }
      if ($this->request->is('post')) {

          $id = $this->request->data['user_id'];
          $user = $this->Users->get($id);
          $getSecondVerification = $this->request->data['otp'];

          $g_auth = new GoogleAuthenticator();
          if ($g_auth->checkCode($user->g_auth, $getSecondVerification) || ($user->two_step_code == $getSecondVerification)) {
              $this->Auth->setUser($user);
              //login log
              $this->loadModel('LoginLogs');
              $loginLogs = $this->LoginLogs->newEntity();
              $loginLogs->user_id = $this->Auth->user('id');
              $loginLogs->ip_address = $this->request->clientIp();
              $this->LoginLogs->save($loginLogs);
              return $this->redirect($this->Auth->redirectUrl());

          } else {

            $this->Flash->error('Invalid Code');
          }
      }
    }

}
