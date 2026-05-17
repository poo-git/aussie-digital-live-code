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
       


        if($this->request->is('post')){

            $token_type = $this->request->data(['token_type']);

            $fields = ['claim_status_tradedo_aud' => 'Y'];
            
            if($token_type == 'aude'){
                $fields = ['claim_status_tradedo_aude' => 'Y'];
            }else if($token_type == 'audb'){
                $fields = ['claim_status_tradedo_audb' => 'Y'];
            }

            
            
            $this->Users->updateAll($fields, ['id' => $id]);

        }

        $timer_for_aud_quarter1 = "00 DAYS : 00 HRS : 00 MIN";
        $timer_for_aaude_quarter1 = "00 DAYS : 00 HRS : 00 MIN";
        $timer_for_audb_quarter1 = "00 DAYS : 00 HRS : 00 MIN";

        $timer_for_aud = "00 DAYS : 00 HRS : 00 MIN";
        $timer_for_aaude = "00 DAYS : 00 HRS : 00 MIN";
        $timer_for_audb = "00 DAYS : 00 HRS : 00 MIN";

        
        // 90 % of passive tokens
        $locked_token_aud = number_format($user->tradedo_percent_token_aud,2); 
        $locked_token_aude = number_format($user->tradedo_percent_token_aude,2);
        $locked_token_audb = number_format($user->tradedo_percent_token_audb,2);


        //10 % value of 90 % token for quater 2
        $transfer_from_tradedo_aud_q2  = number_format($user->tradedo_percent_token_aud*10/100,2);

        $transfer_from_tradedo_aude_q2  = number_format($user->tradedo_percent_token_aude*10/100,2);

        $transfer_from_tradedo_audb_q2  = number_format($user->tradedo_percent_token_audb*10/100,2);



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
        $this->set('timer_for_aaude_quarter1',$timer_for_aaude_quarter1);
        $this->set('timer_for_audb_quarter1',$timer_for_audb_quarter1);

        $this->set('msg_for_no_tradedo_aud',$msg_for_no_tradedo_aud);
        $this->set('msg_for_no_tradedo_aude',$msg_for_no_tradedo_aude);
        $this->set('msg_for_no_tradedo_audb',$msg_for_no_tradedo_audb);
        $this->set('user',$user);
        $this->set('register_date',$register_date);
        
    }
}