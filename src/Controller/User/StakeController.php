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
class StakeController extends UserController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->Auth->allow(['updateMatureStake']);
    }

    public function initialize() {
        parent::initialize();
        $this->loadComponent('Currency');
        $this->loadModel('UserMint');
        $this->loadModel('StakeDuration');
        $this->loadModel('UserStake');
        $this->loadModel('UserStakeClaim');
        $this->loadModel('Users');
        // $this->updateUserStake();
        $this->updateUserStakeForVesting();
        $this->updateMatureStake();


    }

//     status
// duration
// maturity_date
// updated_at
// updated_by


    /**
     * function to get the maturity amount as per number of days given
     * @param integer total tokens invested
     * @param integer number of days
     * @param float   rate of intrest
     * @return integer   Maturity ammont
     */
    private function calculate_maturity($token_type='aud',$tokens,$days,$rate=0.33)
    {
        /*
        * added by niraj lal rahi to calculate dynamic stake interest
        * */
        $this->loadModel("Settings");
        $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
        if(!empty($defaultSetting)){
            $setting = json_decode($defaultSetting->setting_value);
            if(isset($setting->aud_percentage)){
                $per = $token_type.'_percentage';
                $monthlyPercentage  = $setting->$per;
            }else{
                $monthlyPercentage = 10;
            }
        }else{
            $monthlyPercentage = 10;
        }

        $perDayPercentage = $monthlyPercentage/30;
//        dd($days);
        $intrest    =  ($days*($perDayPercentage)*$tokens)/100;
//        dd($intrest);
        return  (float)$intrest;
    }

    private function updateUserStake()
    {   

        if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';



        $user_id  =   $this->Auth->user('id');
        $this->UserStake->update_user_stake($user_id,$token_type);
    }

    

    private function updateUserStakeForVesting()
    {   

        if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';



        $user_id  =   $this->Auth->user('id');
        $this->UserStake->update_user_stake_for_vesting($user_id,$token_type);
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

    

    private function passiveTokens()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        return  $user->passive_stake;
    }

    private function passiveTokensAUDE()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        // echo $user->passive_stake_aude;die;
        return  $user->passive_stake_aude;
    }

    private function passiveTokensAUDB()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        return  $user->passive_stake_audb;
    }

    private function userWalletAddress()
    {
        $user_id  =   $this->Auth->user('id');
        $user   =   $this->Users->get($user_id);
        return  $user->wallet_id;
    }

    /**
     * load the view for the users to allow them to call the minting function of the AUDcoin smart contract...
     * @return View
     */
    public function index() {

        $this->set("active_tokens", $this->activeTokens());
        $this->set("passive_tokens", $this->passiveTokens());

        $stake_duration = $this->StakeDuration->find('all',
            [
                'order'     =>  ['StakeDuration.duration'=>'ASC'],
            ]);

        $this->loadModel('Settings');
        $minStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'min_stake_limit'])->first();
        $maxStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'max_stake_limit'])->first();

        $this->set("stake_duration", $stake_duration);
        $this->set("minStakeLimit", $minStakeLimit);
        $this->set('maxStakeLimit', $maxStakeLimit);
    }

    /**
     * function to get the coinage of wallet
     * @return JSON
     */
    public function initiate() {
        if ($this->request->is('ajax')) {
            if (isset($this->request->query['wallet'])) {
                $data = $this->Currency->getCoinAge($this->request->query['wallet']);
                if (isset($data["coinage"])) {
                    echo json_encode(['status' => true, "coinage" => $data["coinage"]]);
                    die;
                } else {
                    echo json_encode(["status" => false, "message" => "Please enter correct wallet id"]);
                    die;
                }
            } else {
                echo json_encode(["status" => false, "message" => "Please enter wallet id"]);
                die;
            }
        } else {
            $this->redirect(["controller" => "stake", "action" => "index"]);
        }
    }


    /**
     * Stake the number of tokens for the given duration
     *
     * @return Json
     */
    public function stakeTokens()
    {
        if ($this->request->is('ajax') && $this->request->is('post')) {

            if (isset($this->request->data['tokens']) && isset($this->request->data['duration'])) {
                $user_id            =   $this->Auth->user('id');
                $token_type         =   $this->request->data['type'];
                // $tokens_req         =   ($token_type == 'AUD') ? $this->request->data['tokens']: $this->request->data['tokens']*100;

                $tokens_req = $this->request->data['tokens'];

                if($token_type == 'USD'){
                    $tokens_req =  $this->request->data['tokens'];
                }

                /*Get Remain token according to token type*/

                if($this->request->query['token'] == 'aud')
                    $passive_tokens     =   $this->passiveTokens();
                elseif($this->request->query['token'] == 'aude')
                    $passive_tokens     =   $this->passiveTokensAUDE();
                else
                    $passive_tokens     =   $this->passiveTokensAUDB();

        
                $duration           =   $this->request->data['duration'];

                $this->loadModel('Settings');

                /*
                 * check if user is eligible for the staking
                 * */

                $user = $this->Users->find('all')->select('is_stake')->where(['id' => $user_id])->first();
                if(!empty($user)){
                    if($user->is_stake == '0'){
                        echo json_encode(["status" => false, "message" => "You are not eligible for staking."]);
                        die();
                    }
                }else{
                    echo json_encode(["status" => false, "message" => "You are not eligible for staking."]);
                    die();
                }

                /*
                 * check if requested token is more than his total remain tokens
                 * */


                /*
                 * check that admin set minimum nuber of coin to stake
                 * is less than or equal to stake token
                 *
                 * */

                $minStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'min_stake_limit'])->first();


                $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
                $monthlyPercentage = 10;
                if(!empty($defaultSetting)){
                $setting = json_decode($defaultSetting->setting_value);
                // echo "<pre>";
                // print_r($Setting);
                // die;
                    // if(isset($setting->aud_percentage)){
                    if(isset($setting->aud_amount)){//isko dekhna hai ye abi aud_amount kiya hai jisse iss cndition me chla jaaye
                        // $monthlyPercentage  = $setting->aud_percentage;
                        $per = $this->request->query['token'].'_amount';
                        $monthlyPercentage  = $setting->$per;
                    }
                }

                
                if($token_type == 'USD'){
                    if($tokens_req > $passive_tokens*$monthlyPercentage){//here passive token convert into dollar
                        echo json_encode(["status" => false, "message" => "You do not have enough token to stake."]);
                        die;
                    }
                }else{
                    if($tokens_req > $passive_tokens){
                        echo json_encode(["status" => false, "message" => "You do not have enough token to stake."]);
                        die;
                    }
                }
        

                if($minStakeLimit && $minStakeLimit->setting_value > 0){
                    // if(($minStakeLimit->setting_value*100) > $tokens_req) {
                    if($token_type == 'USD'){
                        if(($minStakeLimit->setting_value) > $tokens_req) {//token convert into dollar
                            echo json_encode(["status" => false, "message" => "Token is less than minimum stake limit."]);
                            die;
                        }
                    }else{
                        if(($minStakeLimit->setting_value) > $tokens_req*$monthlyPercentage) {//token convert into dollar
                            echo json_encode(["status" => false, "message" => "Token is less than minimum stake limit."]);
                            die;
                        }
                    }

                    
                }

                $maxStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'max_stake_limit'])->first();

                if($maxStakeLimit && $maxStakeLimit->setting_value > 0){

                 /*
                  * added by niraj to check daily limit of stake token
                  */
                    $query = TableRegistry::get('UserStake')->find()
                        ->where(['user_id' => $this->Auth->user('id'),'status'  => 1,'coin_type' => $this->request->query['token'],'DATE_FORMAT(UserStake.created, "%Y-%m-%d")=CURDATE()']);
                    $staked_tokens_a_day = $query->select(['tokens' => $query->func()->sum('tokens')])->first()->toArray();

                    if($token_type == 'USD'){
                        if(($staked_tokens_a_day['tokens']*$monthlyPercentage)+$tokens_req > $maxStakeLimit->setting_value){//check in dollar
                            echo json_encode(["status" => false, "message" => "Your daily limit is crossed of 1000000."]);
                            die;
                        }
                    }else{
                        if(($staked_tokens_a_day['tokens']+$tokens_req)*$monthlyPercentage > $maxStakeLimit->setting_value){//check in dollar
                            echo json_encode(["status" => false, "message" => "Your daily limit is crossed of 1000000."]);
                            die;
                        }
                    }
                    /*
                     * end here
                     * added by niraj to check daily limit of stake token
                     */

                    /*$user_staked_tokens = $this->activeTokens()+$tokens_req;
                    if($maxStakeLimit->setting_value*100 < $user_staked_tokens) {
                        echo json_encode(["status" => false, "message" => "Please stake tokens smaller then or equal to the Maximum Stake Limit."]);
                        die;
                    }*/
                }


                if($token_type == 'USD'){
                    $tokens_req = $tokens_req/$monthlyPercentage; //convert into aud,aude and audb 
                }
                $UserStake                  =   $this->UserStake->newEntity();
                $UserStake->user_id         =   $user_id;
                $UserStake->tokens          =   $tokens_req;
                $UserStake->tokens_in_dollar          =   str_replace("$","",$this->request->data['tokens_in_dollar']);
                $UserStake->duration        =   $duration;
                $UserStake->maturity_date   =   time() + $duration*24*60*60;
                $UserStake->coin_type                  =   !empty($this->request->query['token']) ? strtoupper($this->request->query['token']): 'AUD';
                $UserStake->mature_intrest  =   $this->calculate_maturity($this->request->query['token'],$tokens_req,$duration);
                // if(isset($this->request->data['purchased_type']))
                //     $UserStake->stake_coin_type = $this->request->data['purchased_type'];
                // if(isset($this->request->data['earned_type']))
                //     $UserStake->stake_coin_type = $this->request->data['earned_type'];

                // echo "<pre>";
                // print_r($UserStake);
                // die;


                $this->UserStake->save($UserStake);

                echo json_encode(['status' => true, "message" => $tokens_req." ".$this->request->query['token']." tokens have been added successfully."]);
                die;

            } else {
                echo json_encode(["status" => false, "message" => "Invalid request"]);
                die;
            }
        } else {
            $this->redirect(["controller" => "stake", "action" => "index"]);
        }
    }

    /**
     * Transfer number of tokens from User STake to Admin Stake
     * and from Admin ETH wallet to user ETH Wallet
     *
     * @return Json
     */
    public function stakeClaim()
    {
        if ($this->request->is('ajax') && $this->request->is('post')) {

            if (isset($this->request->data['claim'])) {
                $this->loadModel('Users');
                $userWalletAddress  =   $this->userWalletAddress();
                if(is_null($userWalletAddress)) {
                    echo json_encode(["status" => false, "message" => "You need to add your wallet address in which we have to transfer the tokens."]);
                    die;
                }
                $user_id            =   $this->Auth->user('id');
                $user = $this->Users->find('all')->select('is_stake')->where(['id' => $user_id])->first();
                if(!empty($user)){
                    if($user->is_stake == '0'){
                        echo json_encode(["status" => false, "message" => "You are not eligible for staking."]);
                        die();
                    }
                }else{
                    echo json_encode(["status" => false, "message" => "You are not eligible for staking."]);
                    die();
                }

                $tokens_req         =   $this->request->data['claim'];
                $passive_tokens     =   $this->passiveTokens();

                $twenty_percent_token = $passive_tokens*(20/100);

                if($tokens_req > $twenty_percent_token){
                    echo json_encode(["status" => false, "message" => "More than 20% of remaining tokens requested for stake."]);
                    die;
                }

                $UserStakeClaim                  =   $this->UserStakeClaim->newEntity();
                $UserStakeClaim->user_id         =   $user_id;
                $UserStakeClaim->tokens          =   $tokens_req;

                $this->UserStakeClaim->save($UserStakeClaim);

                $adminWalletAddress =   Configure::read('Wallet.Address');

                $adminPrivateKey    =   Configure::read('Wallet.PrivateKey');

                $transaction = $this->Currency->transfer($tokens_req, $adminWalletAddress, $userWalletAddress, $count = "", "AUD", $adminPrivateKey);

                $url = "<a target='_blank' href='https://ropsten.etherscan.io/tx/" . $transaction['hash'] . "'>Check Transfer Transaction</a>";



                echo json_encode(["status" => true, "message" => "Transaction successfully create.You may check the token transfer transaction by clicking on the link : $url"]);
                die;

            } else {
                echo json_encode(["status" => false, "message" => "Invalid request"]);
            }
        } else {
            $this->redirect(["controller" => "stake", "action" => "index"]);
        }
    }

    public function history(){
        //$this->redirect('user/');

    }

    /**
     * function to get the history of staking of user
     * @return JSON
     */
    public function historyLoad() {
        $this->autoRender = false;
        if ($this->request->is('get')) {
            $offset     =   $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit      =   $this->request->query['length'] ;
            $user_id    =   $this->Auth->user('id');
            echo  $this->UserStake->get_user_stake_history($limit,$offset,$user_id);
        }
    }
    public function historyLoadNew() {
        $this->autoRender = false;

        if ($this->request->is('get')) {

        if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';

            /*
             * added by niraj lal rahi to calculate dynamic stake interest
             * */
            $this->loadModel("Settings");
            $this->loadModel("Daily_stake_interest_history");
            $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();

                // $defaultSettingDaily = $this->Settings->find()->where(['name' => 'daily_stake_interest'])->first();
            $defaultSettingDaily = $this->Daily_stake_interest_history->find('all',['order'=>'id desc'])->first();
            // daily interest count
            if(!empty($defaultSettingDaily)){
                $setting_daily = json_decode($defaultSettingDaily->setting_value);
                $data_daily_interest = $this->get_daily_interest($setting_daily,$token_type);
            }
            //end

            if(!empty($defaultSetting)){
                $setting = json_decode($defaultSetting->setting_value);
                if(isset($setting->aud_percentage)){
                    // $monthlyPercentage  = $setting->aud_percentage;
                    $per = $token_type.'_percentage';
                    $monthlyPercentage  = $setting->$per;
                }else{
                    $monthlyPercentage = 10;
                }
            }else{
                $monthlyPercentage = 10;
            }

            $perDayPercentage = $monthlyPercentage/30;

            $offset     =   $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit      =   $this->request->query['length'] ;
            $user_id    =   $this->Auth->user('id');
            $this->loadModel('UserStake');
            $UserStakeCount = $this->UserStake->find();
            if($user_id){
                //$UserStakeCount->where(['UserStake.user_id' => $user_id]);
                $UserStakeCount->where(['UserStake.user_id' => $user_id,'UserStake.coin_type' => $token_type]);
            }

            $data['recordsTotal']       =   $UserStakeCount->count();
            $data['recordsFiltered']    =   $UserStakeCount->count();

            $options    =   array();
            if($user_id){
                $options['conditions'] = ['UserStake.user_id' => $user_id,'UserStake.coin_type' => $token_type,'UserStake.is_deleted' => 0];
            }
            $orderIndex = $this->request->query("order") ?$this->request->query("order")[0]["column"] : 0;
            $dir = $this->request->query("order") && $this->request->query("order")[0]["dir"] ? $this->request->query("order")[0]["dir"] : "DESC";

            if ($this->request->query("columns")[$orderIndex]["data"]) {
                if($this->request->query('columns')[$orderIndex]['data'] == 'created_date')
                    $orderByColumn = "UserStake.created";
                else
                    $orderByColumn = "UserStake.{$this->request->query('columns')[$orderIndex]['data']}";
            }else{
                $orderByColumn = "UserStake.id";
                $dir = "DESC";
            }
            $options['order'] = [$orderByColumn =>$dir];
            $options['limit'] = $limit;
            $options['offset'] = $offset;
            $percentage = $perDayPercentage/100;

            $stakes = $UserStakeCount->find('all',$options)
                ->select(
                    ['created_date' => $UserStakeCount->func()->date_format([
                        'UserStake.created' => 'identifier',
                        "'%m-%d-%Y'" => 'literal',
                    ]),
                        'mature_date' => $UserStakeCount->func()->date_format([
                            'UserStake.maturity_date' => 'identifier',
                            "'%m-%d-%Y'" => 'literal'
                        ]),
                        'tokens','tokens_in_dollar','status',
                        'UserStake.id',
                        // 'current_value' => "UserStake.tokens_in_dollar+(DATEDIFF(NOW(),UserStake.created)*UserStake.tokens_in_dollar*$percentage)",
                        'total_value' => '(CASE WHEN NOW() >= UserStake.maturity_date THEN UserStake.tokens+UserStake.mature_intrest ELSE "-" END)',
                        'duration','mature_intrest'
                    ])->contain('Users');

            $data["data"] = $stakes;

            $userStakesCurrentValueHistoryPage = $this->get_current_value_interest([],$data["data"],$setting_daily,$token_type);

            // $arr = [];

            // foreach($data["data"] as $dt){
            //     echo "<pre>";
            //     print_r($dt);die;
            // }
            // print_r($arr);
            echo json_encode($data);

        }
    }

    /**
     * function to get the coinage of wallet
     * @return JSON
     */
    public function coinage() {
        if ($this->request->is('ajax')) {
            if (isset($this->request->query['wallet'])) {
                $data = $this->Currency->getCoinAge($this->request->query['wallet']);
                if (isset($data["coinage"])) {
                    echo json_encode(['status' => true, "coinage" => $data["coinage"]]);
                    die;
                } else {
                    echo json_encode(["status" => false, "message" => "Please enter correct wallet id"]);
                    die;
                }
            } else {
                echo json_encode(["status" => false, "message" => "Please enter wallet id"]);
                die;
            }
        } else {
            $this->redirect(["controller" => "stake", "action" => "index"]);
        }
    }



    /**
     * Mint the tokens for the users provided the wallet id for which we need to mint the tokens and the token type can be 'AUD' or 'DIGI'
     * @return Json
     */
    public function mint() {
        if ($this->request->is('ajax') && $this->request->is('post')) {
            if (isset($this->request->data['wallet']) && isset($this->request->data['token'])) {
                $resonse = $this->Currency->mintTokens($this->request->data["wallet"], $this->request->data["token"]);
                if (isset($resonse["data"])) {
                    $this->loadModel('UserMint');
                    $userMint = $this->UserMint->newEntity();
                    $userMint->user_id = $this->Auth->user('id');
                    $this->UserMint->save($userMint);

                    echo json_encode(['status' => true, "hash" => $resonse["data"]]);
                    die;
                } else {
                    echo json_encode(["status" => false, "message" => "Invalid request"]);
                    die;
                }
            } else {
                echo json_encode(["status" => false, "message" => "Invalid request"]);
                die;
            }
        } else {
            $this->redirect(["controller" => "stake", "action" => "index"]);
        }
    }


    /**
     * get the balance of the tokens for a wallet address.
     * @return Json
     */
    public function tokenBalance() {
        if ($this->request->is('ajax')) {
            $result = $this->Currency->getBalance($this->request->query['wallet'], $this->request->query['token']);
            if (isset($result["balance"])) {
                echo json_encode(['status' => true, "balance" => $result["balance"]]);
                die;
            } else {
                echo json_encode(["status" => false, "message" => "Invalid request"]);
                die;
            }
        } else {
            $this->redirect(["controller" => "stake", "action" => "index"]);
        }
    }

    /**
     * Call from Scheduler
     * test here by making a get request
     * Maturity Status
     */

    public function updateMatureStake()
    {
        // echo $this->UserStake->update_maturity_status(); die();
        //echo $this->UserStake->update_maturity_status(); 
    }
    /*
     * added by niraj lal rahi
     * to stake new page with graph feature
     * */

    public function indexNew() {
        /*
         * added by niraj lal rahi to calculate dynamic stake interest
         * */
        $this->loadModel("Settings");
        $this->loadModel("Daily_stake_interest_history");

        if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';//it would be aud when aud active again

        $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();

        // $defaultSettingDaily = $this->Settings->find()->where(['name' => 'daily_stake_interest'])->first();
        $defaultSettingDaily = $this->Daily_stake_interest_history->find('all',['order'=>'id desc'])->first();
        // daily interest count
        if(!empty($defaultSettingDaily)){
            $setting_daily = json_decode($defaultSettingDaily->setting_value);
            $data_daily_interest = $this->get_daily_interest($setting_daily,$token_type);
        }
        //end


        // its before daily interest
        if(!empty($defaultSetting)){
            $setting = json_decode($defaultSetting->setting_value);
            if(isset($setting->aud_percentage)){
                $per = $token_type.'_percentage';
                $per_amount = $token_type.'_amount';

                $per_amount_per = $setting->$per_amount;
                $monthlyPercentage  = $setting->$per;
            }else{
                $per_amount = .01;
                $monthlyPercentage = 10;
            }
        }else{
                $per_amount = .01;
                $monthlyPercentage = 10;
        }
        
        
        $perDayPercentage = $monthlyPercentage/30;
        //end

        


        ## get the list of user stake before daily interest set
        $StakesDataBeforeDailyInterest = $this->UserStake->find()
            ->select(['UserStake.id','UserStake.tokens','UserStake.coin_type','UserStake.created',
                'maturity' => 'DATE_FORMAT(UserStake.maturity_date, "%Y, %m, %d %H:%i:%s")'])->where(
                ['user_id' => $this->Auth->user("id"),'NOW() < maturity_date','created <= "2023-10-14 11:59:59"','status' => '1','coin_type' => $token_type]
            )->toArray();
     

        
        $total_earn_from_interest = 0;

        if(count($StakesDataBeforeDailyInterest) > 0){
            $total_earn_from_interest = $this->get_token_interest_before_daily_interest($StakesDataBeforeDailyInterest,$token_type);
            $total_earn_from_interest = $total_earn_from_interest/100;//convert into dollar
        }

        $total_earn_daily = $data_daily_interest/100; //ye htana hai
        
        
        $total_earn_from_interest_with_daily = $total_earn_from_interest + $total_earn_daily;

        $stake_duration = $this->StakeDuration->find('all',
            [
                'order'     =>  ['StakeDuration.duration'=>'ASC'],
            ]);

        $this->loadModel('Settings');
        $minStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'min_stake_limit'])->first();
        $maxStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'max_stake_limit'])->first();
        $stakeConfiguration = $this->Settings->find('all')->where(['Settings.name' => 'stake-configuration'])->first();


        $userStakes = $this->UserStake->find()
            ->select(['UserStake.id','UserStake.tokens','UserStake.tokens_in_dollar','UserStake.coin_type','UserStake.created',
                'maturity' => 'DATE_FORMAT(UserStake.maturity_date, "%Y, %m, %d %H:%i:%s")',
                'maturity_format' => 'DATE_FORMAT(UserStake.maturity_date, "%d/%m/%Y")',
                'days_diff' => 'DATEDIFF(NOW(),UserStake.created)'])->where(
                ['user_id' => $this->Auth->user("id"),
                    'NOW() < maturity_date','status' => '1','coin_type' => $token_type]
            )->toArray();

        

        // echo $per_amount;die;
        foreach($userStakes as $stake){
            $stake['tokens_in_dollar'] = $stake['tokens']*$per_amount_per;//here token convert into dollar
        }


         $userStakesCurrentValue = $this->get_current_value_interest($StakesDataBeforeDailyInterest,$userStakes,$setting_daily,$token_type);

        $weekly_interest_data = $this->get_weekly_interest_rate($token_type,$defaultSettingDaily);

        $user_id = $this->Auth->user("id");
        

        $this->set("user_id",$user_id);
        $this->set("token_type",$token_type);
        $this->set("weekly_interest_data",$weekly_interest_data);
        $this->set("user_stakes", $userStakes);
        $this->set("stake_duration", $stake_duration);
        $this->set("minStakeLimit", $minStakeLimit);
        $this->set('maxStakeLimit', $maxStakeLimit);
        $this->set("active_tokens", $this->activeTokens());
        $this->set("active_tokens_aude", $this->activeTokensAUDE());
        $this->set("active_tokens_audb", $this->activeTokensAUDB());
        $this->set("passive_tokens", $this->passiveTokens());
        $this->set("passive_tokens_aude", $this->passiveTokensAUDE());
        $this->set("passive_tokens_audb", $this->passiveTokensAUDB());
        $this->set('stakeConfiguration',$stakeConfiguration);
        $this->set("active_tokens_dgp", 0);
        $this->set("active_tokens_dgr", 0);
        $this->set("per_day_percentage", number_format((float)$perDayPercentage, 2, '.', '') );
        $this->set('earn_from_interest',number_format((float)$total_earn_from_interest_with_daily, 2, '.', ''));
        $this->set('total_earn_daily',number_format((float)$total_earn_daily, 2, '.', ''));
        $this->set('total_earn_from_interest',number_format((float)$total_earn_from_interest, 2, '.', ''));


    }

    


    /*
     * added by Vibhor
     * 
     */

    public function get_current_value_interest($StakesDataBeforeDailyInterest,$userStakes,$setting_daily,$token_type){

        $daily_interest_current_val = 0;
        $before_daily_interest_current_val = 0;

        foreach($userStakes as $us){
            
            $daily_interest_current_val = $this->get_daily_interest_for_current_value($setting_daily,$token_type,$us->id);
            $before_daily_interest_current_val = $this->get_token_interest_before_daily_interest_for_current_value($StakesDataBeforeDailyInterest,$token_type,$us->id);
            // echo $before_daily_interest_current_val;die;
            $us->current_val = $daily_interest_current_val/100+$before_daily_interest_current_val/100;

        }
        return $userStakes;

        

    }


    /*
     * added by Vibhor
     * */

    private function get_weekly_interest_rate($token_type,$defaultSetting){

        $final_arr = [];
        $perDayPercentage = 1;

        if(!empty($defaultSetting)){
            $setting = json_decode($defaultSetting->setting_value);
        }

        if(isset($setting->dayData)){
            $i = 0;
            $j=0;
            foreach($setting->dayData as $day){

            //$rec['date'] = date('j F', strtotime(+$j.' days'));
                $rec['date'] = date('j F', strtotime($day->interestDate));
                $rec['token_type'] = $token_type;
                $rec['interest_rate'] = $day->$token_type;
                
                
                //if(date('Y-m-d', strtotime(+$i.' days')) <= $day->interestDate){

                    $perDayPercentage  = $day->$token_type;
                    $rec['total_earn_from_interest'] = $this->UserStake->getTotalIntrestInDollars($this->Auth->user("id"),$rec['interest_rate'],$token_type);
                    $i++;
                //}
                array_push($final_arr,$rec);

                
            $j++;
        }
    }

    return $final_arr;
}


    /*
     * added by Vibhor
     * */

    private function get_token_interest_before_daily_interest($before_daily_interest,$token_type){

        $default = 0.33;
        $total_earn = 0;
        $current_date = date("Y-m-d");
        foreach($before_daily_interest as $interest){
            $total_earn += $this->UserStake->getTotalIntrestInDollars($this->Auth->user("id"),$default,$token_type);
        }
        return $total_earn;

    }


    /*
     * added by Vibhor
     * */

    private function get_daily_interest($setting_data,$token_type){

        $default = $token_type.'_defaultValue';
        $perDayPercentageDaily = $setting_data->$default;//get default value
        $endDate = $setting_data->endDate;
        $total_earn_daily = 0;
        $final_arr = [];
        $current_date = date("Y-m-d");
        $i = 0;
        $this->loadModel("Daily_stake_interest_history");
        $allData = $this->Daily_stake_interest_history->find('all',['order'=>'id asc']);
       
        foreach($allData as $dt){
            
            // echo $dt->interestDate;die;
            if($current_date == date('Y-m-d',strtotime($dt->interestDate))){
               break;
            }
            $perDayPercentageDaily = $dt->$token_type;
            $total_earn_daily += $this->UserStake->getTotalIntrestInDollarsDaily($this->Auth->user("id"),$perDayPercentageDaily,$token_type,date('Y-m-d',strtotime($dt->interestDate)),$stake_id);
            // echo $total_earn_daily;die;
        }

        return $total_earn_daily;

    }


    private function get_token_interest_before_daily_interest_for_current_value($before_daily_interest,$token_type,$stake_id = ''){

        $default = 0.33;
        $total_earn = 0;
        $current_date = date("Y-m-d");
        foreach($before_daily_interest as $interest){
            $total_earn += $this->UserStake->getTotalIntrestInDollarsForCurrentValue($this->Auth->user("id"),$default,$token_type,$stake_id);
        }
        return $total_earn;

    }


    


    /*
     * added by Vibhor
     * */

    private function get_daily_interest_for_current_value($setting_daily,$token_type,$stake_id = ''){

        $default = $token_type.'_defaultValue';
        $perDayPercentageDaily = $setting_data->$default;//get default value
        $endDate = $setting_data->endDate;
        $total_earn_daily = 0;
        $final_arr = [];
        $current_date = date("Y-m-d");
        $i = 0;
        $this->loadModel("Daily_stake_interest_history");
        $allData = $this->Daily_stake_interest_history->find('all',['order'=>'id asc']);
        foreach($allData as $dt){
            // echo $dt->interestDate;die;
            if($current_date == date('Y-m-d',strtotime($dt->interestDate))){
                
               break;
            }
            $perDayPercentageDaily = $dt->$token_type;
            
            $total_earn_daily += $this->UserStake->getTotalIntrestInDollarsDailyForCurrentValue($this->Auth->user("id"),$perDayPercentageDaily,$token_type,date('Y-m-d',strtotime($dt->interestDate)),$stake_id);
            // echo $total_earn_daily;die;
        }

        return $total_earn_daily;

    }
    
    public function historyNew() {

        $this->loadModel("Settings");
        if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';

        $stakeConfiguration = $this->Settings->find('all')->where(['Settings.name' => 'stake-configuration'])->first();
        $data = [];
        if(!empty($stakeConfiguration)){
            $data = json_decode($stakeConfiguration->setting_value);
        }

        $this->set("aud_tokens", $this->passiveTokens());
        $this->set("aude_tokens", $this->passiveTokensAUDE());
        $this->set("audb_tokens", $this->passiveTokensAUDB());
        $this->set('data',$data);
        $this->set("token_type", $token_type);

    }

    public function transaction(){

    }
    public function transactionList(){

        $this->autoRender = false;
        if ($this->request->is('get')) {
            $this->loadModel("UserStakeClaim");
            $record = $this->UserStakeClaim->find('all')->where(['user' => $this->Auth->user("id")]);
            $offset     =   $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit      =   $this->request->query['length'] ;
            $user_id    =   $this->Auth->user('id');
            $options    =   array();
            if($user_id){
                $options['conditions'] = ['UserStakeClaim.user_id' => $user_id];
            }
            $UserStakeCount = $this->UserStakeClaim->find('all',$options);

            $data['recordsTotal']       =   $UserStakeCount->count();
            $data['recordsFiltered']    =   $UserStakeCount->count();

            $options['order'] = ['UserStakeClaim.created_at'=>'desc'];
            $options['limit'] = $limit;
            $options['offset'] = $offset;
            $stakes = $this->UserStakeClaim->find('all',$options);

            $i = $offset + 1;
            foreach ($stakes->toArray() as $stake) {

                $maturity_date  =   date('M-d-Y',strtotime($stake->created_at));
                $staked_tokens  =   $stake->tokens;
                $status         =   "<span class='completeBtn'>Pending</span>";


                $data['data'][] = [$i, $maturity_date, $stake->tokens, $status];


                $i++;
            }
            if(empty($data['data'])){
                $data['data'] = [];
            }
            echo json_encode($data);
        }
    }

    public function deposit(){

    }
    public  function graph(){

    }
    public function zoomGraph(){

        $this->autoRender = false;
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

        $id = $this->Auth->user('id');
        $where = ['user_id' => $id];

        $stake = $this->UserStake->find('all',[
            'order' => 'UserStake.created  ASC'
        ])
            ->select([
                'days_diff' => 'DATEDIFF(NOW(),UserStake.created)',
                'created_date' => 'DATE_FORMAT(UserStake.created, "%Y-%m-%d")',
                'mature_date' => 'DATE_FORMAT(UserStake.maturity_date, "%Y-%m-%d")',
                'created','tokens','duration','status','mature_intrest'])->where($where)->toArray();


        $response = array();
        $countRecord = count($stake);

        if($countRecord){

            $days_diff = $stake[0]->days_diff*24;
            $date[] = $stake[0]->created_date;

            $perDayPercentage = $perDayPercentage/($stake[0]->days_diff*24);


            for($i=0;$i<=$days_diff;$i++){

                $date_interval = date('Y-m-d H:i:s', strtotime($stake[0]->created . " + $i hours"));
                $date[$i] = date('Y-m-d', strtotime($date_interval));

                $sum = 0;
                foreach ($stake as $key=> $stakes){

                    if(!in_array($stakes->mature_date, $date)) {

                        if (in_array($stakes->created_date, $date)) {

                            $sum = $sum + $stakes->tokens + ($stakes->tokens * ($perDayPercentage / 100) * $i);
                        }

                    }else {
                        if($stakes->mature_date == $date[$i-1]){

                            $sum = $sum - (($stakes->tokens + $stakes->mature_intrest )/24);
                        }

                    }

                }

                $response['values'][] = array(strtotime($date_interval)*1000,$sum,$sum*0.01);
            }
        }
        $response['unit'] = 'h';
        echo  json_encode($response);


    }
    public function generateGraphNewAgain(){

        $this->autoRender = false;
        if($this->request->is("post")) {
            $timestamp = $this->request->data('val');
            //$dataId = $this->request->data('data_key');

            $this->loadModel("UserStake");
            $id = $this->Auth->user('id');

            $token_type = $this->request->query['token'];
       
            $chart = array();
            // $token_type = !empty($this->request->query['token']) ? strtoupper($this->request->query['token']): 'AUD';

            /*
             * added by niraj lal rahi to calculate dynamic stake interest
             * */
            $this->loadModel("Settings");
            $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
            if(!empty($defaultSetting)){
                $setting = json_decode($defaultSetting->setting_value);
                $per = $token_type.'_percentage';
                $type_percentage = $token_type->$per;
                if(isset($setting->$type_percentage)){
                    $monthlyPercentage  = $type_percentage;
                }else{
                    $monthlyPercentage = 10;
                }
            }else{
                $monthlyPercentage = 10;
            }

            $perDayPercentage = $monthlyPercentage/30;

            $id = $this->Auth->user('id');
            $where = ['user_id' => $id,'coin_type' => $token_type];

            $stake = $this->UserStake->find('all',[
                'order' => 'UserStake.created  ASC'
            ])
                ->select([
                    'days_diff' => 'DATEDIFF(NOW(),UserStake.created)',
                    'created_date' => 'DATE_FORMAT(UserStake.created, "%Y-%m-%d")',
                    'mature_date' => 'DATE_FORMAT(UserStake.maturity_date, "%Y-%m-%d")',
                    'created','tokens','duration','status','mature_intrest'])->where($where)->toArray();


            $countRecord = count($stake);

            if($countRecord){
                $chart['result'] = array(
                    ['Time','USD']
                );

                $days_diff = $stake[0]->days_diff;
                $date[] = $stake[0]->created_date;

                $perDayPercentage = $perDayPercentage/($stake[0]->days_diff);

                for($i=0;$i<=$days_diff;$i++){

                    $date_interval = date('d-M-Y', strtotime($stake[0]->created . " + $i day"));
                    $date[$i] = date('Y-m-d', strtotime($date_interval));

                    $sum = 0;
                    foreach ($stake as $key=> $stakes){

                        if(!in_array($stakes->mature_date, $date)) {

                            if (in_array($stakes->created_date, $date)) {

                                $sum = $sum + $stakes->tokens + ($stakes->tokens * ($perDayPercentage / 100) * $i);
                            }

                        }else {
                            if($stakes->mature_date == $date[$i-1]){

                                $sum = $sum - (($stakes->tokens + $stakes->mature_intrest )/24);
                            }

                        }

                    }

                    array_push($chart['result'], array($date_interval,$sum*0.01));

                }

            }
            if($timestamp == 'week'){
                $oldArray = $chart['result'];
                $countResult = count($chart['result']);

                if($countResult > 7){
                    $chart['result'] = array(
                        ['Time','USD']
                    );
                    for($i=$countResult-7;$i<=$countResult+1;$i++){
                        //echo $i;
                        if(count($oldArray[$i]))
                            array_push($chart['result'], $oldArray[$i]);
                    }
                }

            }elseif($timestamp == 'month'){
                $oldArray = $chart['result'];
                $countResult = count($chart['result']);

                if($countResult > 30){
                    $chart['result'] = array(
                        ['Time','USD']
                    );
                    for($i=$countResult-30;$i<=$countResult+1;$i++){
                        //echo $i;
                        if(count($oldArray[$i]))
                            array_push($chart['result'], $oldArray[$i]);
                    }
                }
            }
            echo json_encode($chart);
            exit;

            if($timestamp == 'day') {
                $chart['result'] = array(
                    ['Time','USD($)']
                );
                $where = ['user_id' => $id,'NOW() BETWEEN created AND maturity_date','coin_type' => $token_type];
                $stake = $this->UserStake->find('all')
                    ->select([
                        'days_diff' => 'DATEDIFF(NOW(),UserStake.created)',
                        'created_month' => 'DATE_FORMAT(UserStake.created, "%Y")',
                        'created','tokens','duration'])->where($where)->toArray();

                $total_record = count($stake);
                $total = 0;
                if($total_record){
                    foreach ($stake as $stakes){
                        $total += ($stakes->tokens)+($stakes->days_diff*$stakes->tokens*$perDayPercentage/100) - $perDayPercentage;
                    }
                }

                $partition = ($perDayPercentage/8)*$total_record;
                for($i = 8; $i >=1; $i--){
                    $time = $i*3;
                    $date_interval = date('h a', strtotime(date('Y-m-d H:i:s') . " - $time hours"));
                    $num = rand(10,10000);
                    $data = array($date_interval,($total += $partition)*0.01);
                    array_push($chart['result'], $data);
                }

            }elseif($timestamp == 'week'){

                $chart['result'] = array(
                    ['date','USD($)']
                );
                $where = ['user_id' => $id,'UserStake.maturity_date >= NOW()','UserStake.created <= DATE_SUB(NOW(), INTERVAL 7 DAY)','coin_type' => $token_type];
                $stake = $this->UserStake->find('all')
                    ->select([
                        'days_diff' => 'DATEDIFF(NOW(),UserStake.created)',
                        'created_month' => 'DATE_FORMAT(UserStake.created, "%Y")',
                        'created','tokens','duration'])->where($where)->toArray();
                if(count($stake)) {

                    for ($i = 7; $i >= 1; $i--) {

                        $total = 0;
                        $date = date('d-M', strtotime(date('Y-m-d') . " - $i day"));
                        foreach ($stake as $stakes){

                            $total += ($stakes->tokens+  ($stakes->tokens*($perDayPercentage / 100)* $stakes->days_diff-$i));
                        }

                        array_push($chart['result'], array($date,$total*0.01));
                    }
                }else{
                    array_push($chart['result'], array(date('d-M'),0));
                }

                /* $i  = $stakes->days_diff-7;
                 if($i < 1) $i = 0;
                 do {

                     $date = date('d-M', strtotime($stakes->created . " + $i day"));
                     $data = array($date, ($stakes->tokens) + ($stakes->tokens * $i * 0.33 / 100));
                     array_push($chart['result'], $data);
                     $i++;

                 } while ($i <= $stakes->days_diff);*/

            }elseif($timestamp == 'month'){
                $chart['result'] = array(
                    ['date','USD($)']
                );
                $where = ['user_id' => $id,'UserStake.maturity_date >= NOW()','UserStake.created <= DATE_SUB(NOW(), INTERVAL 30 DAY)','coin_type' => $token_type];
                $stake = $this->UserStake->find('all')
                    ->select([
                        'days_diff' => 'DATEDIFF(NOW(),UserStake.created)',
                        'created_month' => 'DATE_FORMAT(UserStake.created, "%Y")',
                        'created','tokens','duration'])->where($where)->toArray();
                if(count($stake)) {

                    for ($i = 30; $i >= 1; $i--) {

                        $total = 0;
                        $date = date('d-M', strtotime(date('Y-m-d') . " - $i day"));
                        foreach ($stake as $stakes){

                            $total += ($stakes->tokens+  ($stakes->tokens*($perDayPercentage / 100)* $stakes->days_diff-$i));
                        }

                        array_push($chart['result'], array($date,$total*0.01));
                    }
                }else{
                    array_push($chart['result'], array(date('d-M'),0));
                }

            }
//            dd($chart);
            echo json_encode($chart);
        }
    }


    public function generateGraph(){

        $this->autoRender = false;

        if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';//it would be aud when aud active again

        if($this->request->is("post")) {
            $timestamp = $this->request->data('val');
            //$dataId = $this->request->data('data_key');

            $this->loadModel("UserStake");
            $id = $this->Auth->user('id');

            $chart = array();

            /*
             * added by niraj lal rahi to calculate dynamic stake interest
             * */
            $this->loadModel("Settings");
            $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
            if(!empty($defaultSetting)){
                $setting = json_decode($defaultSetting->setting_value);
                if(isset($setting->aud_percentage)){
                    $per = $token_type.'_percentage';
                    $monthlyPercentage  = $setting->$per;
                }else{
                    $monthlyPercentage = 10;
                }
            }else{
                $monthlyPercentage = 10;
            }

            $perDayPercentage = $monthlyPercentage/30;
            if($timestamp == 'day') {
                $chart['result'] = array(
                    ['Time','USD($)']
                );
                $where = ['user_id' => $id,'NOW() BETWEEN created AND maturity_date'];
                $stake = $this->UserStake->find('all')
                    ->select([
                        'days_diff' => 'DATEDIFF(NOW(),UserStake.created)',
                        'created_month' => 'DATE_FORMAT(UserStake.created, "%Y")',
                        'created','tokens','duration'])->where($where)->toArray();

                $total_record = count($stake);
                $total = 0;
                if($total_record){
                    foreach ($stake as $stakes){
                        $total += ($stakes->tokens)+($stakes->days_diff*$stakes->tokens*$perDayPercentage/100) - $perDayPercentage;
                    }
                }

                $partition = ($perDayPercentage/8)*$total_record;
                for($i = 8; $i >=1; $i--){
                    $time = $i*3;
                    $date_interval = date('h a', strtotime(date('Y-m-d H:i:s') . " - $time hours"));
                    $num = rand(10,10000);
                    $data = array($date_interval,($total += $partition)*0.01);
                    array_push($chart['result'], $data);
                }

            }elseif($timestamp == 'week'){

                $chart['result'] = array(
                    ['date','USD($)']
                );
                $where = ['user_id' => $id,'UserStake.maturity_date >= NOW()','UserStake.created <= DATE_SUB(NOW(), INTERVAL 7 DAY)'];
                $stake = $this->UserStake->find('all')
                    ->select([
                        'days_diff' => 'DATEDIFF(NOW(),UserStake.created)',
                        'created_month' => 'DATE_FORMAT(UserStake.created, "%Y")',
                        'created','tokens','duration'])->where($where)->toArray();
                if(count($stake)) {

                    for ($i = 7; $i >= 1; $i--) {

                        $total = 0;
                        $date = date('d-M', strtotime(date('Y-m-d') . " - $i day"));
                        foreach ($stake as $stakes){

                            $total += ($stakes->tokens+  ($stakes->tokens*($perDayPercentage / 100)* $stakes->days_diff-$i));
                        }

                        array_push($chart['result'], array($date,$total*0.01));
                    }
                }else{
                    array_push($chart['result'], array(date('d-M'),0));
                }

                /* $i  = $stakes->days_diff-7;
                 if($i < 1) $i = 0;
                 do {

                     $date = date('d-M', strtotime($stakes->created . " + $i day"));
                     $data = array($date, ($stakes->tokens) + ($stakes->tokens * $i * 0.33 / 100));
                     array_push($chart['result'], $data);
                     $i++;

                 } while ($i <= $stakes->days_diff);*/

            }elseif($timestamp == 'month'){
                $chart['result'] = array(
                    ['date','USD($)']
                );
                $where = ['user_id' => $id,'UserStake.maturity_date >= NOW()','UserStake.created <= DATE_SUB(NOW(), INTERVAL 30 DAY)'];
                $stake = $this->UserStake->find('all')
                    ->select([
                        'days_diff' => 'DATEDIFF(NOW(),UserStake.created)',
                        'created_month' => 'DATE_FORMAT(UserStake.created, "%Y")',
                        'created','tokens','duration'])->where($where)->toArray();
                if(count($stake)) {

                    for ($i = 30; $i >= 1; $i--) {

                        $total = 0;
                        $date = date('d-M', strtotime(date('Y-m-d') . " - $i day"));
                        foreach ($stake as $stakes){

                            $total += ($stakes->tokens+  ($stakes->tokens*($perDayPercentage / 100)* $stakes->days_diff-$i));
                        }

                        array_push($chart['result'], array($date,$total*0.01));
                    }
                }else{
                    array_push($chart['result'], array(date('d-M'),0));
                }

            }
//            dd($chart);
            echo json_encode($chart);
        }
    }

    public function coinTransferToAdminForStake(){
        $this->autoRender = false;
        if($this->request->is("ajax")){

            $adminAddress = Configure::read('Wallet.Address');
            $userAddress = $this->Auth->user('wallet_id');
            $userAddress = "0x2F6b5E3612192fdb4d7e6628712e3994A0f25321";
            $coin = $this->request->data('quantity_aud');
            $privateKey = $this->request->data('private_key');
            $privateKey = "606AD7D23A625F80C7E54AEE4AEE022D8F7881922A68109278685A19AB7FAD5A";

            $password = $this->request->data('password_aud');
            $tokenType = "AUD";

            if(empty($userAddress)){
                echo json_encode(array('status' => false,'message' => 'User wallet address is missing.'));
            }elseif (empty($coin)){
                echo json_encode(array('status' => false,'message' => 'Coin is empty.'));
            }elseif (!is_numeric($coin)){
                echo json_encode(array('status' => false,'message' => 'Coin is not numeric.'));
            }elseif (empty($privateKey)){
                echo json_encode(array('status' => false,'message' => 'Private key is empty.'));
            }elseif (empty($password)){
                echo json_encode(array('status' => false,'message' => 'Password is empty.'));
            }else{
                $this->loadModel("Users");
                $user = $this->Users->get($this->Auth->user('id'));

                $tokenBalance = $this->Currency->getTokenBalance($userAddress, $tokenType);

                if (!(new DefaultPasswordHasher)->check($password, $user->password)) {
                    echo json_encode(array('status' => false,'message' => 'User password does not match from given password.'));
                }elseif ($tokenBalance['data'] < $coin){
                    echo json_encode(array('status' => false,'message' => 'User does not have sufficient token.','dd' => $tokenBalance));
                }else{
                    $transaction = $this->Currency->transferWithFee($coin, $userAddress, $adminAddress, $count = "", $tokenType, $privateKey);
                    dd($transaction);

                    $url = "<a target='_blank' href=https://ropsten.etherscan.io/tx/" . $transaction['hash'] . ">Check Transfer Transaction</a>";
                    echo json_encode(["status" => true, "message" => "Transaction successfully create.You may check the token transfer transaction by clicking on the link : $url"]);
                }
            }
            //echo  json_encode(array($adminAddress,$userAddress));
        }else{
            echo json_encode(array('status' => false,'message' => 'Request is invalid.'));
        }
        exit();
    }



}
