<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Mailer\Email;
use Cake\ORM\TableRegistry;
use Cake\Routing\Router;
use Cake\Utility\Security;
use Cake\Utility\Text;
use Cake\I18n\Date;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Core\Configure;
use App\View\Helper\UserHelper;
use Cake\Controller\Component\RequestHandlerComponent;
class TradedoController extends UserController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        // $this->Auth->allow(['claimTokenTradedo']);
    }

    public function initialize() {
        parent::initialize();
        $this->loadComponent('Currency');
        $this->loadModel('UserMint');
        $this->loadModel('StakeDuration');
        $this->loadModel('UserStake');
        $this->loadModel('UserStakeClaim');
        $this->loadModel('Users');


    }


    /**
     * function to get the maturity amount as per number of days given
     * @param integer total tokens invested
     * @param integer number of days
     * @param float   rate of intrest
     * @return integer   Maturity ammont
     */

    public function claimTokenTradedo(){

        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        $register_date = date('Y-m-d',strtotime($user->created));
        $current_date = date('Y-m-d H:i:s');
        $quarter_date = date('Y-m-d H:i:s', strtotime('2024-01-25 08:59:59'. ' + 90 days')); 

        $this->loadModel('UserStake');
       


        if($this->request->is('post')){

            // echo "<pre>";
            // print_r($this->request->data());
            // die;

            $token_type = $this->request->data(['token_type']);

            

            $q1_passive_wallet_update = $user->passive_stake;//q1 passive wallet

            $locked_token_aud_update = $user->tradedo_percent_token_aud; //q1 locked amount

            $q2_amount  = $user->tradedo_percent_token_aud*10/100;//ye amount 1st quarter ka 90% locked ka 10 % hai jo q2 me dikhta hai


            $after_q2_claim_locked_token = $locked_token_aud_update - $q2_amount;



            $after_q2_claim_passive_token = $q1_passive_wallet_update + $q2_amount;

            // echo $q1_passive_wallet_update;
            // echo "<pre>";
            // echo $q2_amount;
            // echo "<pre>";
            // echo $after_q2_claim_passive_token;
            // die;

            $passive_stake_ten_perecnt = $after_q2_claim_locked_token*10/100;

            $tradedo_percent_token_aud_separate = $after_q2_claim_passive_token - $passive_stake_ten_perecnt;

            // $fields = ['claim_status_tradedo_aud' => 'Y','passive_stake' => $after_q2_claim_passive_token,'tradedo_percent_token_aud' => $after_q2_claim_locked_token,'after_transfer_tradedo_per_aud' => $after_q2_claim_passive_token,'tradedo_percent_token_aud_separate' => $after_q2_claim_locked_token];

           

            $fields = ['claim_status_tradedo_aud' => 'Y','claimed_token_aud' => $q2_amount];

            $fields_q3 = ['claim_status_tradedo_aud_q3' => 'Y','claimed_token_aud_q3' => $this->request->data(['amount_aud'])];


            // echo "<pre>";
            // print_r($fields);
            // die;
        
            if($token_type == 'aude'){

                $q1_passive_wallet_update_aude = $user->passive_stake_aude;//q1 passive wallet

                $locked_token_aude_update = $user->tradedo_percent_token_aude; //q1 locked amount

                $q2_amount_aude  = $user->tradedo_percent_token_aude*10/100;//ye amount 1st quarter ka 90% locked ka 10 % hai jo q2 me dikhta hai


                $after_q2_claim_locked_token_aude = $locked_token_aude_update - $q2_amount_aude;



                $after_q2_claim_passive_token_aude = $q1_passive_wallet_update_aude + $q2_amount_aude;

                $passive_stake_ten_perecnt_aude = $after_q2_claim_locked_token_aude*10/100;

                $tradedo_percent_token_aude_separate = $after_q2_claim_passive_token_aude - $passive_stake_ten_perecnt_aude;

                // $fields = ['claim_status_tradedo_aude' => 'Y','passive_stake_aude' => $after_q2_claim_passive_token_aude,'tradedo_percent_token_aude' => $after_q2_claim_locked_token_aude,'after_transfer_tradedo_per_aude' => $after_q2_claim_passive_token_aude,'tradedo_percent_token_aude_separate' => $after_q2_claim_locked_token_aude];

                $fields = ['claim_status_tradedo_aude' => 'Y','claimed_token_aude' => $q2_amount_aude];

                $fields_q3 = ['claim_status_tradedo_aude_q3' => 'Y','claimed_token_aude_q3' => $this->request->data(['amount_aude'])];

            }else if($token_type == 'audb'){
                

                $q1_passive_wallet_update_audb = $user->passive_stake_audb;//q1 passive wallet

                $locked_token_audb_update = $user->tradedo_percent_token_audb; //q1 locked amount

                $q2_amount_audb  = $user->tradedo_percent_token_audb*10/100;//ye amount 1st quarter ka 90% locked ka 10 % hai jo q2 me dikhta hai


                $after_q2_claim_locked_token_audb = $locked_token_audb_update - $q2_amount_audb;



                $after_q2_claim_passive_token_audb = $q1_passive_wallet_update_audb + $q2_amount_audb;

                $passive_stake_ten_perecnt_audb = $after_q2_claim_locked_token_audb*10/100;

                $tradedo_percent_token_audb_separate = $after_q2_claim_passive_token_audb - $passive_stake_ten_perecnt_audb;

                // $fields = ['claim_status_tradedo_audb' => 'Y','passive_stake_audb' => $after_q2_claim_passive_token_audb,'tradedo_percent_token_audb' => $after_q2_claim_locked_token_audb,'after_transfer_tradedo_per_audb' => $after_q2_claim_passive_token_audb,'tradedo_percent_token_audb_separate' => $after_q2_claim_locked_token_audb];

                
                $fields = ['claim_status_tradedo_audb' => 'Y','claimed_token_audb' => $q2_amount_audb];

                $fields_q3 = ['claim_status_tradedo_audb_q3' => 'Y','claimed_token_audb_q3' => $this->request->data(['amount_audb'])];

            }

            

           
            // echo "<pre>";
            // print_r($fields_q3);
            // die;
            
            if($this->request->data(['q_type']) == 'q3'){
                $this->Users->updateAll($fields_q3, ['id' => $user_id]);
            }else{
                $this->Users->updateAll($fields, ['id' => $user_id]);
            }
            

            $this->UserStake->update_user_stake_for_vesting($user_id,$token_type);


            $this->Flash->success($this->request->data(['amount_'.$token_type]). ' '. strtoupper($token_type)." Token has been claimed successfully and added into your passive wallet balance.");
            if($token_type == 'aude' || $token_type == 'audb'){
                $this->redirect('user/claim-token-tradedo?token='.$token_type);
            }else{
                $this->redirect('user/claim-token-tradedo');
            }

        }

        $timer_for_aud_quarter1 = "00 DAYS : 00 HRS : 00 MIN";
        $timer_for_aude_quarter1 = "00 DAYS : 00 HRS : 00 MIN";
        $timer_for_audb_quarter1 = "00 DAYS : 00 HRS : 00 MIN";

        $timer_for_aud = "00 DAYS : 00 HRS : 00 MIN";
        $timer_for_aude = "00 DAYS : 00 HRS : 00 MIN";
        $timer_for_audb = "00 DAYS : 00 HRS : 00 MIN";

        
        // 90 % of passive tokens
        $locked_token_aud = number_format($user->tradedo_percent_token_aud,2); 
        $locked_token_aude = number_format($user->tradedo_percent_token_aude,2);
        $locked_token_audb = number_format($user->tradedo_percent_token_audb,2);


        // echo $locked_token_aud;die;

        //10 % value of 90 % token for quater 2
        $transfer_from_tradedo_aud_q2  = number_format($user->tradedo_percent_token_aud*10/100,2);

        $transfer_from_tradedo_aude_q2  = number_format($user->tradedo_percent_token_aude*10/100,2);

        $transfer_from_tradedo_audb_q2  = number_format($user->tradedo_percent_token_audb*10/100,2);



        //10 % value of 90 % token for quater 2
        $transfer_from_tradedo_aud_q3  = number_format(($user->tradedo_percent_token_aud - $transfer_from_tradedo_aud_q2)*10/100,2);

        // echo $transfer_from_tradedo_aud_q3;die;


        $transfer_from_tradedo_aude_q3  = number_format(($user->tradedo_percent_token_aude - $transfer_from_tradedo_aude_q2)*10/100,2);

        $transfer_from_tradedo_audb_q3  = number_format(($user->tradedo_percent_token_audb - $transfer_from_tradedo_audb_q3)*10/100,2);


        //10 % value of 90 % token for quater 2
        $transfer_from_tradedo_aud_q4  = number_format(($user->tradedo_percent_token_aud - $transfer_from_tradedo_aud_q3)*10/100,2);

        // echo $transfer_from_tradedo_aud_q3;die;


        $transfer_from_tradedo_aude_q4  = number_format(($user->tradedo_percent_token_aude - $transfer_from_tradedo_aude_q3)*10/100,2);

        $transfer_from_tradedo_audb_q4  = number_format(($user->tradedo_percent_token_audb - $transfer_from_tradedo_audb_q3)*10/100,2);



        $msg_for_no_tradedo_aud = '';
        $msg_for_no_tradedo_aude = '';
        $msg_for_no_tradedo_audb = '';



            ##days difference for AUD token
            $start_datetime_aud = new \DateTime(date('Y-m-d H:i:s',strtotime($quarter_date))); 
            $diff_aud = $start_datetime_aud->diff(new \DateTime($current_date));

            // if($diff_aud->days > 0){
            //     $timer_for_aud = $diff_aud->days . " DAYS : " . $diff_aud->h . " HRS : " . $diff_aud->i . " MIN";
            // }else{
            //     $timer_for_aud = 0;
            // }

            $timer_for_aud = date('Y, m, d H:i:s', strtotime($quarter_date));
            // echo $timer_for_aud;die;

  

            ##days difference for AUDE token
            $start_datetime_aude = new \DateTime(date('Y-m-d H:i:s',strtotime($quarter_date))); 
            $diff_aude = $start_datetime_aude->diff(new \DateTime($current_date));

            // if($diff_aude->days > 0){
            //     $timer_for_aude = $diff_aude->days . " DAYS : " . $diff_aude->h . " HRS : " . $diff_aude->i . " MIN";
            // }else{
            //     $timer_for_aude = 0;
            // }

            $timer_for_aude = date('Y, m, d H:i:s', strtotime($quarter_date));
            // echo $timer_for_aude;die;

            ##days difference for AUDB token
            $start_datetime_audb = new \DateTime(date('Y-m-d H:i:s',strtotime($quarter_date))); 
            $diff_audb = $start_datetime_audb->diff(new \DateTime($current_date));

            $timer_for_audb = date('Y, m, d H:i:s', strtotime($quarter_date));

            // if($diff_audb > 0){
            //     $timer_for_audb = $diff_audb->days . " DAYS : " . $diff_audb->h . " HRS : " . $diff_audb->i . " MIN";
            // }else{
            //     $timer_for_aud = 0;
            // }

       

        


        $disabled_aud = '';
        $disabled_aude = '';
        $disabled_audb = '';
        if($user->claim_status_tradedo_aud == 'Y'){
            $disabled_aud = 'disabled';
        }

        if($user->claim_status_tradedo_aude == 'Y'){
            $disabled_aude = 'disabled';
        }

        if($user->claim_status_tradedo_audb == 'Y'){
            $disabled_audb = 'disabled';
        }


        $q1_amount_aud = $user->q1_aud_token;
        $q2_amount_aud = $user->q2_aud_token;
        $q3_amount_aud = $user->q3_aud_token;
        $q4_amount_aud = $user->q4_aud_token;


        $q1_amount_aude = $user->q1_aude_token;
        $q2_amount_aude = $user->q2_aude_token;
        $q3_amount_aude = $user->q3_aude_token;
        $q4_amount_aude = $user->q4_aude_token;


        $q1_amount_audb = $user->q1_audb_token;
        $q2_amount_audb = $user->q2_audb_token;
        $q3_amount_audb = $user->q3_audb_token;
        $q4_amount_audb = $user->q4_audb_token;

        
        $this->set("transfer_from_tradedo_aud",$locked_token_aud);
        $this->set("transfer_from_tradedo_aude",$locked_token_aude);
        $this->set("transfer_from_tradedo_audb",$locked_token_audb);

        $this->set("transfer_from_tradedo_aud_q2",$transfer_from_tradedo_aud_q2);
        $this->set("transfer_from_tradedo_aude_q2",$transfer_from_tradedo_aude_q2);
        $this->set("transfer_from_tradedo_audb_q2",$transfer_from_tradedo_audb_q2);

        // <p>TIME LEFT:00 DAYS : 00HRS : 00MIN</p>

        $this->set('timer_for_aud',$timer_for_aud);
        $this->set('timer_for_aude',$timer_for_aude);
        $this->set('timer_for_audb',$timer_for_audb);

        $this->set('timer_for_aud_quarter1',$timer_for_aud_quarter1);
        $this->set('timer_for_aude_quarter1',$timer_for_aude_quarter1);
        $this->set('timer_for_audb_quarter1',$timer_for_audb_quarter1);

        $this->set('msg_for_no_tradedo_aud',$msg_for_no_tradedo_aud);
        $this->set('msg_for_no_tradedo_aude',$msg_for_no_tradedo_aude);
        $this->set('msg_for_no_tradedo_audb',$msg_for_no_tradedo_audb);
        $this->set('user',$user);
        $this->set('register_date',$register_date);
        $this->set('transfer_from_tradedo_aud_q3',$transfer_from_tradedo_aud_q3);
        $this->set('transfer_from_tradedo_aude_q3',$transfer_from_tradedo_aude_q3);
        $this->set('transfer_from_tradedo_audb_q3',$transfer_from_tradedo_audb_q3);

        $this->set('transfer_from_tradedo_aud_q4',$transfer_from_tradedo_aud_q4);
        $this->set('transfer_from_tradedo_aude_q4',$transfer_from_tradedo_aude_q4);
        $this->set('transfer_from_tradedo_audb_q4',$transfer_from_tradedo_audb_q4);

        $this->set('q1_amount_aud',$q1_amount_aud);
        $this->set('q2_amount_aud',$q2_amount_aud);
        $this->set('q3_amount_aud',$q3_amount_aud);
        $this->set('q4_amount_aud',$q4_amount_aud);

        $this->set('q1_amount_aude',$q1_amount_aude);
        $this->set('q2_amount_aude',$q2_amount_aude);
        $this->set('q3_amount_aude',$q3_amount_aude);
        $this->set('q4_amount_aude',$q4_amount_aude);

        $this->set('q1_amount_audb',$q1_amount_audb);
        $this->set('q2_amount_audb',$q2_amount_audb);
        $this->set('q3_amount_audb',$q3_amount_audb);
        $this->set('q4_amount_audb',$q4_amount_audb);
        
    }

    public function claimTokenTradedoHistory(){

        $claimDetail = $this->Users->get($this->Auth->user("id"));
        // echo "<pre>";
        // print_r($claimDetail);
        // die;
        $total_claimed_aud = 0;
        $total_claimed_aude = 0;
        $total_claimed_audb = 0;
        $total_returned_aud = 0;
        $total_returned_aude = 0;
        $total_returned_audb = 0;

        // Q1 claim sum tokens
        $total_claimed_aud = $claimDetail->q1_aud_token;
        $total_claimed_aude = $claimDetail->q1_aude_token;
        $total_claimed_audb = $claimDetail->q1_audb_token;

        // Q2 claim and return sum
        if($claimDetail->claim_status_tradedo_aud == 'Y'){
            $total_claimed_aud += $claimDetail->q2_aud_token;
        }

        if($claimDetail->claim_status_tradedo_aud == 'R'){
            $total_returned_aud = $claimDetail->q2_aud_token;
        }

        if($claimDetail->claim_status_tradedo_aude == 'Y'){
            $total_claimed_aude += $claimDetail->q2_aude_token;
        }

        if($claimDetail->claim_status_tradedo_aude == 'R'){
            $total_returned_aude = $claimDetail->q2_aude_token;
        }

        if($claimDetail->claim_status_tradedo_audb == 'Y'){
            $total_claimed_audb += $claimDetail->q2_audb_token;
        }

        if($claimDetail->claim_status_tradedo_audb == 'R'){
            $total_returned_audb = $claimDetail->q2_audb_token;
        }

        // Q3 claim and return sum
        if($claimDetail->claim_status_tradedo_aud_q3 == 'Y'){
            $total_claimed_aud += $claimDetail->q3_aud_token;
        }
        

        if($claimDetail->claim_status_tradedo_aud_q3 == 'R'){
            $total_returned_aud += $claimDetail->q3_aud_token;
        }

        if($claimDetail->claim_status_tradedo_aude_q3 == 'Y'){
            $total_claimed_aude += $claimDetail->q3_aude_token;
        }

        if($claimDetail->claim_status_tradedo_aude_q3 == 'R'){
            $total_returned_aude += $claimDetail->q3_aude_token;
        }

        if($claimDetail->claim_status_tradedo_audb_q3 == 'Y'){
            $total_claimed_audb += $claimDetail->q3_audb_token;
        }

        if($claimDetail->claim_status_tradedo_audb_q3 == 'R'){
            $total_returned_audb += $claimDetail->q3_audb_token;
        }



        $this->set("claimDetail",$claimDetail);
        $this->set("total_claimed_aud",$total_claimed_aud);
        $this->set("total_claimed_aude",$total_claimed_aude);
        $this->set("total_claimed_audb",$total_claimed_audb);

        $this->set("total_returned_aud",$total_returned_aud);
        $this->set("total_returned_aude",$total_returned_aude);
        $this->set("total_returned_audb",$total_returned_audb);


    }
}