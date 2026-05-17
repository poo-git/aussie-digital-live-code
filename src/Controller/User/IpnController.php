<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Mailer\Email;
use Cake\Validation\Validation;
use Cake\Core\Configure;
use Cake\Filesystem\File;
use Cake\ORM\TableRegistry;
use Cake\Routing\Router;


class IpnController extends UserController {

      public function initialize() {
        parent::initialize();
        $this->loadComponent('Currency');
    }


    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->viewBuilder()->autoLayout(false);
        $this->Auth->allow(['index', 'stripe']);
    }

    /**
     * this function will receives the IPNs from the coinpayments and we need to update the status of the transactions once the user will send the required amount to the provided address
     * @todo need to send the emails to the user for the different status of the IPNs...
     * @return Void
     */

    public function get_token_in_currency($currency = ''){

        
            $this->loadModel('Tokens');
            $this->loadModel('Transactions');
            $this->loadModel('Users');
            $this->loadModel('Settings');


            // $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();

            $user_id  =   $this->Auth->user('id');
            $user   =   $this->Users->get($user_id);

            $passive_wallet = $user->passive_stake;
            // $passive_wallet = '';
            $stake_wallet = $user->active_stake;
            // dd($this->request->data["tokens"]);
            // if(!empty($stake_wallet) && empty($passive_wallet)){

            $minStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'min_stake_limit'])->first();
            // dd($minStakeLimit->setting_value);
            $minLimit = ($minStakeLimit->setting_value) * 100;
      


            //end added by vibhor    


            $this->set('latestTransaction', $latestTransaction);
            $this->set("error", array("status" => false));
            //fetch the price of BTC and ETH in Dollars to be used on the front end
            $rates = $this->Currency->getCryptoPriceInUSD();
            // pr($rates); die;
            if (isset($rates['error']) && $rates['error'] == 'ok') {

                $btc_in_one_usd = $rates['result']['USD']['rate_btc'];

                $usd_in_one_btc = 1 / $btc_in_one_usd;

                $eth_in_one_btc = $rates['result']['ETH']['rate_btc'];
                $usd_in_one_eth = $usd_in_one_btc * $eth_in_one_btc;

                //litcoin
                $ltc_in_one_btc = $rates['result']['LTC']['rate_btc'];
                $usd_in_one_ltc = $usd_in_one_btc * $ltc_in_one_btc;

                //Ripple
                $xrp_in_one_btc = $rates['result']['XRP']['rate_btc'];
                $usd_in_one_xrp = $usd_in_one_btc * $xrp_in_one_btc;
                //Monero
                $xmr_in_one_btc = $rates['result']['XMR']['rate_btc'];
                $usd_in_one_xmr = $usd_in_one_btc * $xmr_in_one_btc;

                //Bitcoincash
                $bch_in_one_btc = $rates['result']['BCH']['rate_btc'];
                $usd_in_one_bch = $usd_in_one_btc * $bch_in_one_btc;

                //neo
                $neo_in_one_btc = $rates['result']['NEO']['rate_btc'];
                $usd_in_one_neo = $usd_in_one_btc * $neo_in_one_btc;

                //nem
                $nem_in_one_btc = $rates['result']['XEM']['rate_btc'];
                $usd_in_one_nem = $usd_in_one_btc * $nem_in_one_btc;

                //tron
                $trx_in_one_btc = $rates['result']['TRX']['rate_btc'];
                $usd_in_one_trx = $usd_in_one_btc * $trx_in_one_btc;

                //dash
                $dash_in_one_btc = $rates['result']['DASH']['rate_btc'];
                $usd_in_one_dash = $usd_in_one_btc * $dash_in_one_btc;

                //eos
                $eos_in_one_btc = $rates['result']['EOS']['rate_btc'];
                $usd_in_one_eos = $usd_in_one_btc * $eos_in_one_btc;


                $eth_in_one_usd = 1 / $usd_in_one_eth;

                $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();
                if (!empty($data)) {

                        $token_in_one_usd = 1 / (float) $data->price;
                        $token_in_one_btc = $token_in_one_usd * $usd_in_one_btc;
                       

                        $token_in_one_eth = $token_in_one_usd * $usd_in_one_eth;
                        //ltc
                        $token_in_one_ltc = $token_in_one_usd * $usd_in_one_ltc;
              
                        //ripple
                        $token_in_one_xrp = $token_in_one_usd * $usd_in_one_xrp;
                        //Monero
                        $token_in_one_xmr = $token_in_one_usd * $usd_in_one_xmr;
                        //bitcoincash
                        $token_in_one_bch = $token_in_one_usd * $usd_in_one_bch;
                        //neo
                        $token_in_one_neo = $token_in_one_usd * $usd_in_one_neo;
                        //nem
                        $token_in_one_nem = $token_in_one_usd * $usd_in_one_nem;
                        //tron
                        $token_in_one_trx = $token_in_one_usd * $usd_in_one_trx;
                        //dash
                        $token_in_one_dash = $token_in_one_usd * $usd_in_one_dash;
                        //eos
                        $token_in_one_eos = $token_in_one_usd * $usd_in_one_eos;

                        if($currency == 'USD')
                            return $token_in_one_usd;
                        if($currency == 'BTC')
                           return $token_in_one_btc;
                        if($currency == 'ETH')
                            return $token_in_one_eth;
                        if($currency == 'BCH')
                            return $token_in_one_btc;
                        if($currency == 'LTC')
                            return $token_in_one_ltc;
                        if($currency == 'XRP')
                            return $token_in_one_xrp;
                        if($currency == 'XMR')
                            return $token_in_one_xmr;
                        if($currency == 'BCH')
                            return $token_in_one_bch;
                        if($currency == 'NEO')
                            return $token_in_one_neo;
                        if($currency == 'NEM')
                            return $token_in_one_nem;
                        if($currency == 'TRX')
                            return $token_in_one_trx;
                        if($currency == 'DASH')
                            return $token_in_one_dash;
                        if($currency == 'EOS')
                            return $token_in_one_eos;



             
                    
                        // $this->set('token_in_one_nem', $token_in_one_nem); // tokens in one NEM
                        // $this->set('token_in_one_trx', $token_in_one_trx); // tokens in one TRX
                        // $this->set('token_in_one_dash', $token_in_one_dash); // tokens in one DASH
                        // $this->set('token_in_one_eos', $token_in_one_eos); // tokens in one EOS

                        // $this->set('eth_in_one_usd', $eth_in_one_usd); // ETH in one USD
                        // $this->set('btc_in_one_usd', $btc_in_one_usd); // BTC in one USD
                        // $this->set('extra_token', $data->extra); 
                        // $this->set('passive_wallet', $passive_wallet); 
                        // $this->set('minLimit', $minLimit); 
                    }
                    
            
            } else {
                $this->set("error", array("status" => true, "message" => "Unable to fetch the rates. Please try after some time."));
            }
         

    }

    public function get_extra_token($tokens){

            $this->request->data["tokens"] = $tokens;

            $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();

            $user_id  =   $this->Auth->user('id');
            $user   =   $this->Users->get($user_id);
            $extraTokens = 0;

            $passive_wallet = $user->passive_stake;
            // $passive_wallet = '';
            $stake_wallet = $user->active_stake;
            // dd($this->request->data["tokens"]);
            // if(!empty($stake_wallet) && empty($passive_wallet)){

            $minStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'min_stake_limit'])->first();
            // dd($minStakeLimit->setting_value);
            $minLimit = ($minStakeLimit->setting_value) * 100;
            if(empty($passive_wallet) || $passive_wallet <= 0 || $passive_wallet <= $minLimit){


                if($this->request->data["tokens"] > 5000){

                    $value = ($this->request->data["tokens"] - 5000);
                    $extra = ($value * $data->extra) / 100;
                    $extraTokens =  $extra+5000;
                    $this->request->data['tokens'] += $extraTokens;
                    return $this->request->data['tokens'];

                }else{
                    // dd($this->request->data["tokens"]);
                    $extraTokens = ($this->request->data["tokens"] * 100) / 100;
                    $this->request->data['tokens'] += $extraTokens;
                    return $this->request->data['tokens'];


                }


            }else{

                if (!empty($data)) {
                    if ($data->extra > 0) {
                        $extraTokens = ($this->request->data["tokens"] * $data->extra) / 100;
                        $this->request->data['tokens'] += $extraTokens;
                        return $this->request->data['tokens'];
                    }
                }
            }

    }


    public function index() {

      
        $this->autoRender = false;
        $this->loadModel('Transactions');
        //write all the incoming data to the returndata.txt in the webroot folder 


        // $rawPostData = [

          
        //     'received_amount' => '0.001011',
        //     'amounti' => '0.001011',
        //     'currency1' => 'BTC',
          
        //     'ipn_id' => '9f9448af92fd9825ad3e46d585aa2ae9',
        //     'ipn_mode' => 'hmac',
        //     'ipn_type' => 'api',
        //     'ipn_version' => '1.0',
        //     'merchant' => 'bc9b5408a177e59b6758744ef2b5e9fd',
        //     'status' => '100',
        //     'status_text' => 'Complete',
        //     'txn_id' => 'CPEA1X17UYJF0VZ6NIUZGYCRT0'

        // ];

        


  
        
        $rawPostData = file_get_contents('php://input');

    
        $updated_date = date("Y-m-d-H-i-s");
       /* $file = new File(WWW_ROOT.'returndata123.txt', true);
        $file->write($updated_date);
        echo WWW_ROOT . "returndata123.txt";*/
        try {
            if (file_put_contents(WWW_ROOT . "ipn_returndata".$updated_date.".txt", json_encode($this->request->data) . $updated_date . "\n", FILE_APPEND))
                echo "file write";
        }catch (\Exception $exception){
            dd($exception->getMessage());
        }
       
        $rawPostData = $this->request->data;
        
        if (!empty($rawPostData)) {
            if (isset($rawPostData["ipn_type"]) && $rawPostData["ipn_type"] == "api") {
                //check the status of the IPN and update the status of the transaction according to the status of the funds received
                if ($rawPostData["status"] == "100" || $rawPostData["status"] == "2") {
                    //status 100 means funds have been received and we can update the user regarding the same
                    $txn_id = $rawPostData['txn_id'];
                    //fetch the transaction details with the txn_id
                    $options['conditions'][] = ['Transactions.txn_id' => $txn_id];
                    $transaction = $this->Transactions->find('all', $options)->contain(['Users'])->first();

                    if ($transaction) {

                        //this is use for token update who purchased
                        // $custom_tokens = $transaction->tokens;

                        // $received_amount = $rawPostData['received_amount'];
                        // $received_currency = $rawPostData['currency1'];
                        // $tokens_in_one_amount = $this->get_token_in_currency($received_currency);

                        // $order_tokens_without_bonus = $tokens_in_one_amount * $received_amount;
    
                        // $final_tokens = $this->get_extra_token($order_tokens_without_bonus);
                        //end
                    

 
                        $transaction->set('status', 'confirmed'); //means trasaction is completed now users can claim for the tokens
                        $transaction->set('status_text', $rawPostData['status_text']);

                        // $transaction->set('tokens', $final_tokens);
                        // $transaction->set('custom_tokens',  $custom_tokens);


                        $this->Transactions->save($transaction);
 
                 
                        //need to send email to the user notifying that we have received the funds and claim can be generated for the purchased tokens...


                        $this->loadModel('Users');
                        $users = $this->Users->get($this->Auth->user("id"));
                        $users->is_stake = '1';
                        $this->Users->save($users);

                        $email = new Email('default');
                        $email
                                ->viewVars([
                                    'transaction' => $transaction
                                ])
                                ->subject("Payment Received")
                                ->template('funds_received_for_token_purchase')
                                ->emailFormat('html')
                                ->to($transaction->user->email)
                                ->from(Configure::read('Emails.admin'));
                        $email->send();

                         $email
                                ->viewVars([
                                    'transaction' => $transaction
                                ])
                                ->subject("Payment Received")
                                ->template('funds_received_for_token_purchase')
                                ->emailFormat('html')
                                ->to('pushpa_gupta@seologistics.com')
                                ->from(Configure::read('Emails.admin'));
                        $email->send();
                    }
                } else if ($rawPostData["status"] == "-1") {
                    //status -1 means that the transaction has been cancelled or timed out by the coinpayments
                    $txn_id = $rawPostData['txn_id'];
                    //fetch the transaction details with the txn_id
                    $options['conditions'][] = ['Transactions.txn_id' => $txn_id];
                    $transaction = $this->Transactions->find('all', $options)->first();
                    if ($transaction) {

                        //this is use for token update who purchased
                        // $custom_tokens = $transaction->tokens;

                        // $received_amount = $rawPostData['received_amount'];
                        // $received_currency = $rawPostData['currency1'];
                        // $tokens_in_one_amount = $this->get_token_in_currency($received_currency);

                        // $order_tokens_without_bonus = $tokens_in_one_amount * $received_amount;
    
                        // $final_tokens = $this->get_extra_token($order_tokens_without_bonus);
                        //end




                        $transaction->set('status', 'cancelled'); //means trasaction is cancelled
                        $transaction->set('status_text', $rawPostData['status_text']);

                        // $transaction->set('tokens', $final_tokens);
                        // $transaction->set('custom_tokens',  $custom_tokens);

                        $this->Transactions->save($transaction);

                        //need to send email to the user notifying that we have received the funds and claim can be generated for the purchased tokens...

                        $email = new Email('default');
                        $email
                                ->viewVars([
                                    'transaction' => $transaction
                                ])
                                ->subject("Transaction Cancelled / Timed Out ")
                                ->template('transasction_cancelled_or_timed_out')
                                ->emailFormat('html')
                                ->to($transaction->user->email)
                                ->from(Configure::read('Emails.admin'));
                        $email->send();

                        $email
                                ->viewVars([
                                    'transaction' => $transaction
                                ])
                                ->subject("Transaction Cancelled / Timed Out ")
                                ->template('transasction_cancelled_or_timed_out')
                                ->emailFormat('html')
                                ->to('pushpa_gupta@seologistics.com')
                                ->from(Configure::read('Emails.admin'));
                        $email->send();
                    }
                } else if ($rawPostData["status"] == "1") {
                    //status 1 means that the transaction has been placed
                    $txn_id = $rawPostData['txn_id'];
                    //fetch the transaction details with the txn_id
                    $options['conditions'][] = ['Transactions.txn_id' => $txn_id];
                    $transaction = $this->Transactions->find('all', $options)->first();
                    if ($transaction) {
                        $transaction->set('status', 'pending'); //means trasaction is cancelled
                        $transaction->set('status_text', $rawPostData['status_text']);
                        $this->Transactions->save($transaction);
                    }
                }
            }
        }else{
            $email = new Email('default');
            $email
                ->viewVars([
                    'transaction' => 'failed'
                ])
                ->subject("Funds request failed : Claim Tokens now")
                ->template('funds_received_for_token_purchase')
                ->emailFormat('html')
                ->to($transaction->user->email)
                ->from(Configure::read('Emails.admin'));
            $email->send();
        }
    }


  


    public function stripe() {
        if ($this->request->is('post')) {

            $this->loadModel("Transactions");
            $txn_id = $this->request->data['order_id'];
            //fetch the transaction details with the txn_id
            $options['conditions'][] = ['Transactions.id' => $txn_id];
            $token = $this->request->data['stripeToken'];

        //    \Stripe\Stripe::setApiKey('sk_test_IApZPJ0eJSuzohyQRKZlMgRq');
            
            \Stripe\Stripe::setApiKey('sk_live_FEK1my8HVvBL7Br72TbRZ1Dh');
            
            try {
                $transaction = $this->Transactions->find('all', $options)->contain(['Users'])->first();


                if ($transaction) {

                    $charge = \Stripe\Charge::create(['amount' => $transaction->amount * 100, 'currency' => 'USD', 'source' => $token]);

                    $chargeJson = $charge->jsonSerialize();
                    if ($chargeJson['amount_refunded'] == 0 && empty($chargeJson['failure_code']) && $chargeJson['paid'] == 1 && $chargeJson['captured'] == 1) {
                        $payment_status = $chargeJson['status'];
                        $transaction->set('status', 'confirmed'); //means trasaction is completed now users can claim for the tokens
                        $transaction->set('txn_id', $this->request->data['stripeToken']);
                        $transaction->set('address', $this->request->data['stripeTokenType']);
                        if ($payment_status == 'succeeded') {
                            $transaction->set('status_text', Complete);
                        }
                        $transaction->stripe_status = $payment_status;

                        $this->Transactions->save($transaction);


                        //need to send email to the user notifying that we have received the funds and claim can be generated for the purchased tokens...
                        $payment_status = 'succeeded';
                        if ($payment_status == 'succeeded') {
                            //user

                            //Eligible for staking automatically
                          
                            $this->loadModel('Users');
                            $users = $this->Users->get($this->Auth->user("id"));
                            $users->is_stake = '1';
                            $this->Users->save($users);
                                //end
                        

                            $email = new Email('default');
                            $email
                                ->viewVars([
                                    'transaction' => $transaction
                                ])
                                ->subject("Fund Received")
                                ->template('funds_received_for_token_purchase')
                                ->emailFormat('html')
                                ->to($transaction->user->email)
                                ->from(Configure::read('Emails.admin'));
                            $email->send();

                            //developer
                            $email = new Email('default');
                            $email
                                ->viewVars([
                                    'transaction' => $transaction
                                ])
                                ->subject("Fund Received")
                                ->template('funds_received_for_token_purchase')
                                ->emailFormat('html')
                                ->to('pushpa_gupta@seologistics.com')
                                ->from(Configure::read('Emails.admin'));
                            $email->send();

                            //Admin
                            $email = new Email('default');
                            $email
                                ->viewVars([
                                    'status' => 'admin funds received',
                                    'transaction' => $transaction
                                ])
                                ->subject("Fund Received")
                                ->template('funds_received_for_token_purchase')
                                ->emailFormat('html')
                                ->to(Configure::read('Emails.admin'))
                                ->from(Configure::read('Emails.admin'));
                            $email->send();
                        }
                    }
                }
            }catch (\Exception $exception){
                $message = $exception->getMessage();

                $email = new Email('default');
                            $email
                                ->viewVars([
                                    'transaction' => $transaction,
                                    'message' => $message,
                                    'status' => 'Failed'
                                ])
                                ->subject("Payment Failure")
                                ->template('funds_received_for_token_purchase')
                                ->emailFormat('html')
                                ->to($transaction->user->email)
                                ->from(Configure::read('Emails.admin'));
                        $email->send();

                //have to send mail
                $this->Flash->error('Sorry Payment Failed');
                return $this->redirect("/user/buy-tokens");
            }
        }


        $this->Flash->success("Transaction complete successfully.");

        $this->redirect("/user/buy-tokens");
    }



    public function payout() {
        if ($this->request->is('post')) {

            $this->loadModel("Transactions");
            $txn_id = $this->request->data['order_id'];
            //fetch the transaction details with the txn_id
            $options['conditions'][] = ['Transactions.id' => $txn_id];
            // $token = $this->request->data['stripeToken'];

        //    \Stripe\Stripe::setApiKey('sk_test_IApZPJ0eJSuzohyQRKZlMgRq');
            
            // \Stripe\Stripe::setApiKey('sk_live_FEK1my8HVvBL7Br72TbRZ1Dh');
            
      
                $transaction = $this->Transactions->find('all', $options)->contain(['Users'])->first();
                $key = Configure::read('payout.key');

                

                $lname = '';

                if ($transaction->user->name == trim($transaction->user->name) && strpos($transaction->user->name, ' ') !== false) {//check space in name
				    $ex = explode(" ",$transaction->user->name);
				    $lname = $ex[1];
				    $fname = $ex[0];
				}else{
                	$lname = $transaction->user->name;
                	$fname = $transaction->user->name;
                }

                

      

                $data = [
                    'api_key' => $key,
                    'first_name' => $fname,
                    'last_name' => $lname,
                    'address' => 'Noida',
                    'customer_order_id' => $txn_id,
                    // 'country' => 'US',
                    // 'state' => 'NY', // if your country US then use only 2 letter state code.
                    // 'city' => 'New York',
                    // 'zip' => '38564',
                    'ip_address' => '192.168.168.4',
                    'email' => $transaction->user->email,
                    // 'country_code' => '+91',
                    'phone_no' => $transaction->user->phone_number,
                    // 'amount' => $transaction->amount * 100,
                    'amount' => $transaction->amount,
                    'currency' => 'USD',
                    // 'card_no' => '4242424242424242',
                    // 'ccExpiryMonth' => '02',
                    // 'ccExpiryYear' => '2026',
                    // 'cvvNumber' => '123',
                    'response_url' => Router::url('/user/buy-tokens', true),
                    'webhook_url' => Router::url('/user/buy-tokens', true),
                ];

                // pr($data);die;


                if ($transaction) {

                   $records =  $this->Currency->payoutPayment($data);

                   // pr($records);die;

                   if(isset($records->status) && $records->status == '3d_redirect') {
                        return $this->redirect($records->redirect_3ds_url);
                        // header("Location: ".$records->redirect_3ds_url);
                    } 

                  
                }
            
        }


        $this->Flash->success("Transaction complete successfully.");

        $this->redirect("/user/buy-tokens");
    }

}
