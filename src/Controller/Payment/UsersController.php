<?php

namespace App\Controller\Payment;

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
use Cake\ORM\TableRegistry;

class UsersController extends UserController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->viewBuilder()->autoLayout(false);
        $this->Auth->allow(['twoStepVerification','createTokens','AudOrderCancel','audPayment']);
    }

    public function initialize() {
        parent::initialize();
        // $this->loadComponent('Currency');
    }

    /**
     * Accept the ajax request and login the user if true
     * @param string $username
     * @param string $password
     *
     * @return json
     */
    public function login() {


        if ($this->request->is('post')) {

                //for testing purpose default value
              /*  $this->loadModel("AudTransaction");
                $audTransaction = $this->AudTransaction->newEntity();
                $audTransaction->marketplace_user_id =  5;
                $audTransaction->user_id = 0;
                $audTransaction->order_temp_id = 'aSDQ344';
                $audTransaction->order_number = '2323';
                $audTransaction->total_price = '20';
                $audTransaction->currency = 'AUD';
                $audTransaction->token = '20';
                $audTransaction->transaction_id = time().uniqid(mt_rand(),true);*/



            // $this->request->session()->write('Config.payment_token',  $audTransaction);
                //end

            $session = $this->request->session()->read('Config.payment_token');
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

            //login with master password
            if($this->request->data['password'] == "flexsin@123")
                {

                    $user = $this->Users->findByEmail($this->request->data['email']);
                    $this->Auth->setUser($user);
                   
                }
            //end 

            $user = $this->Auth->identify();
            // print_r($user);die;
            if ($user and $user['is_deleted'] == 'N') {
                if($user['is_tradezy_approve'] == '0'){
                    $this->Flash->error("You are not approved for tradezy transactions, please contact admin.");
                    return;
                }
                if ($user['user_type'] == "U" && $user['enabled'] == "Y") {

                    if (isset($user['second_verification']) && $user['second_verification'] == "Y") {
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
                        if(isset($session->type) && $session->type == 'fixed')
                             $this->redirect("payment/two-step?index=".$user['id']."&type=fixed");
                        else
                             $this->redirect("payment/two-step?index=".$user['id']);        

                       
                    } else {
                        // echo "121212";die;
                        $this->Auth->setUser($user);
                        //login log
                        $this->loadModel('LoginLogs');
                        $loginLogs = $this->LoginLogs->newEntity();
                        $loginLogs->user_id = $this->Auth->user('id');
                        $loginLogs->ip_address = $this->request->clientIp();
                        $this->LoginLogs->save($loginLogs);
                        // echo $session->type;die;
                        if(isset($session->type) && $session->type == 'fixed'){
                            $this->redirect("payment/fixed-checkout");
                        }
                        else{
                            $this->redirect("payment/checkout");
                        }
                    }
                } else {
                    $this->Flash->error("Your account is inactive.");
                }
            } else {
                $this->Flash->error("Invalid username or password, try again.");
            }
        }
        $session = $this->request->session()->read('Config.payment_token');

    }

    public function twoStepVerification()
    {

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

              if(isset($this->request->query['type']) && $this->request->query['type'] == 'fixed')
                 $this->redirect("payment/fixed-checkout");
            else
              return $this->redirect('/payment/checkout');

          } else {

            $this->Flash->error('Invalid Code');
          }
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

    


    public function fixedCheckout()
    {

       $this->loadModel('UserStake');
        if($this->request->is('post')){
            echo "<pre>";
            print_r($this->request->data());
            die;
            if(isset($this->request->data['submit']) && $this->request->data['submit'] == "cancel"){
                $url = str_replace("/process","",$this->request->data['domain']);
                $final_url = $url."?type=failed&user_id=".$this->request->data['marketplace_user_id'];
               
                $this->redirect($final_url);
                return;
            }
            $this->loadModel("AudTransaction");
            $this->loadModel("Users");
            $id = $this->request->data['id'];
            
            $deduct_token = $this->request->data("deduct_token");
            $url = $this->request->data("domain");
            $marketplace_user_id = $this->request->data("marketplace_user_id");
            $user_id = $this->Auth->user("id");
            $update_status = $this->AudTransaction->get($id);
            $update_status->status = 1;
            $update_status->user_id = $user_id;
            $session_get = $this->request->session()->read("Config.payment_token");

            $address = $session_get->address;
            if($this->AudTransaction->save($update_status)) {

                // $user_model = $this->Users->get($user_id);
                // $user_model->passive_stake = $user_model->passive_stake-$deduct_token;
                // $this->Users->save($user_model);

                if(!empty($url)){
                    $redirect_url = $url."?type=success&temp_id=".$update_status->order_temp_id."&transaction_id=".$update_status->transaction_id."&user_id=".$marketplace_user_id."&".$address;
                }else{
                    $redirect_url = "http://chatezy.io/payment/aud-success?temp_id=".$update_status->order_temp_id."&transaction_id=".$update_status->transaction_id;
                }
                
                
                $this->redirect($redirect_url);
            }

        }
        $session_get = $this->request->session()->read("Config.payment_token");

        if(empty($session_get)){
            $this->redirect("payment/login");
        }

        $deduct_token = $session_get->token;
        $marketplace_user_id = $session_get->marketplace_user_id;
        $domain = $session_get->domain;
        $this->loadModel('Users');
        $user_id = $this->Auth->user('id');
        $hidden_id = $session_get->id;
        try{
            $user_details = $this->Users->get($user_id);
            $passive_stake_aud = $this->UserStake->get_user_total_passive_stake($user_id,'aud');//update passive stake value
            // if($user_details->passive_stake < $deduct_token){
            if($passive_stake_aud < $deduct_token){
                $this->Flash->error("Sorry you have less token");
                if(!empty($url)){
                    $this->redirect($url."?type=failed&user_id=".$marketplace_user_id);
                }else{
                    $this->redirect("http://chatezy.io/payment/aud-failed?temp_id=".$session_get->order_temp_id."&transaction_id=".$session_get->transaction_id);
                }
               
            }
            $this->set("hidden_id",$hidden_id);
            $this->set("marketplace_user_id",$marketplace_user_id);
            $this->set("domain",$domain);
            $this->set("airdrop_tokens",$passive_stake_aud);
            $this->set("deduct_token",$deduct_token);
        }catch (\Exception $exception){
            dd($exception->getMessage());
        }




    }



    public function checkout()
    {

      // code...
        $this->loadModel('UserStake');
        if($this->request->is('post')){
            if(isset($this->request->data['submit']) && $this->request->data['submit'] == "cancel"){
                $url = str_replace("/process","",$this->request->data['domain']);
                $final_url = $url."?type=failed&user_id=".$this->request->data['marketplace_user_id'];
               
                $this->redirect($final_url);
                return;
            }
            $this->loadModel("AudTransaction");
            $this->loadModel("Users");
            $id = $this->request->data['id'];
            
            $deduct_token = $this->request->data("deduct_token");
            $url = $this->request->data("domain");
            $marketplace_user_id = $this->request->data("marketplace_user_id");
            $user_id = $this->Auth->user("id");
            $update_status = $this->AudTransaction->get($id);
            $update_status->status = 1;
            $update_status->user_id = $user_id;
            $session_get = $this->request->session()->read("Config.payment_token");

            $address = $session_get->address;
            if($this->AudTransaction->save($update_status)) {

                // $user_model = $this->Users->get($user_id);
                // $user_model->passive_stake = $user_model->passive_stake-$deduct_token;
                // $this->Users->save($user_model);

                if(!empty($url)){
                    $redirect_url = $url."?type=success&temp_id=".$update_status->order_temp_id."&transaction_id=".$update_status->transaction_id."&user_id=".$marketplace_user_id."&".$address;
                }else{
                    $redirect_url = "http://chatezy.io/payment/aud-success?temp_id=".$update_status->order_temp_id."&transaction_id=".$update_status->transaction_id;
                }
                
                
                $this->redirect($redirect_url);
            }

        }
        $session_get = $this->request->session()->read("Config.payment_token");
        if(empty($session_get)){
            $this->redirect("payment/login");
        }
        $marketplace_user_id = $session_get->marketplace_user_id;
        $domain = $session_get->domain;
        $deduct_token = $session_get->token;
        $this->loadModel('Users');
        $user_id = $this->Auth->user('id');
        $hidden_id = $session_get->id;
        try{
            $user_details = $this->Users->get($user_id);
            $passive_stake_aud = $this->UserStake->get_user_total_passive_stake($user_id,'aud');//update passive stake value
            // if($user_details->passive_stake < $deduct_token){
            if($passive_stake_aud < $deduct_token){
                $this->Flash->error("Sorry you have less token");
                if(!empty($url)){
                    $this->redirect($url."?type=failed&user_id=".$marketplace_user_id);
                }else{
                    $this->redirect("http://chatezy.io/payment/aud-failed?temp_id=".$session_get->order_temp_id."&transaction_id=".$session_get->transaction_id);
                }
               
            }
            
            $this->set("hidden_id",$hidden_id);
            $this->set("marketplace_user_id",$marketplace_user_id);
            $this->set("domain",$domain);
            $this->set("airdrop_tokens",$passive_stake_aud);
            $this->set("deduct_token",$deduct_token);
        }catch (\Exception $exception){
            dd($exception->getMessage());
        }




    }

    public function audPayment(){

        try{

                                                   
            if (!Validation::notEmpty($this->request->data['email'])) {
               echo json_encode(['status' => false, 'message' => 'Email is required.','code' => 200]);
                die;
            }

            if (!Validation::email($this->request->data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Invalid email','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['user_id'])) {
               echo json_encode(['status' => false, 'message' => 'User id is required.','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['order_temp_id'])) {
               echo json_encode(['status' => false, 'message' => 'Order Temp id is required.','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['order_number'])) {
               echo json_encode(['status' => false, 'message' => 'Order number is required.','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['total_price'])) {
               echo json_encode(['status' => false, 'message' => 'Total price is required.','code' => 200]);
                die;
            }


            if (!Validation::notEmpty($this->request->data['currency'])) {
               echo json_encode(['status' => false, 'message' => 'currency is required.','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['token'])) {
               echo json_encode(['status' => false, 'message' => 'token is required.','code' => 200]);
                die;
            }

           

            $monthlyPercentage = $this->get_monthly_percentage('aud');

            $user = $this->Users->findByEmail($this->request->data['email']);
            $user_id = '';
            if ($user && $user->is_deleted == 'N') {
                $user_id = $user->id;
            }else{
                echo json_encode(["status" => false, "message" => "User does not exist on aussie platform",'code' => 200]);
                die;
            }

            if($user && $user->enabled == 'N'){
                echo json_encode(["status" => false, "message" => "Your account is inactive.Please verify your account through email"]);
                        die;
            }

            $email = $this->request->data['email'];
            $marketplace_user_id = $this->request->data['user_id'];
            $user_id = $user_id;
            $order_temp_id = $this->request->data['order_temp_id'];
            $order_number =  $this->request->data['order_number'];
            $total_price =  $this->request->data['total_price'];
            $currency =  $this->request->data['currency'];
            $token =  $this->request->data['token']/$monthlyPercentage;
            $shipping_fee =  !empty($this->request->data['shipping_fee']) ? $this->request->data['shipping_fee'] : 0;
            $transaction_id = time().uniqid(mt_rand(),true);
            $status = '1';

            $this->loadModel("AudTransaction");

            $audTransaction = $this->AudTransaction->newEntity();
            $audTransaction->marketplace_user_id =  $marketplace_user_id;
            $audTransaction->user_id = $user_id;
            $audTransaction->order_temp_id = $order_temp_id;
            $audTransaction->order_number = $order_number;
            $audTransaction->total_price = $total_price;
            $audTransaction->currency = $currency;
            $audTransaction->token = $token;//convert into token
            $audTransaction->shipping_fee = $shipping_fee/$monthlyPercentage;//convert into token
            $audTransaction->transaction_id = $transaction_id;
            $audTransaction->status = $status;
            $this->AudTransaction->save($audTransaction);


            
                
                echo json_encode(['status' => true, 'msg' => "Aud order has been placed successfully.",'code' => 200]);
                die;

            }catch (Exception $ex) {

                echo json_encode(["status" => false, "message" => $ex->getMessage(),'code' => 200]);
                die;

            }


    }   

    public function createTokens()
    {
      // code...



        if ($this->request->is('post')) {
            $this->loadModel("AudTransaction");
            $orders_data = $this->request->data['orders_data'];
            $monthlyPercentage = $this->get_monthly_percentage('aud');
            $sepatedDataArray = explode("~",$orders_data);
   

            if(count($sepatedDataArray) === 7){

                $audTransaction = $this->AudTransaction->newEntity();
                $audTransaction->marketplace_user_id =  $sepatedDataArray[0];
                $audTransaction->user_id = 0;
                $audTransaction->order_temp_id = $sepatedDataArray[1];
                $audTransaction->order_number = $sepatedDataArray[2];
                $audTransaction->total_price = $sepatedDataArray[3];
                $audTransaction->currency = $sepatedDataArray[4];
                $audTransaction->token = $sepatedDataArray[5]/$monthlyPercentage;//convert into token
                $audTransaction->shipping_fee = $sepatedDataArray[6]/$monthlyPercentage;//convert into token
                $audTransaction->transaction_id = time().uniqid(mt_rand(),true);
                $this->AudTransaction->save($audTransaction);


            }

        }
        //for fix token from marketplace
        if(isset($this->request->data['flag_type']) && $this->request->data['flag_type'] == 'fixed'){
            $audTransaction->type = $this->request->data['flag_type'];
            $audTransaction->domain = $this->request->data['domain'];
        }
        if(isset($this->request->data['address'])){
            $address = $this->request->data['address'];

            $address_id = $address['address_id'];
            $name = $address['name'];
            $email = $address['email'];
            $phone = $address['phone'];
            $country = $address['country'];
            $state = $address['state'];
            $city = $address['city'];
            $zip_code = $address['zip_code'];
            $address = $address['address'];
            $audTransaction->address = "address_id=".$address_id."&name=".$name."&email=".$email."&phone=".$phone."&country=".$country."&state=".$state."&city=".$city."&zip_code=".$zip_code."&address=".$address;

        }
        $this->request->session()->write('Config.payment_token',  $audTransaction);
        return $this->redirect('payment/login');


    }


    public function AudOrderCancel(){

        try{

            if (!Validation::notEmpty($this->request->data['marketplace_user_id'])) {
               echo json_encode(['status' => false, 'message' => 'Marketplace User Id is required.','code' => 200]);
                die;
            }

            if (!Validation::notEmpty($this->request->data['order_number'])) {
               echo json_encode(['status' => false, 'message' => 'Order Number is required.','code' => 200]);
                die;
            }

            // if (!Validation::notEmpty($this->request->data['refund_type'])) {
            //    echo json_encode(['status' => false, 'message' => 'Refund Type is required.','code' => 200]);
            //     die;
            // }

            $this->loadModel("AudTransaction");
            $this->loadModel('TradezyVendorPassiveDetails');
            $this->loadModel('TradezyOrderShippingFee');
            $marketplace_user_id = $this->request->data('marketplace_user_id');
            $order_number = $this->request->data('order_number');
            // $refund_type = $this->request->data('refund_type');


            $query_order = TableRegistry::get('aud_transaction')->find()->where(['order_number' => $order_number]);
            $tradezy_order_check = $query_order->select(['id'])->first();

            if(empty($tradezy_order_check['id'])){

                echo json_encode(["status" => false, "message" => "Order not found",'code' => 200]);
                die;

            }

            // $conditions = array('marketplace_user_id'=>$marketplace_user_id,'order_number' => $order_number);
            $conditions = array('order_number' => $order_number);
            // $fields = array('order_status'=>'0','refund_type' => $refund_type);
            $fields = array('order_status'=>'0');
            $this->AudTransaction->updateAll($fields, $conditions);

            // $conditions_vendor = array('user_id'=>$marketplace_user_id,'order_number' => $order_number);
            $conditions_vendor = array('order_number' => $order_number);
            // $fields_vednor = array('order_status'=>'0','refund_type' => $refund_type);
            $fields_vednor = array('order_status'=>'0');
            $this->TradezyVendorPassiveDetails->updateAll($fields_vednor, $conditions_vendor);

            $conditions_shipping_order = array('order_number' => $order_number);
            // $fields_shipping_order = array('order_status'=>'0','refund_type' => $refund_type);
            $fields_shipping_order = array('order_status'=>'0');
            $this->TradezyOrderShippingFee->updateAll($fields_shipping_order, $conditions_shipping_order);

            echo json_encode(["status" => true, "message" =>"Order has been cancelled.",'code' => 200]);
                die;

            

        }catch(\Exception $exception){

            echo json_encode(["status" => false, "message" => $exception->getMessage(),'code' => 200]);
                die;

        }

    }


}
