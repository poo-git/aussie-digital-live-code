<?php

namespace App\Controller\Component;

use Cake\Core\Configure;
use Cake\Controller\Component;
use Cake\Network\Exception;

class CurrencyComponent extends Component {

    /**
     * function to get the crypto currency prices in USD
     * @return Array
     */
    public function getCryptoPriceInUSD() {
      // print_r($post_data);die;
        $req['version'] = Configure::read('Coinpayments.version');
        $req['cmd'] = 'rates';
        $req['accepted'] = 1;
        $req['key'] = Configure::read('Coinpayments.public_key');

        $post_data = http_build_query($req, '', '&');

        // Calculate the HMAC signature on the POST data
        $hmac = hash_hmac('sha512', $post_data, Configure::read('Coinpayments.private_key'));
        // Create cURL handle and initialize (if needed)
        static $ch = NULL;
        if ($ch === NULL) {
            $ch = curl_init('https://www.coinpayments.net/api.php');
            curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('HMAC: ' . $hmac));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);

        // Execute the call and close cURL handle
        $data = curl_exec($ch);
        // Parse and return data if successful.
        if ($data !== FALSE) {
            if (PHP_INT_SIZE < 8 && version_compare(PHP_VERSION, '5.4.0') >= 0) {
                // We are on 32-bit PHP, so use the bigint as string option. If you are using any API calls with Satoshis it is highly NOT recommended to use 32-bit PHP
                $dec = json_decode($data, TRUE, 512, JSON_BIGINT_AS_STRING);
            } else {
                $dec = json_decode($data, TRUE);
            }
            if ($dec !== NULL && count($dec)) {
                return $dec;
            } else {
                // If you are using PHP 5.5.0 or higher you can use json_last_error_msg() for a better error message
                return array('error' => 'Unable to parse JSON result (' . json_last_error() . ')');
            }
        } else {
            return array('error' => 'cURL error: ' . curl_error($ch));
        }
    }

    /**
     * create the transaction using the coinpayments.net APIs
     * provides the address for the user to pay the tokens
     * @return Mixed
     */
    public function createTransaction($transactionData = []) {
        if ($transactionData) {
            // Set the API command and required fields
            $req['version'] = Configure::read('Coinpayments.version');
            $req['cmd'] = 'create_transaction';
            // $req['address'] = '0x0543c7cd8482F0A9701FC8C87e6EE7a0C87b4136';
            $req['amount'] = (float) $transactionData['amount'];

            // This will be the currency that the buyer will be sending ....
            //$req['currency1'] = Configure::read('Coinpayments.default_currency');
            $req['currency1'] = $transactionData['currency'];

            //$req['currency2'] = Configure::read('Coinpayments.default_currency');
            $req['currency2'] = $transactionData['currency'];
            // $req['buyer_email'] = 'niraj_rahi@seologistics.com';
            $req['buyer_email'] = $transactionData['email'];

            $req['key'] = Configure::read('Coinpayments.public_key');
            $req['format'] = 'json'; //supported values are json and xml

            $req['ipn_url'] = Configure::read('Coinpayments.ipn_url');

            // Generate the query string
            $post_data = http_build_query($req, '', '&');

            // Calculate the HMAC signature on the POST data
            $hmac = hash_hmac('sha512', $post_data, Configure::read('Coinpayments.private_key'));

            // Create cURL handle and initialize (if needed)
            static $ch = NULL;
            if ($ch === NULL) {
                $ch = curl_init('https://www.coinpayments.net/api.php');
                curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            }
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('HMAC: ' . $hmac));
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);

            // Execute the call and close cURL handle
            $data = curl_exec($ch);
            curl_close($ch);
            // Parse and return data if successful.
            if ($data !== FALSE) {
                if (PHP_INT_SIZE < 8 && version_compare(PHP_VERSION, '5.4.0') >= 0) {
                    // We are on 32-bit PHP, so use the bigint as string option. If you are using any API calls with Satoshis it is highly NOT recommended to use 32-bit PHP
                    $dec = json_decode($data, TRUE, 512, JSON_BIGINT_AS_STRING);
                } else {
                    $dec = json_decode($data, TRUE);
                }
                if ($dec !== NULL && count($dec)) {
                    return $dec;
                } else {
                    // If you are using PHP 5.5.0 or higher you can use json_last_error_msg() for a better error message
                    return array('error' => 'Unable to parse JSON result (' . json_last_error() . ')');
                }
            } else {
                return array('error' => 'cURL error: ' . curl_error($ch));
            }
        }
    }

    /**
     * burn  the number of tokens to the ethreum wallet address using the
     * @param object $transaction Contains the complete transaction object
     * @param hex $to_address destination address to which the tokens will be sent
     * @return Json
     */
    public function burn($tokens = null,$token_type = null) {
        if ($tokens) {
            // Create cURL handle and initialize (if needed)
            $url  =  Configure::read('Web3.url')."/apk/burn".strtoupper($token_type);;
            $post_data  =    [
                "amount"=> $tokens,
                "token_type"=>$token_type
            ];

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL     =>  $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode($post_data),
                CURLOPT_HTTPHEADER => array(
                    "Accept: */*",
                    "Cache-Control: no-cache",
                    "Connection: keep-alive",
                    "Content-Type: application/json",
                ),
            ));
            $response = curl_exec($curl);

            $err = curl_error($curl);

            curl_close($curl);
            // dd($err,$response);
            if ($err) {
                return ["status" => false, "Message" => "Error in CURL"];
            }

            $dec = json_decode($response, TRUE);

            if (isset($dec['message']) && $dec['message'] == 'Transaction placed') {
                return ["status" => true, "address" => $dec['data']];
            } else {
                return ["status" => false, "Message" => $dec['message']];
            }
        } else {
            return ["status" => false, "Message" => "TOken  empty"];
        }
    }

    /**
     * transfer the number of tokens to the ethreum wallet address using the
     * @param object $transaction Contains the complete transaction object
     * @param hex $to_address destination address to which the tokens will be sent
     * @return Json
     */
    public function transfer($tokens = null, $from_address = null, $to_address = null, $count = "", $token_type="AUD", $privateKey=null) {
        if ($tokens && $to_address) {
            // Create cURL handle and initialize (if needed)
            $url  =  Configure::read('Web3.url')."/api/transfer";
            $post_data  =    [
                "to_address"=> $to_address,
                "from_address"=> $from_address,
                "amount"=> $tokens,
                "token_type"=>   $token_type,
                "private_key"=> $privateKey
            ];

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL     =>  $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode($post_data),
                CURLOPT_HTTPHEADER => array(
                    "Accept: */*",
                    "Cache-Control: no-cache",
                    "Connection: keep-alive",
                    "Content-Type: application/json",
                ),
            ));
            $response = curl_exec($curl);

            $err = curl_error($curl);

            curl_close($curl);
            // dd($err,$response);
            if ($err) {
                return ["status" => false, "Message" => "Error in CURL"];
            }

            $dec = json_decode($response, TRUE);

            if (isset($dec['data'])) {
                return ["status" => true, "hash" => $dec['data']];
            } else {
                return ["status" => false, "Message" => "No Data recieved"];
            }
        } else {
            return ["status" => false, "Message" => "TOken and to_address empty"];
        }
    }

    /*
     * added by niraj lal rahi
     * transfer token with fee deduction
     * */
    public function transferWithFee($tokens = null, $from_address = null, $to_address = null, $count = "", $token_type="AUD", $privateKey=null) {
        if ($tokens && $to_address) {
            // Create cURL handle and initialize (if needed)
            $url  =  Configure::read('Web3.url')."/api/transfer";
            $post_data  =    [
                "to_address"=> $to_address,
                "from_address"=> $from_address,
                "amount"=> $tokens,
                "token_type"=>   $token_type,
                "private_key"=> $privateKey
            ];

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL     =>  $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode($post_data),
                CURLOPT_HTTPHEADER => array(
                    "Accept: */*",
                    "Cache-Control: no-cache",
                    "Connection: keep-alive",
                    "Content-Type: application/json",
                ),
            ));
            $response = curl_exec($curl);

            $err = curl_error($curl);

            curl_close($curl);
            //dd($err,$response);
            if ($err) {
                return ["status" => false, "Message" => "Error in CURL"];
            }

            $dec = json_decode($response, TRUE);

            if (isset($dec['data'])) {
                return ["status" => true, "hash" => $dec['data']];
            } else {
                return ["status" => false, "Message" => "No Data recieved"];
            }
        } else {
            return ["status" => false, "Message" => "TOken and to_address empty"];
        }
    }

    /**
     * function to get the exchange rates of the crypto currencies
     * @return Json
     */
    public function getCryptoPrices() {
        $data = file_get_contents(Configure::read('Coinpayments.ticker_url'));
        $return = [];
        foreach (json_decode($data, true) as $currency) {
            $return[$currency['symbol']] = $currency['price_usd'];
        }
        return $return;
    }

    /**
     * fetch the total number of distributed tokens via web3js
     * @return json
     */
    public function getDistributedTokens($token = null) {
        if (!$token) {
            $token = "AUD";
        }
        $ch = curl_init(Configure::read('Web3.url') . "/api/distributed-tokens?token={$token}");
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $data = curl_exec($ch);
        if (FALSE === $data)
            throw new Exception(curl_error($ch), curl_errno($ch));
        curl_close($ch);
        $dec = json_decode($data, TRUE);
        return ["status" => true, "data" => $dec];
    }

    /**
     * create the ethereum wallet using the web3js and returns the object back to the user...
     * @return Json
     */
    public function createWallet() {
        $ch = curl_init(Configure::read('Web3.url') . '/api/create-wallet');
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $data = curl_exec($ch);
        if (FALSE === $data)
            throw new Exception(curl_error($ch), curl_errno($ch));
        curl_close($ch);
        $dec = json_decode($data, TRUE);
        return ["status" => true, "data" => $dec['data']];
    }

    /**
     * get the coinage of a ethereum wallet id..
     * @param  string $walletId wallet id for which the coin age is required to be fetched from the smart contract..
     * @return Json
     */
    public function getCoinAge($walletId = null) {
        if ($walletId) {
            $ch = curl_init(Configure::read('Web3.url') . "/api/coinage?wallet={$walletId}");
            curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

            $data = curl_exec($ch);
            curl_close($ch);
            $dec = json_decode($data, TRUE);
            return $dec;
        } else {
            return ["status" => false];
        }
    }

    /**
     * mint the AUD or DIGI Tokens for the provided wallet id
     * @param  string $wallet Ethereum wallet id which users wants to mint the tokens..
     * @param  string $token  Token for which the minting needs to done...
     * @return Json
     */
    public function mintTokens($wallet = null, $token = null) {
        if ($wallet && $token) {
            $ch = curl_init(Configure::read('Web3.url') . "/api/mint-tokens?wallet={$wallet}&token={$token}");
            curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            $data = curl_exec($ch);
            curl_close($ch);
            $dec = json_decode($data, TRUE);
            return $dec;
        } else {
            return ["status" => false];
        }
    }

    /**
     * get the token balance for any token...
     * @param  string $wallet Ethereum wallet id which users wants to mint the tokens..
     * @param  string $token  Token for which the minting needs to done...
     * @return Json
     */
    public function getBalance($wallet = null, $token = null) {
        if ($wallet && $token) {
            $ch = curl_init(Configure::read('Web3.url') . "/api/get-balance?wallet={$wallet}&token={$token}");
            curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            $data = curl_exec($ch);
            curl_close($ch);
            $dec = json_decode($data, TRUE);
            return $dec;
        } else {
            return ["status" => false];
        }
    }


    /**
     * get the coinage of a ethereum wallet id..
     * @param null $address
     * @param null $tokenType
     * @return array|mixed
     */
    public function getTokenBalance($address = null, $tokenType = null) {
        if ($address && $tokenType) {
            $ch = curl_init(Configure::read('Web3.url') . "/api/get_token_balance?wallet_address={$address}&token_type={$tokenType}");
            curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            $data = curl_exec($ch);
            curl_close($ch);
            $dec = json_decode($data, TRUE);
            return $dec;
        } else {
            return ["status" => false];
        }
    }

    public function getTransactionReceipt($txn_hash = null) {
        if ($txn_hash) {
            $ch = curl_init(Configure::read('Web3.url') . "/api/get-transaction?txn_hash={$txn_hash}");
            curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            $data = curl_exec($ch);
            curl_close($ch);
            $dec = json_decode($data, TRUE);
            return $dec;
        } else {
            return ["status" => false];
        }
    }


    //register API

    public function ExchangeRegister($arr = []){

        $final = [

            "User" => [

                ["regiserNewUser_tati" => [$arr['fname'],$arr['lname'],$arr['email'],$arr['mobile'],$arr['password'],$arr['country'],$arr['category for import user'],$arr['user id']]]

            ]

        ];


        $value = urlencode(json_encode($final));

        

        $url = "https://app.tradedo.io/api.php";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
           "cache-control: no-cache",
           "content-type: application/x-www-form-urlencoded",
           "postman-token: 3cc11125-0ecb-28b5-3d30-f01fc11d271a",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $data = "commands=".$value;

       
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);


        $mm = json_encode($resp);
        $decode =  str_replace("?",'',utf8_decode($resp));

        $rec = json_decode($decode,true);



        if($rec['User']['regiserNewUser_tati']['results']['success']){

            return  ["status" => "success"];

        }else{

            return ["status" => "failed",'msg' => $rec['User']['regiserNewUser_tati']['results']['type']];

        }



    }


    //Tradedo login API

    public function ExchangeLogin($arr = []){

        $final = [

            "User" => [

                ["userlogin" => [$arr['email'],$arr['password']]]

            ]

        ];


        $value = urlencode(json_encode($final));

        

        $url = "https://app.tradedo.io/api.php";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
           "cache-control: no-cache",
           "content-type: application/x-www-form-urlencoded",
           "postman-token: 3cc11125-0ecb-28b5-3d30-f01fc11d271a",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $data = "commands=".$value;

       
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);


        $mm = json_encode($resp);
        $decode =  str_replace("?",'',utf8_decode($resp));

        $rec = json_decode($decode,true);

       

        if($rec['User']['userlogin']['results']['message'] == 'success'){

            return  ["status" => true,'data' => $rec['User']['userlogin']];

        }else{


            return ["status" => false,'msg' => $rec['User']['userlogin']['results']['message']];

        }



    }


    //Chatezy login API

    public function ChatezyLogin($arr = []){

        $final = [

            'username' => $arr['email'],
            'password' => $arr['password']

        ];


        $value = json_encode($final);

        

        $url = "https://stage.chatezy.io/app_api.php?type=user_login";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
           "cache-control: no-cache",
           "content-type: application/x-www-form-urlencoded",
           "postman-token: 3cc11125-0ecb-28b5-3d30-f01fc11d271a",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $data = $value;

       
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);


        $mm = json_encode($resp);
        $decode =  str_replace("?",'',utf8_decode($resp));

        $rec = json_decode($decode,true);
        echo "<pre>";
        print_r($rec);
        die;
       

        if($rec['User']['userlogin']['results']['message'] == 'success'){

            return  ["status" => true,'data' => $rec['User']['userlogin']];

        }else{


            return ["status" => false,'msg' => $rec['User']['userlogin']['results']['message']];

        }



    }


    //Forget API

    public function ExchangeForget($email){

        $final = [

            "Mobileforgot" => [

                ["forgot_email" => [$email]]

            ]

        ];


        $value = urlencode(json_encode($final));

        

        $url = "https://app.tradedo.io/api.php";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
           "cache-control: no-cache",
           "content-type: application/x-www-form-urlencoded",
           "postman-token: 3cc11125-0ecb-28b5-3d30-f01fc11d271a",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $data = "commands=".$value;

       
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);


        $mm = json_encode($resp);
        $decode =  str_replace("?",'',utf8_decode($resp));

        $rec = json_decode($decode,true);


        if($rec['Mobileforgot']['forgot_email']['results']['success']){

            return  ["status" => true,'msg' => $rec['Mobileforgot']['forgot_email']['results']['type']];

        }else{


            return ["status" => false,'msg' => $rec['Mobileforgot']['forgot_email']['results']['type']];

        }



    }


     //Change Password

    public function ExchangeChange($email,$data){

        $final = [

            "User" => [

                ["changePassword" => [$email,$data['old_password'],$data['new_password'],$data['confirm_password']]]

            ]

        ];


        $value = urlencode(json_encode($final));

        

        $url = "https://app.tradedo.io/api.php";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
           "cache-control: no-cache",
           "content-type: application/x-www-form-urlencoded",
           "postman-token: 3cc11125-0ecb-28b5-3d30-f01fc11d271a",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $data = "commands=".$value;

       
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);


        $mm = json_encode($resp);
        $decode =  str_replace("?",'',utf8_decode($resp));

        $rec = json_decode($decode,true);


        if($rec['User']['changePassword']['results']['status_code'] == "200"){

            return  ["status" => true,'msg' => $rec['User']['changePassword']['results']['message']];

        }else{


            return ["status" => false,'msg' => $rec['User']['changePassword']['results']['message']];

        }



    }

    // get details by email

    public function get_details_by_email($email){

        $final = [

            "User" => [

                ["user_info_get" => [$email]]

            ]

        ];


        $value = urlencode(json_encode($final));

        

        $url = "https://app.tradedo.io/api.php";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
           "cache-control: no-cache",
           "content-type: application/x-www-form-urlencoded",
           "postman-token: 3cc11125-0ecb-28b5-3d30-f01fc11d271a",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $data = "commands=".$value;

       
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);


        $mm = json_encode($resp);
        $decode =  str_replace("?",'',utf8_decode($resp));

        $rec = json_decode($decode,true);


        if($rec['User']['user_info_get']['results']['success']){

            return  ["status" => true,'msg' => $rec['User']['user_info_get']['results']['type']];

        }else{


            return ["status" => false,'msg' => $rec['User']['user_info_get']['results']['type']];

        }

    }

     //Change Reset

    public function ExchangeReset($email,$data){

        $final = [

            "User" => [

                ["resetpasswordmbl" => [$email,$data['new_password'],$data['confirm_password']]]

            ]

        ];


        $value = urlencode(json_encode($final));

        

        $url = "https://app.tradedo.io/api.php";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
           "cache-control: no-cache",
           "content-type: application/x-www-form-urlencoded",
           "postman-token: 3cc11125-0ecb-28b5-3d30-f01fc11d271a",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $data = "commands=".$value;

       
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);


        $mm = json_encode($resp);
        $decode =  str_replace("?",'',utf8_decode($resp));

        $rec = json_decode($decode,true);


        if($rec['User']['resetpasswordmbl']['results']['status_code'] == "200"){

            return  ["status" => true,'msg' => $rec['User']['resetpasswordmbl']['results']['message']];

        }else{


            return ["status" => false,'msg' => $rec['User']['changePassword']['results']['message']];

        }



    }


    public function payoutPayment($data = []){

            
            $url = Configure::read('payout.url');

            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_HTTPHEADER,[
                'Content-Type: application/json'
            ]);
            $response = curl_exec($curl);
            // curl_close($curl);


            if (curl_errno($ch)) {
                $error_msg = curl_error($ch);
            }
            curl_close($ch);

            if (isset($error_msg)) {
                return $error_msg;
                // pr($error_msg);die;
                // TODO - Handle cURL error accordingly
            }

            $responseData = json_decode($response);
            // pr($responseData);die;

            return $responseData;



    }


    //Forget API

    public function ExchangeGetKYCStatus($email){

        $final = [

            "User" => [

                ["user_info_get" => [$email]]

            ]

        ];


        $value = urlencode(json_encode($final));

        

        $url = "https://app.tradedo.io/api.php";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
           "cache-control: no-cache",
           "content-type: application/x-www-form-urlencoded",
           "postman-token: 3cc11125-0ecb-28b5-3d30-f01fc11d271a",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $data = "commands=".$value;

       
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);


        $mm = json_encode($resp);
        $decode =  str_replace("?",'',utf8_decode($resp));

        $rec = json_decode($decode,true);



        if($rec['User']['user_info_get']['results']['success'] && !empty($rec['User']['user_info_get']['results']['type'])){

            return  ["status" => true,'data' => $rec['User']['user_info_get']['results']['type'][0]['KYC']];

        }else{


            return ["status" => false,'msg' => $rec['User']['user_info_get']['results']['type']['KYC']];

        }



    }


    public function check_user_is_tradezy_vendor($email){
    
        $url = "https://updates.tradezy.io/api/front/v1/vendor/vendor-verification?email=".$email;
        // echo $url;die;
        $curl = curl_init($url);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); //Converts output to a string.
        curl_setopt($curl, CURLOPT_HEADER, false); //Excludes headers in the output.
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 50); //50 seconds of timeout

        $response = curl_exec($curl);

        curl_close($curl);

        $resp = json_decode($response);



        $is_vendor = "false";

        if($resp->status_code == 400){
            $is_vendor = "false";
        }
        // print_r($resp->data[0]->user_type);
        // die;
        //     echo $resp->data[0]['user type'];die;
        if($resp->status_code == 200 && !empty($resp->data) && $resp->data[0]->user_type == 'vendor'){

                $is_vendor = "true";

        }

        return $is_vendor;

       

    }


    /**
     * burn  the number of tokens to the ethreum wallet address using the
     * @param object $transaction Contains the complete transaction object
     * @param hex $to_address destination address to which the tokens will be sent
     * @return Json
     */
    public function audRateUpdate() {
        
            // Create cURL handle and initialize (if needed)
            $url  =  Configure::read('Web3.url')."/apk/getTokenPrice";
        
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL     =>  $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_HTTPHEADER => array(
                    "Accept: */*",
                    "Cache-Control: no-cache",
                    "Connection: keep-alive",
                    "Content-Type: application/json",
                ),
            ));
            $response = curl_exec($curl);

            $err = curl_error($curl);

            curl_close($curl);
         
            if ($err) {
                return ["status" => false, "Message" => "Error in CURL"];
            }

            $dec = json_decode($response, TRUE);

            if (isset($dec['price'])) {
                return ["status" => true, "price" => $dec['price']];
            } else {
                return ["status" => false, "Message" => $dec['message']];
            }
        
    }


        

}
