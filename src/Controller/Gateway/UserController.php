<?php

namespace App\Controller\Gateway;

use App\Controller\GatewayController;
use Cake\Controller\Controller;
use Cake\Mailer\Email;
use Cake\Core\Configure;
use Cake\Auth\DefaultPasswordHasher;

class UserController extends GatewayController {

    public function initialize() {
        parent::initialize();
        $this->loadComponent('RequestHandler');
        $this->loadModel('Users');
        $this->loadComponent("Currency");
    }

    public function login() {
//        if ($this->request->is("post")) {
            $emailId = $this->request->getData('email_id');
            $password = $this->request->getData('password');
            if (!$emailId) {
                $res['status'] = FALSE;
                $res['message'] = "Email Id missing.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            } elseif (!$password) {
                $res['status'] = FALSE;
                $res['message'] = "Password missing.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            } else {

                $userdetail = $this->Users->find()->where(["email" => $this->request->getData("email_id")])->first();
                if ($userdetail) {
                    if ((new DefaultPasswordHasher)->check($password, $userdetail->password)) {

                        if (!$userdetail->market_place_token) {
                            $userdetail->market_place_token = time();
                            $this->Users->save($userdetail);
                        }
                        //success
                        $res['status'] = TRUE;
                        $res['message'] = "Login successfully.";
                        $res['data'] = ["user" => $userdetail];
                        echo $this->setApiResponse($res);
                        die;
                    } else {
                        //wrong parrword
                        $res['status'] = FALSE;
                        $res['message'] = "Wrong password.";
                        $res['data'] = [];
                        echo $this->setApiResponse($res);
                        die;
                    }
                } else {
                    //wrong email
                    $res['status'] = FALSE;
                    $res['message'] = "Invalid Email Id.";
                    $res['data'] = [];
                    echo $this->setApiResponse($res);
                    die;
                }
            }
//        }
    }

    public function registration() {
//        if ($this->request->is("post")) {
            $name = $this->request->getData("name");
            $emailId = $this->request->getData("email_id");
            $passowrd = $this->request->getData("password");

            $userEmail = $this->Users->find()->where(["email" => $emailId])->first();
            if (!$name) {
                $res['status'] = FALSE;
                $res['message'] = "Name missing.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            } elseif (!$emailId) {
                $res['status'] = FALSE;
                $res['message'] = "Email Id missing.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            } elseif (!$passowrd) {
                $res['status'] = FALSE;
                $res['message'] = "Password missing.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            } elseif ($userEmail) {
                $res['status'] = FALSE;
                $res['message'] = "User already registered with this email Id.";
                $res['data'] = [];
                echo $this->setApiResponse($res);
                die;
            } else {
                $nameArray = explode(" ", $this->request->getData("name"));
                if (isset($nameArray[0])) {
                    $userName = $nameArray[0];
                } else {
                    $userName = "Aussie";
                }

                do {
                    $userName = $userName . date("is");
                    $userdetail = $this->Users->find()->where(["username" => $userName])->first();
                } while ($userdetail);

                
                $user = $this->Users->newEntity();
                $user->email = $emailId;
                $user->name = $name;
                $user->username = $userName;
                $user->password = $passowrd;
                $user->user_type = "U";
                $user->enabled = "N";
                $user->enabled = "N";
                $user->second_verification = "N";
                $user->is_deleted = "N";
                $user->market_place_token = time();

                if ($this->Users->save($user)) {
                    $res['status'] = TRUE;
                    $res['message'] = "Registered successfully.";
                    $res['data'] = ["user" => $user];
                    echo $this->setApiResponse($res);
                    die;
                } else {
                    $res['status'] = FALSE;
                    $res['message'] = "Something went be wrong please try later.";
                    $res['data'] = [];
                    echo $this->setApiResponse($res);
                    die;
                }
            }
//        }
    }

}
