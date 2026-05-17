<?php

namespace App\Controller\Gateway;

use App\Controller\GatewayController;
use Cake\Controller\Controller;
use Cake\Event\Event;
use Cake\Routing\Router;

class PaymetController extends GatewayController {

    public function initialize() {
        parent::initialize();
        $this->loadComponent('RequestHandler');
        $this->loadComponent("Currency");
    }

    /**
     * Transfer token to one wallet to another wallet
     *
     * @return json
     */
    public function transfer() {
        $this->loadModel("Users");
        $adminWallet = "0x81846a1b31d7e94cf78435aa2a4b4be9228a2a67";
        $quantity = $this->request->data['quantity'];
        $userWalletAddress = $this->request->data['wallet_address'];
        $tokenType = $this->request->data['token_type'];

        $userdetail = $this->Users->find()->where(["wallet_id" => $userWalletAddress])->first();

        if (!$userdetail) {
            echo json_encode(["success" => false, "message" => "Invalid wallet."]);
            die;
        } elseif ($quantity <= 0) {
            echo json_encode(["success" => false, "message" => "Price should be greater than 0."]);
            die;
        } else {
            $transaction = $this->Currency->transfer($quantity, $userWalletAddress, $adminWallet, null, $tokenType, substr($userdetail['private_key'], 2));
            if (isset($transaction['status']) && $transaction['status']) {
                $res['status'] = True;
                $res['message'] = "Transaction created sucessfully.";
                $res['data'] = ["txn_hash" => $transaction['hash']];
                echo $this->setApiResponse($res);
                die;
            } else {
                $res['status'] = false;
                $res['message'] = "Something went be wrong.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            }
        }
        die;
    }

    public function getTransactionStatus() {
        $txn_hash = $this->request->getData("txn_hash");
        if ($txn_hash) {
            $transaction = $this->Currency->getTransactionReceipt($txn_hash);
            if ($transaction) {
                if ($transaction['status'] == "0x1") {
                    $res['status'] = true;
                    $res['message'] = "Transaction successfully completed.";
                    $res['data'] = ["transaction_detail" => $transaction];
                    echo $this->setApiResponse($res);
                    die;
                } else {
                    $res['status'] = false;
                    $res['message'] = "Transaction Failed.";
                    $res['data'] = [];
                    echo $this->setApiResponse($res);
                    die;
                }
            } else {
                $res['status'] = false;
                $res['message'] = "Invalid transaction.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            }
        } else {

            $res['status'] = false;
            $res['message'] = "Invalid request.";
            $res['data'] = [];
            echo $this->setApiResponse($res);
            die;
        }
    }

    public function getConversionPrice() {
        $token_type = $this->request->data['token_type'];
        $usd_price = $this->request->data['usd_price'];

        if ($usd_price <= 0) {
            $res['status'] = false;
            $res['message'] = "Amount should be greater than 0.";
            $res['data'] = [];
            echo $this->setApiResponse($res);
            die;
        } else {
            if ($token_type == "AUD") {
                $calculated_AUD = $usd_price / 0.1;

                $res['status'] = true;
                $res['message'] = "Total AUD tokens.";
                $res['data'] = [
                    "tokens" => $calculated_AUD . " AUD",
                    "amount" => $calculated_AUD
                ];
                echo $this->setApiResponse($res);
                die;
            } elseif ($token_type == "DIGI") {
                $calculated_AUD = $usd_price / 0.01;

                $res['status'] = true;
                $res['message'] = "Total DIGI tokens.";
                $res['data'] = [
                    "tokens" => $calculated_AUD . " DIGI",
                    "amount" => $calculated_AUD
                ];
                echo $this->setApiResponse($res);
                die;
            } else {
                $res['status'] = true;
                $res['message'] = "Only AUD and DIGI tokens are allowed";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            }
        }
    }
    

}
