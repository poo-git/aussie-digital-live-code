<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use App\View\Helper\UserHelper;
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;

class UserStakeTable extends Table {

    public function initialize(array $config) {
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new'
                ]
            ]
        ]);

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->loadHelper('UserHelper');
         $this->AudTransaction = TableRegistry::get('aud_transaction');
        $this->TradezyVendorPassiveDetails = TableRegistry::get('tradezy_vendor_passive_details');
        $this->TradezyOrderShippingFee = TableRegistry::get('tradezy_order_shipping_fee');
        
    }

    private function loadHelper($helper) {
        $this->$helper = new UserHelper(new \Cake\View\View());
    }

    /**
     * function to get list of all user stakes till date active or finished
     * @param integer limit for pagination
     * @param integer Offset for pagination
     * @param integer user if for which stake to be found   
     * @param bool    if true make list for admin with use join   
     * @return integer   
     */
    public function get_user_stake_history($limit=5, $offset=0, $user_id=null, $is_admin=false)
    {   
        $UserStakeCount = $this->find();
        if($user_id){
            $UserStakeCount->where(['UserStake.user_id' => $user_id]);
        }

        $data['recordsTotal']       =   $UserStakeCount->count();
        $data['recordsFiltered']    =   $UserStakeCount->count();

        $options    =   array();
        if($user_id){
            $options['conditions'] = ['UserStake.user_id' => $user_id];
        }
        $options['order'] = ['UserStake.created'=>'desc'];
        $options['limit'] = $limit;
        $options['offset'] = $offset;
        $stakes = $this->find('all',$options)->contain('Users');

        $i = $offset + 1;
        foreach ($stakes as $stake) {   
            //$maturity_date  =   date('d-m-y',strtotime('+'.$stake->duration.' days',strtotime($stake->created)));
            $maturity_date  =   date('d-m-y',strtotime($stake->maturity_date));
            $staked_tokens  =   $stake->tokens;
            $status         =   "<span class='completeBtn'>Completed</span>";
            $current_value  =   $this->calculateStakeCurrentValue($stake->tokens, $stake->created);
            $maturity_value  =   (float)$staked_tokens+$stake->mature_intrest;
            $mature_intrest  =   (float)$stake->mature_intrest;    
            if($stake->status){
                $status         =   "<span class='runningBtn'>Running...</span>";
                $current_value  =   (float)$staked_tokens + $current_value;
                $maturity_value =   (float)$staked_tokens + $mature_intrest;;
                //$mature_intrest =   '--';
            }

            if($is_admin){
                $data['data'][] = [$i,$stake->user->name ,date('d-m-y ',strtotime($stake->created)), $stake->tokens, $stake->duration, $maturity_date, $current_value, $maturity_value , $mature_intrest, $status];
            }else{
                $data['data'][] = [$i, date('d-m-y ',strtotime($stake->created)), $stake->tokens, $stake->duration, $maturity_date, $current_value, $maturity_value , $mature_intrest, $status];
            }

            $i++;
        }
        if(empty($data['data'])){
            $data['data'] = [];
        }

       return json_encode($data);
    }

    public function calculateStakeCurrentValue($staked_tokens,$created_at, $rate = 0.33){
        $today = date('Y-m-d');
        $created_at = date('Y-m-d', strtotime($created_at));
        $interval = date_diff(date_create($created_at),date_create($today));
        $days_diff = $interval->format('%a');

        return $staked_tokens * $days_diff * $rate / 100;

    }

    public function update_user_stake($user_id,$token_type = 'aud'){

        // $token_type = 'aude';

        $user   =   $this->Users->get($user_id);
        $register_date = date('Y-m-d',strtotime($user->created));
   

        $active_stake   =   $this->get_user_total_active_stake($user_id,$token_type);
// echo $active_stake;die;
        $passive_stake  =   $this->get_user_total_passive_stake($user_id,$token_type,$register_date);
        // echo $passive_stake;die;        
        
        // $chatezy_transfer_token_to_add_aud = $this->UserHelper->getChatezyTransferTokensForReceiver($token_type,$user->email);

        // $purchased_tokens   =   $this->UserHelper->getPurchasedTokens($user_id,$token_type);
        

        $conditions = array('id'=>$user_id);




        $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake);



        ##For vesting distribution 10 % update only in passive stake remain 90 % in vesting distribution
        // condition is when 10% not update means percent aud status is N 2024-01-25
        if($user->percent_aud_status == 'N' && $passive_stake > 0 && $register_date <= '2024-01-25') {

            $passive_stake_ten_perecnt = $passive_stake*10/100; //get the 10 % of total passive wallet
            $after_transfer_tradedo_per_aud = $passive_stake_ten_perecnt; //get the 10 % of total passive wallet
            $tradedo_percent_token_aud = $passive_stake - $passive_stake_ten_perecnt;//get remain 90% of total passive wallet
            $tradedo_percent_token_aud_separate = $passive_stake - $passive_stake_ten_perecnt;//get remain 90% of total passive wallet
            $percent_aud_status = 'Y';

            $q1_aud_token = $passive_stake_ten_perecnt;//suppose 5000 and 10% 500 locked 4500

            $q2_aud_token = $tradedo_percent_token_aud*10/100; //locked ka 10 % means 4500 ka 10 % = 450

            $q3_aud_token = ($tradedo_percent_token_aud - $q2_aud_token)*10/100;// (4500-450)*10/100 = 405

            $q4_aud_token = ($tradedo_percent_token_aud - $q3_aud_token)*10/100;// (4500-405)*10/100

            // echo $passive_stake;
            // echo "<pre>";
            // echo $q1_aud_token;
            // echo "<pre>";
            // echo $q2_aud_token;
            // echo "<pre>";
            // echo $q3_aud_token;
            // die;

            // echo $passive_stake;
            // echo "<pre>";
            // echo $passive_stake_ten_perecnt;
            // echo "<pre>";
            // echo $after_transfer_tradedo_per_aud;
            // echo "<pre>";
            // echo $tradedo_percent_token_aud;
            // die;

        


            if($token_type == 'aude')
                $fields = array('active_stake_aude'=>$active_stake,'passive_stake_aude'=>$passive_stake_ten_perecnt);
            elseif($token_type == 'audb')
                $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake_ten_perecnt);
            else
                $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake_ten_perecnt,'tradedo_percent_token_aud' => $tradedo_percent_token_aud,'percent_aud_status' => $percent_aud_status,'after_transfer_tradedo_per_aud' => $after_transfer_tradedo_per_aud,'tradedo_percent_token_aud_separate' => $tradedo_percent_token_aud_separate,'q1_aud_token' => $q1_aud_token,'q2_aud_token' => $q2_aud_token, 'q3_aud_token' => $q3_aud_token,'q4_aud_token' => $q4_aud_token,'percent_aud_status_q3' => 'Y');


        }

       // echo "<pre>";
       // print_r($fields);
       // die;
         
        $this->Users->updateAll($fields, $conditions);


    }

    //call from dashboard controller on load
    public function update_user_stake_aude($user_id,$token_type = 'aude'){

        $user   =   $this->Users->get($user_id);
        $register_date = date('Y-m-d',strtotime($user->created));

        $active_stake   =   $this->get_user_total_active_stake($user_id,$token_type);

        $passive_stake  =   $this->get_user_total_passive_stake($user_id,$token_type,$register_date);

        // $chatezy_transfer_token_to_add_aude = $this->UserHelper->getChatezyTransferTokensForReceiver('aude',$user->email);

      

        $conditions = array('id'=>$user_id);

        $fields = array('active_stake_aude'=>$active_stake,'passive_stake_aude'=>$passive_stake);

        
        ##For vesting distribution 10 % update only in passive stake remain 90 % in vesting distribution
        // condition is when 10% not update means percent aud status is N

        if($user->percent_aude_status == 'N' && $passive_stake > 0 && $register_date <= '2024-01-25') {

         

            $passive_stake_ten_perecnt = $passive_stake*10/100; //get the 10 % of total passive wallet
            $tradedo_percent_token_aude = $passive_stake - $passive_stake_ten_perecnt;//get remain 90% of total passive wallet
            $tradedo_percent_token_aude_separate = $passive_stake - $passive_stake_ten_perecnt;//get remain 90% of total passive wallet
            $after_transfer_tradedo_per_aude = $passive_stake_ten_perecnt; //get the 10 % of total passive wallet
            $percent_aude_status = 'Y';


            $q1_aude_token = $passive_stake_ten_perecnt;//suppose 5000 and 10% 500 locked 4500

            $q2_aude_token = $tradedo_percent_token_aude*10/100; //locked ka 10 % means 4500 ka 10 % = 450

            $q3_aude_token = ($tradedo_percent_token_aude - $q2_aude_token)*10/100;// (4500-450)*10/100

            $q4_aude_token = ($tradedo_percent_token_aude - $q3_aude_token)*10/100;// (4500-405)*10/100

            // echo $passive_stake;
            // echo "<pre>";
            // echo $q1_aud_token;
            // echo "<pre>";
            // echo $q2_aud_token;
            // echo "<pre>";
            // echo $q3_aud_token;
            // die;

        




            if($token_type == 'aude')
                $fields = array('active_stake_aude'=>$active_stake,'passive_stake_aude'=>$passive_stake_ten_perecnt,'tradedo_percent_token_aude' => $tradedo_percent_token_aude,'percent_aude_status' => $percent_aude_status,'after_transfer_tradedo_per_aude' => $after_transfer_tradedo_per_aude,'tradedo_percent_token_aude_separate' => $tradedo_percent_token_aude_separate,'q1_aude_token' => $q1_aude_token,'q2_aude_token' => $q2_aude_token, 'q3_aude_token' => $q3_aude_token,'q4_aude_token' => $q4_aude_token,'percent_aude_status_q3' => 'Y');
            elseif($token_type == 'audb')
                $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake_ten_perecnt);
            else
                $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake_ten_perecnt);
    
        }

        $this->Users->updateAll($fields, $conditions);

    }

    //call from dashboard controller on load
    public function update_user_stake_audb($user_id,$token_type = 'audb'){

        $user   =   $this->Users->get($user_id);
        $register_date = date('Y-m-d',strtotime($user->created));

        $active_stake   =   $this->get_user_total_active_stake($user_id,$token_type);

        $passive_stake  =   $this->get_user_total_passive_stake($user_id,$token_type,$register_date);

        // $chatezy_transfer_token_to_add_audb = $this->UserHelper->getChatezyTransferTokensForReceiver('audb',$user->email);

        $conditions = array('id'=>$user_id);

        $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake);


        ##For vesting distribution 10 % update only in passive stake remain 90 % in vesting distribution
        // condition is when 10% not update means percent aud status is N

        if($user->percent_audb_status == 'N' && $passive_stake > 0 && $register_date <= '2024-01-25') {

            $passive_stake_ten_perecnt = $passive_stake*10/100; //get the 10 % of total passive wallet
            $tradedo_percent_token_audb = $passive_stake - $passive_stake_ten_perecnt;//get remain 90% of total passive wallet
            $tradedo_percent_token_audb_separate = $passive_stake - $passive_stake_ten_perecnt;//get remain 90% of total passive wallet
            $after_transfer_tradedo_per_audb = $passive_stake_ten_perecnt; //get the 10 % of total passive wallet
            $percent_audb_status = 'Y';


            $q1_audb_token = $passive_stake_ten_perecnt;//suppose 5000 and 10% 500 locked 4500

            $q2_audb_token = $tradedo_percent_token_audb*10/100; //locked ka 10 % means 4500 ka 10 % = 450

            $q3_audb_token = ($tradedo_percent_token_audb - $q2_audb_token)*10/100;// (4500-450)*10/100

            $q4_audb_token = ($tradedo_percent_token_audb - $q3_audb_token)*10/100;// (4500-405)*10/100

            // echo $passive_stake;
            // echo "<pre>";
            // echo $q1_audb_token;
            // echo "<pre>";
            // echo $q2_audb_token;
            // echo "<pre>";
            // echo $q3_audb_token;
            // die;

        
 


            if($token_type == 'aude')
                $fields = array('active_stake_aude'=>$active_stake,'passive_stake_aude'=>$passive_stake_ten_perecnt);
            elseif($token_type == 'audb')
                $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake_ten_perecnt,'tradedo_percent_token_audb' => $tradedo_percent_token_audb,'percent_audb_status' => $percent_audb_status,'after_transfer_tradedo_per_audb' => $after_transfer_tradedo_per_audb,'tradedo_percent_token_audb_separate' => $tradedo_percent_token_audb_separate,'q1_audb_token' => $q1_audb_token,'q2_audb_token' => $q2_audb_token, 'q3_audb_token' => $q3_audb_token,'q4_audb_token' => $q4_audb_token,'percent_audb_status_q3' => 'Y');
            else
                $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake_ten_perecnt);
            

        }

        $this->Users->updateAll($fields, $conditions);

    }

    /**
     * function to get total number of active stake of user. This will be total user_stake with status 1
     * or stake for which maturity date has not arrived yet
     * @param integer user if for which total active stake to be found   
     * @return integer  total number of active stakes 
     */
    public function get_user_total_active_stake($user_id,$token_type = '')
    {
        return (float)$this->UserHelper->getTokensInStake($user_id,$token_type);
    }

    function update_user_stake_for_vesting($user_id,$token_type = ''){

        // $token_type = 'aude';

        
        $fields = [];
        $active_stake   =   $this->get_user_total_active_stake($user_id,$token_type);

        $passive_stake  =   abs($this->get_user_total_passive_stake_for_vesting($user_id,$token_type));//abs because minus value came when only active stake and chatezy tokens

// echo $passive_stake;die;


        $passive_stake_plus = $this->get_user_total_passive_stake_for_vesting_plus($user_id,$token_type);//jo plus hona hai

        // echo $passive_stake_plus;die;

        

        $user   =   $this->Users->get($user_id);

        $conditions_q4_update = array('id'=>$user_id);

        //if user not taken claim 2 then add q2 token into locked token
        if($token_type == 'aud' && $user->claim_status_tradedo_aud == 'N'){

                $amount_after_q2_add_in_locked_aud = $user->tradedo_percent_token_aud + $user->q2_aud_token;
                // echo $amount_after_q2_add_in_locked_aud;die;
                $this->Users->updateAll(['tradedo_percent_token_aud' => $amount_after_q2_add_in_locked_aud,'tradedo_percent_token_aud_separate' => $amount_after_q2_add_in_locked_aud,'claim_status_tradedo_aud' => 'R'], $conditions_q4_update);

        }
        if($token_type == 'aude' && $user->claim_status_tradedo_aude == 'N'){

                $amount_after_q2_add_in_locked_aude = $user->tradedo_percent_token_aude + $user->q2_aude_token;
                $this->Users->updateAll(['tradedo_percent_token_aude' => $amount_after_q2_add_in_locked_aude,'tradedo_percent_token_aude_separate' => $amount_after_q2_add_in_locked_aude,'claim_status_tradedo_aude' => 'R'], $conditions_q4_update);
            
        }
        if($token_type == 'audb' && $user->claim_status_tradedo_audb == 'N'){

                $amount_after_q2_add_in_locked_audb = $user->tradedo_percent_token_audb + $user->q2_audb_token;
                $this->Users->updateAll(['tradedo_percent_token_audb' => $amount_after_q2_add_in_locked_audb,'tradedo_percent_token_audb_separate' => $amount_after_q2_add_in_locked_audb,'claim_status_tradedo_audb' => 'R'], $conditions_q4_update);
            
        }
        //End




        // Update q4 token in case of q3 status is N
        if($token_type == 'aud' && $user->percent_aud_status_q3 == 'N'){

            $q4_aud_token = ($user->tradedo_percent_token_aud - $user->q3_aud_token)*10/100;// (4500-405)*10/100

            if($user->claim_status_tradedo_aud == 'R'){
                $q4_aud_token = $user->tradedo_percent_token_aud*10/100;
            }

            $fields_q4_update = array('q4_aud_token' => $q4_aud_token,'percent_aud_status_q3' => 'Y');

            $this->Users->updateAll($fields_q4_update, $conditions_q4_update);


        }

        if($token_type == 'aude' && $user->percent_aude_status_q3 == 'N'){

            $q4_aude_token = ($user->tradedo_percent_token_aude - $user->q3_aude_token)*10/100;// (4500-405)*10/100

            if($user->claim_status_tradedo_aude == 'R'){
                $q4_aude_token = $user->tradedo_percent_token_aude*10/100;
            }

            $fields_q4_update = array('q4_aude_token' => $q4_aude_token,'percent_aude_status_q3' => 'Y');
         
            $this->Users->updateAll($fields_q4_update, $conditions_q4_update);

        }

        if($token_type == 'audb' && $user->percent_audb_status_q3 == 'N'){

            $q4_audb_token = ($user->tradedo_percent_token_audb - $user->q3_audb_token)*10/100;// (4500-405)*10/100

            if($user->claim_status_tradedo_audb == 'R'){
                $q4_audb_token = $user->tradedo_percent_token_audb*10/100;
            }

            $fields_q4_update = array('q4_audb_token' => $q4_audb_token,'percent_audb_status_q3' => 'Y');

            $this->Users->updateAll($fields_q4_update, $conditions_q4_update);

        }
      
        

        // echo $passive_stake_plus;
        // echo "<br>";
        // echo $passive_stake;
        // echo "<br>";
        // echo $user->after_transfer_tradedo_per_aud;//10%
        // echo "<br>";
        // echo $user->tradedo_percent_token_aud_separate;//90%
        // echo "<br>";
        // echo $user->claimed_token_aud; //locked mtlb 90% ka 10%
        // die;

        
        // minus from 10 % passive
        $after_transfer_tradedo_per_aud = $user->after_transfer_tradedo_per_aud;
        $after_transfer_tradedo_per_aude = $user->after_transfer_tradedo_per_aude;
        $after_transfer_tradedo_per_audb = $user->after_transfer_tradedo_per_audb;




        if($token_type == 'aud'){

            // $passive_stake = $after_transfer_tradedo_per_aud + $passive_stake_plus  - $passive_stake;

            $passive_stake = $after_transfer_tradedo_per_aud + $passive_stake_plus  - $passive_stake;

            $locked_token_aud_update = $user->tradedo_percent_token_aud; //q1 locked amount


            $q2_amount  = $user->tradedo_percent_token_aud*10/100;//ye amount 1st quarter ka 90% locked ka 10 % hai jo q2 me dikhta hai

            if($user->claim_status_tradedo_aud == 'Y'){

                $tradedo_percent_token_aud_after_claim = $locked_token_aud_update - $user->claimed_token_aud;//locked 90 % me se claim token minus


            }

            if($user->claim_status_tradedo_aud_q3 == 'Y'){

                $tradedo_percent_token_aud_after_claim = $locked_token_aud_update - $user->claimed_token_aud_q3;//locked 90 % me se claim token minus


            }
            
            // echo $tradedo_percent_token_aud_after_claim;die;

            // $after_transfer_tradedo_per_aud = $passive_stake;

            // $after_q2_claim_locked_token_aud = $locked_token_aud_update - $user->claimed_token_aud;

            // $q3_aud_token = $locked_token_aud_update - $user->claimed_token_aud*10/100;//locked me se claim token minus


      
        }

        if($token_type == 'aude'){

            $passive_stake = $after_transfer_tradedo_per_aude + $passive_stake_plus - $passive_stake;
        
            // $passive_stake = $after_transfer_tradedo_per_aude + $passive_stake_plus  - $passive_stake + $user->claimed_token_aude;

            $locked_token_aude_update = $user->tradedo_percent_token_aude; //q1 locked amount

            $q2_amount_aude  = $user->tradedo_percent_token_aude*10/100;//ye amount 1st quarter ka 90% locked ka 10 % hai jo q2 me dikhta hai


            // $tradedo_percent_token_aude_after_claim = $locked_token_aude_update - $user->claimed_token_aude - $user->claimed_token_aude_q3;//locked 90 % me se claim token minus

            if($user->claim_status_tradedo_aude == 'Y'){

                $tradedo_percent_token_aude_after_claim = $locked_token_aude_update - $user->claimed_token_aude;//locked 90 % me se claim token minus


            }

            if($user->claim_status_tradedo_aude_q3 == 'Y'){

                $tradedo_percent_token_aude_after_claim = $locked_token_aude_update - $user->claimed_token_aude_q3;//locked 90 % me se claim token minus


            }

            // $after_transfer_tradedo_per_aude = $passive_stake;

            // $after_q2_claim_locked_token_aude = $locked_token_aude_update - $user->claimed_token_aude;

            // $q3_aude_token = $locked_token_aude_update - $user->claimed_token_aude*10/100;//locked me se claim token minus

        }

        if($token_type == 'audb'){


            $passive_stake = $after_transfer_tradedo_per_audb + $passive_stake_plus - $passive_stake;

            // $passive_stake = $after_transfer_tradedo_per_audb + $passive_stake_plus  - $passive_stake + $user->claimed_token_audb;

            $locked_token_audb_update = $user->tradedo_percent_token_audb; //q1 locked amount

            $q2_amount_audb  = $user->tradedo_percent_token_audb*10/100;//ye amount 1st quarter ka 90% locked ka 10 % hai jo q2 me dikhta hai


            // $tradedo_percent_token_audb_after_claim = $locked_token_audb_update - $user->claimed_token_audb - $user->claimed_token_audb_q3;//locked 90 % me se claim token minus

            if($user->claim_status_tradedo_audb == 'Y'){

                $tradedo_percent_token_audb_after_claim = $locked_token_audb_update - $user->claimed_token_audb;//locked 90 % me se claim token minus


            }

            if($user->claim_status_tradedo_audb_q3 == 'Y'){

                $tradedo_percent_token_audb_after_claim = $locked_token_audb_update - $user->claimed_token_audb_q3;//locked 90 % me se claim token minus


            }

            // $after_transfer_tradedo_per_audb = $passive_stake;

            // $after_q2_claim_locked_token_audb = $locked_token_audb_update - $user->claimed_token_audb;

            // $q3_audb_token = $locked_token_audb_update - $user->claimed_token_audb*10/100;//locked me se claim token minus

        }
        

        // Plus in 90 % locked tokens
        /*
        $tradedo_percent_token_aud = $user->tradedo_percent_token_aud_separate;
        $tradedo_percent_token_aude = $user->tradedo_percent_token_aude_separate;
        $tradedo_percent_token_audb = $user->tradedo_percent_token_audb_separate;


        if($token_type == 'aud'){
            $tradedo_percent_token_aud = $tradedo_percent_token_aud + $passive_stake_plus;
            
        }

      

        if($token_type == 'aude'){
            $tradedo_percent_token_aude = $tradedo_percent_token_aud + $passive_stake_plus;
        }

        if($token_type == 'audb'){
            $tradedo_percent_token_audb = $tradedo_percent_token_aud + $passive_stake_plus;
        }
        */


        

        

        $conditions = array('id'=>$user_id);


        if($token_type == 'aude'){

            if(($user->claim_status_tradedo_aude == 'Y' && $user->claim_status_take_aude == 'N') || ($user->claim_status_tradedo_aude_q3 == 'Y' && $user->claim_status_take_aude_q3 == 'N')){

                $fields = array('active_stake_aude'=>$active_stake,'passive_stake_aude'=>$passive_stake,'tradedo_percent_token_aude' => $tradedo_percent_token_aude_after_claim,'tradedo_percent_token_aude_separate' => $tradedo_percent_token_aude_after_claim,'claim_status_take_aude' => 'Y','claim_status_take_aude_q3' => 'Y');

                // $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake,'tradedo_percent_token_audb' => $tradedo_percent_token_audb_after_claim,'after_transfer_tradedo_per_audb' => $passive_stake,'q3_audb_token' => $q3_audb_token,'claim_status_take_audb' => 'Y');

            }else{


                $fields = array('active_stake_aude'=>$active_stake,'passive_stake_aude'=>$passive_stake);
                
            }

            
        }
        elseif($token_type == 'audb'){

            if(($user->claim_status_tradedo_audb == 'Y' && $user->claim_status_take_audb == 'N') || ($user->claim_status_tradedo_audb_q3 == 'Y' && $user->claim_status_take_audb_q3 == 'N')){

                $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake,'tradedo_percent_token_audb' => $tradedo_percent_token_audb_after_claim,'tradedo_percent_token_audb_separate' => $tradedo_percent_token_audb_after_claim,'claim_status_take_audb' => 'Y','claim_status_take_audb_q3' => 'Y');

                // $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake,'tradedo_percent_token_audb' => $tradedo_percent_token_audb_after_claim,'after_transfer_tradedo_per_audb' => $passive_stake,'q3_audb_token' => $q3_audb_token,'claim_status_take_audb' => 'Y');

            }else{


                $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake);
                
            }

        }
        else
        {
            
            if(($user->claim_status_tradedo_aud == 'Y' && $user->claim_status_take_aud == 'N') || ($user->claim_status_tradedo_aud_q3 == 'Y' && $user->claim_status_take_aud_q3 == 'N')){

                // $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake,'tradedo_percent_token_aud' => $tradedo_percent_token_aud_after_claim,'after_transfer_tradedo_per_aud' => $passive_stake,'q3_aud_token' => $q3_aud_token,'claim_status_take_aud' => 'Y');

                $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake,'tradedo_percent_token_aud' => $tradedo_percent_token_aud_after_claim,'tradedo_percent_token_aud_separate' => $tradedo_percent_token_aud_after_claim,'claim_status_take_aud' => 'Y','claim_status_take_aud_q3' => 'Y');

            }else{


                $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake);
                
            }
        }
            

            

        // echo "<pre>";
        // print_r($fields);
        // die;
     
        $this->Users->updateAll($fields, $conditions);


    }


    public function get_user_total_passive_stake_for_vesting($user_id, $type = ''){

        // $type = 'aude';
        $user   =   $this->Users->get($user_id);

        $login_email = $user->email;

        $date = date("Y-m-d");

        $active_stake       =   0;
        if($date >= '2024-05-07' && $user->percent_aud_status == 'Y' ){//Y-m-d
            $active_stake       =   $this->UserHelper->getTokensInStake($user_id,$type);
        }
        // $active_stake       =   2000;
        // echo $active_stake;die;
        //in case of audb add airdrop token
        $airdrop_token_approved = 0;
        if($type == 'audb'){
            $airdrop_token_approveded = $this->UserHelper->getApprovedTokens($user_id, false);
            $airdrop_token_approved = $airdrop_token_approveded['amount'];
        }

        //in case of aude add airdrop token
        $airdrop_token_approved_aude = 0;
        if($type == 'aude'){
            $airdrop_token_approveded_aude = $this->UserHelper->comissionFromSocial($user_id, false);
            $airdrop_token_approved_aude = $airdrop_token_approveded_aude['amount']; 
        }  

        //in case of aud add airdrop token
        $referralPurchasedUsersToken = 0;
        if($type == 'aud'){
            $referralPurchasedUsersToken = $this->UserHelper->getReferralPurchasedTokens($user_id);
        }


        // in case of chatezy transfer token
        $chatezy_transfer_token_to_add_audb = 0;
        $chatezy_transfer_token_to_minus_audb = 0;
        if($type == 'audb'){

            $chatezy_transfer_token_to_add_audb = $this->UserHelper->getChatezyTransferTokensForReceiverVesting('audb',$login_email);
            $chatezy_transfer_token_to_minus_audb = $this->UserHelper->getChatezyTransferTokensForSenderVesting('audb',$login_email);

           
        }

        //in case of aude chatezy transfer token
        $chatezy_transfer_token_to_add_aude = 0;
        $chatezy_transfer_token_to_minus_aude = 0;
        if($type == 'aude'){

            $chatezy_transfer_token_to_add_aude = $this->UserHelper->getChatezyTransferTokensForReceiverVesting('aude',$login_email);
            $chatezy_transfer_token_to_minus_aude = $this->UserHelper->getChatezyTransferTokensForSenderVesting('aude',$login_email);

            // echo "aaaa".$chatezy_transfer_token_to_add_aude;
            // echo "<br>";
            // echo "bbb".$chatezy_transfer_token_to_minus_aude;
            // die;
             
        }  

        //in case of aud chatezy transfer token
        $chatezy_transfer_token_to_add_aud = 0;
        $chatezy_transfer_token_to_minus_aud = 0;
        if($type == 'aud'){


            //this logic for aud order manage success or cancel order
            $aud_token = $this->AudTransaction->find('all', array('conditions' => ['user_id' => $user_id,'order_status' => '1']));
            $sum_aud = 0;
            $sum_cancel_aud = 0;
            foreach($aud_token as $aud_to){
                $sum_aud += $aud_to->token;
            }

            $chatezy_transfer_token_to_add_aud = $this->UserHelper->getChatezyTransferTokensForReceiverVesting('aud',$login_email);
            $chatezy_transfer_token_to_minus_aud = $this->UserHelper->getChatezyTransferTokensForSenderVesting('aud',$login_email);

            // echo "aaaa".$chatezy_transfer_token_to_add_aud;
            // echo "<br>";
            // echo "bbb".$chatezy_transfer_token_to_minus_aud;
            // die;
            
        }

        $passive_stake =    $active_stake;


        if($type == 'aud'){

            return $passive_stake + $chatezy_transfer_token_to_minus_aud + $user->tradedo_transfer_token_aud + $sum_aud;//ye htana padd skta hai after client confirmation
             // return $passive_stake + $chatezy_transfer_token_to_minus_aud;//ye htana padd skta hai after client confirmation

        }else if($type == 'aude'){

            $passive_stake =  $passive_stake + $user->tradedo_transfer_token_aude + $chatezy_transfer_token_to_minus_aude;
            // $passive_stake =  $passive_stake  + $chatezy_transfer_token_to_minus_aude;
            return $passive_stake;

        }else{

            $passive_stake =  $passive_stake + $user->tradedo_transfer_token_audb + $chatezy_transfer_token_to_minus_audb;
            // $passive_stake =  $passive_stake  + $chatezy_transfer_token_to_minus_audb;
            return $passive_stake;
        }



    }

    public function get_user_total_passive_stake_for_vesting_plus($user_id, $type = ''){

            // $type = 'aude';    
        

        $user   =   $this->Users->get($user_id);
        


        // tradezy end passive deatils

        $login_email = $user->email;

        




        $airdrop_token_approved = 0;
        if($type == 'audb'){
            $airdrop_token_approveded = $this->UserHelper->getApprovedTokens($user_id, false);
            $airdrop_token_approved = $airdrop_token_approveded['amount'];
        }

        //in case of aude add airdrop token
        $airdrop_token_approved_aude = 0;
        if($type == 'aude'){
            $airdrop_token_approveded_aude = $this->UserHelper->comissionFromSocial($user_id, false);
            $airdrop_token_approved_aude = $airdrop_token_approveded_aude['amount']; 
        }  

        

        // in case of chatezy transfer token
        $chatezy_transfer_token_to_add_audb = 0;
        $chatezy_transfer_token_to_minus_audb = 0;
        if($type == 'audb'){

            $chatezy_transfer_token_to_add_audb = $this->UserHelper->getChatezyTransferTokensForReceiverVesting('audb',$login_email);
            $chatezy_transfer_token_to_minus_audb = $this->UserHelper->getChatezyTransferTokensForSenderVesting('audb',$login_email);

           
        }

        //in case of aude chatezy transfer token
        $chatezy_transfer_token_to_add_aude = 0;
        $chatezy_transfer_token_to_minus_aude = 0;
        if($type == 'aude'){

            $chatezy_transfer_token_to_add_aude = $this->UserHelper->getChatezyTransferTokensForReceiverVesting('aude',$login_email);
            $chatezy_transfer_token_to_minus_aude = $this->UserHelper->getChatezyTransferTokensForSenderVesting('aude',$login_email);

            // echo "aaaa".$chatezy_transfer_token_to_add_aude;
            // echo "<br>";
            // echo "bbb".$chatezy_transfer_token_to_minus_aude;
            // die;
             
        }  

        //in case of aud chatezy transfer token
        $chatezy_transfer_token_to_add_aud = 0;
        $chatezy_transfer_token_to_minus_aud = 0;
        if($type == 'aud'){

            $chatezy_transfer_token_to_add_aud = $this->UserHelper->getChatezyTransferTokensForReceiverVesting('aud',$login_email);
            $chatezy_transfer_token_to_minus_aud = $this->UserHelper->getChatezyTransferTokensForSenderVesting('aud',$login_email);

            // echo "aaaa".$chatezy_transfer_token_to_add_aud;
            // echo "<br>";
            // echo "bbb".$chatezy_transfer_token_to_minus_aud;
            // die;
            
        }


        $passive_stake =    0;


        if($type == 'aud'){
            
            // return $passive_stake + $chatezy_transfer_token_to_add_aud +  $user->claimed_token_aud;//ye htana padd skta hai after client confirmation

            // if($user->claim_status_tradedo_aud == 'Y' && $user->claim_status_take_aud == 'N'){
                return $passive_stake + $chatezy_transfer_token_to_add_aud + $user->claimed_token_aud + $user->claimed_token_aud_q3 + $user->account_to_passive;
            // }

            // return $passive_stake + $chatezy_transfer_token_to_add_aud;

            


        }else if($type == 'aude'){

            // $passive_stake =  $passive_stake +  $chatezy_transfer_token_to_add_aude +  $user->claimed_token_aude;
            // if($user->claim_status_tradedo_aude == 'Y' && $user->claim_status_take_aude == 'N'){
                return  $passive_stake +  $chatezy_transfer_token_to_add_aude  + $user->claimed_token_aude + $user->claimed_token_aude_q3 + $user->account_to_passive_aude;
            // }
                
            // return $passive_stake =  $passive_stake +  $chatezy_transfer_token_to_add_aude;
           

        }else{
            // $passive_stake =  $passive_stake + $chatezy_transfer_token_to_add_audb +  $user->claimed_token_audb;
            // if($user->claim_status_tradedo_audb == 'Y' && $user->claim_status_take_audb == 'N'){
               return $passive_stake =  $passive_stake +  $chatezy_transfer_token_to_add_audb  + $user->claimed_token_audb + $user->claimed_token_audb_q3 + $user->account_to_passive_audb;
            // }
            // return $passive_stake +  $chatezy_transfer_token_to_add_audb;
        }




    }


    /**
     * function to get total number of passive stake of user.
     * This will be combination of following
     * + total number of tokens user purchased getPurchasedTokens()
     * + Total referal = social media + Airdrop getReferralComissionTokens()
     * - Total active Stake token with statke status 1 getTokensInStake()
     * + Intrest of mature Stake
     * @param integer user if for which total active stake to be found   
     * @return integer   total number of passive stake
     
     */
    //this newly write method to change passive wallet
    public function get_user_total_passive_stake($user_id, $type = '',$register_date)
    {   

        // $type = 'aude';    
        

        $user   =   $this->Users->get($user_id);
        $purchased_tokens   =   $this->UserHelper->getPurchasedTokens($user_id,$type);


        // tradezy end passive deatils

        $login_email = $user->email;

        $tradezy_passive = $this->TradezyVendorPassiveDetails->find('all', array('conditions' => ['email' => $login_email,'order_status' => '1']))->toArray();
        $sum_tradezy_passive = 0;
        if($type == 'aud'){
            foreach($tradezy_passive as $passive){
                $sum_tradezy_passive += $passive->aud_tokens;
            }   
        }


        // $referal_commision  =   $this->UserHelper->getReferralComissionTokens($user_id,$returnArray = false,$approved = true);

        $referal_commision = 0;

        // if($type == 'aude'){
            // $referal_commision  =   $this->UserHelper->getReferralComissionTokens($user_id,$returnArray = false,$approved = true);
        // }

        $stake_ref_comm     =   $this->UserHelper->getReferralStakedTokens($user_id,$type);

        
        $date = date("Y-m-d");

        $maturity_intrest   =   $this->UserHelper->getTotalMaturityIntrest($user_id,$type);




        $active_stake       =   $this->UserHelper->getTokensInStake($user_id,$type);

//this conditon bcoz jab whmne vesting implement kiya tha sab stake delete ki thi 25 jan 2024 se pehli to iss method me active add ni hota tha 25 jan 2024 se pehle ka ab hone lga tha column update k baad bcoz status Y iya tha to pehle isme aata tha
        

       
        if($date > '2024-05-06' && $user->percent_aud_status == 'N'){//Y-m-d
            $active_stake = 0;
        }
        // echo $active_stake;die;
        //in case of audb add airdrop token
        $airdrop_token_approved = 0;
        if($type == 'audb'){
            $airdrop_token_approveded = $this->UserHelper->getApprovedTokens($user_id, false);
            $airdrop_token_approved = $airdrop_token_approveded['amount'];
        }

        //in case of aude add airdrop token
        $airdrop_token_approved_aude = 0;
        if($type == 'aude'){
            $airdrop_token_approveded_aude = $this->UserHelper->comissionFromSocial($user_id, false);
            $airdrop_token_approved_aude = $airdrop_token_approveded_aude['amount']; 
        }  

        //in case of aud add airdrop token
        $referralPurchasedUsersToken = 0;
        if($type == 'aud'){
            $referralPurchasedUsersToken = $this->UserHelper->getReferralPurchasedTokens($user_id);
        }


        // in case of chatezy transfer token
        $chatezy_transfer_token_to_add_audb = 0;
        $chatezy_transfer_token_to_minus_audb = 0;
        if($type == 'audb'){

            $chatezy_transfer_token_to_add_audb = $this->UserHelper->getChatezyTransferTokensForReceiver('audb',$login_email);
            $chatezy_transfer_token_to_minus_audb = $this->UserHelper->getChatezyTransferTokensForSender('audb',$login_email);

           
        }

        //in case of aude chatezy transfer token
        $chatezy_transfer_token_to_add_aude = 0;
        $chatezy_transfer_token_to_minus_aude = 0;
        if($type == 'aude'){

            $chatezy_transfer_token_to_add_aude = $this->UserHelper->getChatezyTransferTokensForReceiver('aude',$login_email);
            $chatezy_transfer_token_to_minus_aude = $this->UserHelper->getChatezyTransferTokensForSender('aude',$login_email);

            // echo "aaaa".$chatezy_transfer_token_to_add_aude;
            // echo "<br>";
            // echo "bbb".$chatezy_transfer_token_to_minus_aude;
            // die;
             
        }  

        //in case of aud chatezy transfer token
        $chatezy_transfer_token_to_add_aud = 0;
        $chatezy_transfer_token_to_minus_aud = 0;
        if($type == 'aud'){

            $chatezy_transfer_token_to_add_aud = $this->UserHelper->getChatezyTransferTokensForReceiver('aud',$login_email);
            $chatezy_transfer_token_to_minus_aud = $this->UserHelper->getChatezyTransferTokensForSender('aud',$login_email);

            // echo "aaaa".$chatezy_transfer_token_to_add_aud;
            // echo "<br>";
            // echo "bbb".$chatezy_transfer_token_to_minus_aud;
            // die;
            
        }




        $stake_claimed      =   $this->UserHelper->getStakeClaimedTokens($user_id);



        // if($chatezy_transfer_token_to_add_aud <= 0)//write these condition because when tip recevice and user put the token on passive stake the below condition true and passive will be zero. thats why this condition only execute when tip rcv is zero.
        // {
            if(($active_stake+$stake_claimed) > ((float)$purchased_tokens + $referal_commision+$maturity_intrest+$airdrop_token_approved+$airdrop_token_approved_aude)){
                return 0;
            }
        // }
            // echo $purchased_tokens;die;
        $passive_stake =   (float)$purchased_tokens + $airdrop_token_approved + $airdrop_token_approved_aude + $referal_commision - $active_stake + $maturity_intrest - $stake_claimed;

        // echo $passive_stake;die;

        if($type == 'aud'){
            // echo $user->tradedo_transfer_token_aud;die;
            // $transfer_from_tradedo = abs($user->tradedo_transfer_token_aud - $user->account_to_passive);
            $passive_stake =  $passive_stake + $sum_tradezy_passive + $referralPurchasedUsersToken + $user->account_to_passive - $user->tradedo_transfer_token_aud;


            //this logic for aud order manage success or cancel order
            $aud_token = $this->AudTransaction->find('all', array('conditions' => ['user_id' => $user_id,'order_status' => '1']));
            $sum_aud = 0;
            $sum_cancel_aud = 0;
            foreach($aud_token as $aud_to){
                $sum_aud += $aud_to->token;
            }
            
            //case of cancel order
            // foreach($aud_token as $aud_to){
            //     if($aud_to->order_status == '0'){
            //         $sum_cancel_aud += $aud_to->token;
            //     }
                
            // }

            //this will be remove
            $tradezy_vendor_passive_details = $this->get_tradezy_vendor_passive_details($user_id,$login_email);
        
            $is_user_tradezy_vendor = $this->check_user_is_tradezy_vendor($login_email);


            // $sum_tradezy_passive//ye add hona

            $client_shipping_fee = 0;
            if($login_email == 'peter@aussiedigital.io'){
                $client_shipping_fee = $this->UserHelper->getTradezyOrderShippingFee();
                if($client_shipping_fee < 0){
                    $client_shipping_fee = 0;
                }
            }
            
            // return $passive_stake + $sum_cancel_aud + $chatezy_transfer_token_to_add_aud + $client_shipping_fee - $sum_aud - $chatezy_transfer_token_to_minus_aud;//ye shi hai
            return $passive_stake + $chatezy_transfer_token_to_add_aud - $sum_aud - $chatezy_transfer_token_to_minus_aud;//ye htana padd skta hai after client confirmation
        }else if($type == 'aude'){

            // echo $passive_stake;die;

            // echo $user->account_to_passive_aude - $user->tradedo_transfer_token_aude;die;
            // $transfer_from_tradedo = abs($user->tradedo_transfer_token_aude - $user->account_to_passive_aude);
            $passive_stake =  $passive_stake + $user->account_to_passive_aude + $chatezy_transfer_token_to_add_aude - $user->tradedo_transfer_token_aude - $chatezy_transfer_token_to_minus_aude;
            // echo $passive_stake;die;
            return $passive_stake;

        }else{
            // $transfer_from_tradedo = abs($user->tradedo_transfer_token_audb - $user->account_to_passive_audb);
            $passive_stake =  $passive_stake + $user->account_to_passive_audb + $chatezy_transfer_token_to_add_audb - $user->tradedo_transfer_token_audb - $chatezy_transfer_token_to_minus_audb;
            return $passive_stake;
        }



        // echo $passive_stake;
        // echo "<br>";
        // echo $user->tradedo_transfer_token_aud;
        // echo "<br>";
        // echo  $user->account_to_passive;
        // echo "<br>";
        // echo $passive_stake + $user->account_to_passive - $user->tradedo_transfer_token_aud;
        // die;
        $passive_stake =  $passive_stake + $user->account_to_passive - $user->tradedo_transfer_token_aud;
        return $passive_stake;


        
    }

    // /**
    //  * function to get total number of passive stake of user.
    //  * This will be combination of following
    //  * + total number of tokens user purchased getPurchasedTokens()
    //  * + Total referal = social media + Airdrop getReferralComissionTokens()
    //  * - Total active Stake token with statke status 1 getTokensInStake()
    //  * + Intrest of mature Stake
    //  * @param integer user if for which total active stake to be found   
    //  * @return integer   total number of passive stake
    //  */
    // this method is current ly active
    // public function get_user_total_passive_stake($user_id, $type = '')
    // {   

    //     // $type = 'aude';
        

    //     $purchased_tokens   =   $this->UserHelper->getPurchasedTokens($user_id,$type);


    //     // $referal_commision  =   $this->UserHelper->getReferralComissionTokens($user_id,$returnArray = false,$approved = true);

    //     $referal_commision = 0;

    //     if($type == 'aude'){
    //         $referal_commision  =   $this->UserHelper->getReferralComissionTokens($user_id,$returnArray = false,$approved = true);
    //     }

        

    //     $maturity_intrest   =   $this->UserHelper->getTotalMaturityIntrest($user_id,$type);




    //     $active_stake       =   $this->UserHelper->getTokensInStake($user_id,$type);


    //     /*
    //      * added by niraj lal rahi
    //      * user rerral commission from staked users
    //      * */
    //     // $stake_ref_comm     =   $this->UserHelper->getReferralStakedTokens($user_id,$type);
    //     $stake_ref_comm     =   0;//added by pushpa madam




    //     $stake_claimed      =   $this->UserHelper->getStakeClaimedTokens($user_id);

    //     // echo $active_stake;
    //     // echo "<br>";
    //     // echo $maturity_intrest;
    //     // echo "<br>";
    //     // echo $purchased_tokens;
    //     // echo "<br>";
    //     // echo $referal_commision;
    //     // echo "<br>";
    //     // echo $purchased_tokens + $referal_commision+$maturity_intrest;die;

    //     if(($active_stake+$stake_claimed) > ((float)$purchased_tokens + $referal_commision+$maturity_intrest+$stake_ref_comm)){
    //         return 0;
    //     }
    //     return  (float)$purchased_tokens + $referal_commision - $active_stake + $maturity_intrest - $stake_claimed + $stake_ref_comm;
        


        
    // }


    protected function get_tradezy_vendor_passive_details($user_id,$email){

        $vendor_tradezy_passive = 0;
        $vendor_tradezy_passive_unapproved = 0;
        $query_approved = TableRegistry::get('tradezy_vendor_passive_details')->find()->where(['email' => $email,'order_status' => '1']);
        $tradezy_tokens_approved = $query_approved->select(['aud_tokens' => $query_approved->func()->sum('aud_tokens')])->first()->toArray();


        $query_unapproved = TableRegistry::get('tradezy_vendor_passive_details')->find()->where(['email' => $email,'order_status' => '0']);
        $tradezy_tokens_unapproved = $query_unapproved->select(['aud_tokens' => $query_unapproved->func()->sum('aud_tokens')])->first()->toArray();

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

        return $vendor_tradezy_passive - $vendor_tradezy_passive_unapproved;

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
     * This function will be called by scheduler to update the maturity status,
     * maturity date and maturity interest of the stake
     * @return bool true if all stake status updated successfully
     */
    public function update_maturity_status()
    {   
        //get all the stake ids ready to mature today
        $ids = $this->find()
                ->where(['maturity_date <' => date('Y-m-d H:i:s'), 'status' => 1])
                ->combine('id','id')
                ->toArray();  

        // if(count($ids)==0){
        //     return "No Stake to update";
        // }
        
        if(count($ids) > 0){
            $query = $this->query();
            $query->update()
            ->set(['status'=>'0'])
            ->where(['id IN' => $ids])
            ->execute();
        }
        
        return;

        // return "Stake correspond to ids ".implode(',', $ids)." updated. \n";
    }

    public function getTotalIntrestInDollars($user_id,$perDayPercentage,$coin_type = ''){
        
        
        $users = $this->find();
        $sum = 0;
        $data = $users->select(['interest_value' => "(DATEDIFF('2023-10-14 11:59:59',UserStake.created)*UserStake.tokens*$perDayPercentage/100)",'UserStake.created'])
            ->where(['UserStake.user_id' => $user_id,'DATEDIFF(NOW(),UserStake.created) <= UserStake.duration','UserStake.created <= "2023-10-14 11:59:59"','coin_type' => $coin_type])->toArray();
        
       
        

        if(!empty($data)){
            foreach($data as $dt){
                $sum += $dt['interest_value'];
            }
            return $sum;
            // $columns_value = array_column($data,'interest_value');
            // return array_sum($columns_value)*0.01;
        }else{
            return '0.00';
        }

    }


    public function getTotalIntrestInDollarsForCurrentValue($user_id,$perDayPercentage,$coin_type = '',$stake_id = ''){

        // if($coin_type == 'aud' || $coin_type == 'aude')
        //     $coin_type = 'aud';
        //raw query
        //        SELECT (DATEDIFF(NOW(),created)*tokens*0.33/100) as interest_rate FROM `user_stake` WHERE DATEDIFF(NOW(),created) <= duration AND user_id=5
        $users = $this->find();
        $sum = 0;
       

        $data = $users->select(['interest_value' => "(DATEDIFF('2023-10-14 11:59:59',UserStake.created)*UserStake.tokens*$perDayPercentage/100)",'UserStake.created'])
            ->where(['UserStake.user_id' => $user_id,'DATEDIFF(NOW(),UserStake.created) <= UserStake.duration','UserStake.created <= "2023-10-14 11:59:59"','coin_type' => $coin_type,'UserStake.id' => $stake_id])->toArray();

        
        

        if(!empty($data)){
            foreach($data as $dt){
                $sum += $dt['interest_value'];
            }
            return $sum;
            // $columns_value = array_column($data,'interest_value');
            // return array_sum($columns_value)*0.01;
        }else{
            return '0.00';
        }

    }


    //this case when daily interest  set then calculate daily interest
    public function getTotalIntrestInDollarsDaily($user_id,$perDayPercentage,$coin_type = '',$interest_day = ''){
        
        // if($coin_type == 'aud' || $coin_type == 'aude')
        //     $coin_type = 'aud';
        //raw query
        //        SELECT (DATEDIFF(NOW(),created)*tokens*0.33/100) as interest_rate FROM `user_stake` WHERE DATEDIFF(NOW(),created) <= duration AND user_id=5
        $users = $this->find();
        $sum = 0;
        $data = $users->select(['interest_value' => "(1*UserStake.tokens*$perDayPercentage/100)",'UserStake.created','UserStake.id'])
            ->where(['UserStake.user_id' => $user_id,'DATEDIFF(NOW(),UserStake.created) <= UserStake.duration','coin_type' => $coin_type,'status' => '1'])->toArray();

        
        
        if(!empty($data)){
            foreach($data as $dt){
                if(date('Y-m-d',strtotime($dt->created)) <= $interest_day){
                 $sum += $dt['interest_value'];
                }
            }
            return $sum;
            // $columns_value = array_column($data,'interest_value');
            // return array_sum($columns_value)*0.01;
        }else{
            return '0.00';
        }

    }

    //this function when daily interest not set then .33 by default calcualte
    public function getTotalIntrestInDollarsDailyDefault($user_id,$coin_type = ''){
        
        
        $users = $this->find();
        $sum = 0;
        $perDayPercentage = .33;
        $data = $users->select(['interest_value' => "(1*UserStake.tokens*$perDayPercentage/100)",'UserStake.created','UserStake.id'])
            ->where(['UserStake.user_id' => $user_id,'DATEDIFF(NOW(),UserStake.created) <= UserStake.duration','coin_type' => $coin_type,'status' => '1'])->toArray();

        
        
        if(!empty($data)){
            foreach($data as $dt){
                 $sum += $dt['interest_value'];
            }
            return $sum;
        }else{
            return '0.00';
        }

    }


    public function getTotalIntrestInDollarsDailyForCurrentValue($user_id,$perDayPercentage,$coin_type = '',$interest_day = '',$stake_id = ''){
        
        
        $users = $this->find();
        $sum = 0;
            //here 1 is date diff
            $data = $users->select(['interest_value' => "(1*UserStake.tokens*$perDayPercentage/100)",'UserStake.created'])
            ->where(['UserStake.user_id' => $user_id,'DATEDIFF(NOW(),UserStake.created) <= UserStake.duration','coin_type' => $coin_type,'UserStake.id' => $stake_id,'status' => '1'])->toArray();
        
      
        if(!empty($data)){
            foreach($data as $dt){
                if(date('Y-m-d',strtotime($dt->created)) <= $interest_day){
                     $sum += $dt['interest_value'];
                }
            }
            return $sum;
            // $columns_value = array_column($data,'interest_value');
            // return array_sum($columns_value)*0.01;
        }else{
            return '0.00';
        }

    }


    public function getTotalIntrestInDollarsDailyForCurrentValueDefault($user_id,$coin_type = '',$stake_id){
        

        $users = $this->find();
        $sum = 0;
        $perDayPercentage = .33;
            //here 1 is date diff
            $data = $users->select(['interest_value' => "(1*UserStake.tokens*$perDayPercentage/100)",'UserStake.created'])
            ->where(['UserStake.user_id' => $user_id,'DATEDIFF(NOW(),UserStake.created) <= UserStake.duration','coin_type' => $coin_type,'UserStake.id' => $stake_id,'status' => '1'])->toArray();
   
        
        if(!empty($data)){
            foreach($data as $dt){
                 $sum += $dt['interest_value'];
            }
            return $sum;
            // $columns_value = array_column($data,'interest_value');
            // return array_sum($columns_value)*0.01;
        }else{
            return '0.00';
        }

    }


}

?>
