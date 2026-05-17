<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\Core\Configure;
use Cake\Auth\DefaultPasswordHasher;

class WalletController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->Auth->allow([]);
        $this->loadComponent("Currency");
    }

    /**
     * Display admin wallet and token transfer form
     *
     * @return View
     */
    public function index() {
        if ($this->Recaptcha->verify()) {
            $this->render("wallet");
        }
       $this->render("wallet");
    }

    /**
     * Fetch AUD token balance
     *
     * @return json
     */
    public function fetchAudBalance() {
        $AUDbalance = $this->Currency->getTokenBalance(Configure::read('Wallet.Address'), "AUD");
        if ($AUDbalance['success']) {
            echo json_encode(["balance" => number_format($AUDbalance['data'], 0), "success" => TRUE]);
        } else {
            echo json_encode(["balance" => $AUDbalance['error'], "success" => FALSE]);
        }
        die;
    }

    /**
     * Fetch DGP Balance
     *
     * @return json
     */
    public function fetchDigiBalance() {
        $AUDbalance = $this->Currency->getTokenBalance(Configure::read('Wallet.Address'), "DGP");
        if ($AUDbalance['success']) {
            echo json_encode(["balance" => number_format($AUDbalance['data'],0), "success" => TRUE]);
        } else {
            echo json_encode(["balance" => $AUDbalance['error'], "success" => FALSE]);
        }
        die;
    }

    /**
     * Fetch DGR Balance
     *
     * @return json
     */
    public function fetchDgrBalance() {
        $AUDbalance = $this->Currency->getTokenBalance(Configure::read('Wallet.Address'), "DGR");
        if ($AUDbalance['success']) {
            echo json_encode(["balance" => number_format($AUDbalance['data'],0), "success" => TRUE]);
        } else {
            echo json_encode(["balance" => $AUDbalance['error'], "success" => FALSE]);
        }
        die;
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

    public function userSearch() {
        $this->viewBuilder()->autoLayout(false);
        if ($this->request->is("post") && $this->request->is("ajax")) {
            $searchKeyword = $this->request->getData("keyword");
            if (strlen($searchKeyword) > 0) {
                $this->loadModel("Users");
                $where["user_type"] = "U";
                $searchstring = implode(",", ['username', 'name']);

                $where["Concat($searchstring) LIKE"] = "%$searchKeyword%";

                $users = $this->Users->find('all', [
                    'conditions' => [$where],
                    'order' => 'id DESC'
                ]);
                $this->set("data", $users->toArray());
            } else {
                $this->set("data", []);
            }
        }
    }

}
