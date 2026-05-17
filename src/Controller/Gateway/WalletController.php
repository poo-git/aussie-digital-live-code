<?php

namespace App\Controller\Gateway;

use App\Controller\GatewayController;
use Cake\Controller\Controller;
use Cake\Mailer\Email;
use Cake\Core\Configure;

class WalletController extends GatewayController {

    public function initialize() {
        parent::initialize();
        $this->loadComponent('RequestHandler');
        $this->loadModel('Users');
        $this->loadComponent("Currency");
    }

    public function sendOtp() {
//        $this->response->header('Access-Control-Allow-Origin', '*');
//        if ($this->request->is("post")) {
            $userdetail = $this->Users->find()->where(["wallet_id" => $this->request->getData("wallet_address")])->first();
            if ($userdetail) {
                $content['user_name'] = $userdetail['username'];
                $content['otp'] = mt_rand(100000, 999999);

                $userdetail->otp = $content['otp'];
                if ($this->Users->save($userdetail)) {

                    $email = new Email('default');
                    $email
                            ->viewVars(['content' => $content])
                            ->template('verify_otp')
                            ->emailFormat('html')
                            ->from(Configure::read('Emails.admin'))
                            ->to($userdetail['email'])
                            ->subject("erify wallet address OTP")
                            ->send();

                    $res['status'] = true;
                    $res['message'] = "OTP sent successfully.";
                    $res['data'] = [];
                    echo $this->setApiResponse($res);
                    die;
                } else {
                    $res['status'] = FALSE;
                    $res['message'] = "Something went be wrong.";
                    $res['data'] = [];
                    echo $this->setApiResponse($res);
                    die;
                }
            } else {
                $res['status'] = FALSE;
                $res['message'] = "Invalid wallet address.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            }
//        }
    }

    public function verifyOtp() {
        
            $userdetail = $this->Users->find()->where(["wallet_id" => $this->request->getData("wallet_address"), "otp" => $this->request->getData("otp")])->first();
            if ($userdetail) {
                $userdetail->otp = 1;
                if ($this->Users->save($userdetail)) {
                    $res['status'] = true;
                    $res['message'] = "OTP verified successfully.";
                    $res['data'] = [];
                    echo $this->setApiResponse($res);
                    die;
                } else {
                    $res['status'] = FALSE;
                    $res['message'] = "Something went be wrong.";
                    $res['data'] = [];
                    echo $this->setApiResponse($res);
                    die;
                }
            } else {
                $res['status'] = FALSE;
                $res['message'] = "Incorrect OTP.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            }
        
    }

    public function getWalletBalance() {

        switch ($this->request->getData('token_type')) {
            case 'AUD':
                $get = $this->Currency->getTokenBalance($this->request->getData("wallet_address"), "AUD");

                if ($get['success']) {
                    $data['aud_balance'] = $get['data'];
                } else {
                    $data['aud_balance'] = 0;
                }
                $res["status"] = true;
                $res["message"] = "Wallet balance";
                $res["data"] = $data;
                echo $this->setApiResponse($res);
                die;
                break;
            case 'DIGI':
                $get = $this->Currency->getTokenBalance($this->request->getData("wallet_address"), "DIGI");
                if ($get['success']) {
                    $data['digi_balance'] = $get['data'];
                } else {
                    $data['digi_balance'] = 0;
                }
                $res["status"] = true;
                $res["message"] = "Wallet balance";
                $res["data"] = $data;

                echo $this->setApiResponse($res);
                die;
                break;
            Default:
                $res["status"] = false;
                $res["message"] = "Invalid request.";
                $res["data"] = [];
                echo $this->setApiResponse($res);
                die;
        }
    }

}
