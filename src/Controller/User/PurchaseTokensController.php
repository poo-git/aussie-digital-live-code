<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Mailer\Email;
use Cake\Routing\Router;
use Cake\Utility\Security;
use Cake\Utility\Text;
use Cake\I18n\Date;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use Cake\Filesystem\File;

class PurchaseTokensController extends UserController {

    public $paginate = [
        'limit' => 2,
        'order' => [
            'Transactions.id' => 'asc'
        ]
    ];

    public function initialize() {
        parent::initialize();
        $this->loadComponent('Currency');
        $this->loadComponent('Paginator');
    }

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->viewBuilder()->autoLayout(false);
    }


    protected function get_payout_response(){
 

    try{

        

        if ($this->request->query('status') == 'success') {


            $this->loadModel("Transactions");
            $txn_id = $this->request->query['customer_order_id'];
            $options['conditions'][] = ['Transactions.id' => $txn_id];

            $transaction = $this->Transactions->find('all', $options)->contain(['Users'])->first();


            $transaction->set('status', 'confirmed'); //means trasaction is completed now users can claim for the tokens
            $transaction->set('txn_id', $this->request->query['order_id']);
                $transaction->set('status_text', Complete);
            // $transaction->stripe_status = $payment_status;

            $this->Transactions->save($transaction);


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

            return true;

        }else if($this->request->query('status') == '0'){
            
            $this->loadModel("Transactions");
            $txn_id = $this->request->query['customer_order_id'];
            $options['conditions'][] = ['Transactions.id' => $txn_id];

            $transaction = $this->Transactions->find('all', $options)->contain(['Users'])->first();


            $transaction->set('status', 'confirmed'); //means trasaction is completed now users can claim for the tokens
            $transaction->set('txn_id', $this->request->query['order_id']);
            $transaction->set('status', 'cancelled'); //means trasaction is cancelled
            $transaction->set('status_text', 'Cancelled / Timed Out');
            // $transaction->stripe_status = $payment_status;

            $this->Transactions->save($transaction);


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


            return false;

        }
    }catch(\Exception $e){

        return false;
    }


    }

    /**
     * load the view for the users to purchase the Tokens
     * @return View
     */
    public function index() {



        /*$this->Flash->success('Page is under maintainance.');

        return $this->redirect('user');*/
        try {


            if($this->request->query('status') == 'success'){
                $response = $this->get_payout_response();

         
                $this->Flash->success(str_replace(" DESC: tracuuthe",".",$this->request->query('message')));
               
            }else if($this->request->query('status') == '0' || $this->request->query('status') == 'fail' || $this->request->query('status') == 'pending' || $this->request->query('status') == 'blocked'){
                $response = $this->get_payout_response();
                $this->Flash->error($this->request->query('message'));
                
            }

            $this->loadModel('Tokens');
            $this->loadModel('Transactions');
            $this->loadModel('ClaimTokens');
            $this->loadModel('Users');
            $this->viewBuilder()->autoLayout('user');
            $this->set('claim_txn_url', Configure::read('Web3.claim_txn_url')); //set the claim_txn_url here
            //fetch all the transasctions created by the current logged in user earlier
            //$options['conditions'][] = ['is_created_by_admin' => 0, 'Transactions.user_id' => $this->Auth->user('id')];
            $options['conditions'][] = ['Transactions.user_id' => $this->Auth->user('id')];
            $options['order'] = ["Transactions.id desc"];
            $options['group'] = ["Transactions.id"];
            $transactions = $this->Transactions->find('all', $options)->contain(['ClaimTokens']);
            //fetch the claim entity and send to the View...
            $claim = $this->ClaimTokens->newEntity();
            $this->set('claim', $claim);

            //set the query string variables if exists
            $this->set("order", (isset($this->request->query["order"]) ? $this->request->query["order"] : ""));

            $this->set('transactions', $this->paginate($transactions));

            $settings = TableRegistry::get('Settings');
            $dailyLimit = $settings->findById(1)->first();

            $limit = $dailyLimit->setting_value;

            $connection = ConnectionManager::get('default');
            $userId = $this->Auth->user('id');
            $sql = "SELECT sum(`tokens`) as `total_todays_claimed` FROM `transactions` WHERE `modified` >= now() and `status` ='confirmed' and `is_claimed` = '1' and `user_id` =:id";
            $result = $connection->execute($sql, [':id' => $userId])->fetch('assoc');
            $userpurcahse = $result['total_todays_claimed'] ? $result['total_todays_claimed'] : 0;
            $user_limit = $limit - $userpurcahse;

            if($user_limit >= 0){
                $left_token = $user_limit;
            }else{
                $left_token = $limit;
            }

            $user = $this->Users->get($this->Auth->user('id'));

            $this->set("user", $user);
            $this->set("left_token", $left_token);

        } catch (\Exception $e) {
            $this->Flash->error("Something went wrong please try again." . $e->getMessage());
            $this->redirect('/user');
        }
    }

    public function index1(){
        /*$this->Flash->success('Page is under maintainance.');

        return $this->redirect('user');*/
        try {
            $this->loadModel('Tokens');
            $this->loadModel('Transactions');
            $this->loadModel('ClaimTokens');
            $this->loadModel('Users');
            $this->viewBuilder()->autoLayout('user');
            $this->set('claim_txn_url', Configure::read('Web3.claim_txn_url')); //set the claim_txn_url here
            //fetch all the transasctions created by the current logged in user earlier
            //$options['conditions'][] = ['is_created_by_admin' => 0, 'Transactions.user_id' => $this->Auth->user('id')];
            $options['conditions'][] = ['Transactions.user_id' => $this->Auth->user('id')];
            $options['order'] = ["Transactions.id desc"];
            $options['group'] = ["Transactions.id"];
            $transactions = $this->Transactions->find('all', $options)->contain(['ClaimTokens']);
            //fetch the claim entity and send to the View...
            $claim = $this->ClaimTokens->newEntity();
            $this->set('claim', $claim);

            //set the query string variables if exists
            $this->set("order", (isset($this->request->query["order"]) ? $this->request->query["order"] : ""));

            $this->set('transactions', $this->paginate($transactions));

            $settings = TableRegistry::get('Settings');
            $dailyLimit = $settings->findById(1)->first();

            $limit = $dailyLimit->setting_value;

            $connection = ConnectionManager::get('default');
            $userId = $this->Auth->user('id');
            $sql = "SELECT sum(`tokens`) as `total_todays_claimed` FROM `transactions` WHERE `modified` >= now() and `status` ='confirmed' and `is_claimed` = '1' and `user_id` =:id";
            $result = $connection->execute($sql, [':id' => $userId])->fetch('assoc');
            $userpurcahse = $result['total_todays_claimed'] ? $result['total_todays_claimed'] : 0;
            $user_limit = $limit - $userpurcahse;

            if($user_limit >= 0){
                $left_token = $user_limit;
            }else{
                $left_token = $limit;
            }

            $user = $this->Users->get($this->Auth->user('id'));

            $this->set("user", $user);
            $this->set("left_token", $left_token);

        } catch (\Exception $e) {
            $this->Flash->error("Something went wrong please try again." . $e->getMessage());
            $this->redirect('/user');
        }
    }

    /**
     * fetch the view to load the form to buy the tokens via ajax so that the currencies will remain updated...
     * @return View
     */
    public function loadBuyTokensView() {
        if ($this->request->is('ajax')) {
            $this->loadModel('Tokens');
            $this->loadModel('Transactions');
            $this->loadModel('Users');
            $this->loadModel('Settings');
            //set the query string variables if exists
            $latestTransaction = false;
            if (isset($this->request->query["order"])) {
                $latestTransaction = $this->Transactions->find('all', ['conditions' => ['id' => $this->request->query["order"]]])->first();
            }

            //added by vibhor
            //Send extra token
            $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();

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

            //gettting value for aud and aude and audb tokens
            $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
            $aud_value = 100;//default value
            $aude_value = 100;//default value
            $audb_value = 100;//default value
            if(!empty($defaultSetting)){
            $setting = json_decode($defaultSetting->setting_value);
            
                if(isset($setting->aud_percentage)){
                    $aud_value = 1/$setting->aud_amount;//1 usd value in aud
                }
                if(isset($setting->aude_percentage)){
                    $aude_value = 1/$setting->aude_amount;//1 usd value in aude
                }
                if(isset($setting->audb_percentage)){
                    $audb_value = 1/$setting->audb_amount;//1 usd value in audb
                }
            }
            // end


            //end added by vibhor    

// pr($latestTransaction);die;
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

                //busd binance USD

                $busd_in_one_btc = $rates['result']['BUSD']['rate_btc'];
                $usd_in_one_busd = $usd_in_one_btc * $busd_in_one_btc;

                //busd binance USD busd.bep20

                $busdbep20_in_one_btc = $rates['result']['BUSD.BEP20']['rate_btc'];
                $usd_in_one_busdbep20 = $usd_in_one_btc * $busdbep20_in_one_btc;

                //BNB
                $bnb_in_one_btc = $rates['result']['BNB']['rate_btc'];
                $usd_in_one_bnb = $usd_in_one_btc * $bnb_in_one_btc;

                //SOL
                $sol_in_one_btc = $rates['result']['SOL']['rate_btc'];
                $usd_in_one_sol = $usd_in_one_btc * $sol_in_one_btc;


                $eth_in_one_usd = 1 / $usd_in_one_eth;

                //get the price of the token for the current ICO
                $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();
                
                if (!empty($data)) {

                    $return = $this->Transactions->getTotalSaleForCurrentIco($data->start_date, $data->end_date, 0, $data->end_range);

                    if ($return["status"]) {
                        $this->set("error", array("status" => true, "message" => $return["message"]));
                    } else {
                        $token_in_one_usd = 1 / (float) $data->price;//for usd
                        $token_in_one_aud = .63 / (float) $data->price;//for aud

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

                        $token_in_one_busd = $token_in_one_usd * $usd_in_one_busd;


                        $token_in_one_busdbep20 = $token_in_one_usd * $usd_in_one_busdbep20;

                        

                        $token_in_one_bnb = $token_in_one_usd * $usd_in_one_bnb;

                        $token_in_one_sol = $token_in_one_usd * $usd_in_one_sol;

                        $this->set('token_in_one_usd', $token_in_one_usd); // tokens in one USD
                        $this->set('token_in_one_eth', $token_in_one_eth); // tokens in one ETH
                        $this->set('token_in_one_btc', $token_in_one_btc); // tokens in one BTC
                        $this->set('token_in_one_ltc', $token_in_one_ltc); // tokens in one LTC
                        $this->set('token_in_one_xrp', $token_in_one_xrp); // tokens in one LTC
                        $this->set('token_in_one_xmr', $token_in_one_xmr); // tokens in one XMR
                        $this->set('token_in_one_bch', $token_in_one_bch); // tokens in one BCH
                        $this->set('token_in_one_neo', $token_in_one_neo); // tokens in one NEO
                        $this->set('token_in_one_nem', $token_in_one_nem); // tokens in one NEM
                        $this->set('token_in_one_trx', $token_in_one_trx); // tokens in one TRX
                        $this->set('token_in_one_dash', $token_in_one_dash); // tokens in one DASH
                        $this->set('token_in_one_eos', $token_in_one_eos); // tokens in one EOS
                        $this->set('token_in_one_busd', $token_in_one_busd); // tokens in one BUSD
                        $this->set('token_in_one_busdbep20', $token_in_one_busdbep20); // tokens in one busdbep20
                        $this->set('token_in_one_bnb', $token_in_one_bnb); // tokens in one BNB
                        $this->set('token_in_one_sol', $token_in_one_sol); // tokens in one SOL

                        $this->set('eth_in_one_usd', $eth_in_one_usd); // ETH in one USD
                        $this->set('btc_in_one_usd', $btc_in_one_usd); // BTC in one USD
                        $this->set('extra_token', $data->extra); 
                        $this->set('passive_wallet', $passive_wallet); 
                        $this->set('minLimit', $minLimit);
                        $this->set('aud_value', $aud_value); 
                        $this->set('aude_value', $aude_value);
                        $this->set('audb_value', $audb_value); 

                    }
                } else {
                    $this->set("error", array("status" => true, "message" => "No ICO running at this moment.Please raise a ticket in case of any help or questions."));
                }
            } else {
                $this->set("error", array("status" => true, "message" => "Unable to fetch the rates. Please try after some time."));
            }
        } else {
            $this->redirect('/user');
        }
    }

    /**
     * create the transaction and provide the QR CODE and the address to which the user needs to send the currency
     * @todo Need to implement the validations for the purchase tokens forms
     * @todo Need to show users an error message when the error occurs from the APIs
     * @return Json
     */

    function getOS() { 
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        $os_platform  = "Unknown OS Platform";

        $os_array     = array(
                              '/windows nt 10/i'      =>  'Windows 10',
                              '/windows nt 6.3/i'     =>  'Windows 8.1',
                              '/windows nt 6.2/i'     =>  'Windows 8',
                              '/windows nt 6.1/i'     =>  'Windows 7',
                              '/windows nt 6.0/i'     =>  'Windows Vista',
                              '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
                              '/windows nt 5.1/i'     =>  'Windows XP',
                              '/windows xp/i'         =>  'Windows XP',
                              '/windows nt 5.0/i'     =>  'Windows 2000',
                              '/windows me/i'         =>  'Windows ME',
                              '/win98/i'              =>  'Windows 98',
                              '/win95/i'              =>  'Windows 95',
                              '/win16/i'              =>  'Windows 3.11',
                              '/macintosh|mac os x/i' =>  'Mac OS X',
                              '/mac_powerpc/i'        =>  'Mac OS 9',
                              '/linux/i'              =>  'Linux',
                              '/ubuntu/i'             =>  'Ubuntu',
                              '/iphone/i'             =>  'iPhone',
                              '/ipod/i'               =>  'iPod',
                              '/ipad/i'               =>  'iPad',
                              '/android/i'            =>  'Android',
                              '/blackberry/i'         =>  'BlackBerry',
                              '/webos/i'              =>  'Mobile'
                        );

            foreach ($os_array as $regex => $value)
                if (preg_match($regex, $user_agent))
                    $os_platform = $value;

            return $os_platform;
        }

        function getBrowser(){
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            $browser        = "Unknown Browser";

                    $browser_array = array(
                            '/msie/i'      => 'Internet Explorer',
                            '/firefox/i'   => 'Firefox',
                            '/safari/i'    => 'Safari',
                            '/chrome/i'    => 'Chrome',
                            '/edge/i'      => 'Edge',
                            '/opera/i'     => 'Opera',
                            '/netscape/i'  => 'Netscape',
                            '/maxthon/i'   => 'Maxthon',
                            '/konqueror/i' => 'Konqueror',
                            '/mobile/i'    => 'Handheld Browser'
                     );

            foreach ($browser_array as $regex => $value)
                if (preg_match($regex, $user_agent))
                    $browser = $value;

            return $browser;
        }

        function getUserIpAddr(){
            if(!empty($_SERVER['HTTP_CLIENT_IP'])){
                //ip from share internet
                $ip = $_SERVER['HTTP_CLIENT_IP'];
            }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
                //ip pass from proxy
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            }else{
                $ip = $_SERVER['REMOTE_ADDR'];
            }
            return $ip;
        }


    public function createTransaction() {   




        $received_amount =   $this->request->data['amount'];
        $received_currency = $this->request->data['currency'];
        // echo $received_currency;die;
        // $tokens_in_one_amount = $this->get_token_in_currency($received_currency);
        $tokens_in_one_amount = $this->get_token_in_currency($received_currency);
        $order_tokens_without_bonus = $tokens_in_one_amount * $received_amount;

        $this->request->data['tokens'] = $order_tokens_without_bonus;


        $user_os        = $this->getOS();
        $user_browser = $this->getBrowser();
        $user_ip = $this->getUserIpAddr();
        $user_id  =   $this->Auth->user('id');
       $this->loadModel('UserAgentInfo');

        if ($this->request->is('post')) {
            $this->loadModel('Transactions');
            $this->loadModel('Tokens');
            $this->loadModel('Users');
            $this->loadModel('Settings');
            //get the price of the token for the current ICO
            $extraTokens = 0;
            $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();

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
            

                //gettting value for aud and aude and audb tokens
                    $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
                    $aud_value = 100;//default value
                    $aude_value = 100;//default value
                    $audb_value = 100;//default value
                    if(!empty($defaultSetting)){
                    $setting = json_decode($defaultSetting->setting_value);

                        if(isset($setting->aud_percentage)){
                            $aud_value = 1/$setting->aud_amount;//1 usd value in aud
                        }
                        if(isset($setting->aude_percentage)){
                            $aude_value = 1/$setting->aude_amount;//1 usd value in aude
                        }
                        if(isset($setting->audb_percentage)){
                            $audb_value = 1/$setting->audb_amount;//1 usd value in audb
                        }
                    }
                // end

                $extraTokens_audb = $this->request->data["amount"]*$audb_value;
                $extraTokens_aude = $this->request->data["amount"]*$aude_value;
                $extraTokens = $this->request->data["amount"]*$aud_value;



            // $extraTokens_audb = $this->request->data["tokens"];
            // $extraTokens_aude = $this->request->data["tokens"];
            // $this->request->data['tokens'] += $extraTokens_audb+$extraTokens_aude;

            //check the last 24 hours range of the purchase for the user
            $return = $this->Transactions->checkOrderStatus($this->Auth->user('id'), $this->request->data['tokens']);
            
            if ($return["status"]) {
                $this->Flash->error($return["message"]);
                $this->redirect('/user/buy-tokens');
            }

            //check the total sale for the current ICO if the limit has been reached
            $return = $this->Transactions->getTotalSaleForCurrentIco($data->start_date, $data->end_date, $this->request->data['tokens'], $data->end_range);

            if ($return["status"]) {
                $this->Flash->error($return["message"]);
                $this->redirect('/user/buy-tokens');
            }

      

            // echo $this->request->data['currency'];
            // echo "<br>";
            // echo $extraTokens_audb;
            // echo "<br>";
            // echo $extraTokens_aude;
            // die;

            // echo  $this->request->data['currency'];die;
            //if payment in USD
            // echo $this->request->data['currency'];die;
            if ($this->request->data['currency'] == "USD") {

                if($this->request->data['amount'] < 10){
                    $this->Flash->error('Amount should be  greater than or equal to 10 USD.');
                    return $this->redirect('/user/buy-tokens');
                }

                $entity = $this->Transactions->newEntity();
                $entity->set('user_id', $this->Auth->user('id'));
                $entity->set('txn_id', '');
                $entity->set('amount', $this->request->data['amount']);
                $entity->set('timeout', 0);
                $entity->set('confirms_needed', '');
                $entity->set('qrcode_url', '');
                $entity->set('status_url', '');
                $entity->set('currency', $this->request->data['currency']);
                $entity->set('address', '');
                $entity->set('tokens', $this->request->data['tokens']);
                $entity->set('status', 'pending');
                $entity->set('extra_tokens', (float) $extraTokens);
                // $entity->set('extra_audb', (float) $extraTokens_audb);
                // $entity->set('extra_aude', (float) $extraTokens_aude);
                $entity->set('is_created_by_admin', '0');

                if ($this->Transactions->save($entity)) {

                $latestTransaction = $this->Transactions->find('all', ['conditions' => ['user_id' => $this->Auth->user('id')]],['order' => array('User.id' => 'desc')])->first();

                // $id_last = $latestTransaction->id;

                // if(Router::url('/', true) == 'https://staging.aussiedigital.io/'){
                    $id_last = $entity->id;
                // }

            

                //add user agent information
                $userAgent  = $this->UserAgentInfo->find('all')->where(['UserAgentInfo.user_id' => $user_id])->first();


                    if($userAgent){
                        $tablename = TableRegistry::get("UserAgentInfo");
                        $query = $tablename->query();
                        $result = $query->update()
                                ->set(['ip_address' => $user_ip,'browser' => $user_browser,'operating_system' => $user_os])
                                ->where(['user_id' => $user_id])
                                ->execute();

                       
                    }else{
                        $entity = $this->UserAgentInfo->newEntity();
                        $entity->set('user_id', $this->Auth->user('id'));
                        $entity->set('ip_address', $user_ip);
                        $entity->set('browser', $user_browser);
                        $entity->set('operating_system', $user_os);
                         $this->UserAgentInfo->save($entity);
                    }
                    //end of add user agent information


                    $this->Flash->success("Your transaction has been created successfully. Please find the transaction details below and pay the required amount.Thanks for creating the transaction.");
                    $this->redirect('/user/buy-tokens?order=' . $id_last);
                } else {
                    $this->Flash->error("Something went wrong please try again.");
                    $this->redirect('/user/buy-tokens');
                }
            } else {
                //if payment in crypto coins
                $this->request->data['email'] = $this->Auth->user('email');
                $return = $this->Currency->createTransaction($this->request->data);

                // print_r($return);die;

                if ($return['error'] == 'ok') {
                    $entity = $this->Transactions->newEntity();
                    $entity->set('user_id', $this->Auth->user('id'));
                    $entity->set('txn_id', $return['result']['txn_id']);
                    // $entity->set('amount', $return['result']['amount']);
                    $entity->set('amount', $this->request->data['amount']);
                    $entity->set('timeout', $return['result']['timeout']);
                    $entity->set('confirms_needed', $return['result']['confirms_needed']);
                    $entity->set('qrcode_url', $return['result']['qrcode_url']);
                    $entity->set('status_url', $return['result']['status_url']);
                    $entity->set('currency', $this->request->data['currency']);
                    $entity->set('address', $return['result']['address']);
                    $entity->set('tokens', $this->request->data['tokens']);
                    $entity->set('status', 'pending');
                    // $entity->set('extra_tokens', (float) $extraTokens);
                    // $entity->set('extra_audb', (float) $extraTokens_audb);
                    // $entity->set('extra_aude', (float) $extraTokens_aude);

                    // upar vaala delhna ahi
                    $entity->set('extra_tokens', (float) $this->request->data['tokens']);
                    // $entity->set('extra_audb', (float) $this->request->data['tokens']);
                    // $entity->set('extra_aude', (float) $this->request->data['tokens']);

                    if ($this->Transactions->save($entity)) {
                        $latestTransaction = $this->Transactions->find('all', ['conditions' => ['user_id' => $this->Auth->user('id')]],['order' => array('User.id' => 'desc')])->first();

                        // $id_last = $latestTransaction->id;

                        // if(Router::url('/', true) == 'https://staging.aussiedigital.io/'){
                            $id_last = $entity->id;
                        // }

                        $user_email = $this->Auth->user('email');

                        // $email = new Email('default');
                        //     $email
                        //         ->viewVars([
                        //             'status' => 'order_placed',
                        //             'name' => $this->Auth->user('name')
                        //         ])
                        //         ->subject("Order Placed with Aussie Digital")
                        //         ->template('funds_received_for_token_purchase')
                        //         ->emailFormat('html')
                        //         ->to($user_email)
                        //         ->from(Configure::read('Emails.admin'));
                        //     $email->send();


                        $this->Flash->success("Your transaction has been created successfully. Please find the transaction details below and transfer the required amount to the provided address below. Thanks for creating the transaction.");
                        $this->redirect('/user/buy-tokens?order=' . $id_last);
                    } else {
                        $this->Flash->error("Something went wrong please try again.");
                        $this->redirect('/user/buy-tokens');
                    }
                } else {
                    $this->Flash->error($return["error"]);
                    $this->redirect('/user/buy-tokens');
                }
            }
        }
    }

    /**
     * function to verify the order before placing the same to the database
     * @todo need to implement the condition for the token sale as well for each and every level as per the admin panel
     * @return Json
     */
    public function confirmOrder() {
        $request_token = $this->request->data['tokens'];
        try {
            
            if ($this->request->is('ajax') && $this->request->is('post')) {
                $this->loadModel('Transactions');
                $this->loadModel('Settings');
                $this->loadModel('Tokens');
                $extraTokens = 0;
                $extraTokens_audb = 0;
                $extraTokens_aude = 0;
                $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();
                
                //gettting value for aud and aude and audb tokens
                    $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
                    $aud_value = 100;//default value
                    $aude_value = 100;//default value
                    $audb_value = 100;//default value
                    if(!empty($defaultSetting)){
                    $setting = json_decode($defaultSetting->setting_value);
                    
                        if(isset($setting->aud_percentage)){
                            $aud_value = 1/$setting->aud_amount;//1 usd value in aud
                        }
                        if(isset($setting->aude_percentage)){
                            $aude_value = 1/$setting->aude_amount;//1 usd value in aude
                        }
                        if(isset($setting->audb_percentage)){
                            $audb_value = 1/$setting->audb_amount;//1 usd value in audb
                        }
                    }
                // end

                $extraTokens_audb = $this->request->data["amount"]*$audb_value;
                $extraTokens_aude = $this->request->data["amount"]*$aude_value;
                $extraTokens = $this->request->data["amount"]*$aud_value;
                
               

                //check the last 24 hours range of the purchase for the user
                $return = $this->Transactions->checkOrderStatus($this->Auth->user('id'), $this->request->data['tokens'], $request_token);

                if ($return["status"]) {
                    echo json_encode(["status" => false, "message" => $return["message"]]);
                    die;
                }

                //check the total sale for the current ICO if the limit has been reached
                $return = $this->Transactions->getTotalSaleForCurrentIco($data->start_date, $data->end_date, $this->request->data['tokens'], $data->end_range);

                if ($return["status"]) {
                    echo json_encode(["status" => false, "message" => $return["message"]]);
                    die;
                }



                echo json_encode(["status" => true]);
                die;
            } else {
                $this->redirect('/user/buy-tokens');
            }
        } catch (\Exception $e) {
            echo json_encode(["status" => false, "message" => "Something went wrong please try again later." . $e->getMessage()]);
            die;
        }
    }

    /**
     * function for users to claim the tokens...
     * @todo need to generate the request to web3js via node to transfer the tokens to the address provided by the user...
     * @return View;
     */
    public function claimTokens() {
        if ($this->request->is('post')) {

            $this->loadModel('ClaimTokens');
            $this->loadModel('Transactions');
            $this->loadModel('Users');
            //check if the transaction belongs to the logged in user if not than redirect the user to the buy tokens and show the error message
            $options['conditions'][] = ['Transactions.user_id' => $this->Auth->user('id')];
            $options['conditions'][] = ['Transactions.txn_id' => $this->request->data['txn_id']];
            $transaction = $this->Transactions->find('all', $options)->first();
            if (!$transaction) {
                $this->Flash->error("Invalid request generated.If you are the owner of this transaction than please raise a ticket for the same.");
                $this->redirect('/user/buy-tokens');
            } else {
                // var_dump($transaction->is_claimed == "0"); die;
                if ($transaction->is_claimed == "0") {

                    $adminWalletAddress =   Configure::read('Wallet.Address');
                    $adminPrivateKey    =   Configure::read('Wallet.PrivateKey');

                    $return = $this->Currency->transfer($transaction->tokens, $adminWalletAddress,$this->request->data['address'],$count = "", "AUD", $adminPrivateKey);
                    // print_r($return);die;
                    if ($return["status"]) {

                        $entity = $this->ClaimTokens->newEntity();
                        $entity->set('user_id', $this->Auth->user('id'));
                        $transaction->set('claim_txn_hash', $return["hash"]);

                        $this->ClaimTokens->patchEntity($entity, $this->request->data);
                        if ($this->ClaimTokens->save($entity)) {

                            //update the transaction is_claimed to 1 which means that the claim for the transaction has already been done.....
                            $transaction->set('is_claimed', '1');
                            $this->Transactions->save($transaction);

                            $this->transferComissions($transaction->id);

                            $this->Flash->success("Your tokens has been claimed successfully.");
                            $this->redirect('/user/buy-tokens');
                        }
                    }else {
                        $this->Flash->error("Something went wrong please try again.");
                        $this->redirect('/user/buy-tokens');
                    }
                } else {
                    $this->Flash->error("Tokens for this transaction has already been claimed. Please raise a ticket if you haven't received the tokens for the claim.");
                    $this->redirect('/user/buy-tokens');
                }
            }
        }else{
            $this->Flash->error("Invalid request generated.");
            $this->redirect('/user/buy-tokens');
        }
    }

    /**
     * fetch the price of the BTC and ETH in terms of USD
     * @return Json currency prices
     */
    public function fetchCurrencyPrices() {
        if ($this->request->is('ajax')) {
            //fetch the price of BTC and ETH in Dollars to be used on the front end
            $rates = $this->Currency->getCryptoPrices();
            echo json_encode(["data" => $rates]);
            die;
        } else {
            $this->redirect('/user/buy-tokens');
        }
    }

    /**
     * internal function called to transfer the comissions to the referral sponsors from the transasction id..
     * @param  integer $transaction_id Transaction id of the
     * @return [type]                 [description]
     */
    public function transferComissions($transaction_id = null) {
        if ($transaction_id) {
            $this->loadModel('Transactions');
            $this->loadModel('Users');
            $this->loadModel('ReferralComissonTransactions');

            $transaction = $this->Transactions->find('all', ['conditions' => ['Transactions.id' => $transaction_id]])->first();

            if ($transaction) {

                //check if the current transaction is the first transaction for the current user
                //if yes then we will have to send the comission to the sponsors of the referral if any..

                $total_transasctions = $this->Transactions->find('all', ['conditions' => ['Transactions.user_id' => $this->Auth->user('id')]])->count();

                if ($total_transasctions == 1) {
                    //send the comissons for the sponsors for all the three levels..
                    $sponsors = $this->Transactions->fetchSponsors($this->Auth->user('id'));
                    $tokens = $transaction->tokens;
                    $this->loadModel('ReferralComissonTransactions');
                    if ($sponsors['lev1']) {

                        //check if the sponsor has added his/her comission wallet address so that the comissions can be sent to there respective wallet...
                        $sponsor = $this->Users->find('all', ['conditions' => ['Users.id' => $sponsors['lev1']]])->first();

                        $comission_transaction_entity = $this->ReferralComissonTransactions->newEntity();
                        $comission_transaction_entity->set('user_id', $sponsor->id);
                        $comission_transaction_entity->set('transaction_id', $transaction_id);
                        $level_first_comission = Configure::read('Referral.level_first');
                        $number_of_tokens = ($tokens * $level_first_comission) / 100;
                        $comission_transaction_entity->set('tokens', $number_of_tokens);

                        if ($sponsor->comission_wallet) {
                            //transfer the comissions to the level 1 Sponsors
                            //calculate the number of tokens to be transferred as comission
                            $transfer_com = $this->Currency->transfer($number_of_tokens, $sponsor->comission_wallet, "second");

                            // echo "<pre>"; print_r($transfer_com); die;

                            if ($transfer_com['status']) {
                                $comission_transaction_entity->set('status', 'generated');
                                $comission_transaction_entity->set('txn_id', $transfer_com["hash"]);
                                $comission_transaction_entity->set('wallet_id', $sponsor->comission_wallet);
                            } else {
                                $comission_transaction_entity->set('status', 'pending');
                            }
                        } else {
                            $comission_transaction_entity->set('status', 'pending');
                        }

                        $this->ReferralComissonTransactions->save($comission_transaction_entity);
                    }

                    if ($sponsors['lev2']) {
                        //check if the sponsor has added his/her comission wallet address so that the comissions can be sent to there respective wallet...
                        $sponsor = $this->Users->find('all', ['conditions' => ['Users.id' => $sponsors['lev2']]])->first();

                        $comission_transaction_entity = $this->ReferralComissonTransactions->newEntity();
                        $comission_transaction_entity->set('user_id', $sponsor->id);
                        $comission_transaction_entity->set('transaction_id', $transaction_id);

                        $level_second_comission = Configure::read('Referral.level_second');
                        $number_of_tokens = ($tokens * $level_second_comission) / 100;
                        $comission_transaction_entity->set('tokens', $number_of_tokens);

                        if ($sponsor->comission_wallet) {
                            //transfer the comissions to the level 2 Sponsors
                            //calculate the number of tokens to be transferred as comission
                            $transfer_com = $this->Currency->transfer($number_of_tokens, $sponsor->comission_wallet, "thirds");

                            if ($transfer_com['status']) {
                                $comission_transaction_entity->set('status', 'generated');
                                $comission_transaction_entity->set('txn_id', $transfer_com["hash"]);
                                $comission_transaction_entity->set('wallet_id', $sponsor->comission_wallet);
                            } else {
                                $comission_transaction_entity->set('status', 'pending');
                            }
                        } else {
                            $comission_transaction_entity->set('status', 'pending');
                        }

                        $this->ReferralComissonTransactions->save($comission_transaction_entity);
                    }

                    if ($sponsors['lev3']) {
                        //check if the sponsor has added his/her comission wallet address so that the comissions can be sent to there respective wallet...
                        $sponsor = $this->Users->find('all', ['conditions' => ['Users.id' => $sponsors['lev3']]])->first();

                        $comission_transaction_entity = $this->ReferralComissonTransactions->newEntity();
                        $comission_transaction_entity->set('user_id', $sponsor->id);
                        $comission_transaction_entity->set('transaction_id', $transaction_id);
                        $level_third_comission = Configure::read('Referral.level_third');
                        $number_of_tokens = ($tokens * $level_third_comission) / 100;
                        $comission_transaction_entity->set('tokens', $number_of_tokens);

                        if ($sponsor->comission_wallet) {
                            //transfer the comissions to the level 3 Sponsors
                            //calculate the number of tokens to be transferred as comission
                            $transfer_com = $this->Currency->transfer($number_of_tokens, $sponsor->comission_wallet, "Fourths");

                            if ($transfer_com['status']) {
                                $comission_transaction_entity->set('status', 'generated');
                                $comission_transaction_entity->set('txn_id', $transfer_com["hash"]);
                                $comission_transaction_entity->set('wallet_id', $sponsor->comission_wallet);
                            } else {
                                $comission_transaction_entity->set('status', 'pending');
                            }
                        } else {
                            $comission_transaction_entity->set('status', 'pending');
                        }

                        $this->ReferralComissonTransactions->save($comission_transaction_entity);
                    }
                }
            }
        }
    }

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

                $busd_in_one_btc = $rates['result']['BUSD']['rate_btc'];
                $usd_in_one_busd = $usd_in_one_btc * $busd_in_one_btc;

                //busd binance USD busd.bep20

                $busdbep20_in_one_btc = $rates['result']['BUSD.BEP20']['rate_btc'];
                $usd_in_one_busdbep20 = $usd_in_one_btc * $busdbep20_in_one_btc;

                $bnb_in_one_btc = $rates['result']['BNB']['rate_btc'];
                $usd_in_one_bnb = $usd_in_one_btc * $bnb_in_one_btc;

                $sol_in_one_btc = $rates['result']['SOL']['rate_btc'];
                $usd_in_one_sol = $usd_in_one_btc * $sol_in_one_btc;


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

                        $token_in_one_busd = $token_in_one_usd * $usd_in_one_busd;

                        $token_in_one_busdbep20 = $token_in_one_usd * $usd_in_one_busdbep20;

                        

                        $token_in_one_bnb = $token_in_one_usd * $usd_in_one_bnb;

                        $token_in_one_sol = $token_in_one_usd * $usd_in_one_sol;


                        if($currency == 'USD')
                            return $token_in_one_usd;
                        if($currency == 'BTC')
                           return $token_in_one_btc;
                        if($currency == 'ETH')
                            return $token_in_one_eth;
                        if($currency == 'BCH')
                            return $token_in_one_bch;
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
                        if($currency == 'XEM')
                            return $token_in_one_nem;
                        if($currency == 'TRX')
                            return $token_in_one_trx;
                        if($currency == 'DASH')
                            return $token_in_one_dash;
                        if($currency == 'EOS')
                            return $token_in_one_eos;
                        if($currency == 'BUSD')
                            return $token_in_one_busd;
                        if($currency == 'BUSD.BEP20')
                            return $token_in_one_busdbep20;
                        if($currency == 'BNB')
                            return $token_in_one_bnb;
                        if($currency == 'SOL')
                            return $token_in_one_sol;



             
                    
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

}
