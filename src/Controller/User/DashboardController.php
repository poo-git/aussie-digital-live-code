<?php

namespace App\Controller\User;

use App\Controller\User\SocialController;
use Cake\Event\Event;
use Cake\Validation\Validation;
use Cake\ORM\TableRegistry;
use App\View\Helper\UserHelper;
use Cake\Datasource\ConnectionManager;
use Cake\Core\Configure;
use Cake\Mailer\Email;
// 14497
 //  if($_SERVER['REMOTE_ADDR'] == '122.160.66.86'){
            //     dd($totalAUDAmount);
            // }

class DashboardController extends SocialController {


    const SUPERDROP_DATE = '2019-06-10';
    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->loadComponent('Currency');
    }

    /*
     * Default function to render the dashboard.
     * @return View
     */

    public function stakeMature(){

        $this->loadModel('UserStake');
        $this->loadModel('Users');

        $userStakes = $this->UserStake->find()
            ->select(['UserStake.id','mature_intrest1' => 'tokens+mature_intrest'])->where(
                ['user_id' => $this->Auth->user("id"),
                    'NOW() >= maturity_date','status' => '1']
            )->toArray();
        
        $matureInterest = 0;
        if(!empty($userStakes)){
            foreach ($userStakes as $stake) {
                $matureInterest += $stake['mature_intrest1'];
            }

            $this->UserStake->updateAll(
                ['status' => 0],
                ['id IN' => array_column($userStakes,'id')]
            );

            $users = $this->Users->get($this->Auth->user("id"));
            $previous_val = $users->passive_stake;
            $users->passive_stake = $previous_val+$matureInterest;
            $users->active_stake = $users->active_stake-$matureInterest;
            $this->Users->save($users);

        }
        return true;
    }
    public function checkPurchaseToken(){
        $this->loadModel('TransferredToken');
        $this->loadModel('Users');
        $transferred = $this->TransferredToken->find()->where(['user_id' => $this->Auth->user("id")])->first();
        if(!empty($transferred)){
            $users = $this->Users->get($this->Auth->user("id"));
            $users->is_stake = '1';
            $this->Users->save($users);
        }

        return;
    }

    public function index() { 
        // $this->Currency->getDistributedTokens();
        //  $email = new Email('default');
        //                 $email
        //                         ->viewVars([
        //                             'transaction' => "text"
        //                         ])
        //                         ->subject("Funds received : Claim Tokens now")
        //                         ->template('funds_received_for_token_purchase')
        //                         ->emailFormat('html')
        //                         ->to('vibhor_tyagi@seologistics.com')
        //                         ->from(Configure::read('Emails.admin'));
        //                 $email->send();

        //                 dd("done");

        // die;

        $this->loadModel("Users");
        $this->loadModel("UserSocialShare");
        $this->loadModel("SuperdropForm");
        $this->loadModel('TradezyVendorPassiveDetails');

        $this->stakeMature();
        $this->checkPurchaseToken();
        $this->UserStake->update_maturity_status();

        $referral_code = $this->Auth->user('referral_code');
        $this->set('referral_code', $referral_code);

        $userdetail = $this->Users->get($this->Auth->user("id"));
        //echo $this->Auth->user("id"); die;

        $user_referral_name = $this->Users->find()->where(['id' =>  $this->Auth->user("referral_user_id") ])->first();
        //echo "<pre>";
        $this->set('referral_user_name', $user_referral_name->username);
        // echo $user_referral_name->name;
        // print_r($user_referral_name); die;
        //$token_balance = $this->Currency->getTokenBalance($user->wallet_id, "AUD");

        if(isset($token_balance["status"]))
            $this->set('aud_token', "Pending");
        else
            $this->set('aud_token', $token_balance["data"]);



        /*
         * added by niraj lal rahi
         * update total tokens i.e. passive tokens
         *
         * */
        $this->loadModel('UserStake');
        $user_id  =   $this->Auth->user('id');

        // $this->UserStake->update_user_stake($user_id);
        // $this->UserStake->update_user_stake_aude($user_id);
        // $this->UserStake->update_user_stake_audb($user_id);



        // echo "<pre>";
        // print_r($userdetail);
        // print_r($userdetail->claim_status_tradedo_aud);
        // print_r($userdetail->percent_audb_status);
        // die; 

        // $conditions = array('id'=>$this->Auth->user("id"));
        // $fields = ['tradedo_percent_token_aud' => 'N','tradedo_percent_token_aude' => 'N','tradedo_percent_token_audb' => 'N','claim_status_tradedo_aud' => 'N','claim_status_tradedo_aude' => 'N','claim_status_tradedo_audb' => 'N','claim_status_take_aud' => 'N', 'claim_status_take_aude' => 'N', 'claim_status_take_audb' => 'N','claimed_token_aud' => 0,'claimed_token_audb' => 0, 'claimed_token_aude' => 0];
        // $this->Users->updateAll($fields, $conditions);
        // die("112");

        // for q3 update column
        // echo $userdetail->tradedo_percent_token_aud_separate;die;
        // $conditions = array('id'=>$this->Auth->user("id"));
        // $fields = ['claim_status_take_aud_q3' => 'N','claim_status_tradedo_aud_q3' => 'N'];
        // echo "<pre>";
        // print_r($fields);
        // die;
        // $this->Users->updateAll($fields, $conditions);
        // die("112");

        // echo $userdetail->tradedo_percent_token_aud+1768;die;

          // $conditions = array('id'=>$this->Auth->user("id"));
        // $fields = ['percent_aude_status' => 'N','claim_status_tradedo_aude' => 'N', 'claim_status_take_aude' => 'N'];
        //    $fields = ['percent_aud_status' => 'N','percent_aude_status' => 'N', 'percent_audb_status' => 'N','percent_aud_status_q3' => 'N','claimed_token_aud_q3' => 0];
        // $this->Users->updateAll($fields, $conditions);
        // die("112");

        // echo $userdetail->percent_aud_status;die;


        /*$locked_token_aud_update = $user->tradedo_percent_token_aud; //q1 locked amount

            $q2_amount  = $user->tradedo_percent_token_aud*10/100;//ye amount 1st quarter ka 90% locked ka 10 % hai jo q2 me dikhta hai


            $tradedo_percent_token_aud_after_claim = $locked_token_aud_update - $user->claimed_token_aud;

            $after_transfer_tradedo_per_aud = $passive_stake;

            $after_q2_claim_locked_token_aud = $locked_token_aud_update - $user->claimed_token_aud;*/

        
        if($userdetail->percent_aud_status == 'N'){
            $this->UserStake->update_user_stake($user_id);
        }

        // echo "<pre>";
        // print_r($userdetail->created);
        // die;
    
        if($userdetail->percent_aude_status == 'N'){
            $this->UserStake->update_user_stake_aude($user_id);
        }
        if($userdetail->percent_audb_status == 'N'){
            $this->UserStake->update_user_stake_audb($user_id);
        }

        //this line bcoz after user tbale update again get data
        $userdetail = $this->Users->get($this->Auth->user("id"));

        if($userdetail->percent_aud_status == 'Y'){
            $this->UserStake->update_user_stake_for_vesting($user_id,'aud');
        }
    
        if($userdetail->percent_aude_status == 'Y'){
            $this->UserStake->update_user_stake_for_vesting($user_id,'aude');
        }

        if($userdetail->percent_audb_status == 'Y'){
            $this->UserStake->update_user_stake_for_vesting($user_id,'audb');
        }

        /*
        * end here
        * */

        $userdetail = $this->Users->get($this->Auth->user("id"));
        // echo "<pre>";
        // print_r($userdetail);
        // die;
        $usersocial = $this->UserSocialShare->find()->where(['user_id' => $this->Auth->user("id") ])->first();

        /*
         * get users staked tokens
         * */
        $user_helper = new UserHelper(new \Cake\View\View());

        // $referralStakeUsersToken = $user_helper->getReferralStakedTokens($this->Auth->user("id"));
        $referralPurchasedUsersToken = $user_helper->getReferralPurchasedTokens($this->Auth->user("id"));
        
        /**
        * added by niraj lal rahi
        * @update user referal tokens
        **/

        $query = TableRegistry::get('AudTransaction')->find();
        $aud_payment_token = $query->select(['deduct_token' => $query->func()->sum('token')])
        ->where(['user_id' => $this->Auth->user("id"),'status' => 1 ])->first();

        $user_helper = new UserHelper(new \Cake\View\View());
        
        //comment by vibhor
        // $airdrop_token_approved = $user_helper->getReferralComissionTokens($this->Auth->user("id"), false);
        // dd($airdrop_token_approved);


        //added by Vibhor
        $airdrop_token_approveded = $user_helper->getApprovedTokens($this->Auth->user("id"), false);
        $airdrop_token_approved = $airdrop_token_approveded['amount'];

        $airdrop_token_approveded_aude = $user_helper->comissionFromSocial($this->Auth->user("id"), false);
        $airdrop_token_approved_aude = $airdrop_token_approveded_aude['amount'];
        //end added by vibhor



        $airdrop_token = $user_helper->comissionFromSocialNotApproved($this->Auth->user("id"));


        /*$users_table = TableRegistry::get('users');

        $user = $users_table->get($this->Auth->user("id"));
        $user->airdrop_total_token = $airdrop_token-$aud_payment_token->deduct_token+$referralStakeUsersToken;
        $users_table->save($user);*/

        $this->set("airdrop_token",$airdrop_token );
        $this->set("referralPurchasedUsersToken",$referralPurchasedUsersToken );
        $this->set("airdrop_token_approved",$airdrop_token_approved );
        $this->set("airdrop_token_approved_aude",$airdrop_token_approved_aude );
        $this->set("passive_token",$this->passiveTokens());
        /**
        * end here
        **/


        /*
         * if user already logged in with social button
         *
         * */

        $superDropForm = $this->SuperdropForm->find()
            ->where(['user_id' => $this->Auth->user("id")])->toArray();


        $datetime1 = date_create(self::SUPERDROP_DATE);
        $datetime2 = date_create(date('Y-m-d'));
        $interval = date_diff($datetime1, $datetime2);

        $number_of_days = $interval->days;
        $number_of_weeks = (int) floor($number_of_days/7)+1;
        $_total_days = $number_of_weeks*7;
        $_previous_date = $_total_days-7;
        $start_date = date('Y-m-d',strtotime(self::SUPERDROP_DATE . "+ $_previous_date days"));
        $end_date = date('Y-m-d',strtotime(self::SUPERDROP_DATE . "+ $_total_days days"));

        $connection = ConnectionManager::get('default');
        $results = $connection->execute('SELECT * FROM superdrop_data where user_id='.$this->Auth->user("id").' and created_at between "'.$start_date.'" AND "'.$end_date.'"')->fetchAll('assoc');

        /*
         * add super drop button for social media integration
         * @facebook
         * @twitter
         * @reddit
         * @youtube
         * @linkedIn
         * */

        $sourceArray = array_column($superDropForm,'source');

        if(array_search('FB',$sourceArray,true) !== false){

            $this->set("facebook" , false);
            $this->set("fbInput",true);
        }else{

            $this->set("facebook" , $this->facebook());
            $this->set("fbInput",false);
        }

        if(array_search('TWITTER',$sourceArray,true) !== false){
            $this->set("twitter" , false);
            $this->set("twitterInput",true);
        }else{
            $this->set("twitter" , $this->twitter());
            $this->set("twitterInput",false);
        }

        if(array_search('REDIT',$sourceArray,true) !== false){
            $this->set("redit" , false);
            $this->set("reditInput",true);
        }else{
            $this->set("redit" , $this->redit());
            $this->set("reditInput",false);
        }

        if(array_search('LINKEDIN',$sourceArray,true) !== false){
            $this->set("linkedIn" , false);
            $this->set("linkedInInput",true);
        }else{
            $this->set("linkedIn" , $this->linkedIn());
            $this->set("linkedInInput",false);
        }

        if(array_search('YOUTUBE',$sourceArray,true) !== false){
            $this->set("youtube" , false);
            $this->set("youtubeInput",true);
        }else{

            $this->set("youtube" , $this->youtube());
            $this->set("youtubeInput",true);
        }
        if(array_search('ARTICLE',$sourceArray,true) !== false){
            $this->set("article" , false);
            $this->set("articleInput",true);
        }else{

            $this->set("article" , $this->youtube());
            $this->set("articleInput",true);
        }

        /*
         * end here
         * */


        


        // $total_earn_from_interest_aud = $this->get_earn_stake_interest('AUD');

        // $total_earn_from_interest_aude = $this->get_earn_stake_interest('AUDE');

        // $total_earn_from_interest_audb = $this->get_earn_stake_interest('AUDB');

        $per = $this->get_per_day_percentage();



        $total_earn_from_interest_aud = $this->UserStake->getTotalIntrestInDollars($this->Auth->user("id"),$per,'AUD');//get active stake interest

        $total_earn_from_interest_aude = $this->UserStake->getTotalIntrestInDollars($this->Auth->user("id"),$per,'AUDE');//get active stake interest


        $total_earn_from_interest_audb = $this->UserStake->getTotalIntrestInDollars($this->Auth->user("id"),$per,'AUDB');//get active stake interest


        $total_earn_from_interest_aud_complete = $this->get_complete_stake_interest($this->Auth->user("id"),$per,'AUD');//get active stake interest

        $total_earn_from_interest_aude_complete = $this->get_complete_stake_interest($this->Auth->user("id"),$per,'AUDE');//get active stake interest

         

        $total_earn_from_interest_audb_complete = $this->get_complete_stake_interest($this->Auth->user("id"),$per,'AUDB');//get active stake interest

        $ref_commission = $user_helper->getReferralComissionTokens($this->Auth->user('id'),$returnArray = false,$approved = true);

        $stake_ref_comm_aud     =   $user_helper->getReferralStakedTokens($this->Auth->user("id"),$returnArray = false,'aud') + $ref_commission;//newly added done by pushpa madam



         $stake_ref_comm_aude     =   $user_helper->getReferralStakedTokens($this->Auth->user("id"),$returnArray = false,'aude') + $ref_commission;//newly added done by pushpa madam
         $stake_ref_comm_audb     =   $user_helper->getReferralStakedTokens($this->Auth->user("id"),'audb') + $ref_commission;//newly added done by pushpa madam



         $referral_commison_aud = $user_helper->getReferralCommsionStakedTokens($this->Auth->user("id"),'aud');//newly added done by pushpa madam



         $referral_commison_aude = $user_helper->getReferralCommsionStakedTokens($this->Auth->user("id"),'aude');//newly added done by pushpa madam

         // echo $referral_commison_aude;die;

         $referral_commison_audb = $user_helper->getReferralCommsionStakedTokens($this->Auth->user("id"),'audb');//newly added done by pushpa madam



        // $total_aud_interest = $total_earn_from_interest_aud+$total_earn_from_interest_aud_complete;
        $total_aud_interest = $total_earn_from_interest_aud_complete;
        // $total_aude_interest = $total_earn_from_interest_aude+$total_earn_from_interest_aude_complete;
        $total_aude_interest = $total_earn_from_interest_aude_complete;
        // $total_audb_interest = $total_earn_from_interest_audb+$total_earn_from_interest_audb_complete;
        $total_audb_interest = $total_earn_from_interest_audb_complete;


        // commision on purchase token

        $tradezy_vendor_passive_details = $this->get_tradezy_vendor_passive_details($this->Auth->user("id"),$this->Auth->user("email"));

        
        $is_user_tradezy_vendor = $this->Currency->check_user_is_tradezy_vendor($this->Auth->user("email"));


        $client_shipping_fee = 0;
        if($this->Auth->user("email") == 'peter@aussiedigital.io'){
            $client_shipping_fee = $user_helper->getTradezyOrderShippingFee();
            if($client_shipping_fee < 0){
                $client_shipping_fee = 0;
            }   
        }

        $login_email = $this->Auth->user("email");
        $chatezy_transfer_token_rcv_audb = $user_helper->getChatezyTransferTokensForReceiver('audb',$login_email);
        $chatezy_transfer_token_sender_audb = $user_helper->getChatezyTransferTokensForSender('audb',$login_email);


        $chatezy_transfer_token_rcv_aude = $user_helper->getChatezyTransferTokensForReceiver('aude',$login_email);
        $chatezy_transfer_token_sender_aude = $user_helper->getChatezyTransferTokensForSender('aude',$login_email);

        $chatezy_transfer_token_rcv_aud = $user_helper->getChatezyTransferTokensForReceiver('aud',$login_email);
        $chatezy_transfer_token_sender_aud = $user_helper->getChatezyTransferTokensForSender('aud',$login_email);

        // $register_date = date('Y-m-d',strtotime($userdetail->created));

        // if($userdetail->percent_aud_status == "Y"){

            $chatezy_transfer_token_rcv_audb = $chatezy_transfer_token_rcv_audb + $user_helper->getChatezyTransferTokensForReceiverVesting('audb',$login_email);
            $chatezy_transfer_token_sender_audb = $chatezy_transfer_token_sender_audb + $user_helper->getChatezyTransferTokensForSenderVesting('audb',$login_email);


            $chatezy_transfer_token_rcv_aude = $chatezy_transfer_token_rcv_aude + $user_helper->getChatezyTransferTokensForReceiverVesting('aude',$login_email);
            $chatezy_transfer_token_sender_aude = $chatezy_transfer_token_sender_aude + $user_helper->getChatezyTransferTokensForSenderVesting('aude',$login_email);


            $chatezy_transfer_token_rcv_aud = $chatezy_transfer_token_rcv_aud + $user_helper->getChatezyTransferTokensForReceiverVesting('aud',$login_email);
            $chatezy_transfer_token_sender_aud = $chatezy_transfer_token_sender_aud + $user_helper->getChatezyTransferTokensForSenderVesting('aud',$login_email);

        // }

            $chatezy_transfer_token_sender_aud = $user_helper->getChatezyTransferTokensForSenderTotal('aud',$login_email);
            $chatezy_transfer_token_sender_aude = $user_helper->getChatezyTransferTokensForSenderTotal('aude',$login_email);
            $chatezy_transfer_token_sender_audb = $user_helper->getChatezyTransferTokensForSenderTotal('audb',$login_email);

            $chatezy_transfer_token_rcv_aud = $user_helper->getChatezyTransferTokensForReceiverTotal('aud',$login_email);
            $chatezy_transfer_token_rcv_aude = $user_helper->getChatezyTransferTokensForReceiverTotal('aude',$login_email);
            $chatezy_transfer_token_rcv_audb = $user_helper->getChatezyTransferTokensForReceiverTotal('audb',$login_email);
        
        

        $this->set("submitButton",$superDropForm);
        $this->set("superDropFormData",$results);
        $this->set("userdetail" , $userdetail);
        $this->set("usersocial" , $usersocial);
        $this->set("tradezy_vendor_passive_details" , $tradezy_vendor_passive_details);
        $this->set("is_user_tradezy_vendor" , $is_user_tradezy_vendor);
        $this->set("client_shipping_fee" , $client_shipping_fee);
        $this->set("chatezy_transfer_token_rcv_audb" , $chatezy_transfer_token_rcv_audb);
        $this->set("chatezy_transfer_token_sender_audb" , $chatezy_transfer_token_sender_audb);
        $this->set("chatezy_transfer_token_rcv_aude" , $chatezy_transfer_token_rcv_aude);
        $this->set("chatezy_transfer_token_sender_aude" , $chatezy_transfer_token_sender_aude);
        $this->set("chatezy_transfer_token_rcv_aud" , $chatezy_transfer_token_rcv_aud);
        $this->set("chatezy_transfer_token_sender_aud" , $chatezy_transfer_token_sender_aud);
        $this->set("client_email" , $this->Auth->user("email"));




        $this->set("active_tokens", $this->activeTokens());
        $this->set("active_tokens_aude", $this->activeTokensAUDE());
        $this->set("active_tokens_audb", $this->activeTokensAUDB());
        $this->set("passive_tokens", $this->passiveTokens());
        $this->set("passive_tokens_aude", $this->passiveTokensAUDE());
        $this->set("passive_tokens_audb", $this->passiveTokensAUDB());
        $this->set("ref_commision", $ref_commission);
        $this->set("referral_commison_aud", number_format((float)$referral_commison_aud, 2, '.', ''));
        $this->set("referral_commison_aude", number_format((float)$referral_commison_aude, 2, '.', ''));
        $this->set("referral_commison_audb", number_format((float)$referral_commison_audb, 2, '.', ''));
        $this->set("earn_aud", number_format((float)$total_aud_interest, 2, '.', ''));
        $this->set("earn_aude", number_format((float)$total_aude_interest, 2, '.', ''));
        $this->set("earn_audb", number_format((float)$total_audb_interest, 2, '.', ''));
        $this->set("tradedo_percent_token_aud_separate", $userdetail->tradedo_percent_token_aud_separate);
        $this->set("tradedo_percent_token_aude_separate", $userdetail->tradedo_percent_token_aude_separate);
        $this->set("tradedo_percent_token_audb_separate", $userdetail->tradedo_percent_token_audb_separate);



    }


    protected function get_tradezy_vendor_passive_details($user_id,$email){

        $vendor_tradezy_passive = 0;
        $vendor_tradezy_passive_unapproved = 0;
        $query_approved = TableRegistry::get('tradezy_vendor_passive_details')->find()->where(['email' => $email,'order_status' => '1']);
        $tradezy_tokens_approved = $query_approved->select(['aud_tokens' => $query_approved->func()->sum('aud_tokens')])->first()->toArray();


        // $query_unapproved = TableRegistry::get('tradezy_vendor_passive_details')->find()->where(['email' => $email,'order_status' => '0']);
        // $tradezy_tokens_unapproved = $query_unapproved->select(['aud_tokens' => $query_unapproved->func()->sum('aud_tokens')])->first()->toArray();

        // echo "<pre>";
        // print_r($tradezy_tokens_approved);
        // echo "<pre>";
        // print_r($tradezy_tokens_unapproved);
        // die;

        if(!empty($tradezy_tokens_approved['aud_tokens'])){
            $vendor_tradezy_passive = (float)$tradezy_tokens_approved['aud_tokens'];
        }else{
            $vendor_tradezy_passive = (float)0;
        }
        
        if(!empty($tradezy_tokens_unapproved['aud_tokens'])){
            $vendor_tradezy_passive_unapproved = (float)$tradezy_tokens_unapproved['aud_tokens'];
        }else{
            $vendor_tradezy_passive_unapproved = (float)0;
        }



        if($vendor_tradezy_passive == 0){
            return 0;
        }else{
            return abs($vendor_tradezy_passive - $vendor_tradezy_passive_unapproved);
        }

        

    }


    private function get_complete_stake_interest($user_id,$percentage,$coin_type){

            $options    =   array();
            if($user_id){
                $options['conditions'] = ['UserStake.user_id' => $user_id,'UserStake.coin_type' => $coin_type,'UserStake.is_deleted' => 0,'UserStake.status' => 0];
            }

            $orderByColumn = "UserStake.id";
            $dir = "DESC";


            $UserStakeCount = $this->UserStake->find();
            if($user_id){
                //$UserStakeCount->where(['UserStake.user_id' => $user_id]);
                $UserStakeCount->where(['UserStake.user_id' => $user_id,'UserStake.coin_type' => $coin_type]);
            }

            $data['recordsTotal']       =   $UserStakeCount->count();
            $data['recordsFiltered']    =   $UserStakeCount->count();

            // print_r($options);die;

            $stakes = $UserStakeCount->find('all',$options)
                ->select(
                    ['created_date' => $UserStakeCount->func()->date_format([
                        'UserStake.created' => 'identifier',
                        "'%m-%d-%Y'" => 'literal'
                    ]),
                        'mature_date' => $UserStakeCount->func()->date_format([
                            'UserStake.maturity_date' => 'identifier',
                            "'%m-%d-%Y'" => 'literal'
                        ]),
                        'tokens','status',
                        'current_value' => "UserStake.tokens+(DATEDIFF(NOW(),UserStake.created)*UserStake.tokens*$percentage)",
                        'total_value' => '(CASE WHEN NOW() >= UserStake.maturity_date THEN UserStake.tokens+UserStake.mature_intrest ELSE "-" END)',
                        'duration','mature_intrest'
                    ])->contain('Users');

            $data["data"] = $stakes;
            $arrs = [];

            foreach($data["data"] as $stake){

               

                // if($stake['total_value'] != '-') {

                    // $data = number_format((float)$stake['mature_intrest'], 2, '.', '') * 0.01;
                    $data = number_format((float)$stake['mature_intrest'], 2, '.', '');
                    $complete_stake += '$' + number_format($data, 2, '.', '');

                // }

            }

            // echo $complete_stake;die;

            return $complete_stake;


    }


    private function get_per_day_percentage(){

         $this->loadModel("Settings");
        $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
        if(!empty($defaultSetting)){
            $setting = json_decode($defaultSetting->setting_value);
            if(isset($setting->aud_percentage)){
                $monthlyPercentage  = $setting->aud_percentage;
            }else{
                $monthlyPercentage = 10;
            }
        }else{
                $monthlyPercentage = 10;
        }

        $perDayPercentage = $monthlyPercentage/30;

        return $perDayPercentage;

    }


    private function get_earn_stake_interest($token_type = ''){

        $this->loadModel("Settings");
        $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
        if(!empty($defaultSetting)){
            $setting = json_decode($defaultSetting->setting_value);
            if(isset($setting->aud_percentage)){
                $monthlyPercentage  = $setting->aud_percentage;
            }else{
                $monthlyPercentage = 10;
            }
        }else{
                $monthlyPercentage = 10;
        }

        $perDayPercentage = $monthlyPercentage/30;



        $this->loadModel('UserStake');
        $UserStakeCount = $this->UserStake->find();
        $user_id = $this->Auth->user('id');
       

        $options    =   array();
        if($user_id){
            $options['conditions'] = ['UserStake.user_id' => $user_id,'UserStake.coin_type' => $token_type];
        }

        $options['order'] = ['UserStake.id' => 'DESC'];

        // pr($options);die;

         $stakes = $UserStakeCount->find('all',$options)
                ->select(
                    ['created_date' => $UserStakeCount->func()->date_format([
                        'UserStake.created' => 'identifier',
                        "'%m-%d-%Y'" => 'literal'
                    ]),
                        'mature_date' => $UserStakeCount->func()->date_format([
                            'UserStake.maturity_date' => 'identifier',
                            "'%m-%d-%Y'" => 'literal'
                        ]),
                        'tokens','status',
                        // 'total_value' => '(CASE WHEN NOW() >= UserStake.maturity_date THEN UserStake.tokens+UserStake.mature_intrest ELSE "-" END)',
                        'total_value' => 'UserStake.tokens+UserStake.mature_intrest',
                        'duration','mature_intrest'
                    ])->contain('Users');



            $earn = 0;
            foreach($stakes as $stake){
                if($stake->total_value != '-') {
                    $earn += '$' + number_format((float)$stake->mature_intrest,2,'.','');
                }
                       
            }

            $user_helper = new UserHelper(new \Cake\View\View());

            // pr($user_id);die;

            $ref_commission = $user_helper->getReferralComissionTokens($this->Auth->user('id'),$returnArray = false,$approved = true);
            // $ref_commission = $user_helper->getEarnedTokensFromRefferal($this->Auth->user('id'),$returnArray = false);
            // pr($ref_commission);die;
            // if($token_type == 'AUDE')
            //     return $earn+$ref_commission;
            // else
                return $earn+$ref_commission;

    }



    private function passiveTokens()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        // return  abs($user->passive_stake + $user->account_to_passive - $user->tradedo_transfer_token_aud);
        return  $user->passive_stake;
    }

    private function passiveTokensAUDE()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        // return  abs($user->passive_stake_aude + $user->account_to_passive_aude - $user->tradedo_transfer_token_aude);
        return  $user->passive_stake_aude;
    }

    private function passiveTokensAUDB()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        // return  abs($user->passive_stake_audb + $user->account_to_passive_audb - $user->tradedo_transfer_token_audb);
        return  $user->passive_stake_audb;
    }

    private function activeTokens()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        return  $user->active_stake;
    }

    private function activeTokensAUDE()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        return  $user->active_stake_aude;
    }

    private function activeTokensAUDB()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        return  $user->active_stake_audb;
    }


    public function saveNetwork(){
        $this->loadModel("Users");
        $this->loadModel("UserSocialShare");

        if ($this->request->is('post')) {
            $validate = true;

           /*  if(!empty($this->request->data['personal_wallet'])){
               $validate_address = $this->isAddress($this->request->data['personal_wallet']);
               if(!$validate_address){
                   $validate = false;
                   $this->Flash->error("Enter correct wallet address.");

               }
             }*/
            if($validate){
                $entity = $this->UserSocialShare->find()->where(['user_id'=>$this->Auth->user("id")])->first();
                if(empty($entity)){
                    $this->Flash->error("Sorry! New entries are not allowed.");
                    return $this->redirect('/user/dashboard');

                    $entity = $this->UserSocialShare->newEntity();
                }


                $entity->set('user_id', $this->Auth->user("id"));

                if(!empty($this->request->data['personal_wallet']))
                    $entity->set('personal_wallet',strlen($this->request->data['personal_wallet']) ? trim($this->request->data['personal_wallet']) : NULL);

                if(!empty($this->request->data['bitcointalk']))
                    $entity->set('bitcointalk', strlen($this->request->data['bitcointalk']) > 0 ? trim($this->request->data['bitcointalk']) : NUll);

                if(!empty($this->request->data['telegram_username']))
                    $entity->set('telegram_username', strlen($this->request->data['telegram_username']) > 0 ? trim($this->request->data['telegram_username']) : NUll);

                if(!empty($this->request->data['telegram_group']))
                    $entity->set('telegram_group', strlen($this->request->data['telegram_group']) > 0 ? trim($this->request->data['telegram_group']) : NUll);

                if(!empty($this->request->data['twitter']))
                    $entity->set('twitter', strlen($this->request->data['twitter']) > 0 ? trim($this->request->data['twitter']) : NUll);

                if(!empty($this->request->data['facebook']))
                    $entity->set('facebook', strlen($this->request->data['facebook']) > 0 ? trim($this->request->data['facebook']) : NUll);

                if(!empty($this->request->data['instagram']))
                    $entity->set('instagram', strlen($this->request->data['instagram']) > 0 ? trim($this->request->data['instagram']) : NUll);

                if(!empty($this->request->data['linkedin']))
                    $entity->set('linkedin', strlen($this->request->data['linkedin']) > 0 ? trim($this->request->data['linkedin']) : NUll);

                if(!empty($this->request->data['sharing_embed_code']))
                    $entity->set('sharing_embed_code', strlen($this->request->data['sharing_embed_code']) > 0 ? trim($this->request->data['sharing_embed_code']) : NUll);

                if(!empty($this->request->data['medium']))
                    $entity->set('medium', strlen($this->request->data['medium']) > 0 ? trim($this->request->data['medium']) : NUll);

                if(!empty($this->request->data['blogger']))
                    $entity->set('blogger', strlen($this->request->data['blogger']) > 0 ? trim($this->request->data['blogger']) : NUll);

                if(!empty($this->request->data['video_for_us']))
                    $entity->set('video_for_us', strlen($this->request->data['video_for_us']) > 0 ? trim($this->request->data['video_for_us']) : NUll);

                $entity->set('form_submitted_at', date('Y-m-d H:i:s'));

                if ($this->UserSocialShare->save($entity)) {
                    $this->Flash->greatSuccess("Your information update successfully.");
                } else {
                    $this->Flash->error("Some error occurr, please try later");
                }
            }
        }
        $this->redirect("/user/dashboard");

    }

      /**
     * Checks if the given string is a checksummed address
     *
     * @param String $address the given HEX adress
     * @return Boolean
    */
    function isChecksumAddress($address) {
        // Check each case
        $address = str_replace('0x','',$address);
        $addressHash = hash('sha3-256',strtolower($address));
        $addressArray=str_split($address);
        $addressHashArray=str_split($addressHash);
        for($i = 0; $i < 40; $i++ ) {
            // The nth letter should be uppercase if the nth digit of casemap is 1
            if ((intval($addressHashArray[$i], 16) > 7 && strtoupper($addressArray[$i]) !== $addressArray[$i]) || (intval($addressHashArray[$i], 16) <= 7 && strtolower($addressArray[$i]) !== $addressArray[$i])) {
                return false;
            }
        }

        return true;
    }

    /**
     * Checks if the given string is an address
     *
     * @param String $address the given HEX adress
     * @return Boolean
    */
    function isAddress($address) {
        if (!preg_match('/^(0x)?[0-9a-f]{40}$/i',$address)) {
            // Check if it has the basic requirements of an address
            return false;
        } elseif (preg_match('/^(0x)?[0-9a-f]{40}$/',$address) || preg_match('/^(0x)?[0-9A-F]{40}$/',$address)) {
            // If it's all small caps or all all caps, return true
            return true;
        } else {
            // Otherwise check each case
            return $this->isChecksumAddress($address);
        }
    }

    public function updateLink()
    {
        $this->loadModel("SuperdropData");
        if(!empty($this->request->getData("update_id")))
            $record = $this->SuperdropData->find()->where(["id" => $this->request->getData("update_id")])->first();
        else
            $record = $this->SuperdropData->newEntity();
        $fb = $this->request->getData("facebook");
        $twitter = $this->request->getData("twitter");
        $reddit = $this->request->getData("redit");
        $youtube = $this->request->getData("youtube");
        $linkedIn =$this->request->getData("linkedIn");
        $article = $this->request->getData("article");
        $twitter_audit = $this->request->getData("twitter_audit");

        $record->user_id = $this->Auth->user('id');

        if(!empty($fb) and is_array($fb)){
            $record->facebook = implode(',',$fb);
        }
        if(!empty($linkedIn) and is_array($linkedIn)){
            $record->linkedin = implode(',',$linkedIn);
        }
        if(!empty($youtube) and is_array($youtube)){
            $record->youtube = implode(',',$youtube);
        }
        if(!empty($reddit) and is_array($reddit)){
            $record->reddit = implode(',',$reddit);
        }
        if(!empty($twitter) and is_array($twitter)){
            $record->twitter = implode(',',$twitter);
        }
        if(!empty($article) and is_array($article)){
            $record->article = implode(',',$article);
        }
        if(!empty($twitter_audit)){
            $record->twitter_audit = $twitter_audit;
        }
        if($this->SuperdropData->save($record)){
            $this->Flash->success("Successfully updated");
        }else{
            $this->Flash->error("Sorry! Please try again.");
        }

        return $this->redirect('user/dashboard');
    }

}
