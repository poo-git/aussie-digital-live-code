<?php

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\Event;
use Cake\Routing\Router;
use Cake\Mailer\Email;
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;
use Cake\ORM\Query;
use Cake\Auth\DefaultPasswordHasher;
use Google\Authenticator\GoogleAuthenticator;
use Cake\Validation\Validator;
use Cake\Utility\Text;
use Cake\Utility\Security;
use Cake\I18n\Time;

class WebsController extends AppController {

    public function initialize() {
        parent::initialize();
        $this->loadModel('Users');
        $this->loadModel('UserMint');
        $this->loadComponent('Currency');
        $this->loadComponent('RequestHandler');
    }

    /**
     * [login description]: User will get a verification code if the user entered the correct username and password
     * @return json sucess: 1 and failure: 0
     * @param string $username [<description>]
     * @param password $password [<description>]
     */
    public function login() {
        $this->autoRender = false;
        if ($this->request->is('post')) {
            $articles = TableRegistry::get('Users');
            $user = $this->Users->findByEmail($this->request->data['email']);
            if ($user) {
                if (!(new DefaultPasswordHasher)->check($this->request->data['password'], $user->password)) {
                    echo json_encode(["status" => 0, "message" => "Incorrect password."]);
                    die;
                } elseif ($user->ip_address != $this->request->data['ip_address']) {

                    if ($user->user_type == "U" && $user->enabled == "Y") {
                        $content['rand'] = mt_rand(100000, 999999);
                        $content['username'] = $user->username;
                        $userdetail = $this->Users->get($user->id);
                        $userdetail->two_step_code = $content['rand'];
                        $userdetail->device_token = $this->request->data['device_token'];
                        $userdetail->ip_address = $this->request->data['ip_address'];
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
                        $user_details['user_id'] = $user->id;
                        $user_details['email'] = $user->email;
                        $user_details['two_step_flag'] = 1;
                        echo json_encode(["status" => 1, "success" => 'We have sent you a verification code.', "user_details" => $user_details]);
                        die;
                    } else {
                        echo json_encode(["status" => 0, "message" => "Account is not activate yet or invalid user."]);
                        die;
                    }
                } else {
                    if ($user->user_type == "U" && $user->enabled == "Y") {
                        $user_details['user_id'] = $user->id;
                        $user_details['email'] = $user->email;
                        $user_details['two_step_flag'] = 0;
                        echo json_encode(["status" => 1, "success" => 'Successfully login.', "user_details" => $user_details]);
                        die;
                    } else {
                        echo json_encode(["status" => 0, "message" => "Account is not activate yet or invalid user."]);
                        die;
                    }
                }
            } else {
                echo json_encode(["status" => 0, "message" => "User does not exists"]);
                die;
            }
        }
    }

    /**
     * [loginVerification description]: if user entered correct code then they will get access to the site
     * @return json [description]: success: 1 and failure: 0
     * @param int $user_id [<description>]
     * @param string $login_verification_code [<description>]
     */
    public function loginVerification() {
        if ($this->request->is('post')) {
            $user = $this->Users->get($this->request->data['user_id']);
            $getSecondVerification = $this->request->data['login_verification_code'];
            $g_auth = new GoogleAuthenticator();
            if ($g_auth->checkCode($user->g_auth, $getSecondVerification) || ($user->two_step_code == $getSecondVerification)) {
                //login log
                $this->loadModel('LoginLogs');
                $loginLogs = $this->LoginLogs->newEntity();
                $loginLogs->user_id = $this->request->data['user_id'];
                $loginLogs->ip_address = $this->request->clientIp();
                $this->LoginLogs->save($loginLogs);
                echo json_encode(["status" => 1, 'message' => 'Succesfully Logged in']);
                die;
            } else {
                echo json_encode(["status" => 0, "message" => "Invalid Code"]);
                die;
            }
        }
    }

    /**
     * [setUpPin description]: function to create the pic
     * @param int $user_id [<description>]
     */
    public function setUpPin() {
        if ($this->request->is('post')) {
            $user = $this->Users->get($this->request->data['user_id']);
            if (!empty($user) && isset($user->secure_pin)) {
                $user->secure_pin = $this->request->data['secure_pin'];
                $this->Users->save($user);
                echo json_encode(["status" => 1, 'message' => 'Succesfully saved.']);
                die;
            } else {
                echo json_encode(["status" => 0, "message" => "Error Occured"]);
                die;
            }
        }
    }

    /**
     * [contactUs description]:function to contact with admin from mobile application
     * @return json [description]: success: 1 and failure: 0
     * @param int $user_id [<description>]
     * @param string $contact_comment [<description>]
     */
    public function contactUs() {
        if ($this->request->is('post')) {
            $user = $this->Users->get($this->request->data['user_id']);
            $this->loadModel('ContactUs');

            if (!empty($user)) {
                $contactUs = $this->ContactUs->newEntity();
                $contactUs = $this->ContactUs->patchEntity($contactUs, $this->request->getData());

                if ($this->ContactUs->save($contactUs)) {
                    $content['name'] = $user->name;
                    $content['email'] = $user->email;
                    $content['phone'] = $user->phone_number;
                    $content['comment'] = $this->request->getData('contact_comment');

                    $email = new Email('default');
                    $email
                            ->viewVars(['content' => $content])
                            ->template('contact_us')
                            ->emailFormat('html')
                            ->to("hello@aussiedigital.io")
                            ->from(Configure::read('Emails.admin'))
                            ->subject("Contact Us");
                    if ($email->send()) {
                        echo json_encode(["status" => 1, "message" => "Thanks! We will contact you soon."]);
                    } else {
                        echo json_encode(["status" => 0, "message" => "Sorry! Unable to proceess request pleaase try later."]);
                    }
                    die;
                }
            }
        }
    }

    /**
     * [forgetPassword description]: function to recover password
     * @return json [description]: success: 1 and failure: 0
     * @param email $forget_email [<description>]
     */
    public function forgetPassword() {
        if ($this->request->is('post')) {
            $user = $this->Users->findByEmail($this->request->data['forget_email']);
            if ($user && ($user->user_type == "U")) {
                $user = $this->Users->patchEntity($user, [
                    'email' => $this->request->data['forget_email']], ['validate' => 'email']
                );
                if (!$user->errors()) {
                    $key = Security::hash(Text::uuid(), 'sha512', true);
                    $user->reset_code = $key;
                    $content['username'] = $user->username;
                    $content['reset_url'] = Router::url("user/reset", true) . "/" . $user->reset_code;
                    $email = new Email('default');
                    $email
                            ->viewVars(['content' => $content])
                            ->template('reset_password')
                            ->emailFormat('html')
                            ->to($this->request->getData('forget_email'))
                            ->from(Configure::read('Emails.admin'))
                            ->subject("Forget Password");
                    if ($email->send()) {
                        $this->Users->save($user);
                        $data = ["status" => 1, "message" => "Reset link has been sent.Please check your email"];
                    } else {
                        $data = ["status" => 0, "message" => "Email server not configured!."];
                    }
                } else {
                    $data = ["status" => 0, "message" => "Enter valid email format."];
                }
            } else {
                $data = ["status" => 0, "message" => "Sorry!!Email Id not registered with us."];
            }
            echo json_encode($data);
            die;
        }
    }

    /**
     * [getCoinAges description]: function to get the coinage of wallet
     * @return [type] [description]: success: 1 and failure: 0
     * @param string $wallet [<description>]
     *
     */
    public function getCoinAges() {
        if ($this->request->is('post')) {
            if (isset($this->request->data['wallet']) && $this->request->data['wallet'] != '') {
                $data = $this->Currency->getCoinAge($this->request->data['wallet']);
                if (isset($data["coinage"])) {
                    echo json_encode(['status' => 1, "coinage" => $data["coinage"]]);
                    die;
                } else {
                    echo json_encode(["status" => 0, "message" => "Please enter correct wallet id"]);
                    die;
                }
            } else {
                echo json_encode(["status" => 0, "message" => "Please enter wallet id"]);
                die;
            }
        }
    }

    /**
     * [mintToken description]Mint the tokens for the users provided the wallet id for which we need to mint the tokens and the token type can be 'AUD' or 'DIGI'
     * @return json [description] suceess: 1 and failure: 0
     * @param string $wallet [<description>]
     * @param string $token [<description>]
     */
    public function mintToken() {
        if ($this->request->is('post')) {
            if (isset($this->request->data['wallet']) && isset($this->request->data['token'])) {
                $resonse = $this->Currency->mintTokens($this->request->data["wallet"], $this->request->data["token"]);
                if (isset($resonse["data"])) {
                    $userMint = $this->UserMint->newEntity();
                    $userMint->user_id = $this->request->data['user_id'];
                    $this->UserMint->save($userMint);

                    echo json_encode(['status' => 1, "hash" => $resonse["data"]]);
                    die;
                } else {
                    echo json_encode(["status" => 0, "message" => "Invalid request"]);
                    die;
                }
            } else {
                echo json_encode(["status" => 0, "message" => "Invalid request"]);
                die;
            }
        }
    }

    /**
     * [getStakingHistory description]: List all stakes record associated with user_id
     * @param int $user_id [<description>]
     * @return json [description] success: 1 and failre: 0
     */
    public function getStakingHistory() {
        if ($this->request->is('post')) {
            if (isset($this->request->data['user_id']) && $this->request->data['user_id'] != '') {
                $mintDeatails = $this->UserMint->find()->where(["user_id" => $this->request->data['user_id']])->toArray();
                if (!empty($mintDeatails)) {
                    $i = 0;
                    foreach ($mintDeatails as $mintDeatail) {
                        $data[$i]['sn_no'] = $i + 1;
                        $now = Time::parse($mintDeatail['created']);
                        $data[$i]['created'] = $now->format('d/m/Y');
                        $data[$i]['time'] = $now->format('H:i A');
                        $data[$i]['coins'] = "--";
                        $data[$i]['rewards'] = "--";
                        $i++;
                    }
                    echo json_encode(['status' => 1, "stakes" => $data]);
                    die;
                } else {
                    echo json_encode(["status" => 0, "message" => "History not found."]);
                    die;
                }
            } else {
                echo json_encode(["status" => 0, "message" => "Invalid request"]);
                die;
            }
        }
    }

    /**
     * [getStakingDetails description]: get staking details associated with the stake id
     * @return json [description] success: 1 and failure: 0
     * @param int $stake_id [<description>]
     */
    public function getStakingDetails() {
        if ($this->request->is('post')) {
            if (isset($this->request->data['stake_id']) && $this->request->data['stake_id'] != '') {
                $mintDeatail = $this->UserMint->find()->where(["id" => $this->request->data['stake_id']])->first();
                if (!empty($mintDeatail)) {
                    echo json_encode(['status' => 1, "stakes" => $mintDeatail]);
                    die;
                } else {
                    echo json_encode(["status" => 0, "message" => "Details not found."]);
                    die;
                }
            } else {
                echo json_encode(["status" => 0, "message" => "Invalid request"]);
                die;
            }
        }
    }

    /**
     * Description: Get all the tranactions associated with this user id
     * @param int $user_id [<description>]
     */
    public function getAllTransactions() {
        if ($this->request->is('post')) {
            if (isset($this->request->data['user_id']) && $this->request->data['user_id'] != '') {
                $this->loadModel('Transactions');
                $transactions = $this->Transactions->find()->where(["user_id" => $this->request->data['user_id']])->toArray();
                $arrayTransaction = array();
                if (!empty($transactions)) {
                    $i=0;
                    foreach ($transactions as $transaction) {
                        $arrayTransaction[] = [

                        'sn_no' => $i+ 1, 
                        'id' => $transaction->id, 
                        'transaction_id' => $transaction->txn_id, 
                        'tokens' => $transaction->tokens, 
                        'status' => $transaction->status, 
                        'address' => $transaction->address
                        ];

                        $i++;
                    }

                    echo json_encode(['status' => 1, "transactions" => $arrayTransaction]);
                    die;
                } else {
                    echo json_encode(["status" => 0, "message" => "History not found."]);
                    die;
                }
            } else {
                echo json_encode(["status" => 0, "message" => "Invalid request"]);
                die;
            }
        }
    }

    /**
     * description: action to get the transactions details user wise
     * @param int $transaction_id [<description>] 
     */
    public function getTransactionDetails() {
        if ($this->request->is('post')) {
            if (isset($this->request->data['transaction_id']) && $this->request->data['transaction_id'] != '') {
                $this->loadModel('Transactions');
                $transactionDetails = $this->Transactions->find()->where(["id" => $this->request->data['transaction_id']])->first();
                if (!empty($transactionDetails)) {
                    echo json_encode(['status' => 1, "transactions" => $transactionDetails]);
                    die;
                } else {
                    echo json_encode(["status" => 0, "message" => "Details not found."]);
                    die;
                }
            } else {
                echo json_encode(["status" => 0, "message" => "Invalid request"]);
                die;
            }
        }
    }

    /**
     * description: Get profile data using user_id
     * @param int $user_id [<description>]
     * 
     * 
     */
    public function getProfileData() {
        $this->autoRender = false;
        if ($this->request->is('post')) {
            if (isset($this->request->data['user_id']) && $this->request->data['user_id'] != '') {
                $user = $this->Users->find()->where(['id' => $this->request->data['user_id']])->first();

                if (!empty($user)) {
                    $referral_user = $this->Users->find('all', ['conditions' => ['referral_user_id' => $user['id']]])->count();
                    $user['total_referal'] = $referral_user;
                    $user['total_referal_earning'] = 0;
                    $this->loadComponent("Currency");
                    if ($user['wallet_id']) {
                        $aud = $this->Currency->getTokenBalance($user['wallet_id'], "AUD");
                        if ($aud['success']) {
                            $user['aud_coin'] = $aud['data'];
                        } else {
                            $user['aud_coin'] = 0;
                        }
                        $aud = $this->Currency->getTokenBalance($user['wallet_id'], "DIGI");
                        if ($aud['success']) {
                            $user['digi_coin'] = $aud['data'];
                        } else {
                            $user['digi_coin'] = 0;
                        }
                    } else {
                        $user['aud_coin'] = 0;
                        $user['digi_coin'] = 0;
                    }
                    echo json_encode(["status" => 1, "details" => $user]);
                    die;
                } else {
                    echo json_encode(["status" => 0, "message" => "User does not exist."]);
                    die;
                }
            } else {
                echo json_encode(["status" => 0, "message" => "Invalid request"]);
                die;
            }
        }
    }

    /**
     * Description: Update user profile data
     * @param int $user_id [<description>]
     * @param string $name [<description>]
     * @param string $phonenumber [<description>]
     */
    public function updateUserProfile() {

        if ($this->request->is('post')) {
            if (isset($this->request->data['user_id']) && $this->request->data['user_id'] != '') {
                $user = $this->Users->find()->where(['id' => $this->request->data['user_id']])->first();
                if (!empty($user)) {
                    $user->name = $this->request->data['name'];
                    $user->phone_number = $this->request->data['phone_number'];
                    $this->Users->save($user);
                    echo json_encode(["status" => 1, "message" => "Profile Succesfully Updated."]);
                    die;
                } else {
                    echo json_encode(["status" => 0, "message" => "User does not exist."]);
                    die;
                }
            } else {
                echo json_encode(["status" => 0, "message" => "Invalid request"]);
                die;
            }
        }
    }

    /**
     * Description: To change the password associated with user and and the current user password
     * @param int $user_id [<description>]
     * @param string $old_password [<description>]
     * @param string $new_password [<description>]
     */
    public function changePassword() {
        $this->autoRender = false;
        if ($this->request->is('post')) {
            if (isset($this->request->data['user_id']) && $this->request->data['user_id'] != '') {
                $user = $this->Users->find()->where(['id' => $this->request->data['user_id']])->first();
                if (!empty($user)) {

                    if ((new DefaultPasswordHasher)->check($this->request->data['password'], $user->password)) {
                        $user->password = $this->request->data['new_password'];
                        $this->Users->save($user);
                        echo json_encode(['status' => 1, 'message' => 'Password Succesfully changed.']);
                    } else {
                        echo json_encode(['status' => 0, 'message' => 'Old password mismatch.']);
                        die;
                    }
                } else {
                    echo json_encode(['status' => 0, 'message' => 'User does not exist.']);
                    die;
                }
            } else {
                echo json_encode(['status' => 0, 'message' => 'Invalid request.']);
                die;
            }
        }
    }

    /**
     * Description: To get referral code of the user associated with user id
     * @param int user_id [<description>]
     */
    public function getReferralCode() {
        $this->autoRender = false;
        if ($this->request->is('post')) {
            if (isset($this->request->data['user_id']) && $this->request->data['user_id'] != '') {
                $user = $this->Users->find()->where(['id' => $this->request->data['user_id']])->first();
                if (!empty($user) && isset($user->referral_code)) {
                    echo json_encode(['status' => 1, 'code' => $user->referral_code]);
                    die;
                } else {
                    echo json_encode(['status' => 0, 'message' => 'User does not exist.']);
                    die;
                }
            } else {
                echo json_encode(['status' => 0, 'message' => 'Invalid request.']);
                die;
            }
        }
    }

    /**
     * [sendResetPinEmail description]Enter registered email to reset pin
     * @param email $email [<description>]
     * @return json [description]: success: 1 and failure: 0
     */
    public function sendResetPinEmail() {
        if ($this->request->is('post')) {
            if (isset($this->request->data['email']) && $this->request->data['email'] != '') {
                $user = $this->Users->findByEmail($this->request->data['email']);
                if (!empty($user) && isset($user->reset_pin_code)) {
                    $content['rand'] = mt_rand(100000, 999999);
                    $content['username'] = $user->username;
                    $userdetail = $this->Users->get($user->id);
                    $userdetail->reset_pin_code = $content['rand'];
                    $this->Users->save($userdetail);

                    $email = new Email('default');
                    $email
                            ->viewVars(['content' => $content])
                            ->template('setup_pin')
                            ->emailFormat('html')
                            ->from(Configure::read('Emails.admin'))
                            ->to($user->email)
                            ->subject("Reset Pin Verification")
                            ->send();

                    echo json_encode(["status" => 1, "message" => 'Reset pin verification code has been sent.Please check your email']);
                    die;
                } else {
                    echo json_encode(['status' => 0, 'message' => 'User does not exist.']);
                    die;
                }
            } else {
                echo json_encode(['status' => 0, 'message' => 'Invalid request.']);
                die;
            }
        }
    }

    /**
     * [updatePin description]: Update the pin associated with user_id and the reset pin code
     * @return json [description] with status 1 and 0
     * @param int $user_id [<description>]
     * @param rand $reset_code [<description>]
     */
    public function updatePin() {
        $this->autoRender = false;
        if ($this->request->is('post')) {
            if (isset($this->request->data['user_id']) && $this->request->data['user_id'] != '' && isset($this->request->data['reset_code']) && $this->request->data['reset_code'] != '') {
                $user = $this->Users->find()->where(['id' => $this->request->data['user_id']])->first();
                if (!empty($user) && isset($user->reset_pin_code)) {
                    if ($user->reset_pin_code == $this->request->data['reset_code']) {
                        $user->secure_pin = $this->request->data['secure_pin'];
                        $this->Users->save($user);
                        echo json_encode(['status' => 1, 'message' => 'Pin Succesfully updated.']);
                        die;
                    } else {
                        echo json_encode(['status' => 0, 'message' => 'Reset pin code mis matched.']);
                        die;
                    }
                } else {
                    echo json_encode(['status' => 0, 'message' => 'User does not exist.']);
                    die;
                }
            } else {
                echo json_encode(['status' => 0, 'message' => 'Invalid request.']);
                die;
            }
        }
    }

    /**
     * Transfer token to one wallet to another wallet
     * @return json
     * @param [type] $[name] [<description>]
     */
    public function transfer() {
        if ($this->request->is("post")) {
            $quantity = $this->request->data['quantity'];
            $userWalletAddress = $this->request->data['user_wallet'];
            $tokenType = $this->request->data['token_type'];
            $password = $this->request->data['password'];
            $user = $this->Users->get($this->request->data['user_id']);
            $aud = $this->Currency->getTokenBalance($user->wallet_id, $tokenType);

            if (!$aud['success']) {
                echo json_encode(["success" => 0, "message" => "Incorrect wallet address."]);
                die;
            } elseif (($aud['success']) && ($quantity > $aud['data'])) {
                echo json_encode(["success" => 0, "message" => "Insufficent balance."]);
                die;
            } elseif ($password != $user->secure_pin) {
                echo json_encode(["success" => 0, "message" => "Incorrect Pin."]);
                die;
            } elseif ($quantity <= 0) {
                echo json_encode(["success" => 0, "message" => "Please enter a quantity greater than or equal to 1."]);
                die;
            } else {
                $transaction = $this->Currency->transfer($quantity, $senderWalletAddress, $userWalletAddress, $count = "", $tokenType);
                $url = "<a target='_blank' href=https://ropsten.etherscan.io/tx/" . $transaction['hash'] . ">Check Transfer Transaction</a>";
                echo json_encode(["success" => 1, "message" => "Transaction successfully create.You may check the token transfer transaction by clicking on the link : $url"]);
                die;
            }
            die;
        }
    }

    public function userWalletAddressSearch() {
        if ($this->request->is("post")) {
            $searchKeyword = $this->request->getData("keyword");
            if (strlen($searchKeyword) > 0) {
                $where["user_type"] = "U";
                $searchstring = implode(",", ['username', 'name']);
                $where["Concat($searchstring) LIKE"] = "%$searchKeyword%";
                $users = $this->Users->find('all', [
                    'conditions' => [$where],
                    'order' => 'id DESC'
                ]);
                if ($users->toArray()) {
                    echo json_encode(["success" => 1, "data" => $users->toArray()]);
                    die;
                } else {
                    echo json_encode(["success" => 0, "message" => "No record found."]);
                    die;
                }
            } else {
                echo json_encode(["success" => 0, "message" => "No record found."]);
                die;
            }
        }
    }

}
