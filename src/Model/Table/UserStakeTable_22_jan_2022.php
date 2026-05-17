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
        $this->Users = TableRegistry::get('Users');
        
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

        $active_stake   =   $this->get_user_total_active_stake($user_id,$token_type);

        $passive_stake  =   $this->get_user_total_passive_stake($user_id,$token_type);


        $conditions = array('id'=>$user_id);

        if($token_type == 'aude')
            $fields = array('active_stake_aude'=>$active_stake,'passive_stake_aude'=>$passive_stake);
        elseif($token_type == 'audb')
            $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake);
        else
            $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake);
        
     
        $this->Users->updateAll($fields, $conditions);

    }

    //call from dashboard controller on load
    public function update_user_stake_aude($user_id,$token_type = 'aude'){

        $active_stake   =   $this->get_user_total_active_stake($user_id,$token_type);
        $passive_stake  =   $this->get_user_total_passive_stake($user_id,$token_type);

        // pr($passive_stake);die;

        $conditions = array('id'=>$user_id);

        if($token_type == 'aude')
            $fields = array('active_stake_aude'=>$active_stake,'passive_stake_aude'=>$passive_stake);
        elseif($token_type == 'audb')
            $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake);
        else
            $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake);
        
     
        $this->Users->updateAll($fields, $conditions);

    }

    //call from dashboard controller on load
    public function update_user_stake_audb($user_id,$token_type = 'audb'){

        $active_stake   =   $this->get_user_total_active_stake($user_id,$token_type);
        $passive_stake  =   $this->get_user_total_passive_stake($user_id,$token_type);

        // pr($passive_stake);die;

        $conditions = array('id'=>$user_id);

        if($token_type == 'aude')
            $fields = array('active_stake_aude'=>$active_stake,'passive_stake_aude'=>$passive_stake);
        elseif($token_type == 'audb')
            $fields = array('active_stake_audb'=>$active_stake,'passive_stake_audb'=>$passive_stake);
        else
            $fields = array('active_stake'=>$active_stake,'passive_stake'=>$passive_stake);
        
     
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
    public function get_user_total_passive_stake($user_id, $type = '')
    {   

        // $type = 'aude';    
        $user   =   $this->Users->get($user_id);
        $purchased_tokens   =   $this->UserHelper->getPurchasedTokens($user_id,$type);

        // $referal_commision  =   $this->UserHelper->getReferralComissionTokens($user_id,$returnArray = false,$approved = true);

        $referal_commision = 0;

        // if($type == 'aude'){
            // $referal_commision  =   $this->UserHelper->getReferralComissionTokens($user_id,$returnArray = false,$approved = true);
        // }

        $stake_ref_comm     =   $this->UserHelper->getReferralStakedTokens($user_id,$type);

        


        $maturity_intrest   =   $this->UserHelper->getTotalMaturityIntrest($user_id,$type);




        $active_stake       =   $this->UserHelper->getTokensInStake($user_id,$type);
        $airdrop_token_approved = 0;
        if($type == 'aude'){
            $airdrop_token_approveded = $this->UserHelper->getApprovedTokens($user_id, false);
            $airdrop_token_approved = $airdrop_token_approveded['amount'];
        }
        /*
         * added by niraj lal rahi
         * user rerral commission from staked users
         * */
        




        $stake_claimed      =   $this->UserHelper->getStakeClaimedTokens($user_id);



        if(($active_stake+$stake_claimed) > ((float)$purchased_tokens + $referal_commision+$maturity_intrest+$airdrop_token_approved+$transfer_from_tradedo)){
            return 0;
        }
        $passive_stake =   (float)$purchased_tokens + $airdrop_token_approved + $referal_commision - $active_stake + $maturity_intrest - $stake_claimed+$transfer_from_tradedo;

        if($type == 'aud'){
            // $transfer_from_tradedo = abs($user->tradedo_transfer_token_aud - $user->account_to_passive);
            $passive_stake =  $passive_stake + $user->account_to_passive - $user->tradedo_transfer_token_aud;
            return $passive_stake;
        }else if($type == 'aude'){
            // $transfer_from_tradedo = abs($user->tradedo_transfer_token_aude - $user->account_to_passive_aude);
            $passive_stake =  $passive_stake + $user->account_to_passive_aude - $user->tradedo_transfer_token_aude;
            // echo $passive_stake;die;
            return $passive_stake;

        }else{
            // $transfer_from_tradedo = abs($user->tradedo_transfer_token_audb - $user->account_to_passive_audb);
            $passive_stake =  $passive_stake + $user->account_to_passive_audb - $user->tradedo_transfer_token_audb;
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

        // if($coin_type == 'aud' || $coin_type == 'aude')
        //     $coin_type = 'aud';
        //raw query
        //        SELECT (DATEDIFF(NOW(),created)*tokens*0.33/100) as interest_rate FROM `user_stake` WHERE DATEDIFF(NOW(),created) <= duration AND user_id=5
        $users = $this->find();
        $sum = 0;
        $data = $users->select(['interest_value' => "(DATEDIFF(NOW(),UserStake.created)*UserStake.tokens*$perDayPercentage/100)"])
            ->where(['UserStake.user_id' => $user_id,'DATEDIFF(NOW(),UserStake.created) <= UserStake.duration','coin_type' => $coin_type])->toArray();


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
