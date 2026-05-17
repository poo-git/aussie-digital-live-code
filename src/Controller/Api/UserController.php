<?php

namespace App\Controller\Api;
use Cake\Controller\Controller;
use Cake\Validation\Validation;
use Cake\Utility\Security;
use Cake\Utility\Text;
use Cake\Routing\Router;
use Cake\Event\Event;
use Cake\Mailer\Email;
use Cake\Core\Configure;
use App\View\Helper\UserHelper;
use Cake\ORM\TableRegistry;

class UserController extends Controller {



    public function initialize() {
        parent::initialize();
        $this->loadComponent('Currency');
        $this->loadModel('Users');
        $this->loadComponent('Auth');
        $this->Auth->allow(['loginFro.mMarketPlace','register', 'forgetPassword', 'resetPassword', 'checkUsername', 'checkEmail', 'secondStepVerification', 'verification', 'loginSecondStepVerification','checkPhonenumber','userlogin','login','RegisterSecondVerification','GetPassiveWallet','GetPassiveWalletForTradezy','GetPassiveWalletAUD','GetPassiveWalletAUDB','changePassword','ValidateEMail','ImportAussieUser','UpdateTradedoToken','GetDetailsByEmail','UsersList','tradezyRegister','TradezyVendorPassiveDetails','TradezyOrderShippingFee','ChatezyTokensTransfer','ChatezyTokensTransferDetails','ChatezyTokensDetailsByType','TradezyWalletByEmail','ConvertInAud','TradezyVendorRevenue','PasssiveWalletByPercentage']);
        // $this->Auth->allow();
    }
    

    public function UsersList(){

        try{

                $listUsers = $this->Users->find('all', array('fields' => array('id','email')));


                echo json_encode(['status' => true, 'users' => $listUsers,'code' => 200]);
                die;
            }catch (Exception $ex) {

                echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                die;

            }

    }

    public function GetDetailsByEmail(){

        try{

                                                   
            if (!Validation::notEmpty($this->request->data['email'])) {
               echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                die;
            }


            $list = $this->Users->find('all', ['conditions' => ['email' => $this->request->data['email']]]);
            //$list = $this->Users->find('all', array('fields' => array('id','email')));
                
            echo json_encode(['status' => true, 'records' => $list,'code' => 200]);
            die;
            }catch (Exception $ex) {

                echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                die;

            }

    }


    public function ImportAussieUser(){

        $this->loadModel('Users');

         $sql = "SELECT * FROM users order by id desc limit 0,3";

          $users = $this->Users->query($sql);
          foreach($users as $user){
            $arr = [
                
            ];
            $return = $this->Currency->ExchangeImport($arr);
          }
          

    }


    public function register(){

    

        try{

           

                if (!Validation::email($this->request->data['email'])) {
                    echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                    die;
                }


                if (!Validation::notEmpty($this->request->data['username'])) {
                    echo json_encode(['status' => false, 'message' => 'username is required.','code' => 200]);
                    die;
                }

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


                if (!Validation::notEmpty($this->request->data['phone_number'])) {
                    echo json_encode(['status' => false, 'message' => 'Phone is required.','code' => 200]);
                    die;
                }

                if (!Validation::lengthBetween($this->request->data['phone_number'],8,12)) {
                    echo json_encode(['status' => false, 'message' => 'Phone number length should between 8 to 12.','code' => 200]);
                    die;
                }

                if (!Validation::notEmpty($this->request->data['country_dialcode'])) {
                    echo json_encode(['status' => false, 'message' => 'Country Code is required.','code' => 200]);
                    die;
                }



                $this->loadModel('Users');

                $user = $this->Users->newEntity();
                // pr($this->request->data());die;
                $referral = $this->request->data['referral_code'];

                //set the referral_user_id if there is some referral....

                if (trim($referral) != "") {
                    $referral_user = $this->Users->find('all', ['conditions' => ['referral_code' => $referral]])->first();
                    if ($referral_user) {
                        $user->set('referral_user_id', $referral_user->id);
                    } else {
                        echo json_encode(['status' => false, 'message' => 'Invalid referral code','code' => 200]);
                        die;
                    }
                }

                

                $email = $this->request->data['email'] ? $this->request->data['email'] : '';
                $isExist = $this->Users->find()->where(["email" => $email])->first();
                if ($isExist) {
                    echo json_encode(['status' => false, 'message' => 'Email id is already registered.','code' => 200]);
                    die;
                } 

                $user = $this->Users->patchEntity($user, $this->request->getData(), ["validate" => false]);

                if ($this->Users->save($user)) {


                    try {
                        $content['username'] = $user->username;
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
                            echo json_encode(['status' => true, 'message' => 'user registered','user_id' => $user->id,'code' => 200]);
                        die;
                    } catch (Exception $ex) {
                        pr("error");die;
                        echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                         die;
                    }
                } else {

                    $errorStr = "";
                    // if (isset($user->errors()['username'])) {

                    //     echo json_encode(['status' => false, 'message' => $user->errors()['username']['custom_error'],'code' => 200]);
                    //     die;
                    // }

                    if (isset($user->errors()['email'])) {
                        echo json_encode(['status' => false, 'message' => $user->errors()['email']['custom_error'],'code' => 200]);
                        die;
                    }

                    if (isset($user->errors()['confirm_password'])) {
                        echo json_encode(['status' => false, 'message' => $user->errors()['confirm_password']['custom_error'],'code' => 200]);
                        die;
                    }
                    
                }

                
            echo json_encode(['status' => false, 'message' => "Something went wrong.",'code' => 200]);
            die;
        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
            die;

        }

    }

    public function tradezyRegister(){

    

        try{

           

                if (!Validation::email($this->request->data['email'])) {
                    echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                    die;
                }


                if (!Validation::notEmpty($this->request->data['username'])) {
                    echo json_encode(['status' => false, 'message' => 'username is required.','code' => 200]);
                    die;
                }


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


                if (!Validation::notEmpty($this->request->data['phone_number'])) {
                    echo json_encode(['status' => false, 'message' => 'Phone is required.','code' => 200]);
                    die;
                }

                if (!Validation::lengthBetween($this->request->data['phone_number'],8,12)) {
                    echo json_encode(['status' => false, 'message' => 'Phone number length should between 8 to 12.','code' => 200]);
                    die;
                }

                if (!Validation::notEmpty($this->request->data['country_code'])) {
                    echo json_encode(['status' => false, 'message' => 'Country code required.','code' => 200]);
                    die;
                }



                $this->loadModel('Users');

                $user = $this->Users->newEntity();
                // pr($this->request->data());die;
                $referral = $this->request->data['referral_code'];

                //set the referral_user_id if there is some referral....

                if (trim($referral) != "") {
                    $referral_user = $this->Users->find('all', ['conditions' => ['referral_code' => $referral]])->first();
                    if ($referral_user) {
                        $user->set('referral_user_id', $referral_user->id);
                    } else {
                        echo json_encode(['status' => false, 'message' => 'Invalid referral code','code' => 200]);
                        die;
                    }
                }

                if($this->request->data['password'] != $this->request->data['confirm_password']){

                    echo json_encode(['status' => false, 'message' => 'Confirm Password does not match.','code' => 200]);
                    die;
                }

                $email = $this->request->data['email'] ? $this->request->data['email'] : '';
                $isExist = $this->Users->find()->where(["email" => $email])->first();
                if ($isExist) {
                    echo json_encode(['status' => false, 'message' => 'Email id is already registered.','code' => 200]);
                    die;
                } 

                $user = $this->Users->patchEntity($user, $this->request->getData(), ["validate" => false]);

                if ($this->Users->save($user)) {


                    try {
                        $content['username'] = $user->username;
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
                            echo json_encode(['status' => true, 'message' => 'user registered','user_id' => $user->id,'code' => 200]);
                        die;
                    } catch (Exception $ex) {
                        pr("error");die;
                        echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                         die;
                    }
                } else {

                    $errorStr = "";
                    // if (isset($user->errors()['username'])) {

                    //     echo json_encode(['status' => false, 'message' => $user->errors()['username']['custom_error'],'code' => 200]);
                    //     die;
                    // }

                    if (isset($user->errors()['email'])) {
                        echo json_encode(['status' => false, 'message' => $user->errors()['email']['custom_error'],'code' => 200]);
                        die;
                    }

                    if (isset($user->errors()['confirm_password'])) {
                        echo json_encode(['status' => false, 'message' => $user->errors()['confirm_password']['custom_error'],'code' => 200]);
                        die;
                    }
                    
                }

                
            echo json_encode(['status' => false, 'message' => "Something went wrong.",'code' => 200]);
            die;
        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
            die;

        }

    }


    public function login(){

        try{

      


                if (!Validation::notEmpty($this->request->data['username'])) {
                    echo json_encode(['status' => false, 'message' => 'username is required.','code' => 200]);
                    die;
                }

                if (!Validation::notEmpty($this->request->data['password'])) {
                    echo json_encode(['status' => false, 'message' => 'password is required.','code' => 200]);
                    die;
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
                
                if ($user and $user['is_deleted'] == 'N') {
                    if ($user['user_type'] == "U" && $user['enabled'] == "Y") {

                        /*if (isset($user['second_verification']) && $user['second_verification'] == "Y") {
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


                            // foreach($user as $u){

                                // print_r($u);

                                $this->loadModel('Country');
                                $countries = $this->Country->find('all', ['conditions' => ['id' =>  $user['country']]])->first();
                                $user['country_dialcode'] = $countries->code;

                            // }

                             echo json_encode(['status' => true, "user_id" => $user['id'],'records' => $user,'code' => 200]);exit;
            } else {*/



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

                            $this->loadModel('Country');
                            $countries = $this->Country->find('all', ['conditions' => ['id' =>  $user['country']]])->first();
                            $user['country_dialcode'] = $countries->code;

                            echo json_encode(['status' => true, "user_id" => $user['id'],'records' => $user,'code' => 200]);
                       // }
                        
                        die;
                    } else {
                        $contact_us_url = Router::url("/contact-us", true);
                        // echo json_encode(["status" => false, "message" => "Your account is inactive.Please verify your account through email or <a target='_blank' href='{$contact_us_url}'>click here</a> to contact site admin."]);
                        echo json_encode(["status" => false, "message" => "Your account is inactive.Please verify your account through email"]);
                        die;
                    }
                } else {
                    echo json_encode(["status" => false, "message" => "Invalid username or password, try again"]);
                    die;
                }
                
                echo json_encode(['status' => false, 'message' => "Something went wrong.",'code' => 200]);
                die;
            }catch (Exception $ex) {

                echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                die;

            }

    }


    /**
     * Send the reset password link
     * @param string $forget_email
     *
     * @return json
     */
    public function forgetPassword(){

        try{

            if (!Validation::email($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Enter valid email format.','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            $user = $this->Users->findByEmail($this->request->data['email']);
            if ($user && ($user->user_type == "U")) {
                
                    $key = Security::hash(Text::uuid(), 'sha512', true);
                    $user->reset_code = $key;
                    $content['username'] = $user->username;
                    $content['reset_url'] = Router::url("user/reset", true) . "/" . $user->reset_code;
                    $email = new Email('default');
                    $email
                        ->viewVars(['content' => $content])
                        ->template('reset_password')
                        ->emailFormat('html')
                        ->to($this->request->getData('email'))
                        ->from(Configure::read('Emails.admin'))
                        ->subject("Forget Password");
                    if ($email->send()) {
                        $this->Users->save($user);
                        $data = ["status" => TRUE, "message" => "Reset link has been sent.Please check your email",'code' => 200];
                    } else {
                        $data = ["status" => FALSE, "message" => "Email server not configured!.",'code' => 200];
                    }
                
            } else {
                $data = ["status" => FALSE, "message" => "Sorry!!Email Id not registered with us.",'code' => 200];
            }
            echo json_encode($data);
            die;

        }catch(Exception $ex){

            echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                die;

        }

    }

    /**
     * Change the account password via rest link
     * @param number $token
     * @param number $new_password
     *
     * @return View
     */
    public function ResetPassword($token = NUll) {

        try{

            if (!Validation::notEmpty($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['email'])) {
                    echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                    die;
            }

            ##Password Validation

                if (!Validation::notEmpty($this->request->data['new_password'])) {
                    echo json_encode(['status' => false, 'message' => 'Password is required.','code' => 200]);
                    die;
                }

                if (!Validation::notEmpty($this->request->data['confirm_password'])) {
                    echo json_encode(['status' => false, 'message' => 'Confirm password is required.','code' => 200]);
                    die;
                }

                if($this->request->data['new_password'] != $this->request->data['confirm_password']){

                    echo json_encode(['status' => false, 'message' => 'Confirm Password does not match.','code' => 200]);
                    die;
                }

                if(strlen($this->request->data['new_password']) < 8 || strlen($this->request->data['new_password']) > 32){

                    echo json_encode(['status' => false, 'message' => 'Password should be min 8 characters and max 32 characters.','code' => 200]);
                    die;
                }

                if (!preg_match("/\d/", $this->request->data['new_password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one digit.','code' => 200]);
                    die;
                } 

                if (!preg_match("/[A-Z]/", $this->request->data['new_password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one Capital Letter','code' => 200]);
                    die;
                }

                if (!preg_match("/[a-z]/", $this->request->data['new_password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one small Letter','code' => 200]);
                    die;
                }

                if (!preg_match("/\W/", $this->request->data['new_password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one special character','code' => 200]);
                    die;
                }   

                ##End Password Validation

            $user = $this->Users->find()->where(["email" => $this->request->data['email']])->first();

            if($user){

                

                $user = $this->Users->patchEntity($user, [
                    'password' => $this->request->data['new_password'],
                    'new_password' => $this->request->data['new_password'],
                    'confirm_password' => $this->request->data['confirm_password']
                ], ['validate' => 'password']
                );

                if ($this->Users->save($user)) {
                    echo json_encode(["status" => true, "message" => "Your password has been updated.",'code' => 200]);
                    die;
                }else {
                    if ($user->errors('old_password')) {

                        $error = $user->errors('old_password');
                        echo json_encode(["status" => false, "message" => $error['custom_error'],'code' => 200]);
                        die;

                    } else {

                        echo json_encode(["status" => false, "message" => "Some Error Occured.",'code' => 200]);
                        die;

                    }
                }

            }else{

                echo json_encode(['status' => false, 'message' => 'Email not registered with us.','code' => 200]);
                die;

            }

            
        }catch(Exception $ex){

            echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                die;

        }

    }



    /**
     * Change the account password
     * @param string $old_password
     * @param string $new_password
     *
     * @return View
     */
    public function changePassword() {
        
        try{


            if (!Validation::notEmpty($this->request->data['user_id'])) {
                echo json_encode(['status' => false, 'message' => 'User Id is required.','code' => 200]);
                die;
            }

            ##Password Validation

                if (!Validation::notEmpty($this->request->data['new_password'])) {
                    echo json_encode(['status' => false, 'message' => 'Password is required.','code' => 200]);
                    die;
                }

                if (!Validation::notEmpty($this->request->data['confirm_password'])) {
                    echo json_encode(['status' => false, 'message' => 'Confirm password is required.','code' => 200]);
                    die;
                }

                if($this->request->data['new_password'] != $this->request->data['confirm_password']){

                    echo json_encode(['status' => false, 'message' => 'Confirm Password does not match.','code' => 200]);
                    die;
                }

                if(strlen($this->request->data['new_password']) < 8 || strlen($this->request->data['new_password']) > 32){

                    echo json_encode(['status' => false, 'message' => 'Password should be min 8 characters and max 32 characters.','code' => 200]);
                    die;
                }

                if (!preg_match("/\d/", $this->request->data['new_password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one digit.','code' => 200]);
                    die;
                } 

                if (!preg_match("/[A-Z]/", $this->request->data['new_password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one Capital Letter','code' => 200]);
                    die;
                }

                if (!preg_match("/[a-z]/", $this->request->data['new_password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one small Letter','code' => 200]);
                    die;
                }

                if (!preg_match("/\W/", $this->request->data['new_password'])) {
                     echo json_encode(['status' => false, 'message' => 'Password should contain at least one special character','code' => 200]);
                    die;
                }   

                ##End Password Validation

            // $user = $this->Users->get($this->request->data['user_id']);
            $user = $this->Users->find()->where(["id" => $this->request->data['user_id']])->first();
            // pr($user);die;
            if($user){

               

                if($this->request->data['old_password'] == $this->request->data['new_password']){

                    echo json_encode(['status' => false, 'message' => 'New password and old password should not be same.','code' => 200]);
                    die;
                }

                $user = $this->Users->patchEntity($user, [
                    'old_password' => $this->request->data['old_password'],
                    'password' => $this->request->data['new_password'],
                    'new_password' => $this->request->data['new_password'],
                    'confirm_password' => $this->request->data['confirm_password']
                ], ['validate' => 'password']
                );

                if ($this->Users->save($user)) {
                    echo json_encode(["status" => true, "message" => "Your password has been updated.",'code' => 200]);
                    die;
                }else {
                    if ($user->errors('old_password')) {

                        $error = $user->errors('old_password');
                        echo json_encode(["status" => false, "message" => $error['custom_error'],'code' => 200]);
                        die;

                    } else {

                        echo json_encode(["status" => false, "message" => "Some Error Occured.",'code' => 200]);
                        die;

                    }
                }

            }else{

                echo json_encode(['status' => false, 'message' => 'User is not registered with us.','code' => 200]);
                die;

            }

        }catch(Exception $ex){

            echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                die;

        }
        
    }


    public function ValidateEMail(){

        try{


            if (!Validation::notEmpty($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['email'])) {
                    echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                    die;
            }


            $isExist = $this->Users->find()->where(["email" => $this->request->data['email']])->first();
            if ($isExist) {
                echo json_encode(['status' => false, 'message' => 'Email id is already registered.','code' => 200]);
                die;
            }else{
                 echo json_encode(['status' => true, 'message' => 'Email id is not registered.','code' => 200]);
                die;
            }


        }catch(Exception $ex){

            echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                die;

        }

    }


    public function GetPassiveWalletAUD(){

        try{

            if (!Validation::notEmpty($this->request->data['user_id'])) {
                echo json_encode(['status' => true, 'message' => 'User id is required.']);
                 die;
            }

            $this->loadModel('Users');

            $user_id = $this->request->data['user_id'];
            $user   =   $this->Users->get($user_id);

            if($user->is_exchange_approve == '0'){

                echo json_encode(['status' => true, 'message' => "Your account is in admin review, you will be able to resume your operation once it's verified."]);die;


            }

            $amount =  $user->passive_stake_aud;

            echo json_encode(['status' => true, 'amount' => $amount]);
            die;

        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }


    public function GetPassiveWalletAUDB(){

        try{

            if (!Validation::notEmpty($this->request->data['user_id'])) {
                echo json_encode(['status' => true, 'message' => 'User id is required.']);
                 die;
            }

            $this->loadModel('Users');

            $user_id = $this->request->data['user_id'];
            $user   =   $this->Users->get($user_id);

            if($user->is_exchange_approve == '0'){

                echo json_encode(['status' => true, 'message' => "Your account is in admin review, you will be able to resume your operation once it's verified."]);die;


            }

            $amount =  $user->passive_stake_audb;

            echo json_encode(['status' => true, 'amount' => $amount]);
            die;

        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }

    // public function PasssiveWalletByPercentage(){

    //     try{

    //         if (!Validation::notEmpty($this->request->data['user_id'])) {
    //             echo json_encode(['status' => true, 'message' => 'User id is required.']);
    //              die;
    //         }

    //         $this->loadModel('Users');
    //         $this->loadModel('UserStake');

    //         $user_id = $this->request->data['user_id'];
    //         $user   =   $this->Users->get($user_id);
    //         $response = [];

    //         if($user->is_deleted == 'Y'){
    //             echo json_encode(['status' => false, 'message' => "This user doesn’t exist on Aussie Digital."]);
    //             die;
    //         }

    //         if(!isset($this->request->data['type']) && $this->request->data['type'] != 'chatezy'){    
    //             if($user->is_exchange_approve == '0'){
    //                 echo json_encode(['status' => true, 'message' => "Your account is in admin review, you will be able to resume your operation once it's verified."]);die;
    //             }
    //         }

    //         $data   =   $this->Users->get($user_id);
            
    //         $passive_aud = $this->UserStake->get_user_total_passive_stake($user_id,'aud');
    //         $passive_aude = $this->UserStake->get_user_total_passive_stake($user_id,'aude');
    //         $passive_audb = $this->UserStake->get_user_total_passive_stake($user_id,'audb');

    //         $passive_aud = $passive_aud*10/100;
    //         $passive_aude = $passive_aude*10/100;
    //         $passive_audb = $passive_audb*10/100;

            
    //         //this is because first time passive from above code then from below condition
    //         if($data->tradedo_percent_token_aud && $data->tradedo_percent_token_aud > 0){

    //             $passive_aud = $data->tradedo_percent_token_aud;
    //             $passive_aude = $data->tradedo_percent_token_aude;
    //             $passive_audb = $data->tradedo_percent_token_audb;

    //         }

    //         if(!empty($user->tradedo_quarter_date) && strtotime(date('Y-m-d H:i:s')) < strtotime($user->tradedo_quarter_date)){
 
    //             $fields = array('tradedo_percent_token_aud' => $passive_aud,'tradedo_percent_token_aude' => $passive_aude,'tradedo_percent_token_audb' => $passive_audb);

    //             $conditions = array('id'=>$user_id);

    //             $this->Users->updateAll($fields, $conditions);

    //             $tradedo_percent_token_aud = $data->tradedo_percent_token_aud - $data->after_transfer_tradedo_per_aud;

    //             $tradedo_percent_token_aude = $data->tradedo_percent_token_aude - $data->after_transfer_tradedo_per_aude;
                
    //             $tradedo_percent_token_audb = $data->tradedo_percent_token_audb - $data->after_transfer_tradedo_per_audb;

    //             $response[0] = ['status' => true, 'token' => 'AUD', 'amount' => $tradedo_percent_token_aud];
    //             $response[1] = ['status' => true, 'token' => 'AUDE', 'amount' => $tradedo_percent_token_aude];
    //             $response[2] = ['status' => true, 'token' => 'AUDB', 'amount' => $tradedo_percent_token_audb];


    //         }else{

    //             $date_next_3_month = date('Y-m-d H:i:s',strtotime("+ 90 days"));

    //             $fields = array('tradedo_percent_token_aud' => $passive_aud,'tradedo_percent_token_aude' => $passive_aude,'tradedo_percent_token_audb' => $passive_audb,'tradedo_quarter_date' => $date_next_3_month,'tradedo_quarter_date_aude' => $date_next_3_month,'tradedo_quarter_date_audb' => $date_next_3_month);

    //             $conditions = array('id'=>$user_id);

    //             $this->Users->updateAll($fields, $conditions);

    //             $tradedo_percent_token_aud = $data->tradedo_percent_token_aud - $data->after_transfer_tradedo_per_aud;

    //             $tradedo_percent_token_aude = $data->tradedo_percent_token_aude - $data->after_transfer_tradedo_per_aude;
                
    //             $tradedo_percent_token_audb = $data->tradedo_percent_token_audb - $data->after_transfer_tradedo_per_audb;

    //             $response[0] = ['status' => true, 'token' => 'AUD', 'amount' => $tradedo_percent_token_aud];
    //             $response[1] = ['status' => true, 'token' => 'AUDE', 'amount' => $tradedo_percent_token_aude];
    //             $response[2] = ['status' => true, 'token' => 'AUDB', 'amount' => $tradedo_percent_token_audb];


    //         }

            

    //         echo json_encode(['status' => true, 'records' => $response]);
    //         die;

    //     }catch (Exception $ex) {

    //         echo json_encode(["status" => false, "message" => $ex->getMessage()]);
    //         die;

    //     }

    // }


    public function PasssiveWalletByPercentage(){

        try{

            if (!Validation::notEmpty($this->request->data['user_id'])) {
                echo json_encode(['status' => true, 'message' => 'User id is required.']);
                 die;
            }

            $this->loadModel('Users');
            $this->loadModel('UserStake');

            $user_id = $this->request->data['user_id'];
            $user   =   $this->Users->get($user_id);
            $response = [];

            if($user->is_exchange_approve == '0'){

                echo json_encode(['status' => true, 'message' => 'You are not approved for exhange from Aussie admin.']);die;


            }

            $register_date = date('Y-m-d',strtotime($user->created));

            $passive_aud = $this->UserStake->get_user_total_passive_stake($user_id,'aud',$register_date);
            $passive_aud = number_format($passive_aud*10/100,2);

            $passive_aude = $this->UserStake->get_user_total_passive_stake($user_id,'aude',$register_date);
            $passive_aude = number_format($passive_aude*10/100,2);

            $passive_audb = $this->UserStake->get_user_total_passive_stake($user_id,'audb',$register_date);
            $passive_audb = number_format($passive_audb*10/100,2);

            $response[0] = ['status' => true, 'token' => 'AUD', 'amount' => $passive_aud];
            $response[1] = ['status' => true, 'token' => 'AUDE', 'amount' => $passive_aude];
            $response[2] = ['status' => true, 'token' => 'AUDB', 'amount' => $passive_audb];

            echo json_encode(['status' => true, 'records' => $response]);
            die;

        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }


    public function UpdateTradedoToken(){

        try{

            if (!Validation::notEmpty($this->request->data['user_id'])) {
                echo json_encode(['status' => false, 'message' => 'User id is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['transfer_token'])) {
                echo json_encode(['status' => false, 'message' => 'Transfer Token is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['token_type'])) {
                echo json_encode(['status' => false, 'message' => 'Token Type is required.']);
                 die;
            }

            $this->loadModel('UserStake');
            $this->loadModel('Users');
            $user_id = $this->request->data['user_id'];
            $user   =   $this->Users->get($user_id);
            $transfer_token = $this->request->data['transfer_token'];
            $token_type = strtolower($this->request->data['token_type']);
            $transfer_type = $this->request->data['transfer_type'];
            $account_to_passive = 0;
            $account_to_passive_aude = 0;
            $account_to_passive_audb = 0;
            $tradedo_transfer_token_aude = 0;
            $tradedo_transfer_token_audb = 0;
            $tradedo_transfer_token_aud = 0;
            $passive_stake = 0;

            $user   =   $this->Users->get($user_id);
            if($user->is_exchange_approve == '0'){
                echo json_encode(['status' => true, 'message' => "Your account is in admin review, you will be able to resume your operation once it's verified."]);die;
            }

            if($transfer_token < 0){
                echo json_encode(['status' => false, 'message' => 'Amount can not be transfer into negative value.']);die;
            }

            $conditions = array('id'=>$user_id);

            $register_date = $user->created;

             $passive_stake_aud = $this->UserStake->get_user_total_passive_stake($user_id,'aud',$register_date);
                if($user->percent_aud_status == 'Y'){
                    $passive_aud = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'aud');
                    $passive_stake_plus_aud = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'aud');
                    $passive_stake_aud = $user->after_transfer_tradedo_per_aud + $passive_stake_plus_aud - $passive_aud;
                
                }


                $passive_stake_aude = $this->UserStake->get_user_total_passive_stake($user_id,'aude',$register_date);
                if($user->percent_aude_status == 'Y'){
                    $passive_aude = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'aude');
                    $passive_stake_plus_aude = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'aude');
                    $passive_stake_aude = $user->after_transfer_tradedo_per_aude + $passive_stake_plus_aude - $passive_aude;
                }

                $passive_stake_audb = $this->UserStake->get_user_total_passive_stake($user_id,'audb',$register_date);
                if($user->percent_audb_status == 'Y'){
                    $passive_audb = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'audb');
                    $passive_stake_plus_audb = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'audb');
                    $passive_stake_audb = $user->after_transfer_tradedo_per_audb + $passive_stake_plus_audb - $passive_audb;
                }

           if($token_type == 'aude'){

                // if($transfer_token > abs($user->passive_stake_aude + $user->account_to_passive_aude - $user->tradedo_transfer_token_aude) && $transfer_type != 'account_to_passive'){



                // if(($transfer_token > $user->tradedo_percent_token_aude) && $transfer_type != 'account_to_passive'){
                //     echo json_encode(['status' => false, 'message' => 'Balance can not be update. Transfer token is greater than Passive wallet.']);die;//ye the pehle
                // }

                if(($transfer_token > $passive_stake_aude) && $transfer_type != 'account_to_passive'){
                    echo json_encode(['status' => false, 'message' => 'Balance can not be update. Transfer token is greater than Passive wallet.']);die;
                }       

                // if(!empty($user->tradedo_quarter_date_aude) && strtotime(date('Y-m-d H:i:s')) < strtotime($user->tradedo_quarter_date_aude) && $user->claim_status_tradedo_aude == 'N'){

                //     echo json_encode(['status' => false, 'message' => 'You can not trasnfer these token before '.date('Y-m-d',strtotime($user->tradedo_quarter_date_aude))]);die;

                // }


                if($transfer_type == 'account_to_passive'){
                    $account_to_passive_aude = abs($transfer_token + $user->account_to_passive_aude);
                    $tradedo_transfer_token_aude = $user->tradedo_transfer_token_aude;
                    // $passive_stake_aude = $user->passive_stake_aude + $account_to_passive_aude;
                    // $tradedo_transfer_token_aude = $user->tradedo_transfer_token_aude;
                    // $after_transfer_tradedo_per_aude = $user->after_transfer_tradedo_per_aude - $transfer_token;
                    
                    
                }else{

                    $tradedo_transfer_token_aude = $transfer_token + $user->tradedo_transfer_token_aude;
                    $account_to_passive_aude = $user->account_to_passive_aude;
                    // $passive_stake_aude = $user->passive_stake_aude - $account_to_passive_aude;
                    // $account_to_passive_aude = $user->account_to_passive_aude;
                    // $after_transfer_tradedo_per_aude = $transfer_token + $user->after_transfer_tradedo_per_aude;
                }

                // $passive_stake_aude = abs($account_to_passive_aude - $tradedo_transfer_token_aude);

                // $passive_stake_aude = $this->UserStake->get_user_total_passive_stake($user_id,'aude');
                /*$passive_stake_aude = $this->UserStake->get_user_total_passive_stake($user_id,'aude',$register_date);
                if($user->percent_aude_status == 'Y'){
                    $passive_aude = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'aude');
                    $passive_stake_plus_aude = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'aude');
                    $passive_stake_aude = $user->after_transfer_tradedo_per_aude + $passive_stake_plus_aude - $passive_aude;
                }*/

                //this is minus because percent token transfer
                // $passive_stake_aude = $passive_stake_aude - $after_transfer_tradedo_per_aude;


                $tradedo_quarter_date_aude = date('Y-m-d H:i:s',strtotime("+ 90 days"));

                $fields = array('tradedo_transfer_token_aude' => $tradedo_transfer_token_aude,'account_to_passive_aude' => $account_to_passive_aude,'tradedo_quarter_date_aude' => $tradedo_quarter_date_aude);

                // $fields2 = array('after_transfer_tradedo_per_aude' => $transfer_token);
                

            }
            elseif($token_type == 'audb'){

                // if($transfer_token > abs($user->passive_stake_audb + $user->account_to_passive_audb - $user->tradedo_transfer_token_audb) && $transfer_type != 'account_to_passive'){
                // if(($transfer_token > $user->tradedo_percent_token_audb) && $transfer_type != 'account_to_passive'){
                //     echo json_encode(['status' => false, 'message' => 'Balance can not be update. Transfer token is greater than Passive wallet.']);die;
                // }

                if(($transfer_token > $passive_stake_audb) && $transfer_type != 'account_to_passive'){
                    echo json_encode(['status' => false, 'message' => 'Balance can not be update. Transfer token is greater than Passive wallet.']);die;
                }

                // if(!empty($user->tradedo_quarter_date_audb) && strtotime(date('Y-m-d H:i:s')) < strtotime($user->tradedo_quarter_date_audb) && $user->claim_status_tradedo_audb == 'N'){

                //     echo json_encode(['status' => false, 'message' => 'You can not trasnfer these token before '.date('Y-m-d',strtotime($user->tradedo_quarter_date_audb))]);die;

                // }


                if($transfer_type == 'account_to_passive'){
                    $account_to_passive_audb = abs($transfer_token + $user->account_to_passive_audb);
                    $tradedo_transfer_token_audb = $user->tradedo_transfer_token_audb;
                    // $passive_stake_audb = $user->passive_stake_audb + $account_to_passive_audb;
                    // $tradedo_transfer_token_audb = $user->tradedo_transfer_token_audb;
                    // $after_transfer_tradedo_per_audb = $user->after_transfer_tradedo_per_audb - $transfer_token;
                }else{
                    $tradedo_transfer_token_audb = $transfer_token + $user->tradedo_transfer_token_audb;
                    $account_to_passive_audb = $user->account_to_passive_audb;
                    // $passive_stake_audb = $user->passive_stake_audb - $account_to_passive_audb;
                    // $account_to_passive_audb = $user->account_to_passive_audb;
                    // $after_transfer_tradedo_per_aude = $user->after_transfer_tradedo_per_aude - $transfer_token;

                }

      

                // $passive_stake_audb = abs($account_to_passive_audb - $tradedo_transfer_token_audb);


                // $passive_stake_audb = $this->UserStake->get_user_total_passive_stake($user_id,'audb');

                /*$passive_stake_audb = $this->UserStake->get_user_total_passive_stake($user_id,'audb',$register_date);
                if($user->percent_audb_status == 'Y'){
                    $passive_audb = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'audb');
                    $passive_stake_plus_audb = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'audb');
                    $passive_stake_audb = $user->after_transfer_tradedo_per_audb + $passive_stake_plus_audb - $passive_audb;
                }*/

                // $passive_stake_audb = $passive_stake_audb - $after_transfer_tradedo_per_audb;

                $tradedo_quarter_date_audb = date('Y-m-d H:i:s',strtotime("+ 90 days"));


                $fields = array('tradedo_transfer_token_audb' => $tradedo_transfer_token_audb,'account_to_passive_audb' => $account_to_passive_audb,'tradedo_quarter_date_audb' => $tradedo_quarter_date_audb);

                // $fields2 = array('after_transfer_tradedo_per_aude' => $transfer_token);
            }else{
                // echo $transfer_token;
                // echo "<br>";
                // echo $user->tradedo_percent_token_aud;
                // echo "<br>";
                // echo $user->account_to_passive;
                // echo "<br>";
                // echo $user->tradedo_transfer_token_aud;
                // die;

                // if($transfer_token > abs($user->passive_stake + $user->account_to_passive - $user->tradedo_transfer_token_aud) && $transfer_type != 'account_to_passive'){
                // if(($transfer_token > $user->tradedo_percent_token_aud) && $transfer_type != 'account_to_passive'){
                //     echo json_encode(['status' => false, 'message' => 'Balance can not be update. Transfer token is greater than Passive wallet.']);die;
                // }

                if(($transfer_token > $passive_stake_aud) && $transfer_type != 'account_to_passive'){
                    echo json_encode(['status' => false, 'message' => 'Balance can not be update. Transfer token is greater than Passive wallet.']);die;
                }
                // echo $user->tradedo_quarter_date_aud;die;

         

                // if(!empty($user->tradedo_quarter_date) && strtotime(date('Y-m-d H:i:s')) < strtotime($user->tradedo_quarter_date) && $user->claim_status_tradedo_aud == 'N'){

                //     echo json_encode(['status' => false, 'message' => 'You can not trasnfer these token before '.date('Y-m-d',strtotime($user->tradedo_quarter_date))]);die;

                // }

                
                if($transfer_type == 'account_to_passive'){
                    $account_to_passive = abs($transfer_token + $user->account_to_passive);
                    $tradedo_transfer_token_aud = $user->tradedo_transfer_token_aud;
                    // $passive_stake = $user->passive_stake + $account_to_passive;
                    // $tradedo_transfer_token_aud = $user->tradedo_transfer_token_aud;
                    // $after_transfer_tradedo_per_aud = $transfer_token + $user->after_transfer_tradedo_per_aud;
                }else{
                    $tradedo_transfer_token_aud = $transfer_token + $user->tradedo_transfer_token_aud;
                    $account_to_passive = $user->account_to_passive;
                    // $passive_stake = $user->passive_stake - $account_to_passive;
                    // $account_to_passive = $user->account_to_passive;
                    // $after_transfer_tradedo_per_aud = $user->after_transfer_tradedo_per_aud - $transfer_token;
                }

                // $passive_stake = abs($account_to_passive - $tradedo_transfer_token_aud);
                // $passive_stake = $this->UserStake->get_user_total_passive_stake($user_id,'aud');

                /*$passive_stake = $this->UserStake->get_user_total_passive_stake($user_id,'aud',$register_date);
                if($user->percent_aud_status == 'Y'){
                    $passive_aud = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'aud');
                    $passive_stake_plus_aud = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'aud');
                    $passive_stake = $user->after_transfer_tradedo_per_aud + $passive_stake_plus_aud - $passive_aud;
                
                }*/
                
                // $passive_stake = $passive_stake - $after_transfer_tradedo_per_aud;

                



                $tradedo_quarter_date = date('Y-m-d H:i:s',strtotime("+ 90 days"));
  
                $fields = array('tradedo_transfer_token_aud'=>$tradedo_transfer_token_aud,'account_to_passive' => $account_to_passive,'tradedo_quarter_date' => $tradedo_quarter_date);//passive stake can be remove from hre

                 // $fields = array('passive_stake' => $passive_stake,'tradedo_quarter_date' => $tradedo_quarter_date);

                // $fields2 = array('after_transfer_tradedo_per_aud' => $transfer_token);
            }


        // echo "<pre>";
        // print_r($fields);
        // die;
     
        $this->Users->updateAll($fields, $conditions);
        // $this->Users->updateAll($fields2, $conditions);

        // if($token_type == 'aude'){

        //     $passive_stake_aude = $this->UserStake->get_user_total_passive_stake($user_id,'aude',$register_date);

        //     $fields = array('passive_stake_aude' => $passive_stake_aude);
        // }
        // elseif($token_type == 'audb'){

        //     $passive_stake_audb = $this->UserStake->get_user_total_passive_stake($user_id,'audb',$register_date);


        //         $fields = array('passive_stake_audb' => $passive_stake_audb);

        // }else{

        //     $passive_stake = $this->UserStake->get_user_total_passive_stake($user_id,'aud',$register_date);
            
  
        //     $fields = array('passive_stake' => $passive_stake);

        // }

        $this->Users->updateAll($fields, $conditions);

       $unique_id = "aussie_".time();
        echo json_encode(['status' => true, 'message' => 'Balance has been updated.','track_id' => $unique_id]);die;

        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }


    public function GetPassiveWalletForTradezy(){


        try{

            if (!Validation::notEmpty($this->request->data['email'])) {
               echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                die;
            }

            $user = $this->Users->findByEmail($this->request->data['email']);
            $user_id = '';
            if ($user && $user->is_deleted == 'N') {
                $user_id = $user->id;
            }else{
                echo json_encode(["status" => false, "message" => "This user does not exist."]);
                die;
            }

            $this->loadModel('UserStake');

            $register_date = $user->created;

            // $passive_aud = $this->UserStake->get_user_total_passive_stake($user_id,'aud',$register_date);

            ##Get Passive Stake
            $register_date = $user->created;

            // show 10% of passive wallet
            $passive_stake_aud = $this->UserStake->get_user_total_passive_stake($user_id,'aud',$register_date);
            if($user->percent_aud_status == 'Y'){
                $passive_aud = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'aud');
                $passive_stake_plus_aud = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'aud');
                $passive_stake_aud = $user->after_transfer_tradedo_per_aud + $passive_stake_plus_aud - $passive_aud;
            
            }




            $monthlyPercentage = $this->get_monthly_percentage('aud');

            $passive_aud_in_usd = $passive_stake_aud*$monthlyPercentage;//convert into dollar

            $response[0] = ['token_type' => 'AUD', "token_amount" => $passive_stake_aud, "token_amount_in_usd" => $passive_aud_in_usd];


            echo json_encode(["status" => true, 'records' => $response]);
            die;



        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }



    public function GetPassiveWallet(){

        try{

            if (!Validation::notEmpty($this->request->data['user_id'])) {
                echo json_encode(['status' => true, 'message' => 'User id is required.']);
                 die;
            }

            $this->loadModel('Users');
            $this->loadModel('UserStake');

            $user_id = $this->request->data['user_id'];
            $user   =   $this->Users->get($user_id);
            $response = [];

            if($user->is_deleted == 'Y'){
                echo json_encode(['status' => false, 'message' => "This user doesn’t exist on Aussie Digital."]);
                die;
            }

            if(!isset($this->request->data['type']) && $this->request->data['type'] != 'chatezy'){    
                if($user->is_exchange_approve == '0'){
                    echo json_encode(['status' => true, 'message' => "Your account is in admin review, you will be able to resume your operation once it's verified."]);die;
                }
            }

            $register_date = $user->created;

            // echo $user->passive_stake;die;

            // show 10% of passive wallet
            $passive_stake_aud = $this->UserStake->get_user_total_passive_stake($user_id,'aud',$register_date);
            if($user->percent_aud_status == 'Y'){
                $passive_aud = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'aud');
                $passive_stake_plus_aud = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'aud');
                $passive_stake_aud = $user->after_transfer_tradedo_per_aud + $passive_stake_plus_aud - $passive_aud;
            
            }
            // // $passive_aud = number_format($passive_aud*10/100,2);

            // // show 10% of passive wallet
            $passive_stake_aude = $this->UserStake->get_user_total_passive_stake($user_id,'aude',$register_date);
            if($user->percent_aude_status == 'Y'){
                $passive_aude = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'aude');
                $passive_stake_plus_aude = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'aude');
                $passive_stake_aude = $user->after_transfer_tradedo_per_aude + $passive_stake_plus_aude - $passive_aude;
            }
            // // $passive_aude = number_format($passive_aude*10/100,2);

            // // show 10% of passive wallet
            $passive_stake_audb = $this->UserStake->get_user_total_passive_stake($user_id,'audb',$register_date);
            if($user->percent_audb_status == 'Y'){
                $passive_audb = $this->UserStake->get_user_total_passive_stake_for_vesting($user_id,'audb');
                $passive_stake_plus_audb = $this->UserStake->get_user_total_passive_stake_for_vesting_plus($user_id,'audb');
                $passive_stake_audb = $user->after_transfer_tradedo_per_audb + $passive_stake_plus_audb - $passive_audb;
            }
            // $passive_audb = number_format($passive_audb*10/100,2);
            // echo $passive_stake_aud;die;
            // echo $user->passive_stake;
            // echo "<br>";
            // echo $user->account_to_passive;
            // echo "<br>";
            // echo $user->tradedo_transfer_token_aud;
            // die;
            // $passive_stake_aud = $user->passive_stake + $user->account_to_passive - $user->tradedo_transfer_token_aud;
            // $passive_stake_aude = $user->passive_stake_aude + $user->account_to_passive_aude - $user->tradedo_transfer_token_aude;
            // $passive_stake_audb = $user->passive_stake_audb + $user->account_to_passive_audb - $user->tradedo_transfer_token_audb;

            $response[0] = ['status' => true, 'token' => 'AUD', 'amount' => $passive_stake_aud];
            $response[1] = ['status' => true, 'token' => 'AUDE', 'amount' => $passive_stake_aude];
            $response[2] = ['status' => true, 'token' => 'AUDB', 'amount' => $passive_stake_audb];

            echo json_encode(['status' => true, 'records' => $response]);
            die;

        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }

    protected function get_monthly_percentage($aud = 'aud'){

        $this->loadModel('Settings');
        $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
        $monthlyPercentage = .01;
        if(!empty($defaultSetting)){
        $setting = json_decode($defaultSetting->setting_value);
        
            if(isset($setting->aud_amount)){
                // $monthlyPercentage  = $setting->aud_percentage;
                $per = $aud.'_amount';
                $monthlyPercentage  = $setting->$per;
            }
        }
        
        return $monthlyPercentage;

    }


    public function TradezyOrderShippingFee(){

        try{

            if (!Validation::notEmpty($this->request->data['user_id'])) {
                echo json_encode(['status' => false, 'message' => 'User id is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['shipping_fee'])) {
                echo json_encode(['status' => false, 'message' => 'Shipping Fee is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['username'])) {
                echo json_encode(['status' => false, 'message' => 'User Name is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['email'])) {
               echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            $this->loadModel('TradezyOrderShippingFee');

            $monthlyPercentage = $this->get_monthly_percentage('aud');

            $details = $this->TradezyOrderShippingFee->newEntity();
            $details->user_id = $this->request->data('user_id');
            $details->email = $this->request->data('email');
            $details->shipping_fee = $this->request->data('shipping_fee')/$monthlyPercentage;
            $details->order_number = $this->request->data('order_number');
            $details->percentage_rate = $monthlyPercentage;
            $details->username = $this->request->data('username');
            $this->TradezyOrderShippingFee->save($details);
            echo json_encode(["status" => true, "message" => "Details has been saved."]);
            die;


        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }

    public function TradezyVendorPassiveDetails(){

        try{

            if (!Validation::notEmpty($this->request->data['user_id'])) {
                echo json_encode(['status' => false, 'message' => 'User id is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['tokens'])) {
                echo json_encode(['status' => false, 'message' => 'Tokens is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['username'])) {
                echo json_encode(['status' => false, 'message' => 'User Name is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['order_number'])) {
                echo json_encode(['status' => false, 'message' => 'Order number is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['email'])) {
               echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                die;
            }

            $this->loadModel('TradezyVendorPassiveDetails');
            $this->loadModel("AudTransaction");

            $monthlyPercentage = $this->get_monthly_percentage('aud');

            $details = $this->TradezyVendorPassiveDetails->newEntity();
            $details->user_id = $this->request->data('user_id');
            $details->email = $this->request->data('email');
            $details->aud_tokens = $this->request->data('tokens')/$monthlyPercentage;//convert into token
            $details->order_number = $this->request->data('order_number');
            $details->percentage_rate = $monthlyPercentage;
            $details->username = $this->request->data('username');
            $this->TradezyVendorPassiveDetails->save($details);


            $order_no_before_order = $this->request->data('order_no_before_order');

            //update order number in aud transaction
            $conditions = array('order_temp_id' => $order_no_before_order);
            $fields = array('order_number'=>$this->request->data('order_number'));
            $this->AudTransaction->updateAll($fields, $conditions);

            echo json_encode(["status" => true, "message" => "Details has been saved."]);
            die;

        }
        catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }


    public function ChatezyTokensTransferDetails(){

        

        try{

            // if (!Validation::notEmpty($this->request->data['email'])) {
            //    echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
            //     die;
            // }

            // if (!Validation::email($this->request->data['email'])) {
            //     echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
            //     die;
            // }

            if (!Validation::notEmpty($this->request->data['post_id'])) {
                echo json_encode(['status' => false, 'message' => 'Post Id is required.']);
                 die;
            }


            $this->loadModel('ChatezyTokensTransfer');
            // 'sender_email' => $this->request->data('email'),
            $query = TableRegistry::get('ChatezyTokensTransfer')->find()
                        ->where(['token_type' => 'aud','post_id' => $this->request->data('post_id')]);
            $total_tokens = $query->select(['amount' => $query->func()->sum('amount'),'post_id','sender_email'])->first()->toArray();

            
            $pre_amount_aud = !empty($total_tokens['amount']) ? $total_tokens['amount'] : 0;

            $post_id_aud = $total_tokens['post_id'];

            $email_aud = $total_tokens['sender_email'];




            $query1 = TableRegistry::get('ChatezyTokensTransfer')->find()
                        ->where(['token_type' => 'aude','post_id' => $this->request->data('post_id')]);
            $total_tokens_aude = $query1->select(['amount' => $query1->func()->sum('amount'),'post_id','sender_email'])->first()->toArray();

            
            $pre_amount_aude = !empty($total_tokens_aude['amount']) ? $total_tokens_aude['amount'] : 0;
            $post_id_aude = $total_tokens_aude['post_id'];

            $email_aude = $total_tokens_aude['sender_email'];


            $query2 = TableRegistry::get('ChatezyTokensTransfer')->find()
                        ->where(['token_type' => 'audb','post_id' => $this->request->data('post_id')]);
            $total_tokens_audb = $query2->select(['amount' => $query2->func()->sum('amount'),'post_id','sender_email'])->first()->toArray();

            
            $pre_amount_audb = !empty($total_tokens_audb['amount']) ? $total_tokens_audb['amount'] : 0;
            $post_id_audb = $total_tokens_audb['post_id'];

            $email_audb = $total_tokens_audb['sender_email'];


            $response[0] = ['status' => true, 'token' => 'AUD', 'amount' => $pre_amount_aud,'post_id' => $post_id_aud,'email' => $email_aud];
            $response[1] = ['status' => true, 'token' => 'AUDE', 'amount' => $pre_amount_aude,'post_id' => $post_id_aude,'email' => $email_aude];
            $response[2] = ['status' => true, 'token' => 'AUDB', 'amount' => $pre_amount_audb,'post_id' => $post_id_audb,'email' => $email_audb];

            if($pre_amount_aud == 0 && $pre_amount_aude == 0 && $pre_amount_audb == 0){
                $response = [];
            }

            echo json_encode(['status' => true, 'records' => $response]);
            die;

            }catch (Exception $ex) {

                echo json_encode(["status" => false, "message" => $ex->getMessage()]);
                die;

            }

    }


    public function ChatezyTokensTransfer(){

        try{


            if (!Validation::notEmpty($this->request->data['sender_username'])) {
                echo json_encode(['status' => false, 'message' => 'Sender User Name is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['sender_email'])) {
               echo json_encode(['status' => false, 'message' => 'Sender Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['sender_email'])) {
                echo json_encode(['status' => false, 'message' => 'Sender Invalid email','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['receiver_username'])) {
                echo json_encode(['status' => false, 'message' => 'Receiver User Name is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['receiver_email'])) {
               echo json_encode(['status' => false, 'message' => 'Receiver Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['receiver_email'])) {
                echo json_encode(['status' => false, 'message' => 'Invalid  receiver email','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['token_type'])) {
                echo json_encode(['status' => false, 'message' => 'Token Type is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['amount'])) {
                echo json_encode(['status' => false, 'message' => 'Amount is required.']);
                 die;
            }

            if (!Validation::notEmpty($this->request->data['post_id'])) {
                echo json_encode(['status' => false, 'message' => 'Post Id is required.']);
                 die;
            }

            $this->loadModel('ChatezyTokensTransfer');


            $query = TableRegistry::get('ChatezyTokensTransfer')->find()
                        ->where(['sender_email' => $this->request->data('sender_email'),'post_id' => $this->request->data('post_id'),'token_type' => $this->request->data('token_type')]);
            $total_tokens = $query->select(['amount' => $query->func()->sum('amount')])->first()->toArray();

            $pre_amount = !empty($total_tokens['amount']) ? $total_tokens['amount'] : 0;
            
            

            $details = $this->ChatezyTokensTransfer->newEntity();
            $details->token_type = $this->request->data('token_type');
            $details->post_id = $this->request->data('post_id');
            $details->sender_email = $this->request->data('sender_email');
            $details->sender_username = $this->request->data('sender_username');
            $details->receiver_email = $this->request->data('receiver_email');
            $details->receiver_username = $this->request->data('receiver_username');
            $details->amount = $this->request->data('amount');
            if($this->request->data('amount') < 0){
                echo json_encode(["status" => false, "message" => "You can not give tips into negative value."]);
                die;
            }

            if($this->request->data('amount') < 1){
                echo json_encode(["status" => false, "message" => "You can not tip less than 1 token."]);
                die;
            }

            if($this->request->data('amount') > 10000){
                echo json_encode(["status" => false, "message" => "You can not tip more than 10000 token."]);
                die;
            }

            $this->ChatezyTokensTransfer->save($details);

            // $details = $this->Users->find('all', ['conditions' => ['email' => $this->request->data['email'],'post_id' => $this->request->data('post_id')]]);

            echo json_encode(["status" => true, "message" => "Details has been saved.", "tokens" => $this->request->data('amount') + $pre_amount]);
            die;

        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }


    public function ChatezyTokensDetailsByType(){

        try{

            if (!Validation::notEmpty($this->request->data['email'])) {
               echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['type'])) {
                echo json_encode(['status' => false, 'message' => 'Type is required','code' => 200]);
                die;
            }


            $email = $this->request->data['email'];
            $type = $this->request->data['type'];

            $where_aud = ['sender_email' => $this->request->data('email'),'token_type' => 'aud'];
            $where_aude = ['sender_email' => $this->request->data('email'),'token_type' => 'aude'];
            $where_audb = ['sender_email' => $this->request->data('email'),'token_type' => 'audb'];

            if($type == 'recieve'){
                $where_aud = ['receiver_email' => $this->request->data('email'),'token_type' => 'aud'];
                $where_aude = ['receiver_email' => $this->request->data('email'),'token_type' => 'aude'];
                $where_audb = ['receiver_email' => $this->request->data('email'),'token_type' => 'audb'];
            }


            $where_email = ['sender_email' => $this->request->data('email')];

            if($type == 'recieve'){

                $where_email = ['receiver_email' => $this->request->data('email')];

            }


            $query_sum = TableRegistry::get('ChatezyTokensTransfer')->find()->where($where_email);
            $total_sum_tokens = $query_sum->select(['amount' => $query_sum->func()->sum('amount')])->first()->toArray();

            $total_amount = !empty($total_sum_tokens['amount']) ? $total_sum_tokens['amount'] : 0;
         
          

            $query = TableRegistry::get('ChatezyTokensTransfer')->find()->where($where_aud);
            $total_tokens = $query->select(['amount' => $query->func()->sum('amount'),'post_id','token_type'])->first()->toArray();

            $aud_amount = !empty($total_tokens['amount']) ? $total_tokens['amount'] : 0;
            $aud_post_id = $total_tokens['post_id'];
            $aud_token_type = $total_tokens['token_type'];


            $query1 = TableRegistry::get('ChatezyTokensTransfer')->find()->where($where_aude);
            $total_tokens1 = $query1->select(['amount' => $query1->func()->sum('amount'),'post_id','token_type'])->first()->toArray();

            $aude_amount = !empty($total_tokens1['amount']) ? $total_tokens1['amount'] : 0;
            $aude_post_id = $total_tokens1['post_id'];
            $aude_token_type = $total_tokens1['token_type'];


            $query2 = TableRegistry::get('ChatezyTokensTransfer')->find()->where($where_audb);
            $total_tokens2 = $query2->select(['amount' => $query2->func()->sum('amount'),'post_id','token_type'])->first()->toArray();

            $audb_amount = !empty($total_tokens2['amount']) ? $total_tokens2['amount'] : 0;
            $audb_post_id = $total_tokens2['post_id'];
            $audb_token_type = $total_tokens2['token_type'];


            $query2 = TableRegistry::get('ChatezyTokensTransfer')->find()->where();
            $total_tokens2 = $query2->select(['amount' => $query2->func()->sum('amount'),'post_id','token_type'])->first()->toArray();




            $response[0] = ['status' => true, 'token' => $aud_token_type, 'amount' => $aud_amount,'post_id' => $aud_post_id,'email' => $this->request->data('email')];
            $response[1] = ['status' => true, 'token' => $aude_token_type, 'amount' => $aude_amount,'post_id' => $aude_post_id,'email' => $this->request->data('email')];
            $response[2] = ['status' => true, 'token' => $audb_token_type, 'amount' => $audb_amount,'post_id' => $audb_post_id,'email' => $this->request->data('email')];

            if($aud_amount == 0 && $aude_amount == 0 && $audb_amount == 0){
                $response = [];
            }

            echo json_encode(['status' => true, 'total_amount' => $total_amount, 'records' => $response]);
            die;

        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }

    public function TradezyWalletByEmail(){

        try{

            if (!Validation::notEmpty($this->request->data['email'])) {
               echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                die;
            }
            $email = $this->request->data('email');
            $vendor_tradezy_passive = 0;

            $query_approved = TableRegistry::get('tradezy_vendor_passive_details')->find()->where(['email' => $email,'order_status' => '1']);
            $tradezy_tokens_approved = $query_approved->select(['aud_tokens' => $query_approved->func()->sum('aud_tokens')])->toArray();

            foreach($tradezy_tokens_approved as $tta){
                $vendor_tradezy_passive += (float)$tta['aud_tokens'];
            }

            $amount =  $vendor_tradezy_passive;

            $query_shipping = TableRegistry::get('tradezy_order_shipping_fee')->find()->where(['order_status' => '1']);
            $tradezy_tokens_shipping = $query_shipping->select(['shipping_fee' => $query_shipping->func()->sum('shipping_fee')])->toArray();
            $shipping_revenue = 0;

            foreach($tradezy_tokens_shipping as $tts){
                $shipping_revenue += (float)$tts['shipping_fee'];
            }

        

        $monthlyPercentage = $this->get_monthly_percentage('aud');
        $total_amount_usd = $amount*$monthlyPercentage;
        $shipping_revenue_usd = $shipping_revenue*$monthlyPercentage;

        $admin_revenue = $amount + $shipping_revenue;
        $admin_revenue_usd = $total_amount_usd + $shipping_revenue_usd;


        echo json_encode(['status' => true, 'total_amount_aud' => $amount,'admin_revenue_aud' => $admin_revenue, 'total_amount_usd' => $total_amount_usd, 'admin_revenue_usd' => $admin_revenue_usd]);
            die;

        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }


    public function ConvertInAud(){


        try{

            if (!Validation::notEmpty($this->request->data['usd_value'])) {
               echo json_encode(['status' => false, 'message' => 'USD Value is required.','code' => 200]);
                die;
            }
            $usd_value = $this->request->data('usd_value');
            $monthlyPercentage = $this->get_monthly_percentage('aud');

            $convet_value_in_aud = $usd_value/$monthlyPercentage;

            echo json_encode(['status' => true, 'converted_aud_value' => $convet_value_in_aud]);
            die;


        }catch (Exception $ex) {

            echo json_encode(["status" => false, "message" => $ex->getMessage()]);
            die;

        }

    }

}

?>
