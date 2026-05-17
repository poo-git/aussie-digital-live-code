<?php
namespace App\View\Helper;

use Cake\View\Helper;
use Cake\ORM\TableRegistry;

class UserHelper extends Helper {

    public function getUserById($id) {
        $this->Users = TableRegistry::get('Users');
        $user = $this->Users->get($id);
        return $user;
    }

    /**
     * Sum of all Users active tokens
     * @return number total number of tokens transfered by the admin to user
     */
    public function getTotalActiveStake() {
        $query = TableRegistry::get('Users')->find();
        $staked_tokens = $query->select(['tokens' => $query->func()->sum('active_stake')])->first()->toArray();
        return (float)$staked_tokens['tokens'];
    }

    /**
     * Sum of all Users passive tokens
     * @return number total number of tokens transfered by the admin to user
     */
    public function getTotalPassiveStake() {
        $query = TableRegistry::get('Users')->find();
        $staked_tokens = $query->select(['tokens' => $query->func()->sum('passive_stake')])->first()->toArray();
        return (float)$staked_tokens['tokens'];


    }

    /**
     * get the number of tokens user or all users has currently put on stake
     * @param integer $id User Id for which stake tokens to be calculate
     * @return number total number of tokens transfered by the admin to user
     */
    public function getTokensInStake($id = null,$token_type = '') {
        // pr($token_type);die;
        if ($id) {
            $query = TableRegistry::get('UserStake')->find()
                ->where(['user_id' => $id,'status'  => 1,'coin_type' => $token_type]);
            $staked_tokens = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();
            return (float)$staked_tokens['tokens'];

        } else {
            return 0.00;
        }
    }

    public function getPurchaseTokensForReferralComission($id = null) {
        if ($id) {

            // $query = TableRegistry::get('TransferredToken')->find()
            //     ->where(['user_id' => $id]);

            // $transferred_tokens = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();
            $date = "2023-02-01 10:16:00";
            $query = TableRegistry::get('transactions')->find()
                ->where(['user_id' => $id,'created >'=> $date,'status' => 'confirmed']);
            $purchased_tokens = $query->select(['token' => $query->func()->sum('tokens')])->first()->toArray();

            // return (float) ($purchased_tokens['purchased_tokens'] + $transferred_tokens['tokens']);
            return (float) ($purchased_tokens['token']);

        } else {
            return 0.00;
        }
    }

    public function getTokensInStakeNew($id = null,$type=null) {
        if ($id) {

            $query = TableRegistry::get('UserStake')->find()
                ->where(['user_id' => $id,'coin_type' => $type]);
            $staked_tokens = $query->select(['token' => $query->func()->sum('tokens')])->first()->toArray();

            return (float)$staked_tokens['token'];

        } else {
            return 0.00;
        }
    }

    /**
     * total maturity interst is intrest of  all inactive stakes
     * total staking maturity intrest
     * @param integer $id User Id for total tokens to be calculate
     * @return number total number of tokens transfered by the admin to user
     */
    public function getTotalMaturityIntrest($id = null,$type = null) {
        if ($id) {
            $query = TableRegistry::get('UserStake')->find()
                ->where(['user_id' => $id,'status'  => 0,'coin_type' => $type]);

            $staked_tokens = $query->select(['intrest' => $query->func()->sum('mature_intrest')])->first()->toArray();

            return (float)$staked_tokens['intrest'];

        } else {
            return 0.00;
        }
    }

    /**
     * get the number of tokens Admin transfers to the user_id wallet
     * @param integer $id User Id for which we need to fetch the number of transfered tokens
     * @return number total number of tokens transfered by the admin to user
     */
    public function getStakeClaimedTokens($id = null) {
        if ($id) {
            $query = TableRegistry::get('UserStakeClaim')->find()
                ->where(['user_id' => $id]);
            $transferred_tokens = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();

            return (float)$transferred_tokens['tokens'];

        } else {
            return 0.00;
        }
    }

    /**
     * get the number of tokens Admin transfers to the user_id wallet
     * @param integer $id User Id for which we need to fetch the number of transfered tokens
     * @return number total number of tokens transfered by the admin to user
     */
    public function getTransferedTokens($id = null) {
        if ($id) {
            $query = TableRegistry::get('TransferredToken')->find()
                ->where(['user_id' => $id]);
            $transferred_tokens = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();

            return (float)$transferred_tokens['tokens'];

        } else {
            return 0.00;
        }
    }

    /**
     * get the number of tokens purchased by the user id
     * purchsed tokens are the number of tokens for which the user has purchased and have paid for them
     * but haven't claimed them yet
     * @param integer $id User Id for which we need to fetch the number of purchased tokens
     * @return number total number of tokens purchased by the user
     */

    public function getPassiveWallet($id){


        $user   =   $this->Users->get($id);
        return  $user->passive_stake;

    }    

    public function getPurchasedTokens($id = null,$type = null) {
        if ($id) {

            /* modified by niraj rahi @ 09-04-2019 */
            $query = TableRegistry::get('TransferredToken')->find()
                ->where(['user_id' => $id]);

                // $transferred_tokens = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();

            if($type == 'aud')
                $transferred_tokens = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();
            elseif($type == 'aude')
                $transferred_tokens = $query->select(['tokens' => $query->func()->sum('token_aude')])->first()->toArray();
            else
                $transferred_tokens = $query->select(['tokens' => $query->func()->sum('token_audb')])->first()->toArray();

            $query = TableRegistry::get('Transactions')->find()
                ->where([
                    'user_id' => $id,
                    'is_claimed' => '0',
                    'status' => 'confirmed',
                ]);

            $query = $query->select(['purchased_tokens' => $query->func()->sum('tokens')]);
            
            if($type == 'audb'){
                $query = $query->select(['purchased_tokens' => $query->func()->sum('extra_audb')]);
            }

            if($type == 'aude'){
                $query = $query->select(['purchased_tokens' => $query->func()->sum('extra_aude')]);
            }

            $purchased_tokens = $query->first()->toArray();

            // $this->loadModel('UserStake');

            // $query = TableRegistry::get('UserStake')->find()
            //     ->where(['user_id' => $id,'stake_coin_type' => 'purchased']);
            // $Token = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();


            if ($purchased_tokens['purchased_tokens'] != "") {
                return (float) ($purchased_tokens['purchased_tokens'] + $transferred_tokens['tokens']);

                // return (float) ($purchased_tokens['purchased_tokens'] + $transferred_tokens['tokens'])- $Token['tokens'];

            } else {
                return (float) (0.00 + $transferred_tokens['tokens']);
                // return (float) (0.00 + $transferred_tokens['tokens']) - $Token['tokens'];
            }

        } else {
            return 0.00;
        }
    }

    /**
     * get the total number of tokens claimed by the user by user id
     * @param  integer $id User id for which we need to fetch the total number of claimed tokens
     * @return number  total number of tokens claimed by the user
     */
    public function getClaimedStakeTokens($id = null) {
        if ($id) {
            $query = TableRegistry::get('ClaimTokens')->find()
                ->where([
                    'user_id' => $id
                ]);
            $query = $query->select(['claimed_tokens' => $query->func()->sum('tokens')]);
            $claimed_tokens = $query->first()->toArray();
            if ($claimed_tokens['claimed_tokens'] != "") {
                return (float) $claimed_tokens['claimed_tokens'];
            } else {
                return 0.00;
            }
        } else {
            return 0.00;
        }
    }

    /**
     * get the total number of tokens claimed by the user by user id
     * @param  integer $id User id for which we need to fetch the total number of claimed tokens
     * @return number  total number of tokens claimed by the user
     */
    public function getClaimedTokens($id = null) {
        if ($id) {
            $query = TableRegistry::get('ClaimTokens')->find()
                ->where([
                    'user_id' => $id
                ]);
            $query = $query->select(['claimed_tokens' => $query->func()->sum('tokens')]);
            $claimed_tokens = $query->first()->toArray();
            if ($claimed_tokens['claimed_tokens'] != "") {
                return (float) $claimed_tokens['claimed_tokens'];
            } else {
                return 0.00;
            }
        } else {
            return 0.00;
        }
    }

    /** added by niraj lal rahi @ 09-04-2019
     * Calculate the total number of tokens received from referral comissoins.
     * @param  integer $id User id for which we need to fetch the total number of referral comission tokens
     * @return number  total number of comission tokens
     */
    public function comissionFromSocialApproved($id = null,$flag = false)
    {

           



        if ($id) {

            $totalAUDAmount = 0;
            $userSocialShare = TableRegistry::get('UserSocialShare')->find()->where(["user_id" => $id])->first();

            //Telegram Group Like Amount
            $response['detail']['telegram_link'] =  $userSocialShare->telegram_group;
            if($userSocialShare->telegram_group_status){

                $totalAUDAmount += 5000;
                $response['detail']['telegram_group'] =  true;
            }else{
                $response['detail']['telegram_group'] =  false;
            }

            //Blogger Like Amount
            $response['detail']['blogger_link'] =  $userSocialShare->blogger;
            if($userSocialShare->blogger_status){
                $totalAUDAmount += 10000;
                $response['detail']['blogger'] =  true;
            }else{
                $response['detail']['blogger'] =  false;
            }

            //Facebook Like Amount
            $response['detail']['facebook_link'] =  $userSocialShare->facebook;
            if($userSocialShare->facebook_status){
                $totalAUDAmount += 500;
                $response['detail']['facebook'] =  true;
            }else{
                $response['detail']['facebook'] =  false;
            }

            //Twitter Like Amount
            $response['detail']['twitter_link'] =  $userSocialShare->twitter;
            if($userSocialShare->twitter_status){
                $totalAUDAmount += 500;
                $response['detail']['twitter'] =  true;
            }else{
                $response['detail']['twitter'] =  false;
            }

            //Instagram Like Amount
            $response['detail']['instagram_link'] =  $userSocialShare->instagram;
            if($userSocialShare->instagram_status){
                $response['detail']['instagram'] =  true;
                $totalAUDAmount += 500;
            }else{
                $response['detail']['instagram'] =  false;
            }
            //Linkdn Like Amount
            $response['detail']['linkedin_link'] =  $userSocialShare->linkedin;
            if($userSocialShare->linkedin_status){
                $response['detail']['linkedin'] =  true;
                $totalAUDAmount += 500;
            }else{
                $response['detail']['linkedin'] =  false;
            }

            //Medium Like Amount
            $response['detail']['medium_link'] =  $userSocialShare->medium;
            if($userSocialShare->medium_status){
                $response['detail']['medium'] =  true;
                $totalAUDAmount += 500;
            }else{
                $response['detail']['medium'] =  false;
            }

            //Embeded code sharing amount
            $response['detail']['sharing_embed_code_link'] =  $userSocialShare->sharing_embed_code;
            if($userSocialShare->sharing_embed_code_status){
                $response['detail']['sharing_embed_code'] =  true;
                $totalAUDAmount += 500;
            }else{
                $response['detail']['sharing_embed_code'] =  false;
            }

            //Embeded code sharing amount
            $response['detail']['video_for_us_link'] =  $userSocialShare->video_for_us;
            if($userSocialShare->video_for_us_status){
                $response['detail']['video_for_us'] =  true;
                $totalAUDAmount += 5000;
            }else{
                $response['detail']['video_for_us'] =  false;
            }
            //if($flag){

            //$response['detail'] = $userSocialShare;
            //}
            $response['amount'] = $totalAUDAmount;
            return $response;
        }else {
            //$response['detail'] = array();
            $response['amount'] = 0.00;
            return $response;
        }
    }
    public function comissionFromSocialNotApproved($id = null)
    {
        $totalAUDAmount = 0;
        if ($id) {


            $userSocialShare = TableRegistry::get('UserSocialShareAudb')->find()->where(["user_id" => $id])->first();


            if(trim($userSocialShare->telegram_group) and !$userSocialShare->telegram_group_status){
                $totalAUDAmount += 200;
            }

            if(trim($userSocialShare->telegram_username) and !$userSocialShare->telegram_username_status){
                $totalAUDAmount += 200;
            }

            if(trim($userSocialShare->blogger) and !$userSocialShare->blogger_status){
                $totalAUDAmount += 400;

            }


            if(trim($userSocialShare->facebook) and !$userSocialShare->facebook_status){
                $totalAUDAmount += 200;
            }

            if(trim($userSocialShare->twitter) and !$userSocialShare->twitter_status){
                $totalAUDAmount += 200;
            }

            if(trim($userSocialShare->video_for_us) and !$userSocialShare->video_for_us_status){
                $totalAUDAmount += 300;

            }

            if(trim($userSocialShare->instagram) and !$userSocialShare->instagram_status){
                $totalAUDAmount += 200;

            }

            if(trim($userSocialShare->sharing_embed_code) and !$userSocialShare->sharing_embed_code_status){
                $totalAUDAmount += 200;

            }

            if(trim($userSocialShare->engaging_post) and !$userSocialShare->engaging_post_status){
                $totalAUDAmount += 200;

            }

            if(trim($userSocialShare->chatezy) and !$userSocialShare->chatezy_status){
                $totalAUDAmount += 200;

            }
            if(trim($userSocialShare->chatezy_facebook_share) and !$userSocialShare->chatezy_facebook_share_status){
                $totalAUDAmount += 100;

            }

            if(trim($userSocialShare->tradezy_on_twitter) and !$userSocialShare->tradezy_on_twitter_status){
                $totalAUDAmount += 100;

            }

            if(trim($userSocialShare->tradezy_on_facebook) and !$userSocialShare->tradezy_on_facebook_status){
                $totalAUDAmount += 100;

            }

            if(trim($userSocialShare->chatezy_on_twitter) and !$userSocialShare->chatezy_on_twitter_status){
                $totalAUDAmount += 100;

            }


            // if(trim($userSocialShare->linkedin) and !$userSocialShare->linkedin_status){
            //     $totalAUDAmount += 500;
            // }
            // if(trim($userSocialShare->medium) and !$userSocialShare->medium_status){
            //     $totalAUDAmount += 500;
            // }

            

            


            return $totalAUDAmount;
        }else {

            return $totalAUDAmount;
        }
    }


    public function comissionFromSocial($id = null,$flag = false)
    {

        if ($id) {

            $totalAUDAmount = 0;
            // if($userSocialShare->telegram_group_status && !empty($userSocialShare->telegram_group)){
            $userSocialShare = TableRegistry::get('UserSocialShare')->find()->where(["user_id" => $id])->first();
            
            //Telegram Group Like Amount
            $response['detail']['telegram_link'] =  $userSocialShare->telegram_group;
            if($userSocialShare->telegram_group_status && !empty($userSocialShare->telegram_group)){

                $totalAUDAmount += 5000;
                $response['detail']['telegram_group'] =  true;
            }else{
                $response['detail']['telegram_group'] =  false;
            }

            //Blogger Like Amount
            $response['detail']['blogger_link'] =  $userSocialShare->blogger;
            if($userSocialShare->blogger_status && !empty($userSocialShare->blogger)){
                $totalAUDAmount += 10000;
                $response['detail']['blogger'] =  true;
            }else{
                $response['detail']['blogger'] =  false;
            }

            //Facebook Like Amount
            $response['detail']['facebook_link'] =  $userSocialShare->facebook;
            if($userSocialShare->facebook_status && !empty($userSocialShare->facebook)){
                $totalAUDAmount += 500;
                $response['detail']['facebook'] =  true;
            }else{
                $response['detail']['facebook'] =  false;
            }

            //Twitter Like Amount
            $response['detail']['twitter_link'] =  $userSocialShare->twitter;
            if($userSocialShare->twitter_status && !empty($userSocialShare->twitter)){
                $totalAUDAmount += 500;
                $response['detail']['twitter'] =  true;
            }else{
                $response['detail']['twitter'] =  false;
            }

            //Instagram Like Amount
            $response['detail']['instagram_link'] =  $userSocialShare->instagram;
            if($userSocialShare->instagram_status && !empty($userSocialShare->instagram)){
                $response['detail']['instagram'] =  true;
                $totalAUDAmount += 500;
            }else{
                $response['detail']['instagram'] =  false;
            }
            //Linkdn Like Amount
            $response['detail']['linkedin_link'] =  $userSocialShare->linkedin;
            if($userSocialShare->linkedin_status && !empty($userSocialShare->linkedin)){
                $response['detail']['linkedin'] =  true;
                $totalAUDAmount += 500;
            }else{
                $response['detail']['linkedin'] =  false;
            }

            //Medium Like Amount
            $response['detail']['medium_link'] =  $userSocialShare->medium;
            if($userSocialShare->medium_status && !empty($userSocialShare->medium)){
                $response['detail']['medium'] =  true;
                $totalAUDAmount += 500;
            }else{
                $response['detail']['medium'] =  false;
            }

            //Embeded code sharing amount
            $response['detail']['sharing_embed_code_link'] =  $userSocialShare->sharing_embed_code;
            if($userSocialShare->sharing_embed_code_status && !empty($userSocialShare->sharing_embed_code)){
                $response['detail']['sharing_embed_code'] =  true;
                $totalAUDAmount += 500;
            }else{
                $response['detail']['sharing_embed_code'] =  false;
            }

            //Embeded code sharing amount
            $response['detail']['video_for_us_link'] =  $userSocialShare->video_for_us;
            if($userSocialShare->video_for_us_status && !empty($userSocialShare->video_for_us)){
                $response['detail']['video_for_us'] =  true;
                $totalAUDAmount += 5000;
            }else{
                $response['detail']['video_for_us'] =  false;
            }
            //if($flag){

            //$response['detail'] = $userSocialShare;
            //}
            // echo $totalAUDAmount;die;
            $response['amount'] = $totalAUDAmount;
            return $response;
        }else {
            //$response['detail'] = array();
            $response['amount'] = 0.00;
            return $response;
        }
    }

    /**
     * @param $userId
     * @return array|\Cake\Datasource\EntityInterface|null
     *  get user earned tokens
     */
    public function getEarnedTokensFromRefferal($id = null, $returnArray = false) {
        if ($id) {
            $return = [];
            //$commission = $this->comissionFromSocial($id,$flag = true);

            $totalAUDAmount = 0;

            $directReferral = $this->getUserReferral($id);

            if($directReferral){

                foreach ($directReferral as $directRef) {
                    $comission_from_social = $this->comissionFromSocialApproved($directRef->id,$flag = false);
                    $totalAUDAmount += (($comission_from_social['amount'])*10/100);
                    if($returnArray && $totalAUDAmount > 0) {
                        $return['first_level'][$directRef->id] = [
                            'username' => $directRef->username,
                            'comission_from_social' => $comission_from_social,
                            'percentage'    => (($comission_from_social['amount'])*10/100)
                        ];
                    }

                    $secondReferral = $this->getUserReferral($directRef->id);

                    if($secondReferral){

                        foreach($secondReferral as $secondRef){

                            $comission_from_social = $this->comissionFromSocialApproved($secondRef->id,$flag = false);
                            $totalAUDAmount += (($comission_from_social['amount'])*3/100);

                            if($returnArray && $totalAUDAmount > 0) {
                                $return['second_level'][$secondRef->id] = [
                                    'username' => $secondRef->username,
                                    'comission_from_social' => $comission_from_social,
                                    'percentage'    => (($comission_from_social['amount'])*3/100)
                                ];
                            }

                            $thirdReferral = $this->getUserReferral($secondRef->id);

                            if($thirdReferral){

                                foreach($thirdReferral as $thirdRef){


                                    $comission_from_social = $this->comissionFromSocialApproved($thirdRef->id,$flag = false);
                                    $totalAUDAmount += (($comission_from_social['amount'])*1/100);

                                    if($returnArray && $totalAUDAmount > 0) {
                                        $return['third_level'][$thirdRef->id] = [
                                            'username' => $thirdRef->username,
                                            'comission_from_social' => $comission_from_social,
                                            'percentage'    => (($comission_from_social['amount'])*1/100)
                                        ];
                                    }

                                }
                            }

                        }
                    }

                }
            }
            if($returnArray) {
                $return['total_token'] = $totalAUDAmount;
                return $return;
            } else {
                return $totalAUDAmount;
            }


        } else {
            return 0.00;
        }
    }

    /*
     * get user who have staked token
     * @param userId
     * */
    public function getUsersStaked($userId){

        return TableRegistry::get('UserStake')->find('all', [
            'conditions'=> [
                'user_id' => $userId
            ]])->first();
    }
    /*
     * added by niraj lal rahi
     * calculate uses stake token for the referral users
     * */

    public function getReferralStakedTokens($id = null, $returnArray = false,$type=null) {

        $totalTokens = 0;

        if ($id) {

            $directReferral = $this->getUserReferral($id);

            if ($directReferral) {

                foreach ($directReferral as $directRef) {
                    $commisionFromStake = $this->getTokensInStakeNew($directRef->id,$type);
                    $totalTokens += !empty($commisionFromStake) ? ($commisionFromStake * 10 / 100) : 0;

                    $secondReferral = $this->getUserReferral($directRef->id);

                    if ($secondReferral) {

                        foreach ($secondReferral as $secondRef) {

                            $commisionFromStake = $this->getTokensInStakeNew($secondRef->id,$type);
                            $totalTokens += !empty($commisionFromStake) ? ($commisionFromStake * 3 / 100) : 0;

                            $thirdReferral = $this->getUserReferral($secondRef->id);


                            if ($thirdReferral) {

                                foreach ($thirdReferral as $thirdRef) {

                                    $commisionFromStake = $this->getTokensInStakeNew($thirdRef->id,$type);
                                    $totalTokens += !empty($commisionFromStake) ? ($commisionFromStake * 1 / 100) : 0;

                                }
                            }

                        }
                    }

                }
            }

        }
        return $totalTokens;
    }


    /*
     * added by vibhor tyagi
     * calculate uses stake token for the referral users
     * */

    public function getReferralPurchasedTokens($id) {

        $totalTokens = 0;

        if ($id) {

            $directReferral = $this->getUserReferral($id);

            if ($directReferral) {

                foreach ($directReferral as $directRef) {
                    $commisionFromStake = $this->getPurchaseTokensForReferralComission($directRef->id);
                    $totalTokens += !empty($commisionFromStake) ? ($commisionFromStake * 10 / 100) : 0;

                    $secondReferral = $this->getUserReferral($directRef->id);

                    if ($secondReferral) {

                        foreach ($secondReferral as $secondRef) {

                            $commisionFromStake = $this->getPurchaseTokensForReferralComission($secondRef->id);
                            $totalTokens += !empty($commisionFromStake) ? ($commisionFromStake * 3 / 100) : 0;

                            $thirdReferral = $this->getUserReferral($secondRef->id);


                            if ($thirdReferral) {

                                foreach ($thirdReferral as $thirdRef) {

                                    $commisionFromStake = $this->getPurchaseTokensForReferralComission($thirdRef->id);
                                    $totalTokens += !empty($commisionFromStake) ? ($commisionFromStake * 1 / 100) : 0;

                                }
                            }

                        }
                    }

                }
            }

        }
        return $totalTokens;
    }

    /*
     * end here

     * */

    /*
     * added by niraj lal rahi
     * get user details for the referral
     *@param integer user id
     * */
    public function getUserReferral($userId){

        return TableRegistry::get('Users')->find('all', [
            'conditions'=> [
                'enabled' => 'Y',
                'is_deleted' => 'N',
                'referral_user_id' => $userId,
                //'is_stake' => '1' //check if user is stable for staking or not
            ]])->toArray();
    }
    /*
     * end here
     * */

    /**
     * This is the main function calls comissionFromSocial
     * get the total number of tokens received from referral comissoins.
     * @param  integer $id User id for which we need to fetch the total number of referral comission tokens
     * @return number  total number of comission tokens
     */


    //Added by vibhor
    public function getApprovedTokens($id = null, $returnArray = false,$approved = false){

        //here we add one more condition to check twitter facebook etc fields that is empty or not if not empty then we will add the token because when we delte then this field update(facebook twitter etc.) so addedd after &&


        if ($id) {

            $totalAUDAmount = 0;
            $userSocialShare = TableRegistry::get('UserSocialShareAudb')->find()->where(["user_id" => $id])->first();
    
            //Telegram Group  Amount
            $response['detail']['telegram_link'] =  $userSocialShare->telegram_group;
            if($userSocialShare->telegram_group_status && !empty($userSocialShare->telegram_group)){

                $totalAUDAmount += 200;
                $response['detail']['telegram_group'] =  true;
            }else{
                $response['detail']['telegram_group'] =  false;
            }

            //Telegram Username  Amount
            $response['detail']['telegram_username_link'] =  $userSocialShare->telegram_username;
            if($userSocialShare->telegram_username_status && !empty($userSocialShare->telegram_username)){

                $totalAUDAmount += 200;
                $response['detail']['telegram_username'] =  true;
            }else{
                $response['detail']['telegram_username'] =  false;
            }

            //Blogger Like Amount
            $response['detail']['blogger_link'] =  $userSocialShare->blogger;
            if($userSocialShare->blogger_status && !empty($userSocialShare->blogger)){
                $totalAUDAmount += 400;
                $response['detail']['blogger'] =  true;
            }else{
                $response['detail']['blogger'] =  false;
            }

            //Facebook Like Amount
            $response['detail']['facebook_link'] =  $userSocialShare->facebook;
            if($userSocialShare->facebook_status && !empty($userSocialShare->facebook)){
                $totalAUDAmount += 200;
                $response['detail']['facebook'] =  true;
            }else{
                $response['detail']['facebook'] =  false;
            }

            //Twitter Like Amount
            $response['detail']['twitter_link'] =  $userSocialShare->twitter;
            if($userSocialShare->twitter_status && !empty($userSocialShare->twitter)){
                $totalAUDAmount += 200;
                $response['detail']['twitter'] =  true;
            }else{
                $response['detail']['twitter'] =  false;
            }

            //Embeded code sharing amount
            $response['detail']['video_for_us_link'] =  $userSocialShare->video_for_us;
            if($userSocialShare->video_for_us_status && !empty($userSocialShare->video_for_us)){
                $response['detail']['video_for_us'] =  true;
                $totalAUDAmount += 300;
            }else{
                $response['detail']['video_for_us'] =  false;
            }

            //Instagram Like Amount
            $response['detail']['instagram_link'] =  $userSocialShare->instagram;
            if($userSocialShare->instagram_status && !empty($userSocialShare->instagram)){
                $response['detail']['instagram'] =  true;
                $totalAUDAmount += 200;
            }else{
                $response['detail']['instagram'] =  false;
            }


            //Embeded code sharing amount
            $response['detail']['sharing_embed_code_link'] =  $userSocialShare->sharing_embed_code;
            if($userSocialShare->sharing_embed_code_status && !empty($userSocialShare->sharing_embed_code)){
                $response['detail']['sharing_embed_code'] =  true;
                $totalAUDAmount += 200;
            }else{
                $response['detail']['sharing_embed_code'] =  false;
            }

            //engaging_post sharing amount
            $response['detail']['engaging_post_link'] =  $userSocialShare->engaging_post;
            if($userSocialShare->engaging_post_status && !empty($userSocialShare->engaging_post)){
                $response['detail']['engaging_post'] =  true;
                $totalAUDAmount += 200;
            }else{
                $response['detail']['engaging_post'] =  false;
            }


            //chatezy_link sharing amount
            $response['detail']['chatezy_link'] =  $userSocialShare->chatezy;
            if($userSocialShare->chatezy_status && !empty($userSocialShare->chatezy)){
                $response['detail']['chatezy'] =  true;
                $totalAUDAmount += 200;
            }else{
                $response['detail']['chatezy'] =  false;
            }
              //chatezy_facebook_share sharing amount
              $response['detail']['chatezy_facebook_share_link'] =  $userSocialShare->chatezy_facebook_share;
              if($userSocialShare->chatezy_facebook_share_status && !empty($userSocialShare->chatezy_facebook_share)){
                  $response['detail']['chatezy_facebook_share'] =  true;
                  $totalAUDAmount += 100;
              }else{
                  $response['detail']['chatezy_facebook_share'] =  false;
              }


            
            //tradezy_on_twitter sharing amount
            $response['detail']['tradezy_on_twitter_link'] =  $userSocialShare->tradezy_on_twitter;
            if($userSocialShare->tradezy_on_twitter_status && !empty($userSocialShare->tradezy_on_twitter)){
                $response['detail']['tradezy_on_twitter'] =  true;
                $totalAUDAmount += 100;
            }else{
                $response['detail']['tradezy_on_twitter'] =  false;
            }


            //tradezy_on_facebook sharing amount
            $response['detail']['tradezy_on_facebook_link'] =  $userSocialShare->tradezy_on_facebook;
            if($userSocialShare->tradezy_on_facebook_status && !empty($userSocialShare->tradezy_on_facebook)){
                $response['detail']['tradezy_on_facebook'] =  true;
                $totalAUDAmount += 100;
            }else{
                $response['detail']['tradezy_on_facebook'] =  false;
            }


            //tradezy_on_facebook sharing amount
            $response['detail']['chatezy_on_twitter_link'] =  $userSocialShare->chatezy_on_twitter;
            if($userSocialShare->chatezy_on_twitter_status && !empty($userSocialShare->chatezy_on_twitter)){
                $response['detail']['chatezy_on_twitter'] =  true;
                $totalAUDAmount += 100;
            }else{
                $response['detail']['chatezy_on_twitter'] =  false;
            }


            //Linkdn Like Amount
            // $response['detail']['linkedin_link'] =  $userSocialShare->linkedin;
            // if($userSocialShare->linkedin_status && !empty($userSocialShare->linkedin)){
            //     $response['detail']['linkedin'] =  true;
            //     $totalAUDAmount += 500;
            // }else{
            //     $response['detail']['linkedin'] =  false;
            // }

            // //Medium Like Amount
            // $response['detail']['medium_link'] =  $userSocialShare->medium;
            // if($userSocialShare->medium_status && !empty($userSocialShare->medium)){
            //     $response['detail']['medium'] =  true;
            //     $totalAUDAmount += 500;
            // }else{
            //     $response['detail']['medium'] =  false;
            // }

            

            
            //if($flag){

            //$response['detail'] = $userSocialShare;
            //}
            $response['amount'] = $totalAUDAmount;
            return $response;
        }else {
            //$response['detail'] = array();
            $response['amount'] = 0.00;
            return $response;
        }


    }

     public function getReferralComissionTokens($id = null, $returnArray = false,$approved = false) {

    
        if ($id) {
            $return = [];
            $commission = (!$approved) ? $this->comissionFromSocial($id,$flag = true): $this->comissionFromSocialApproved($id);

            // $totalAUDAmount = $commission['amount'];//comment and assign 0 by pushpa madam
            $totalAUDAmount = 0;

            $return['user_level'] = $commission;
            $directReferral = $this->getUserReferral($id);
            // dd($directReferral);
            if($directReferral){

                foreach ($directReferral as $directRef) {
                    $comission_from_social =  (!$approved) ? $this->comissionFromSocial($directRef->id,$flag = false) : $this->comissionFromSocialApproved($directRef->id);
                    $totalAUDAmount += (($comission_from_social['amount'])*10/100);
                    if($returnArray && $totalAUDAmount > 0) {
                        $return['first_level'][$directRef->id] = [
                            'username' => $directRef->username,
                            'comission_from_social' => $comission_from_social,
                            'percentage'    => (($comission_from_social['amount'])*10/100)
                        ];
                    }

                    $secondReferral = $this->getUserReferral($directRef->id);

                    if($secondReferral){

                        foreach($secondReferral as $secondRef){

                            $comission_from_social = (!$approved) ? $this->comissionFromSocial($directRef->id,$flag = false) : $this->comissionFromSocialApproved($directRef->id);
                            $totalAUDAmount += (($comission_from_social['amount'])*3/100);

                            if($returnArray && $totalAUDAmount > 0) {
                                $return['second_level'][$secondRef->id] = [
                                    'username' => $secondRef->username,
                                    'comission_from_social' => $comission_from_social,
                                    'percentage'    => (($comission_from_social['amount'])*3/100)
                                ];
                            }

                            $thirdReferral = $this->getUserReferral($secondRef->id);

                            if($thirdReferral){

                                foreach($thirdReferral as $thirdRef){


                                    $comission_from_social = (!$approved) ? $this->comissionFromSocial($directRef->id,$flag = false) : $this->comissionFromSocialApproved($directRef->id);
                                    $totalAUDAmount += (($comission_from_social['amount'])*1/100);

                                    if($returnArray && $totalAUDAmount > 0) {
                                        $return['third_level'][$thirdRef->id] = [
                                            'username' => $thirdRef->username,
                                            'comission_from_social' => $comission_from_social,
                                            'percentage'    => (($comission_from_social['amount'])*1/100)
                                        ];
                                    }

                                }
                            }

                        }
                    }

                }
            }


            // $query = TableRegistry::get('UserStake')->find()
            //     ->where(['user_id' => $id,'stake_coin_type' => 'earned']);
            // $amount = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();
            // // dd($totalAUDAmount,$amount);
            // $totalAUDAmount = (int)($totalAUDAmount - $amount['tokens']);
           
            if($returnArray) {
                $return['total_token'] = $totalAUDAmount;
                return $return;
            } else {
                return $totalAUDAmount;
            }


        } else {
            return 0.00;
        }
    }


    // public function getReferralComissionTokens($id = null, $returnArray = false,$approved = false) {

    
    //     if ($id) {
    //         $return = [];
    //         $commission = (!$approved) ? $this->comissionFromSocial($id,$flag = true): $this->comissionFromSocialApproved($id);

    //         $totalAUDAmount = $commission['amount'];

    //         $return['user_level'] = $commission;
    //         $directReferral = $this->getUserReferral($id);
    //         // dd($directReferral);
    //         if($directReferral){

    //             foreach ($directReferral as $directRef) {
    //                 $comission_from_social =  (!$approved) ? $this->comissionFromSocial($directRef->id,$flag = false) : $this->comissionFromSocialApproved($directRef->id);
    //                 $totalAUDAmount += (($comission_from_social['amount'])*10/100);
    //                 if($returnArray && $totalAUDAmount > 0) {
    //                     $return['first_level'][$directRef->id] = [
    //                         'username' => $directRef->username,
    //                         'comission_from_social' => $comission_from_social,
    //                         'percentage'    => (($comission_from_social['amount'])*10/100)
    //                     ];
    //                 }

    //                 $secondReferral = $this->getUserReferral($directRef->id);

    //                 if($secondReferral){

    //                     foreach($secondReferral as $secondRef){

    //                         $comission_from_social = (!$approved) ? $this->comissionFromSocial($directRef->id,$flag = false) : $this->comissionFromSocialApproved($directRef->id);
    //                         $totalAUDAmount += (($comission_from_social['amount'])*3/100);

    //                         if($returnArray && $totalAUDAmount > 0) {
    //                             $return['second_level'][$secondRef->id] = [
    //                                 'username' => $secondRef->username,
    //                                 'comission_from_social' => $comission_from_social,
    //                                 'percentage'    => (($comission_from_social['amount'])*3/100)
    //                             ];
    //                         }

    //                         $thirdReferral = $this->getUserReferral($secondRef->id);

    //                         if($thirdReferral){

    //                             foreach($thirdReferral as $thirdRef){


    //                                 $comission_from_social = (!$approved) ? $this->comissionFromSocial($directRef->id,$flag = false) : $this->comissionFromSocialApproved($directRef->id);
    //                                 $totalAUDAmount += (($comission_from_social['amount'])*1/100);

    //                                 if($returnArray && $totalAUDAmount > 0) {
    //                                     $return['third_level'][$thirdRef->id] = [
    //                                         'username' => $thirdRef->username,
    //                                         'comission_from_social' => $comission_from_social,
    //                                         'percentage'    => (($comission_from_social['amount'])*1/100)
    //                                     ];
    //                                 }

    //                             }
    //                         }

    //                     }
    //                 }

    //             }
    //         }


    //         // $query = TableRegistry::get('UserStake')->find()
    //         //     ->where(['user_id' => $id,'stake_coin_type' => 'earned']);
    //         // $amount = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();
    //         // // dd($totalAUDAmount,$amount);
    //         // $totalAUDAmount = (int)($totalAUDAmount - $amount['tokens']);
           

    //         if($returnArray) {
    //             $return['total_token'] = $totalAUDAmount;
    //             return $return;
    //         } else {
    //             return $totalAUDAmount;
    //         }


    //     } else {
    //         return 0.00;
    //     }
    // }

    /**
     * get CMS content by id
     * @param number $id
     * @return []
     */
    public function getCmscontent($id = Null) {
        $this->Cms = TableRegistry::get('Cms');
        $cms = $this->Cms->get($id);
        return $cms;
    }

    public function getUserOpenTicketCount($id) {
        $this->Tickets = TableRegistry::get('Tickets');
        $options['conditions'][] = ['user_id' => $id, "is_replied" => 0, "status" => 1];
        $tickets = $this->Tickets->find('all', $options)->count();
        return $tickets;
    }

    public function getTotalOpenTicketCount() {
        $this->Tickets = TableRegistry::get('Tickets');
        $options['conditions'][] = ["is_replied" => 0, "status" => 1];
        $tickets = $this->Tickets->find('all', $options)->count();
        return $tickets;
    }

    /**
     * fetch the number of total purchased tokens to be shown on the admin panel dashboard hence the purchased tokens will be fetched for all the users...
     * @return float
     */
     public function getTotalPurchasedTokens($type = '') {
        $query = TableRegistry::get('Transactions')->find()
            ->where([
                'is_claimed' => '0',
                'is_deleted' => '0',
                'status' => 'confirmed'
            ]);
        $query            = $query->select(['purchased_tokens' => $query->func()->sum('tokens')]);

        

        if($type == 'audb'){
            $query = $query->select(['purchased_tokens' => $query->func()->sum('extra_audb')]);
        }

        if($type == 'aude'){
            $query = $query->select(['purchased_tokens' => $query->func()->sum('extra_aude')]);
        }

        $purchased_tokens = $query->first()->toArray();

        /*Added transfered token also By Chintesh k */

        $traquery  = TableRegistry::get('TransferredToken')->find()->where([
                'is_deleted' => '0',
                ]);

        if($type == 'aud')
            $transferred_tokens = $traquery->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();
        elseif($type == 'aude')
            $transferred_tokens = $traquery->select(['tokens' => $query->func()->sum('token_aude')])->first()->toArray();
        else
            $transferred_tokens = $traquery->select(['tokens' => $query->func()->sum('token_audb')])->first()->toArray();

        // $traquery  = $traquery->select(['transfered_tokens' => $traquery->func()->sum('tokens')]);
        // $trans_tokens = $traquery->first()->toArray();
        /*Added transfered token also  By Chintesh k */

        if ($purchased_tokens['purchased_tokens'] != "") {
            return (float) $purchased_tokens['purchased_tokens'] + (float) $transferred_tokens['transfered_tokens'];
        } else {
            return 0.00;
        }
    }


    /**
     * get the total number of tokens claimed for all the users to be listed in the admin panel
     * @return number  total number of tokens claimed by all the users..
     */
    public function getTotalClaimedTokens() {
        $query = TableRegistry::get('ClaimTokens')->find();
        $query = $query->select(['claimed_tokens' => $query->func()->sum('tokens')]);
        $claimed_tokens = $query->first()->toArray();
        if ($claimed_tokens['claimed_tokens'] != "") {
            return (float) $claimed_tokens['claimed_tokens'];
        } else {
            return 0.00;
        }
    }

    public function getChatezyTransferTokensForReceiverTotal($token_type,$email) {
        $query = TableRegistry::get('ChatezyTokensTransfer')->find()
                    ->where(['receiver_email' => $email,'token_type' => $token_type]);;
        $query = $query->select(['tokens' => $query->func()->sum('amount'),'created_at']);
        $chatezy_tokens = $query->first()->toArray();

        
        
        if ($chatezy_tokens['tokens'] != "") {
            return (float) $chatezy_tokens['tokens'];
        } else {
            return 0.00;
        }
    }


    public function getChatezyTransferTokensForSenderTotal($token_type,$email) {
        $query = TableRegistry::get('ChatezyTokensTransfer')->find()
                    ->where(['sender_email' => $email,'token_type' => $token_type]);;
        $query = $query->select(['tokens' => $query->func()->sum('amount'),'created_at']);
        $chatezy_tokens = $query->first()->toArray();

        
        if ($chatezy_tokens['tokens'] != "") {
            return (float) $chatezy_tokens['tokens'];
        } else {
            return 0.00;
        }
    }


    /**
     * get the total number of tokens which are transfered from chatezy platform
     * @return number  total number of tokens chatezy by all the users..
     */
    public function getChatezyTransferTokensForSender($token_type,$email) {
        $query = TableRegistry::get('ChatezyTokensTransfer')->find()
                    ->where(['sender_email' => $email,'token_type' => $token_type]);;
        $query = $query->select(['tokens' => $query->func()->sum('amount'),'created_at']);
        $chatezy_tokens = $query->first()->toArray();

        $register_date = isset($chatezy_tokens['created_at']) ? date('Y-m-d',strtotime($chatezy_tokens['created_at'])) : '';
        if ($chatezy_tokens['tokens'] != "" && $register_date != '' && $register_date <= '2024-01-25') {
            return (float) $chatezy_tokens['tokens'];
        } else {
            return 0.00;
        }
    }


    public function getChatezyTransferTokensForReceiver($token_type,$email) {
        $query = TableRegistry::get('ChatezyTokensTransfer')->find()
                    ->where(['receiver_email' => $email,'token_type' => $token_type]);;
        $query = $query->select(['tokens' => $query->func()->sum('amount'),'created_at']);
        $chatezy_tokens = $query->first()->toArray();

        $register_date = isset($chatezy_tokens['created_at']) ? date('Y-m-d',strtotime($chatezy_tokens['created_at'])) : '';
        
        if ($chatezy_tokens['tokens'] != "" && $register_date != '' && $register_date <= '2024-01-25') {
            return (float) $chatezy_tokens['tokens'];
        } else {
            return 0.00;
        }
    }

    /**
     * get the total number of tokens which are transfered from chatezy platform
     * @return number  total number of tokens chatezy by all the users..
     */
    public function getChatezyTransferTokensForSenderVesting($token_type,$email) {
        $query = TableRegistry::get('ChatezyTokensTransfer')->find()
                    ->where(['sender_email' => $email,'token_type' => $token_type])->toArray();

        $tokens = 0.00;
        foreach($query as $chatezy_tokens){

            $chatezy_transfer_date = date('Y-m-d',strtotime($chatezy_tokens['created_at']));
            if($chatezy_tokens['amount'] != "" && $chatezy_transfer_date > '2024-01-25'){
                $tokens += $chatezy_tokens['amount'];
            }

        }

        return (float) $tokens;




        // $query = $query->select(['tokens' => $query->func()->sum('amount'),'created_at']);
        // $chatezy_tokens = $query->first()->toArray();

        // $register_date = isset($chatezy_tokens['created_at']) ? date('Y-m-d',strtotime($chatezy_tokens['created_at'])) : '';

        // if ($chatezy_tokens['tokens'] != "" && $register_date != '' && $register_date > '2024-01-25') {
        //     return (float) $chatezy_tokens['tokens'];
        // } else {
        //     return 0.00;
        // }
    }


    public function getChatezyTransferTokensForReceiverVesting($token_type,$email) {
        $query = TableRegistry::get('ChatezyTokensTransfer')->find()
                    ->where(['receiver_email' => $email,'token_type' => $token_type])->toArray();
        

        $tokens = 0.00;
        foreach($query as $chatezy_tokens){

            $chatezy_transfer_date = date('Y-m-d',strtotime($chatezy_tokens['created_at']));
            if($chatezy_tokens['amount'] != "" && $chatezy_transfer_date > '2024-01-25'){
                $tokens += $chatezy_tokens['amount'];
            }

        }

        return (float) $tokens;


        // $query = $query->select(['tokens' => $query->func()->sum('amount'),'created_at']);
        // $chatezy_tokens = $query->first()->toArray();
        // $register_date = isset($chatezy_tokens['created_at']) ? date('Y-m-d',strtotime($chatezy_tokens['created_at'])) : '';
        
        // if ($chatezy_tokens['tokens'] != "" && $register_date != '' && $register_date > '2024-01-25') {//here add chatezy tokens only after 25 jan
        //     return (float) $chatezy_tokens['tokens'];
        // } else {
        //     return 0.00;
        // }
    }


    public function getTradezyOrderShippingFee($email = '') {
        

        // $query = TableRegistry::get('TradezyOrderShippingFee')->find()->where(['order_status' => '1']);
        $query = TableRegistry::get('TradezyOrderShippingFee')->find();

        if($email != 'peter@aussiedigital.io' && $email != ''){

            $query = TableRegistry::get('TradezyOrderShippingFee')->find()
                ->where(['email' => $email]);

        }
        $total_tokens = $query->select(['shipping_add' => $query->func()->sum('shipping_fee'),'refund_type','order_status'])->toArray();
        $shipping_plus = 0;
        $shipping_cancel = 0;

        foreach($total_tokens  as $tk){
            $shipping_plus += !empty($tk['shipping_add']) ? $tk['shipping_add'] : 0;
        }
        foreach($total_tokens  as $tk){
            if($tk['order_status'] == '0' && $tk['refund_type'] == 'full'){
                $shipping_cancel += !empty($tk['shipping_add']) ? $tk['shipping_add'] : 0;
            }
        }

        return $shipping_plus - $shipping_cancel;

        
    }


}
