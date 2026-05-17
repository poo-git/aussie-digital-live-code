<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\Core\Configure;
use Cake\Auth\DefaultPasswordHasher;
use App\View\Helper\UserHelper;

class StakeController extends AdminController {

    public function initialize() {
        parent::initialize();
        $this->loadModel('UserStake');
    }

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->Auth->allow([]);
        $this->loadComponent("Currency");
    }

    /**
     * Fetch All Admin Stake tokens.
     * 
     * @return array array of all stake tokens
     */

    private function fetchAdminStakeTokens() {
        $address            =   Configure::read('Wallet.Address');
        $wallet_balence     =   $this->Currency->getTokenBalance($address , "AUD");
        //dd($wallet_balence);
        if(is_null($wallet_balence)){
            $wallet_balence['data'] = 0;
        }
        $user_helper        =   new UserHelper(new \Cake\View\View());
        $user_passive       =   $user_helper->getTotalPassiveStake();


        //$user_active       = $user_helper->getTotalActiveStake();
        $user_active = 0;//do not substract here as those will be subtracted from the users passive automatically...

        return  (float) $wallet_balence['data'] + $user_active - $user_passive;

    }


    /**
     * Display admin wallet 
     * 
     * @return View
     */
    public function index() {
        $stake_balance  =   $this->fetchAdminStakeTokens();
        $this->set("stake_balance", $stake_balance);
    }

    /**
     * function to get the history of staking of user
     * @return JSON
     */

    public function adminStakeHistory() 
    {
        $this->autoRender = false;
        if ($this->request->is('get')) {
            $offset     =   $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit      =   $this->request->query['length'];
            echo  $this->UserStake->get_user_stake_history($limit,$offset,$user_id,true);
        }
    }
    
    public function duration()
    {
        
    }

    /**
     * Display admin wallet and token transfer form
     * 
     * @return View
     */
    public function fetchDuration() 
    {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel('StakeDuration');
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit  = $this->request->query['length'] ;
            $StakeDurationCount = $this->StakeDuration
                    ->find()
                    ->count();
            $data['recordsTotal']       =   $StakeDurationCount;
            $data['recordsFiltered']    =   $StakeDurationCount;
            $stake_duration = $this->StakeDuration->find('all', 
                    [
                        'order'     =>  ['StakeDuration.duration'=>'ASC'],
                        'limit'     =>  $limit, 
                        'offset'    =>  $offset
                    ]);
            $i = $offset + 1;
            foreach ($stake_duration as $duration) {    
                $data['data'][] = [$i, $duration->duration ,date('d-m-y ',strtotime($duration->created))];
                $i++;
            }
            echo json_encode($data);
        }
    }

    /**
     * Display admin wallet and token transfer form
     * 
     * @return View
     */
    public function addStakeDuration() 
    {
        if ($this->request->is('ajax') && $this->request->is('post')) {
            if (isset($this->request->data['duration'])) {
                $this->loadModel('StakeDuration');
                $StakeDuration              =   $this->StakeDuration->newEntity();
                $StakeDuration->duration    =   $this->request->data['duration'];
                $this->StakeDuration->save($StakeDuration);
                echo json_encode(['status' => true, "message" => "Duration tokens added to stake successfully"]);
                die;
            } else {
                echo json_encode(["status" => false, "message" => "Duration Required"]);
                die;
            }
        } else {
            $this->redirect(["controller" => "stake", "action" => "index"]);
        }
    }

    /**
     * Transfer token to one wallet to another wallet
     * 
     * @return json
     */
    public function transfer() {
        if ($this->request->is("ajax") && $this->request->is("post")) {
            $this->loadModel("Users");
            $quantity = $this->request->data['quantity'];
            $userWalletAddress = $this->request->data['user_wallet'];
            $tokenType = $this->request->data['token_type'];
            $password = $this->request->data['admin_password'];
            $gRecaptchaResponse = $this->request->data['g-recaptcha-response'];
            $admin = $this->Users->get($this->Auth->user('id'));


            if (!$gRecaptchaResponse) {
                echo json_encode(["success" => false, "message" => "Please verify reCaptcha."]);
                die;
            } elseif (!(new DefaultPasswordHasher)->check($password, $admin->password)) {
                echo json_encode(["success" => false, "message" => "Incorrect Password."]);
                die;
            } elseif ($quantity <= 0) {
                echo json_encode(["success" => false, "message" => "Please enter a quantity greater than or equal to 1."]);
                die;
            } else {
                $transaction = $this->Currency->transfer($quantity, Configure::read('Wallet.Address'), $userWalletAddress, $count = "", $tokenType, Configure::read('Wallet.PrivateKey'));
                $url = "<a target='_blank' href=https://ropsten.etherscan.io/tx/" . $transaction['hash'] . ">Check Transfer Transaction</a>";
                echo json_encode(["success" => true, "message" => "Transaction successfully create.You may check the token transfer transaction by clicking on the link : $url"]);
                die;
            }
            die;
        }
    }

    public function userTokenTransfer() {
        if ($this->request->is("post")) {
            if (!$this->Recaptcha->verify()) {
                $this->Flash->error('Please verify Re-captcha.');
            } else {
                $this->loadModel("Transactions");

                $entity = $this->Transactions->newEntity();
                $entity->set('user_id', $this->request->data['user_id']);
                $entity->set('txn_id', '');
                $entity->set('amount', 0);
                $entity->set('timeout', 0);
                $entity->set('confirms_needed', '');
                $entity->set('qrcode_url', '');
                $entity->set('status_url', '');
                $entity->set('currency', '');
                $entity->set('address', '');
                $entity->set('tokens', $this->request->data['quantity']);
                $entity->set('status', 'confirmed');
                $entity->set('status_text', 'Complete');
                $entity->set('extra_tokens', 0);
                $entity->set('is_created_by_admin', true);
                $entity->set('is_claimed', 0);
                if ($this->Transactions->save($entity)) {
                    $this->Flash->success('Token transferred successfully.');
                } else {
                    $this->Flash->error('Something went be wrong. Please try later.');
                }
            }
        }
    }


}
