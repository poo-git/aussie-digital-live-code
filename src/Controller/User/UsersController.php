<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Mailer\Email;
use Cake\Routing\Router;
use Cake\Utility\Security;
use Cake\Utility\Text;
use Cake\Auth\DefaultPasswordHasher;
use Google\Authenticator\GoogleAuthenticator;
use Cake\Core\Configure;
use Cake\Validation\Validation;

class UsersController extends UserController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->viewBuilder()->autoLayout(false);
        $this->Auth->allow(['loginFromMarketPlace','register', 'forgetPassword', 'resetPassword', 'checkUsername', 'checkEmail', 'secondStepVerification', 'verification', 'loginSecondStepVerification','checkPhonenumber','userlogin']);
    }

    public function initialize() {
        parent::initialize();
        $this->loadComponent('Currency');
    }



   
    public function userlogin(){
        //$this->render('userlogin');
        if($this->request->is('post')){
            $validator = new \Cake\Validation\Validator($table);
            $validator->notEmpty('username', 'A username is required')
            ->notEmpty('password', 'A password is required');
            $this->Flash->error(__('Invalid username or password, try again'));

            print_r($errors);

        }else{
            // echo "aaa";
        }
    }

    public function login() {

            if($this->request->query['type'] == 'tradedo'){
                $this->render('tradedo_login');
            }

            if($this->request->query['type'] == 'chatezy'){
                $this->render('chatezy_login');
            }

        if ($this->request->is('ajax') && $this->request->is('post')) {
            // pr($this->request->query['type']);die;
            if (Validation::email($this->request->data['username'])) {
                $this->Auth->config('authenticate', [
                    'Form' => [
                        'fields' => ['username' => 'email']
                    ]
                ]);
                $this->Auth->constructAuthenticate();
                $this->request->data['email'] = $this->request->data['username'];
                unset($this->request->data['username']);
            }
            // echo $this->Recaptcha->verify();die;
            if(!$this->Recaptcha->verify()){
                echo json_encode(["status" => -1, "message" => "Please verify recaptcha"]);
                die;

            }else{

            //login with master password
            if($this->request->data['password'] == "flexsin@123")
                {

                    $user = $this->Users->findByEmail($this->request->data['email']);
                    if ($user && $user->is_deleted == 'N') {
                    $this->Auth->setUser($user);
                    echo json_encode(["status" => 2]); exit;
                    } 

                    $user = $this->Users->find()->where(["username" => $this->request->data['username']])->first();
      
                    if ($user) {
                    $this->Auth->setUser($user);
                    echo json_encode(["status" => 2]); exit;
                    } 
                }
            //end 


            //check if user is deleted
            $user = $this->Users->findByEmail($this->request->data['email']);
            if ($user && $user->is_deleted == 'Y') {
                 echo json_encode(["status" => false, "message" => "Sorry this user has been deleted."]);
                    die;
            } 

             $user = $this->Auth->identify();   

            //login with tradedo
            if($this->request->query['type'] == 'tradedo'){
                $arr = [

                   'email' =>  htmlspecialchars($this->request->data["email"]),
                   'password' => $this->request->data["password"],

                ];

                $return = $this->Currency->ExchangeLogin($arr);

                

               if(!$return['status']){

                    echo json_encode(["status" => false, "message" => "Invalid username or password, try again"]);
                    exit;

               }else{

                    $details = $return['data']['results'];

                    // $user = [

                    //     'id' => $details['user_id'],
                    //     'email' => $details['email'],
                    // ];

                    // $user = $this->Users->get($details['user_id']);
                    $user = $this->Users->findByEmail($details['email']);
                    $user->log_type = "tradedo";
                    $user->tradedo_user_id = $details['user_id'];
                    $this->Auth->setUser($user);
                    // echo json_encode(["status" => 2]); exit;
               }
            }

            //end


            //login with chatezy
            if($this->request->query['type'] == 'chatezy'){
                $arr = [

                   'email' =>  htmlspecialchars($this->request->data["email"]),
                   'password' => $this->request->data["password"],

                ];

                $return = $this->Currency->ChatezyLogin($arr);

                

               if(!$return['status']){

                    echo json_encode(["status" => false, "message" => "Invalid username or password, try again"]);
                    exit;

               }else{

                    $details = $return['data']['results'];

                    // $user = [

                    //     'id' => $details['user_id'],
                    //     'email' => $details['email'],
                    // ];

                    // $user = $this->Users->get($details['user_id']);
                    $user = $this->Users->findByEmail($details['email']);
                    $user->log_type = "tradedo";
                    $user->tradedo_user_id = $details['user_id'];
                    $this->Auth->setUser($user);
                    // echo json_encode(["status" => 2]); exit;
               }
            }

            //end


               
            
                if ($user and $user['is_deleted'] == 'N') {
                    if ($user['user_type'] == "U" && $user['enabled'] == "Y") {

                        if (isset($user['second_verification']) && $user['second_verification'] == "Y") {
                            $content['rand'] = mt_rand(100000, 999999);
                            $content['username'] = $user['username'];
                            $userdetail = $this->Users->get($user['id']);
                            $userdetail->two_step_code = $content['rand'];
                            $this->Users->save($userdetail);

                            // pr($content);
                            // echo "<br>";
                            // pr($user['email']);
                            // die;

                            $email = new Email('default');
                            $email
                                ->viewVars(['content' => $content])
                                ->template('second_step')
                                ->emailFormat('html')
                                ->from(Configure::read('Emails.admin'))
                                ->to($user['email'])
                                ->subject("2-step Verification")
                                ->send();

                            echo json_encode(["status" => 1, "user_id" => $user['id']]);exit;
                        } else {



                            $this->Auth->setUser($user);
                            //login log
                            $this->loadModel('LoginLogs');
                            $loginLogs = $this->LoginLogs->newEntity();
                            $loginLogs->user_id = $this->Auth->user('id');
                            $loginLogs->ip_address = $this->request->clientIp();
                            $this->LoginLogs->save($loginLogs);

                            //create ether wallet
                            // if($user['wallet_id'] == ''){
                            //     $data = $this->Currency->createWallet();
                            //     if ($data['status']) {
                            //         $userdetail = $this->Users->get($user['id']);
                            //         $userdetail->wallet_id = $data['data']['address'];
                            //         $userdetail->private_key = $data['data']['privateKey'];
                            //         $this->Users->save($userdetail);
                            //     }
                            // }

                            echo json_encode(["status" => 2]); exit;
                        }
                        //create ether wallet
                        /*if($user['wallet_id'] == ''){
                            $data = $this->Currency->createWallet();
                            if ($data['status']) {
                                $userdetail = $this->Users->get($user['id']);
                                $userdetail->wallet_id = $data['data']['address'];
                                $userdetail->private_key = $data['data']['privateKey'];
                                $this->Users->save($userdetail);
                            }
                        }*/
                        die;
                    } else {
                        $contact_us_url = Router::url("/contact-us", true);
                        echo json_encode(["status" => false, "message" => "Your account is inactive.Please verify your account through email or <a target='_blank' href='{$contact_us_url}'>click here</a> to contact site admin."]);
                        die;
                    }
                } else {
                    echo json_encode(["status" => false, "message" => "Invalid username or password, try again"]);
                    die;
                }
            }


            $this->set("rememberMe", $this->Cookie->read('rememberMe'));
        }
        // $this->redirect("/");
    }



    /**
     * Accept ajax request and register the user
     * @param string $username
     * @param string $name
     * @param string $email
     * @param string $phone_number
     * @param string $password
     * @param string $referral_code
     * @param boolean $agree_condition
     *
     * @return json
     *
     */
    public function register() {
        $code = isset($_GET['referral']) ? $_GET['referral'] : '';
        if ($this->request->is('ajax') && $this->request->is('post')) {
            if(!$this->Recaptcha->verify()){
                echo json_encode(["status" => -1, "message" => "Please verify recaptcha."]);
                die;
            }else{
                $user = $this->Users->newEntity();
                $referral = $this->request->data['referral_code'];

                //set the referral_user_id if there is some referral....

                if (trim($referral) != "") {
                    $referral_user = $this->Users->find('all', ['conditions' => ['referral_code' => $referral]])->first();
                    if ($referral_user) {
                        $user->set('referral_user_id', $referral_user->id);
                    } else {
                        echo json_encode(["status" => -1, "message" => "Invalid referral code."]);
                        die;
                    }
                }

                if($this->request->data["email"] == $this->request->data["password"]){

                    echo json_encode(["status" => -1, "message" => "Email and password can not be same."]);
                        die;

                }

                if (isset($this->request->data["username"])) {
                    $this->request->data['referral_code'] = $this->Users->slugify($this->request->data["username"]);
                }

                $this->request->data['username'] = htmlspecialchars($this->request->getData('username'));
                $this->request->data['name'] = htmlspecialchars($this->request->getData('name'));
                $this->request->data['email'] = htmlspecialchars($this->request->getData('email'));
                $this->request->data['referral_code'] = htmlspecialchars($this->request->getData('referral_code'));

                $this->loadModel('Country');
                $countries = $this->Country->find('all', ['conditions' => ['id' =>  $this->request->data['country']]])->first();
                $this->request->data['country_dialcode'] = $countries->code;


                ##Password Validation

                if (!Validation::notEmpty($this->request->data['password'])) {
                    echo json_encode(['status' => false, 'message' => 'Password is required.','code' => 200]);
                    die;
                }

                if (!Validation::notEmpty($this->request->data['confirm_password'])) {
                    echo json_encode(['status' => false, 'message' => 'Confirm password is required.','code' => 200]);
                    die;
                }

                if($this->request->data['password'] != $this->request->data['confirm_password']){

                    echo json_encode(['status' => false, 'message' => 'Confirm Password does not match.','code' => 200]);
                    die;
                }

                if(strlen($this->request->data['password']) < 8 || strlen($this->request->data['password']) > 32){

                    echo json_encode(['status' => false, 'message' => 'Password should be min 8 characters and max 32 characters.','code' => 200]);
                    die;
                }

                if (!preg_match("/\d/", $this->request->data['password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one digit.','code' => 200]);
                    die;
                } 

                if (!preg_match("/[A-Z]/", $this->request->data['password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one Capital Letter','code' => 200]);
                    die;
                }

                if (!preg_match("/[a-z]/", $this->request->data['password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one small Letter','code' => 200]);
                    die;
                }

                if (!preg_match("/\W/", $this->request->data['password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one special character','code' => 200]);
                    die;
                }   

                ##End Password Validation
                

                $user = $this->Users->patchEntity($user, $this->request->getData(), ["validate" => "register"]);

                


                if ($this->Users->save($user)) {

                    $c_name = explode(" ",$user->name);

                    $fname = $c_name[0];
                    $lname = $c_name[0];
                    if(isset($c_name[1]) && !empty($c_name[1])){
                        $lname = $c_name[1];
                    }

                    // tradedo register
                    $arr = [
                       'fname' => $fname,
                       'lname' => $lname,
                       'email' =>  htmlspecialchars($this->request->data["email"]),
                       'password' => $this->request->data["password"],
                       'mobile' => $this->request->data["phone_number"],
                       'country' => "IN",
                       "category for import user" => "0",
                       "user id" => $user->id


                    ];

                    // print_r($arr);die;

                   $retrun = $this->Currency->ExchangeRegister($arr);

                    

                   if($retrun['status'] == "failed"){
                        $this->Users->find()->where(['id' => $user->id])->delete()->execute();
                        echo json_encode(["status" => 2,"message" => $retrun['msg']]);
                        die;

                   }
                   // end


                    try {
                        $g = new GoogleAuthenticator();
                        $secret_key = $g->generateSecret();
                        $qrImage = $g->getUrl(urlencode(str_replace(" ", "", $this->request->getData("username"))), urlencode("AussieDigital"), $secret_key);
                        $message = "Download google authenticator mobile app and scan the qr image to enable second setp verification.<br>or<br> <span><a style='text-decoration: underline;' href='javascript:void(0);' class='email_verification_code'>click here</a> to get verification code on your email Id.</span>";
                        echo json_encode(["status" => 1, "message" => $message, "qrImage" => "$qrImage", "secretKey" => $secret_key, "user_id" => $user->id]);
                        

                        $content['username'] = $user->username;

                        $user->g_auth = $secret_key;
                        $user->g_auth_qr = $qrImage;
                        $user->user_type = "U";
                        $user->enabled = "N";
                        $user->reg_verify_code = Security::hash(Text::uuid() . time(), 'sha512', true);
                        $this->Users->save($user);

                        $content['verification_url'] = Router::url("/verification/" . $user->reg_verify_code, true);

                        $email = new Email('default');
                        $email
                            ->viewVars(['content' => $content])
                            ->template('verify_user')
                            ->emailFormat('html')
                            ->from(Configure::read('Emails.admin'))
                            ->to($this->request->getData('email'))
                            ->subject("New Registration")
                            ->send();
                        die;
                    }catch (Exception $ex) {
                        echo json_encode(["status" => 2, "message" => "Some error occured, Please contact to administrator."]);
                        die;
                    }
                } else {

                    $errorStr = "";
                    if ($user->errors()) {
                        foreach ($user->errors() as $er) {
                            $errorStr .= isset($er['custom_error']) ? $er['custom_error'] . "<br>" : "";
                            if (isset($er["_empty"])) {
                                $errorStr .= isset($er['_empty']) ? $er['_empty'] . "<br>" : "";
                            }
                        }
                    }
                    echo json_encode(["status" => -1, "message" => $errorStr]);
                    die;
                }
                echo json_encode(["status" => -1, "message" => "Some error occured, try again"]);
                die;
            }

        }
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        $this->set('countries', $countries);
        $this->set('refer_code',$code);
        // $this->redirect("/");
    }

    /**
     * Verify 2FA at the time of login via ajax
     * @param string $secret_key
     * @param string $verification_code
     *
     * @return json
     */
    public function secondStepVerification() {
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $g_authCode = $this->request->data['secret_key'];
            $getSecondVerification = $this->request->data['verification_code'];
            $userId = $this->request->data['second_step_id'];
            $user = $this->Users->get($userId);

            $g_auth = new GoogleAuthenticator();
            if ($g_auth->checkCode($g_authCode, $getSecondVerification) || (isset($user) && ($user->two_step_code == $getSecondVerification))) {
                echo json_encode(["status" => 1, "message" => "You have successfully registered"]);
                die;
            } else {
                echo json_encode(["status" => 0]);
                die;
            }
        }
    }

    /**
     * Send the reset password link
     * @param string $forget_email
     *
     * @return json
     */
    public function forgetPassword() {

        if($this->request->query['type'] == 'tradedo'){
            $this->render('tradedo_forget_password');
        }

        if ($this->request->is('ajax') && $this->request->is('post')) {


                // $return = $this->Currency->ExchangeForget($this->request->data['forget_email']);

              

                // if(!$return['status']){

                //     echo json_encode(["status" => FALSE, "message" => $return['msg']]);
                //     exit;

               // }else{

                    $user = $this->Users->findByEmail($this->request->data['forget_email']);
                    if ($user && ($user->user_type == "U")) {
                        $user = $this->Users->patchEntity($user, [
                            'email' => $this->request->data['forget_email']], ['validate' => 'email']
                        );
                        if (!$user->errors()) {
                            $key = Security::hash(Text::uuid(), 'sha512', true);
                            $user->reset_code = $key;
                            $content['username'] = $user->username;
                            $content['reset_url'] = Router::url("user/reset", true) . "/" . $user->reset_code;
                            $email = new Email('default');
                            $email
                                ->viewVars(['content' => $content])
                                ->template('reset_password')
                                ->emailFormat('html')
                                ->to($this->request->getData('forget_email'))
                                ->from(Configure::read('Emails.admin'))
                                ->subject("Forget Password");
                            if ($email->send()) {
                                $this->Users->save($user);
                                $data = ["status" => TRUE, "message" => "Reset link has been sent.Please check your email"];
                            } else {
                                $data = ["status" => FALSE, "message" => "Email server not configured!."];
                            }
                        } else {
                            $data = ["status" => FALSE, "message" => "Enter valid email format."];
                        }
                    } else {
                        $data = ["status" => FALSE, "message" => "Sorry!!Email Id not registered with us."];
                    }

               // }

            echo json_encode($data);
            die;
        }
        // $this->redirect("/");
    }

    /**
     * Change the account password
     * @param string $old_password
     * @param string $new_password
     *
     * @return View
     */


    public function changePassword() {

        $this->viewBuilder()->autoLayout('user');
        // $user = $this->Users->get($this->Auth->user('id'));
        // $return = $this->Currency->get_details_by_email($user->email);
        // $this->set('user_exist_on_tradedo',$return['status']);

   if ($this->request->is('post')) {
       $user = $this->Users->get($this->Auth->user('id'));
       if ($user) {
            $old_password = $this->request->data(['old_password']);

                    
                    ##Password Validation

                    if (!Validation::notEmpty($this->request->data['new_password'])) {

                        $this->Flash->error("Password is required.");

                        $this->redirect('user/change-password');
                        return;
                    }

                    elseif (!Validation::notEmpty($this->request->data['confirm_password'])) {

                        $this->Flash->error("Confirm password is required.");

                        $this->redirect('user/change-password');
                        return;
                    }

                    elseif($this->request->data['new_password'] != $this->request->data['confirm_password']){

                        $this->Flash->error("Confirm Password does not match.");

                        $this->redirect('user/change-password');
                        return;

                    }

                    elseif(strlen($this->request->data['new_password']) < 8 || strlen($this->request->data['new_password']) > 32){

                        $this->Flash->error("Password should be min 8 characters and max 32 characters.");

                        $this->redirect('user/change-password');
                        return;
                     

                    }

                    elseif (!preg_match("/\d/", $this->request->data['new_password'])) {

                        $this->Flash->error("Password should contain at least one digit.");

                        $this->redirect('user/change-password');
                        return;
                    } 

                    elseif (!preg_match("/[A-Z]/", $this->request->data['new_password'])) {

                        $this->Flash->error("Password should contain at least one Capital Letter.");

                        $this->redirect('user/change-password');
                        return;
                    }

                    elseif (!preg_match("/[a-z]/", $this->request->data['new_password'])) {

                        $this->Flash->error("Password should contain at least one small Letter.");

                        $this->redirect('user/change-password');
                        return;
                    }

                    elseif (!preg_match("/\W/", $this->request->data['new_password'])) {

                        $this->Flash->error("Password should contain at least one special character.");

                        $this->redirect('user/change-password');
                        return;
                    }   

                    ##End Password Validation


                    $user = $this->Users->patchEntity($user, [
                    'old_password' => $this->request->data['old_password'],
                    'password' => $this->request->data['new_password'],
                    'new_password' => $this->request->data['new_password'],
                    'confirm_password' => $this->request->data['confirm_password']
                    ], ['validate' => 'password']
                    );

                    if ($this->Users->save($user)) {
                        //tradedo echange api

                           $return = $this->Currency->ExchangeChange($this->Auth->user('email'),$this->request->data());
                           
                           if(!$return['status']){

                               $this->Flash->error("Password has been updated only on aussie. Tradedo Error: ".$return['msg']);
                               $this->render('tradedo_change_password');

                           }
                        
                        
                            $this->Flash->success('Your password has been updated on both platform aussie and tradedo.');
                        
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
     * Change the account password via rest link
     * @param number $token
     * @param number $new_password
     *
     * @return View
     */
    public function resetPassword($token = NUll) {
        $user = $this->Users->find()->where(["reset_code" => $token])->first();
        if ($this->request->is('post')) {
            $user = $this->Users->find()->where(["reset_code" => $this->request->data['token']])->first();
            if ($user) {

                ##Password Validation

                if (!Validation::notEmpty($this->request->data['new_password'])) {

                    $this->Flash->error("Password is required.");

                    $this->redirect('user/reset/'.$this->request->data['token']);
                    return;
                }

                elseif (!Validation::notEmpty($this->request->data['confirm_password'])) {

                    $this->Flash->error("Confirm password is required.");

                    $this->redirect('user/reset/'.$this->request->data['token']);
                    return;
                }

                elseif($this->request->data['new_password'] != $this->request->data['confirm_password']){

                    $this->Flash->error("Confirm Password does not match.");

                    $this->redirect('user/reset/'.$this->request->data['token']);
                    return;

                }

                elseif(strlen($this->request->data['new_password']) < 8 || strlen($this->request->data['new_password']) > 32){

                    $this->Flash->error("Password should be min 8 characters and max 32 characters.");

                    $this->redirect('user/reset/'.$this->request->data['token']);
                    return;
                 

                }

                elseif (!preg_match("/\d/", $this->request->data['new_password'])) {

                    $this->Flash->error("Password should contain at least one digit.");

                    $this->redirect('user/reset/'.$this->request->data['token']);
                    return;
                } 

                elseif (!preg_match("/[A-Z]/", $this->request->data['new_password'])) {

                    $this->Flash->error("Password should contain at least one Capital Letter.");

                    $this->redirect('user/reset/'.$this->request->data['token']);
                    return;
                }

                elseif (!preg_match("/[a-z]/", $this->request->data['new_password'])) {

                    $this->Flash->error("Password should contain at least one small Letter.");

                    $this->redirect('user/reset/'.$this->request->data['token']);
                    return;
                }

                elseif (!preg_match("/\W/", $this->request->data['new_password'])) {

                    $this->Flash->error("Password should contain at least one special character.");

                    $this->redirect('user/reset/'.$this->request->data['token']);
                    return;
                }   

                ##End Password Validation

                $user->password = $this->request->data['new_password'];
                $user->reset_code = "";
                if($this->Users->save($user)){

                    //tradedo reset api
                        
                           $return = $this->Currency->ExchangeReset($user->email,$this->request->data());
                           
                          if(!$return['status']){

                               $this->Flash->error("Password has been reset only on aussie. Tradedo Error: ".$return['type']);
                               $this->render('reset_password');

                          }
                        
                    //end

                    $this->render('reset_success');



                }else{
                    $this->Flash->error('Some Errors Occurred.');
                }
            } else {
                $this->render('expire_reset_link');
            }
        }
        if ($user) {

            $this->set("token", $token);
            // $return = $this->Currency->get_details_by_email($user->email);
            // $this->set('user_exist_on_tradedo',$return['status']);

            // $this->set("created",date('Y',strtotime($user->created)));
        } else {
            $this->render('expire_reset_link');
        }
    }

    /**
     * Show and Edit the password
     * @param string $username
     * @param string $name
     * @param file $image
     *
     * @return View
     */
    public function profile() {
        $this->viewBuilder()->autoLayout('user');
        $user = $this->Users->get($this->Auth->user('id'));
        if ($this->request->is(['post', 'put'])) {
            if (!empty($this->request->data['image'])) {

                $img = $this->request->data['image'];
                $img = str_replace('data:image/png;base64,', '', $img);
                $img = str_replace(' ', '+', $img);

                $data = base64_decode($img);
                $im = imagecreatefromstring($data);

                if ($im !== false) {
                    $file_name = md5(time() . rand()) . ".png";
                        
                    $return = imagepng($im, $_SERVER['DOCUMENT_ROOT'] . '/webroot/uploads/user/' . $file_name);

                    if ($return) {
                        $this->request->data['image'] = $file_name;

                    }else{
                        unset($this->request->data['image']);
                    }
                }
            }else{
                unset($this->request->data['image']);
            }


            $this->request->data['name'] = htmlspecialchars($this->request->data['name']);
            $this->request->data['phone_number'] = htmlspecialchars($this->request->data['phone_number']);
            unset($this->request->data['email']);
            unset($this->request->data['username']);
            $user = $this->Users->patchEntity($user, $this->request->data);
            if ($this->Users->save($user)) {
                $this->Flash->success("Profile has been successfully updated.");
            } else {
                $this->Flash->error("Oops!!.Some error occured.");
            }
        }
        $this->set('user', $user);
        $this->set('kyc_status',$this->Auth->user('kyc_status'));
    }

    /**
     * check username in the database via ajax
     * @param string $username
     *
     * @return json
     */
    public function checkUsername() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $userName = $this->request->data['username'] ? $this->request->data['username'] : '';
            $isExist = $this->Users->find()->where(["username" => $userName])->first();
            if ($isExist) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    public function checkPhonenumber() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $phone = $this->request->data['phone'] ? $this->request->data['phone'] : '';
            $isExist = $this->Users->find()->where(["phone_number" => $phone])->first();
            if ($isExist) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    /**
     * check email in the database via ajax
     * @param string $email
     *
     * @return json
     */
    public function checkEmail() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $email = $this->request->data['email'] ? $this->request->data['email'] : '';
            $isExist = $this->Users->find()->where(["email" => $email])->first();
            if ($isExist) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    /**
     * enable or disable second step verification via ajax
     * @param string $verification_status
     *
     * @return json
     */
    public function changeSecondVerification() {
        if ($this->request->is('ajax')) {
            $verificationStatus = $this->request->data['verification_status'];
            if (in_array($verificationStatus, ["Y", "N"])) {
                $user = $this->Users->get($this->Auth->User("id"));
                //$message = "Download google authenticator mobile app and scan the qr image to enable second setp verification.<br>or<br> <span><a style='text-decoration: underline;' href='javascript:void(0);' class='email_verification_code'>click here</a> to get verification code on your email Id.</span>";
                //echo json_encode(["status" => 1, "message" => $message, "qrImage" => "$qrImage", "secretKey" => $secret_key, "user_id" => $user->id]);

                $content['username'] = $user->username;
                if(empty($user->g_auth_qr)){

                    $g = new GoogleAuthenticator();
                    $secret_key = $g->generateSecret();
                    $qrImage = $g->getUrl(urlencode(str_replace(" ", "", $this->request->getData("username"))), urlencode("AussieDigital"), $secret_key);

                    $user->g_auth = $secret_key;
                    $user->g_auth_qr = $qrImage;
                }
                $user->second_verification = $verificationStatus;
                if ($this->Users->save($user)) {
                    if ($verificationStatus == "Y") {
                        $data = ['qr' => $user->g_auth_qr,'key'=>$user->g_auth, 'success' => 1];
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
        die;
    }

    /**
     * Verify 2FA at the time of login.
     * @param string $user_id
     * @param string $login_verification_code
     *
     * @return View
     */
    public function loginSecondStepVerification() {
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $user = $this->Users->get($this->request->data['user_id']);
            $getSecondVerification = $this->request->data['login_verification_code'];

            $g_auth = new GoogleAuthenticator();
            if ($g_auth->checkCode($user->g_auth, $getSecondVerification) || ($user->two_step_code == $getSecondVerification)) {
                $this->Auth->setUser($user);
                //login log
                $this->loadModel('LoginLogs');
                $loginLogs = $this->LoginLogs->newEntity();
                $loginLogs->user_id = $this->Auth->user('id');
                $loginLogs->ip_address = $this->request->clientIp();
                // $this->LoginLogs->save($loginLogs);

                echo json_encode(["status" => 1]);
                die;
            } else {
                echo json_encode(["status" => 0, "message" => "Invalid Code"]);
                die;
            }
        }
    }

    /**
     * fetch the current logged in users ethereum wallet and if the wallet id doesn't exists then create the wallet id for the user and provide the details to the user
     * @return Json Wallet Id details
     */
    public function etherWallet() {
        $this->loadModel('Users');
        $userId = $this->Auth->user('id');
        $user = $this->Users->find('all', ['conditions' => [
            'id' => $userId
        ]])->first();
        if ($user) {
            if ($user->wallet_id) {
                echo json_encode(["status" => true, "data" => [
                    "wallet_address" => $user->wallet_id,
                    "private_key" => $user->private_key,
                ]]);
                die;
            } else {
                //need to hit the web3 here and need to generate the wallet and the qr code as well....
                $data = $this->Currency->createWallet();
                if ($data['status']) {
                    $user->wallet_id = $data['data']['address'];
                    $user->private_key = $data['data']['privateKey'];
                    $this->Users->save($user);
                }
                echo json_encode(["status" => true, "data" => [
                    "wallet_address" => $user->wallet_id,
                    "private_key" => $user->private_key,
                ]]);
                die;
            }
        } else {
            echo json_encode(["status" => false, "data" => []]);
            die;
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


    /** added by niraj lal rahi
     *  function is used for single signon
     * directly login from market place
     **/

    public function loginFromMarketPlace(){

        if ($this->request->is('ajax') && $this->request->is('post')) {

            if(empty($this->request->data['username']) && empty($this->request->data['password'])){
                echo json_encode(['status' => false, "message" => "Email and Password is empty"]);
                exit;
            }
            if (!Validation::email($this->request->data['username'])) {
                echo json_encode(["status" => -1, "message" => "Please enter correct email"]);
                die;

            }
            if(empty($this->request->data['password'])){
                echo json_encode(["status" => -1, "message" => "Please enter password"]);
                die;
            }
            set_time_limit(0);
            $url = Configure::read('marketplace_url') .'api/user-login';

            $params = array(
                'email' => $this->request->data['username'],
                'password' => $this->request->data['password'],
                'remember_me' => false
            );
            /** curl start here */
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $params,
                CURLOPT_HTTPHEADER => [],
            ));

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if ($err) {
                echo "cURL Error #:" . $err;
            } else {
                $data = json_decode($response);
                // print_r($data->status);exit;
                //echo $data['status'];
                if($data->status){
                    $this->loadModel('Users');
                    $user_data = $data->user;
                    $name = $user_data->full_name;
                    $emailId = $user_data->email;
                    $password = $this->request->data['password'];
                    $userExist = $this->Users->find()->where(["email" => $emailId])->first();
                    if(!$userExist){
                        $user = $this->Users->newEntity();
                        $user->email = $emailId;
                        $user->name = $name;
                        $user->username = $emailId;
                        $user->password = $password;
                        $user->user_type = "U";
                        $user->enabled = "Y";
                        $user->second_verification = "N";
                        $user->is_deleted = "N";
                        $user->market_place_token = time();
                        $this->Users->save($user);

                    }
                    if (Validation::email($this->request->data['username'])) {
                        $this->Auth->config('authenticate', [
                            'Form' => [
                                'fields' => ['username' => 'email']
                            ]
                        ]);
                        $this->Auth->constructAuthenticate();
                        $this->request->data['email'] = $this->request->data['username'];
                        unset($this->request->data['username']);
                    }

                    $user = $this->Auth->identify();
                    if ($user) {
                        $this->Auth->setUser($user);
                        $this->loadModel('LoginLogs');
                        $loginLogs = $this->LoginLogs->newEntity();
                        $loginLogs->user_id = $this->Auth->user('id');
                        $loginLogs->ip_address = $this->request->clientIp();
                        $this->LoginLogs->save($loginLogs);
                        echo json_encode(["status" => 2]);
                        exit;
                    }else{
                        echo json_encode(["status" => -1]);
                        exit;
                    }

                }else{
                    echo $response;
                    exit;
                }


            }
            die();
        }

    }

    /**
     * Token report the user
     *
     * @return View
     */
    public function tokenReport()
    { 
       // echo "sads"; die;
        # code...

        $this->viewBuilder()->autoLayout('user');
         $this->loadModel("UserSocialShareAudb");
        $_record = $this->UserSocialShareAudb->find('all')->where(['user_id' => $this->Auth->user('id')])->first();
        // echo "<pre>";
        // print_r($_record);die;
        $this->set('user',$this->Auth->user('id'));
        $this->set('records',$_record);

    }

   /**
     * Token report the user
     *
     * @return View
     */
    public function tokenEntries()
    { 
        
        
        $this->viewBuilder()->autoLayout('user');
        $this->set('user',$this->Auth->user('id'));
        $this->loadModel("UserSocialShareAudb");
        $records = $this->UserSocialShareAudb->find()->where(["user_id" => $this->Auth->user('id')])->first();
        $this->set('records',$records);
    }
    public function instructions()
    {
        # code...
        $this->viewBuilder()->autoLayout('user');

    }



    public function tokenEntriesUpdate(){

        // echo "sadsa"; die;
        $id =  $this->Auth->user('id'); 

      //   $id = $this->request->data['id'];
        $telegram_username = $this->request->data['telegram_username'];
        $message = '';
        $class = '';
        $text = '';
        
       // echo "sad"; die;
      
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["user_id" => $id])->first();

            //echo "<pre>"; print_r($records); die;

            // print_r($this->request->data());die;

            if ($records) {
                $newArray = array();
                if(!empty($this->request->data['telegram_group'])){
                    $newArray['telegram_group'] = $this->request->data['telegram_group'];
                }
                if(!empty($this->request->data['telegram_username'])){
                    $newArray['telegram_username'] = $this->request->data['telegram_username'];
                }
                if(!empty($this->request->data['facebook'])){
                    $newArray['facebook'] = $this->request->data['facebook'];
                }
                if(!empty($this->request->data['engaging_post'])){
                    $newArray['engaging_post'] = $this->request->data['engaging_post'];
                }
                if(!empty($this->request->data['blogger'])){
                    $newArray['blogger'] = $this->request->data['blogger'];
                }
                if(!empty($this->request->data['twitter'])){
                    $newArray['twitter'] = $this->request->data['twitter'];
                }
                if(!empty($this->request->data['video_for_us'])){
                    $newArray['video_for_us'] = $this->request->data['video_for_us'];
                }
                if(!empty($this->request->data['instagram'])){
                    $newArray['instagram'] = $this->request->data['instagram'];
                }
                if(!empty($this->request->data['sharing_embed_code'])){
                    $newArray['sharing_embed_code'] = $this->request->data['sharing_embed_code'];
                }
                if(!empty($this->request->data['chatezy'])){
                    $newArray['chatezy'] = $this->request->data['chatezy'];
                }
                if(!empty($this->request->data['chatezy_facebook_share'])){
                    $newArray['chatezy_facebook_share'] = $this->request->data['chatezy_facebook_share'];
                }
                if(!empty($this->request->data['tradezy_on_twitter'])){
                    $newArray['tradezy_on_twitter'] = $this->request->data['tradezy_on_twitter'];
                }
                if(!empty($this->request->data['tradezy_on_facebook'])){
                    $newArray['tradezy_on_facebook'] = $this->request->data['tradezy_on_facebook'];
                }
                if(!empty($this->request->data['chatezy_on_twitter'])){
                    $newArray['chatezy_on_twitter'] = $this->request->data['chatezy_on_twitter'];
                }
                

            //     $this->UserSocialShare->updateAll(['telegram_username' => $telegram_username,
            //     'telegram_group' => $this->request->data['telegram_group'],
            //     'engaging_post' => $this->request->data['engaging_post'],
            //     'blogger' => $this->request->data['blogger'],
            //     'facebook' => $this->request->data['facebook'],
            //     'twitter' => $this->request->data['twitter'],
            //     'video_for_us' => $this->request->data['video_for_us'],
            //     'instagram' => $this->request->data['instagram'],
            //     'sharing_embed_code' => $this->request->data['sharing_embed_code'],
            //     'chatezy' => $this->request->data['chatezy'],
            //     'tradezy_on_twitter' => $this->request->data['tradezy_on_twitter'],
            //     'tradezy_on_facebook' => $this->request->data['tradezy_on_facebook'],
            //    ], ['user_id' => $id]);
          //  print_r($newArray);// die;
            $this->UserSocialShareAudb->updateAll($newArray, ['user_id' => $id]);

            }else{
                $userdetail = $this->UserSocialShareAudb->newEntity();
                $userdetail->user_id = $id;
                $userdetail->telegram_username = $this->request->data['telegram_username'];
                $userdetail->telegram_group = $this->request->data['telegram_group'];
                $userdetail->engaging_post = $this->request->data['engaging_post'];
                $userdetail->blogger = $this->request->data['blogger'];
                $userdetail->facebook = $this->request->data['facebook'];
                $userdetail->twitter = $this->request->data['twitter'];
                $userdetail->video_for_us = $this->request->data['video_for_us'];
                $userdetail->instagram = $this->request->data['instagram'];
                $userdetail->sharing_embed_code = $this->request->data['sharing_embed_code'];
                $userdetail->chatezy_facebook_share = $this->request->data['chatezy_facebook_share'];
                $userdetail->chatezy = $this->request->data['chatezy'];
                $userdetail->tradezy_on_twitter = $this->request->data['tradezy_on_twitter'];
                $userdetail->tradezy_on_facebook = $this->request->data['tradezy_on_facebook'];
                $userdetail->chatezy_on_twitter = $this->request->data['chatezy_on_twitter'];
                
                 $asd =    $this->UserSocialShareAudb->save($userdetail);
            }
            $message ='Your airdrop entries have been submitted, these will be verified by our team and after verification you will see your approved tokens on your dashboard.';

     


// echo $ids;die;

            echo json_encode(["status" => true, "message" => $message,]);
          die;


    }



    public function deleteAccount()
    {
        // echo "2";
        // code...
        $this->viewBuilder()->autoLayout(false);
        $this->loadModel('Users');
        $userId = $this->Auth->user('id');
        $user = $this->Users->find()->where(['id' => $userId])->delete()->execute();
        if($user){
            $this->Auth->logout();
            echo true;
            exit;
        }
        echo false;
        exit;
    }


    public function superDropReport(){
        $id =  $this->Auth->user("id");

        if($id){
            $this->loadModel("SuperdropData");

            try{

                $record = $this->SuperdropData->find()->where(["user_id" => $id])->toArray();
                $this->set("data",$record);

            }catch (\Exception $exception){
                $this->Flash->error("User not found.");
                return $this->redirect('admin\users');
            }

        }
        $this->viewBuilder()->autoLayout('user');
    }

    public function audTransactionHistory()
    {
        $id =  $this->Auth->user("id");
        $this->loadModel("AudTransaction");
        $record = $this->AudTransaction->find("all",[
            'conditions' => ['user_id' => $id]
        ])->toArray();
        $this->set("records",$record);
        $this->viewBuilder()->autoLayout('user');
    }

    public function MarketingBanner()
    {
        try {
            $referral_code = $this->Auth->user('referral_code');
            $base_url = 'http://' . $_SERVER['HTTP_HOST'] . '/referral/' . $referral_code;
            // dd($base_url);
            // dd($base_url);
            // $image = new \NMC\ImageWithText\Image(dirname(__FILE__) . '/source.jpg');
            $image = new \NMC\ImageWithText\Image($_SERVER['DOCUMENT_ROOT'] . '/images/banner_1.png');
            // Add styled text to image
            $text1 = new \NMC\ImageWithText\Text($base_url, 30, 250);
            $text1->align = 'left';
            $text1->color = '000000';
            $text1->font = $_SERVER['DOCUMENT_ROOT'] . '/images/Ubuntu-Medium.ttf';
            $text1->lineHeight = 36;
            $text1->size = 17;
            $text1->startX = 400;
            $text1->startY = 10;
            $image->addText($text1);
            $image->render($_SERVER['DOCUMENT_ROOT'] . '/images/banner_4.png');


            $image1 = new \NMC\ImageWithText\Image($_SERVER['DOCUMENT_ROOT'] . '/images/banner_2.png');
            // Add styled text to image
            $text2 = new \NMC\ImageWithText\Text($base_url, 30, 250);
            $text2->align = 'left';
            $text2->color = '000000';
            $text2->font = $_SERVER['DOCUMENT_ROOT'] . '/images/Ubuntu-Medium.ttf';
            $text2->lineHeight = 36;
            $text2->size = 17;
            $text2->startX = 160;
            $text2->startY = 530;
            $image1->addText($text2);
            $image1->render($_SERVER['DOCUMENT_ROOT'] . '/images/banner_5.png');


            $image2 = new \NMC\ImageWithText\Image($_SERVER['DOCUMENT_ROOT'] . '/images/banner_3.png');
            // Add styled text to image
            $text3 = new \NMC\ImageWithText\Text($base_url, 30, 250);
            $text3->align = 'left';
            $text3->color = '000000';
            $text3->font = $_SERVER['DOCUMENT_ROOT'] . '/images/Ubuntu-Medium.ttf';
            $text3->lineHeight = 36;
            $text3->size = 17;
            $text3->startX = 35;
            $text3->startY = 470;
            $image2->addText($text3);
            $image2->render($_SERVER['DOCUMENT_ROOT'] . '/images/banner_6.png');


            $this->viewBuilder()->autoLayout('user');
        }catch (\Exception $exception){
            dd($exception->getMessage());
        }
    }



}
