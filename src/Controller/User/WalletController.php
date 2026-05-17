<?php
namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Validation\Validation;
use Cake\Core\Configure;
use Cake\Auth\DefaultPasswordHasher;

class WalletController extends UserController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->loadComponent('Currency');
    }

    /*
     * Default function to render the user wallet.
     * @return View
     */

    public function index() {

        $this->redirect('user/');
        $this->loadModel('Users');
        $user = $this->Users->get($this->Auth->user('id'));

        $AUDbalance = $this->Currency->getTokenBalance($user->wallet_id, "AUD");
        $DIGIbalance = $this->Currency->getTokenBalance($user->wallet_id, "DGP");
        $DGRbalance = $this->Currency->getTokenBalance($user->wallet_id, "DGR");

        $this->set("AUDbalance", $AUDbalance['success'] ? $AUDbalance['data'] : $AUDbalance['error']);
        $this->set("DIGIbalance", $DIGIbalance['success'] ? $DIGIbalance['data'] : $DIGIbalance['error']);
        $this->set("DGRbalance", $DGRbalance['success'] ? $DGRbalance['data'] : $DGRbalance['error']);
        $this->set("user", $user);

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
            $password = $this->request->data['user_password'];
            $user = $this->Users->get($this->Auth->user('id'));

            $tokenBalance = $this->Currency->getTokenBalance($user->wallet_id, $tokenType);

            if(isset($tokenBalance['data']) && $tokenBalance['data'] > $quantity){
               if (!(new DefaultPasswordHasher)->check($password, $user->password)) {
                    echo json_encode(["success" => false, "message" => "Incorrect Password."]);
                    die;
                } elseif ($quantity <= 0) {
                    echo json_encode(["success" => false, "message" => "Please enter a quantity greater than or equal to 1."]);
                    die;
                } else {

                    $transaction = $this->Currency->transfer($quantity, $user->wallet_id, $userWalletAddress, $count = "", $tokenType, substr($user->private_key, 2));

                    $url = "<a target='_blank' href=https://ropsten.etherscan.io/tx/" . $transaction['hash'] . ">Check Transfer Transaction</a>";

                    echo json_encode(["success" => true, "message" => "Transaction successfully create.You may check the token transfer transaction by clicking on the link : $url"]);
                    die;
                }
            }else{
                echo json_encode(["success" => false, "message" => "Insufficent balance."]);
                die;
            }
        die;
        }
    }

}
