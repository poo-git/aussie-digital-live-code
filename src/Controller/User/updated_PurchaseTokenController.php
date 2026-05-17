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

    /**
     * load the view for the users to purchase the Tokens
     * @return View
     */
    public function index() {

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
            //set the query string variables if exists
            $latestTransaction = false;
            if (isset($this->request->query["order"])) {
                $latestTransaction = $this->Transactions->find('all', ['conditions' => ['id' => $this->request->query["order"]]])->first();
            }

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

                //get the price of the token for the current ICO
                $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();
                if (!empty($data)) {

                    $return = $this->Transactions->getTotalSaleForCurrentIco($data->start_date, $data->end_date, 0, $data->end_range);

                    if ($return["status"]) {
                        $this->set("error", array("status" => true, "message" => $return["message"]));
                    } else {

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

                        $this->set('eth_in_one_usd', $eth_in_one_usd); // ETH in one USD
                        $this->set('btc_in_one_usd', $btc_in_one_usd); // BTC in one USD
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
    public function createTransaction() {
        if ($this->request->is('post')) {
            $this->loadModel('Transactions');
            $this->loadModel('Tokens');
            //get the price of the token for the current ICO
            $extraTokens = 0;
            $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();

            $query = TableRegistry::get('Transactions')->find()
                ->where(['user_id' => $this->Auth->user('id'),'status_text' => 'Complete']);
            $total_tokens = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();
        
            if(isset($total_tokens['tokens']) && $total_tokens['tokens'] <= 5000){
                    dd("done");
                if($this->request->data["tokens"] > 5000){

                    $value = ($this->request->data["tokens"] - 5000);
                    $extra = ($value * $data->extra) / 100;
                    $extraTokens =  $extra+5000;
                    $this->request->data['tokens'] += $extraTokens;
                }else{

                $extraTokens = ($this->request->data["tokens"] * 100) / 100;
                $this->request->data['tokens'] += $extraTokens;

                }

            }else{

                if (!empty($data)) {
                    if ($data->extra > 0) {

                        if($this->request->data["tokens"] > 5000){
                            $value = ($this->request->data["tokens"] - 5000);
                            $extra = ($value * $data->extra) / 100;
                            $extraTokens =  $extra+5000;
                            $this->request->data['tokens'] += $extraTokens;
                        }

                        else{
                        $extraTokens = ($this->request->data["tokens"] * $data->extra) / 100;
                        $this->request->data['tokens'] += $extraTokens;
                        }
                    }
                }
            }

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

            //if payment in USD
            if ($this->request->data['currency'] == "USD") {

                if($this->request->data['amount'] < 1){
                    $this->Flash->error('Minimum amount is 1 USD.');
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

                if ($this->Transactions->save($entity)) {
                    $this->Flash->success("Your transaction has been created successfully. Please find the transaction details below and pay the required amount.Thanks for creating the transaction.");
                    $this->redirect('/user/buy-tokens?order=' . $entity->id);
                } else {
                    $this->Flash->error("Something went wrong please try again.");
                    $this->redirect('/user/buy-tokens');
                }
            } else {
                //if payment in crypto coins
                $return = $this->Currency->createTransaction($this->request->data);

                if ($return['error'] == 'ok') {
                    $entity = $this->Transactions->newEntity();
                    $entity->set('user_id', $this->Auth->user('id'));
                    $entity->set('txn_id', $return['result']['txn_id']);
                    $entity->set('amount', $return['result']['amount']);
                    $entity->set('timeout', $return['result']['timeout']);
                    $entity->set('confirms_needed', $return['result']['confirms_needed']);
                    $entity->set('qrcode_url', $return['result']['qrcode_url']);
                    $entity->set('status_url', $return['result']['status_url']);
                    $entity->set('currency', $this->request->data['currency']);
                    $entity->set('address', $return['result']['address']);
                    $entity->set('tokens', $this->request->data['tokens']);
                    $entity->set('status', 'pending');
                    $entity->set('extra_tokens', (float) $extraTokens);

                    if ($this->Transactions->save($entity)) {
                        $this->Flash->success("Your transaction has been created successfully. Please find the transaction details below and transfer the required amount to the provided address below. Thanks for creating the transaction.");
                        $this->redirect('/user/buy-tokens?order=' . $entity->id);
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
        try {
            if ($this->request->is('ajax') && $this->request->is('post')) {
                $this->loadModel('Transactions');
                $this->loadModel('Tokens');
                $extraTokens = 0;
                $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();
                if (!empty($data)) {
                    if ($data->extra > 0) {
                        $extraTokens = ($this->request->data["tokens"] * $data->extra) / 100;
                        $this->request->data['tokens'] += $extraTokens;
                    }
                }
                //check the last 24 hours range of the purchase for the user
                $return = $this->Transactions->checkOrderStatus($this->Auth->user('id'), $this->request->data['tokens']);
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

}
