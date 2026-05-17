<?php
namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\I18n\Time;
use Cake\ORM\TableRegistry;
use Cake\Mailer\Email;
use Cake\Network\Exception\NotFoundException;
use Cake\Datasource\ConnectionManager;
use App\View\Helper\UserHelper;
use Google\Authenticator\GoogleAuthenticator;
use Cake\Utility\Security;
// use App\View\Helper\UserHelper;
use Cake\Utility\Text;
use Cake\Core\Configure;
use Cake\Routing\Router;
use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;


class RegisteredUsersController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * List all the registered users
     *
     */
    public function index() {


    }



    /**
     * Accept ajax request and fetch all the registered users
     * @param number $start
     * @param number $length
     * @param array $search
     *
     * @return View
     */
    public function usersList() {

      $this->autoRender = false;
        if ($this->request->is('ajax')) {
            /***
            * modified y niraj lal relationship*
            * 31-05-2019
            * modified whole query to join and dateformat and sum of tokens transfer by Admin
            **/
            $this->loadModel("Users");
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $searchKeyword = $this->request->query['search']['value'];

            $orderIndex = $this->request->query("order") ?$this->request->query("order")[0]["column"] : 0;
            $dir = $this->request->query("order") && $this->request->query("order")[0]["dir"] ? $this->request->query("order")[0]["dir"] : "DESC";

            if ($this->request->query("columns")[$orderIndex]["data"]) {
                if($this->request->query('columns')[$orderIndex]['data'] != 'joining_date')
                   $orderByColumn = "Users.{$this->request->query('columns')[$orderIndex]['data']}";
                else
                    $orderByColumn = "Users.created";

            }else{
              $orderByColumn = "Users.id";
              $dir = "DESC";
            }

            $searchstring = implode(",", ['Users.username', 'Users.name', 'Users.email', 'Users.phone_number']);
            if ($searchKeyword) {
                $where["Concat($searchstring) LIKE"] = "%$searchKeyword%";
            }
             $where['Users.user_type'] = 'U';
             $where['Users.is_deleted'] = 'N';//added by vibhor


            $data['recordsTotal'] = $this->Users->find()->where([$where])->count();
            $data['recordsFiltered'] = $this->Users->find()->where([$where])->count();
            $users = $this->Users->find('all', [
                'conditions' => [$where],
                'limit' => $limit,
                'offset' => $offset,
                'order' => "$orderByColumn $dir"
                ]);
            $users->select([
              'Users.id',
              'Users.email',
              'Users.username',
              'Users.enabled',
              'Users.name',
              'Users.phone_number',
              'Users.is_stake',
              'joining_date' => $users->func()->date_format([
                'created' => 'identifier',
                "'%m-%d-%Y'" => 'literal']),
              "tokens" => $users->func()->sum("TransferredToken.tokens")
              ])
              ->leftJoinWith('TransferredToken')
              ->group(['Users.id']);

              $users->select([
                'Users.id',
                'Users.email',
                'Users.username',
                'Users.enabled',
                'Users.name',
                'Users.phone_number',
                'Users.is_stake',
                'joining_date' => $users->func()->date_format([
                  'created' => 'identifier',
                  "'%m-%d-%Y'" => 'literal']),
                "token_aude" => $users->func()->sum("TransferredToken.token_aude")
                ])
                ->leftJoinWith('TransferredToken')
                ->group(['Users.id']);
                $users->select([
                    'Users.id',
                    'Users.email',
                    'Users.username',
                    'Users.enabled',
                    'Users.name',
                    'Users.phone_number',
                    'Users.is_stake',
                    'joining_date' => $users->func()->date_format([
                      'created' => 'identifier',
                      "'%m-%d-%Y'" => 'literal']),
                    "token_audb" => $users->func()->sum("TransferredToken.token_audb")
                    ])
                    ->leftJoinWith('TransferredToken')
                    ->group(['Users.id']);
             // dd($users->sql());

            $data["data"] = $users;
            echo json_encode($data);
        }
    }

    /**
     * Accept ajax request and delete the user
     * @param number $id
     *
     * @return Json
     */
    public function delete($id) {
        $this->autoRender = false;
        if ($this->request->is('ajax') && $this->request->is('post')) {
           
	    $this->loadModel("Users");
            $this->loadModel('UserStake');
            $this->loadModel('TransferredToken');
            $this->loadModel('Transactions');

            if($id == "0000"){
                $users = $this->request->data('ids');

            }else{
                $users = array($id);
            }

            /* Dependent records updation By Chintesh k */

            $this->UserStake->updateAll(['is_deleted' => 1], ['user_id IN' => $users]);
            $this->TransferredToken->updateAll(['is_deleted' => 1], ['user_id IN' => $users]);
            $this->Transactions->updateAll(['is_deleted' => 1], ['user_id IN' => $users]);
            $user = $this->Users->updateAll(['is_deleted' => 'Y'], ['id IN' => $users]);

            /* Dependent records updation By Chintesh k */

            // $user = $this->Users->find('all', ['conditions' => ['id IN' => $users]])
            //                     ->delete()
            //                     ->execute();


            if ($user) {
                $status = true;
            } else {
                $status = false;
            }
        }
        echo json_encode(array("status" => $status));
    }

    /**
     * Edit the user detail
     * @param number $id
     *
     * @return View
     */
    public function editUser($id = 0) {
        try{
            $this->loadModel("Users");
            $user = $this->Users->get($id);
            if ($this->request->is(['post', 'put'])) {
                $user = $this->Users->patchEntity($user, $this->request->data);
                if ($this->Users->save($user)) {
                    $this->Flash->success("Profile has been upated successfully.");
                } else {
                    $this->Flash->error("Oops!!.Some error occured.");
                }
            }
            $this->set("user", $user);
        } catch (\Exception $e){
            throw new NotFoundException("Page Not Found.", 404);
        }
    }

    /**
     * Accept ajax request and check the username
     * @param string $username
     *
     * @return number (1 for username exist and 0 for username not exist in database)
     */
    public function checkUsername() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel("Users");
            $userName = $this->request->data['username'] ? $this->request->data['username'] : '';
            $isExist = $this->Users->find()->where(["username" => $userName])->first();
            if ($isExist) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    /**
     * Upload the user via csv file
     * @param file $csv_file
     *
     * @return View
     */
    public function uploadUsers() {
        if ($this->request->is(['post', 'put'])) {
            $this->loadModel("Users");
            $this->Users->import($this->request->data['csv_file']);
            $this->Flash->success("Data has been uploaded successfully.");
        }
    }


    public function uploadUsers1() {
        if ($this->request->is(['post', 'put'])) {
            $this->loadModel("Users");
            $filename = $this->request->data['csv_file'];
            $filename = $filename['tmp_name'];
            if ($filename) {
            $lastUser = $this->Users->find()->order(["id" => "DESC"])->first();
            $userNameId = $lastUser->id + 1;
            $data = [];
            $file = fopen($filename, "r");
            $header = fgetcsv($file);
            $i = 0;
            $emailArray = [];
            while (($row = fgetcsv($file)) !== FALSE) {
                $exitstingEmial = $this->Users->findByEmail($row[2]);
                
                if (!$exitstingEmial) {
          
                }else{
                    $email = $row[2];
                    $user = $this->Users->find()->where(["email" => $email])->first();
                    $this->loadModel("TransferredToken");
                    $transferredToken = $this->TransferredToken->newEntity();
                    $transferredToken->user_id = $user->id;
                    $transferredToken->tokens = 500;
                    $this->TransferredToken->save($transferredToken);
                    array_push($emailArray, $email);
              
                    
            }
      
        }
        dd($emailArray);
        fclose($file);


    }
        }
    }

    /**
     * Accept ajax request and send mail with user credentials to the users
     * @param type $id
     *
     * @return json
     */
    public function mail($id) {
        $this->autoRender = false;
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $this->loadModel("Users");
            $entity = $this->Users->get($id);

            $email = new Email('default');
            $email
                    ->viewVars(['content' => $entity->username])
                    ->template('upload_users')
                    ->emailFormat('html')
                    ->to($entity->email)
                    ->send();
            if ($email->send()) {
                $status = true;
            } else {
                $status = false;
            }
        }
        echo json_encode(array("status" => $status));
    }

    /**
     * download dummy csv
     * @return file
     */
    public function downloadCsv() {
        $file_path = WWW_ROOT . 'uploads' . DS . 'user_dummy.csv';
        $this->response->file($file_path, array(
            'download' => true,
            'name' => 'user_dummy.csv',
        ));
        return $this->response;
    }

    public function create() {
        $this->loadModel("Users");
        $user = $this->Users->newEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData(), ["validate" => "register"]);
            if ($this->Users->save($user)) {
                $user->password = "123456";
                $user->pre_sale = "Y";
                $user->user_type = "U";
                $user->enabled = "Y";
                $this->Users->save($user);
                $this->Flash->success("User has been created successfully");
                $this->redirect("admin/users");
            } else {

                $errorStr = "";
                if ($user->errors()) {
                    foreach ($user->errors() as $er) {
                        $errorStr .= isset($er['custom_error']) ? $er['custom_error'] . "<br>" : "";
                        if (isset($er["_empty"])) {
                            $errorStr .= isset($er['_empty']) ? $er['_empty'] . "<br>" : "";
                        }
                    }
                }
               $this->Flash->error($errorStr);
            }
        }
        $this->set("user", $user);
    }

    public function addToken()
    {
        $status = false;
        if ($this->request->is('post')) {
            $this->loadModel("TransferredToken");
            $this->loadModel('Users');
            $transferredToken = $this->TransferredToken->newEntity();
            $transferredToken->user_id = $this->request->data['user_id'];

            $user   =   $this->Users->get($this->request->data['user_id']);

            $conditions = array('id'=>$this->request->data['user_id']);


            if($this->request->data['token_type'] == 'aude'){

                $transferredToken->token_aude = $this->request->data['token'];

            }

            elseif($this->request->data['token_type'] == 'audb'){

                $transferredToken->token_audb = $this->request->data['token'];

            }

            else{

                $transferredToken->tokens = $this->request->data['token'];

            }
                


            
            
            

            if($user->tradedo_percent_token_aude > 0){
                ##Add token in locked tokens vesting
                $tradedo_percent_token_aude = $user->tradedo_percent_token_aude + $this->request->data['token'];
                $fields = array('tradedo_percent_token_aude'=>$tradedo_percent_token_aude);
                    
                if($this->request->data['token_type'] == 'audb'){
                    $tradedo_percent_token_audb = $user->tradedo_percent_token_audb + $this->request->data['token'];
                    $fields = array('tradedo_percent_token_audb'=>$tradedo_percent_token_audb);
                }
                if($this->request->data['token_type'] == 'aud'){
                    $tradedo_percent_token_aud = $user->tradedo_percent_token_aud + $this->request->data['token'];
                    $fields = array('tradedo_percent_token_aud'=>$tradedo_percent_token_aud);
                }

                $this->Users->updateAll($fields, $conditions);
            }

            if ($this->TransferredToken->save($transferredToken)) {
                $status =  true;
            }
            
          
        
     
            

        }
        $response['status'] = $status;
        echo json_encode($response);
        exit;
    }

    public function referralDetails()
    {
        # code...
        if ($this->request->is('post')) {
            $id = $this->request->data['user_id'];
            $user_helper = new UserHelper(new \Cake\View\View());
            $detail = $user_helper->getReferralComissionTokens($id, true);
            $response['status'] = true;
            $response['detail'] = $detail;
            echo json_encode($response);

        }
        exit;
    }

    public function socialStatusUpdate(){

        $id = $this->request->data['id'];
        $column_name = $this->request->data['column_name'];
        $message = '';
        $class = '';
        $text = '';

        if($column_name == 'personal_wallet'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->personal_wallet_status == 0){
                    // echo "if";die;

                    $this->UserSocialShareAudb->updateAll(['personal_wallet_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'personal_wallet';
                    $ids = 'personal_wallet';


                }else{
                    // echo "else";die;
                    $this->UserSocialShareAudb->updateAll(['personal_wallet_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'personal_wallet';
                    $ids = 'personal_wallet';

                }

            }

        }

        if($column_name == 'bitcointalk'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->bitcointalk_status == 0){

                    $this->UserSocialShareAudb->updateAll(['bitcointalk_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'bitcointalk';
                    $ids = 'bitcointalk';
                }else{

                    $this->UserSocialShareAudb->updateAll(['bitcointalk_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'bitcointalk';
                    $ids = 'bitcointalk';

                }

            }

        }

        if($column_name == 'telegram_group'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->telegram_group_status == 0){

                   $this->UserSocialShareAudb->updateAll(['telegram_group_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'telegram_group';
                    $ids = 'telegram_group';
                }else{
                    $this->UserSocialShareAudb->updateAll(['telegram_group_status' => 0], ['id' => $id]);

                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'telegram_group';
                    $ids = 'telegram_group';

                }

            }

        }


        
        if($column_name == 'telegram_username'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->telegram_username_status == 0){

                   $this->UserSocialShareAudb->updateAll(['telegram_username_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'telegram_username';
                    $ids = 'telegram_username';
                }else{
                    $this->UserSocialShareAudb->updateAll(['telegram_username_status' => 0], ['id' => $id]);

                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'telegram_username';
                    $ids = 'telegram_username';

                }

            }

        }

        if($column_name == 'blogger'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->blogger_status == 0){
                   $this->UserSocialShareAudb->updateAll(['blogger_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'blogger';
                    $ids = 'blogger';
                }else{
                    $this->UserSocialShareAudb->updateAll(['blogger_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'blogger';
                    $ids = 'blogger';

                }

            }

        }

        if($column_name == 'facebook'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->facebook_status == 0){
                   $this->UserSocialShareAudb->updateAll(['facebook_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'facebook';
                    $ids = 'facebook';
                }else{
                    $this->UserSocialShareAudb->updateAll(['facebook_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'facebook';
                    $ids = 'facebook';

                }

            }

        }

        if($column_name == 'chatezy_facebook_share'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->chatezy_facebook_share_status == 0){
                   $this->UserSocialShareAudb->updateAll(['chatezy_facebook_share_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'chatezy_facebook_share';
                    $ids = 'chatezy_facebook_share';
                }else{
                    $this->UserSocialShareAudb->updateAll(['chatezy_facebook_share_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'chatezy_facebook_share';
                    $ids = 'chatezy_facebook_share';

                }

            }

        }


        if($column_name == 'twitter'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->twitter_status == 0){
                   $this->UserSocialShareAudb->updateAll(['twitter_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'twitter';
                    $ids = 'twitter';
                }else{
                    $this->UserSocialShareAudb->updateAll(['twitter_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'twitter';
                    $ids = 'twitter';

                }

            }

        }

        if($column_name == 'instagram'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->instagram_status == 0){
                   $this->UserSocialShareAudb->updateAll(['instagram_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'instagram';
                    $ids = 'instagram';
                }else{
                    $this->UserSocialShareAudb->updateAll(['instagram_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'instagram';
                    $ids = 'instagram';

                }

            }

        }

        if($column_name == 'linkedin'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->linkedin_status == 0){
                   $this->UserSocialShareAudb->updateAll(['linkedin_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'linkedin';
                    $ids = 'linkedin';
                }else{
                    $this->UserSocialShareAudb->updateAll(['linkedin_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'linkedin';
                    $ids = 'linkedin';

                }

            }

        }

         if($column_name == 'medium'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->medium_status == 0){
                   $this->UserSocialShareAudb->updateAll(['medium_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'medium';
                    $ids = 'medium';
                }else{
                    $this->UserSocialShareAudb->updateAll(['medium_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'medium';
                    $ids = 'medium';

                }

            }

        }

        if($column_name == 'sharing_embed_code'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->sharing_embed_code_status == 0){
                   $this->UserSocialShareAudb->updateAll(['sharing_embed_code_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'sharing_embed_code';
                    $ids = 'sharing_embed_code';
                }else{
                    $this->UserSocialShareAudb->updateAll(['sharing_embed_code_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'sharing_embed_code';
                    $ids = 'sharing_embed_code';

                }

            }

        }


        if($column_name == 'video_for_us'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->video_for_us_status == 0){
                   $this->UserSocialShareAudb->updateAll(['video_for_us_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'video_for_us';
                    $ids = 'video_for_us';
                }else{
                    $this->UserSocialShareAudb->updateAll(['video_for_us_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'video_for_us';
                    $ids = 'video_for_us';

                }

            }

        }
        if($column_name == 'chatezy'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->chatezy_status == 0){
                   $this->UserSocialShareAudb->updateAll(['chatezy_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'chatezy';
                    $ids = 'chatezy';
                }else{
                    $this->UserSocialShareAudb->updateAll(['chatezy_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'chatezy';
                    $ids = 'chatezy';

                }

            }

        }
        if($column_name == 'tradezy_on_twitter'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->tradezy_on_twitter_status == 0){
                   $this->UserSocialShareAudb->updateAll(['tradezy_on_twitter_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'tradezy_on_twitter';
                    $ids = 'tradezy_on_twitter';
                }else{
                    $this->UserSocialShareAudb->updateAll(['tradezy_on_twitter_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'tradezy_on_twitter';
                    $ids = 'tradezy_on_twitter';

                }

            }

        }
        if($column_name == 'tradezy_on_facebook'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->tradezy_on_facebook_status == 0){
                   $this->UserSocialShareAudb->updateAll(['tradezy_on_facebook_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'tradezy_on_facebook';
                    $ids = 'tradezy_on_facebook';
                }else{
                    $this->UserSocialShareAudb->updateAll(['tradezy_on_facebook_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'tradezy_on_facebook';
                    $ids = 'tradezy_on_facebook';

                }

            }

        }


        if($column_name == 'chatezy_on_twitter'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->chatezy_on_twitter_status == 0){
                   $this->UserSocialShareAudb->updateAll(['chatezy_on_twitter_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'chatezy_on_twitter';
                    $ids = 'chatezy_on_twitter';
                }else{
                    $this->UserSocialShareAudb->updateAll(['chatezy_on_twitter_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'chatezy_on_twitter';
                    $ids = 'chatezy_on_twitter';

                }

            }

        }

        if($column_name == 'engaging_post'){
            $this->loadModel("UserSocialShareAudb");
            $records = $this->UserSocialShareAudb->find()->where(["id" => $id])->first();

            if ($records) {

                if($records->engaging_post_status == 0){
                   $this->UserSocialShareAudb->updateAll(['engaging_post_status' => 1], ['id' => $id]);
                    $message = 'approved';
                    $class = "btn btn-success btn-sm approve-btn-action";
                    $text = "Approved";
                    $column_name = 'engaging_post';
                    $ids = 'engaging_post';
                }else{
                    $this->UserSocialShareAudb->updateAll(['engaging_post_status' => 0], ['id' => $id]);
                    $message = 'not-approved';
                    $class = "btn btn-danger btn-sm approve-btn-action";
                    $text = "Request For Approve";
                    $column_name = 'engaging_post';
                    $ids = 'engaging_post';

                }

            }

        }

// echo $ids;die;

            echo json_encode(["status" => true, "message" => $message,"class" => $class, "text" => $text,'ids' => $ids,'column_name' => $column_name]);
          die;


    }

    public function sendActivationLink()
    {
      // code...
      $this->autoRender = false;
      try {
        if ($this->request->is('post')) {
            $this->loadModel("Users");
            $user = $this->Users->find()->where(["id" =>  $this->request->getData("id")])->first();
            if($user){
                $g = new GoogleAuthenticator();
                $secret_key = $g->generateSecret();
                $qrImage = $g->getUrl(urlencode(str_replace(" ", "", $user->username)), urlencode("AussieDigital"), $secret_key);

                $content['username'] = $user->username;

                $user->g_auth = $secret_key;
                $user->g_auth_qr = $qrImage;
                $user->user_type = "U";
                $user->enabled = "N";
                $user->reg_verify_code = Security::hash(Text::uuid() . time(), 'sha512', true);
                $this->Users->save($user);

                $content['verification_url'] = Router::url("/verification/" . $user->reg_verify_code, true);

                $email = new Email('default');
                $email
                        ->viewVars(['content' => $content])
                        ->template('verify_user')
                        ->emailFormat('html')
                        ->from(Configure::read('Emails.admin'))
                        ->to($user->email)
                        ->subject("New Registration")
                        ->send();
                echo json_encode(["status" => true, "message" => "Activation link sent successfully."]);
              }
            }
      } catch (Exception $ex) {
          echo json_encode(["status" => false, "message" => "Some error occured, Please try after sometime."]);
          die;
      }
      die();
    }


    public function getSuperDropData(){

        $this->autoRender = false;
        $userId = $this->request->getData("user_id");
//        $userId = 2;

        $this->loadModel('SuperdropForm');
        $data = $this->SuperdropForm->find('all',[
            'conditions' => [
                'user_id' => $userId
            ]
        ])->toArray();
        echo json_encode($data);

    }

    public function superDrop(){

        $id =  $this->request->getQuery('id');

        if($id){
            $this->loadModel("SuperdropData");
            $this->loadModel("SuperdropForm");
            $this->loadModel("Users");
            try{


                $record = $this->SuperdropData->find()->where(["user_id" => $id])->toArray();

                $apiData = $this->SuperdropForm->find('all',[
                    'conditions' => [
                        'user_id' => $id
                    ]
                ])->toArray();
                // echo "<pre>";
                // print_r($apiData);die;

                $user = $this->Users->get($id);

                $this->set("user",$user);
                $this->set("data",$record);
                $this->set("apiData",$apiData);
            }catch (\Exception $exception){
                $this->Flash->error("User not found.");
                return $this->redirect('admin\users');
            }

        }

    }
    public function changeStaus(){

        $this->autoRender = false;
        $this->loadModel('SuperdropData');
        if ($this->request->is('post')) {

            $id = $this->request->getData("data_id");
            $field = $this->request->getData("index");
            $type = $this->request->getData("type");
            $comment = $this->request->getData("comment");
            if($type == "approve"){
                $status = 1;
            }else{
                $status = 0;
            }


            if(!empty($id) and !empty($field) and !empty($type)){


                $data = $this->SuperdropData->get($id);
                if (!$status){
                    $this->loadModel("Users");
                    $user = $this->Users->get($data->user_id);
                }

                if(!empty($data)){
                    if($field == "fb")
                        $data->facebook_status = $status;
                    if($field == "youtube")
                        $data->youtube_status = $status;
                    if($field == "reddit")
                        $data->reddit_status = $status;
                    if($field == "twitter")
                        $data->twitter_status = $status;
                    if($field == "linkedin")
                        $data->linkedin_status = $status;
                    if(!$status){
                        if($field == "fb")
                            $data->facebook_comment = $comment;
                        if($field == "youtube")
                            $data->youtube_comment = $comment;
                        if($field == "reddit")
                            $data->reddit_comment = $comment;
                        if($field == "twitter")
                            $data->twitter_comment = $comment;
                        if($field == "linkedin")
                            $data->linkedin_comment = $comment;
                    }
                    if($this->SuperdropData->save($data)){
                        if(!$status and !empty($user)) {

                            $email = new Email('default');
                            $email
                                ->viewVars([
                                    'user' => $user->name,
                                    'comment' =>$comment
                                ])
                                ->subject("Superdrop form rejected")
                                ->template('superdrop')
                                ->emailFormat('html')
                                ->to([$user->email,Configure::read('Emails.admin')])
                                ->from(Configure::read('Emails.admin'));
                            $email->send();
                        }
                        echo true;
                    }
                    echo false;
                }
                echo false;
            }
            echo false;
        }
        echo false;
        exit;
    }


    public function assignToken()
    {

        $this->autoRender = false;
        if ($this->request->is('post')) {

            $id = $this->request->getData("data_id");
            $field = $this->request->getData("index");
            $token = $this->request->getData("token");

            $this->loadModel('SuperdropData');
            if (!empty($id) and !empty($token) and !empty($field)) {

                try{
                    $data = $this->SuperdropData->get($id);


                    if (!empty($data)) {
                        if ($field == "fb")
                            $data->facebook_token = $token;
                        if ($field == "youtube")
                            $data->youtube_token = $token;
                        if ($field == "reddit")
                            $data->reddit_token = $token;
                        if ($field == "twitter")
                            $data->twitter_token = $token;
                        if ($field == "linkedin")
                            $data->linkedin_token = $token;
                        if ($this->SuperdropData->save($data)) {
                            echo true;
                        } else {
                            echo false;
                        }
                    }
                }catch(\Exception $exception){
                    echo $exception->getMessage();

                }

            }
            echo false;
        }
        echo false;
    }


    public function superdropUsers(){

    }

    public function airdropUsersList(){
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel("Users");
            $this->loadModel("UserSocialShare");

            $filter_by_two_factor = $this->request->query('filter_by_two_factor');
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $searchKeyword = $this->request->query['search']['value'];

            $searchstring = implode(",", ['Users.username', 'Users.name', 'Users.email', 'Users.phone_number']);
            if ($searchKeyword) {
                $where["Concat($searchstring) LIKE"] = "%$searchKeyword%";
            }
            $where['id IN'] = $this->UserSocialShare->find('all')->select('user_id');
            if(in_array($filter_by_two_factor,array('Y','N'))){
                $where['second_verification'] = $filter_by_two_factor;
            }
            $users = $this->Users->find("all",[
                'conditions' => [$where],
                'limit' => $limit,
                'offset' => $offset,

            ]);
            $users->select([
                'Users.id',
                'Users.email',
                'Users.username',
                'Users.enabled',
                'Users.name',
                'Users.phone_number',
                'Users.is_stake',
                'Users.second_verification',
                'joining_date' => $users->func()->date_format([
                    'created' => 'identifier',
                    "'%m-%d-%Y'" => 'literal'])
            ]);

            $data['recordsTotal'] =     $users->count();
            $data['recordsFiltered'] = $users->count();
            $data["data"] = $users;
            echo json_encode($data);

        }
    }
    public function airdropUsers()
    {

    }

    public function airdropAudbUsersList(){
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel("Users");
            $this->loadModel("UserSocialShareAudb");

            $filter_by_two_factor = $this->request->query('filter_by_two_factor');
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $searchKeyword = $this->request->query['search']['value'];

            $searchstring = implode(",", ['Users.username', 'Users.name', 'Users.email', 'Users.phone_number']);
            if ($searchKeyword) {
                $where["Concat($searchstring) LIKE"] = "%$searchKeyword%";
            }
            $where['id IN'] = $this->UserSocialShareAudb->find('all')->select('user_id');
            if(in_array($filter_by_two_factor,array('Y','N'))){
                $where['second_verification'] = $filter_by_two_factor;
            }
            $users = $this->Users->find("all",[
                'conditions' => [$where],
                'limit' => $limit,
                'offset' => $offset,

            ]);
            $users->select([
                'Users.id',
                'Users.email',
                'Users.username',
                'Users.enabled',
                'Users.name',
                'Users.phone_number',
                'Users.is_stake',
                'Users.second_verification',
                'joining_date' => $users->func()->date_format([
                    'created' => 'identifier',
                    "'%m-%d-%Y'" => 'literal'])
            ]);

            $data['recordsTotal'] =     $users->count();
            $data['recordsFiltered'] = $users->count();
            $data["data"] = $users;
            echo json_encode($data);

        }
    }

    public function airdropAudbUsers()
    {

    }

    public function moreDetails(){

    }

    private function activeTokens($id = 0)
    {

        $user   =   $this->Users->get($id);
        return  $user->active_stake;
    }

    private function activeTokensAUDE($id)
    {
        $user   =   $this->Users->get($id);
        return  $user->active_stake_aude;
    }

    private function activeTokensAUDB($id)
    {
        $user   =   $this->Users->get($id);
        return  $user->active_stake_audb;
    }

    private function passiveTokens($id = 0)
    {
        $user   =   $this->Users->get($id);
        return  $user->passive_stake;
    }

    private function passiveTokensAUDE($id = 0)
    {
        $user   =   $this->Users->get($id);
        return  $user->passive_stake_aude;
    }

    private function passiveTokensAUDB($id = 0)
    {
        $user   =   $this->Users->get($id);
        return  $user->passive_stake_audb;
    }

    public function transferTokenDelete() {
        $this->autoRender = false;
   
        if ($this->request->is('ajax') && $this->request->is('post')) {
            try{
                $this->loadModel('TransferredToken');
                $id = $this->request->data("ids");
                echo $id;die;
                $this->TransferredToken->updateAll(['is_deleted' => 1], ['id' => $id]);
                echo json_encode(["status" => true, "message" => "Token has been deleted successfully."]);
                    die;
            }
            catch(\Exception $exception){
                echo json_encode(["status" => false, "message" => $exception->getMessage()]);
                die;
            }
        }

    
    }

    public function transferToken($id = ''){

        if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';

        $this->set("token_type", $token_type);
        $this->set("user_id", $id);


    }


    public function transferTokenLoad(){ 
        $user_id = $this->request->query['user_id'];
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
            

            $offset     =   $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit      =   $this->request->query['length'] ;
            $searchKeyword = $this->request->query['search']['value'];


            // $user_id    =   $this->Auth->user('id');
            $this->loadModel('TransferredToken');
            $TransferredTokenCount = $this->TransferredToken->find();
            if($user_id){
                $TransferredTokenCount->where(['TransferredToken.is_deleted' => 0]);
            }

            $data['recordsTotal']       =   $TransferredTokenCount->count();
            $data['recordsFiltered']    =   $TransferredTokenCount->count();

            $options    =   array();
            
            if($searchKeyword != ''){
                $options['conditions'] = ['Users.email' => $searchKeyword];
            }
            $orderIndex = $this->request->query("order") ?$this->request->query("order")[0]["column"] : 0;
            $dir = $this->request->query("order") && $this->request->query("order")[0]["dir"] ? $this->request->query("order")[0]["dir"] : "DESC";

            if ($this->request->query("columns")[$orderIndex]["data"]) {
                if($this->request->query('columns')[$orderIndex]['data'] == 'created_date')
                    $orderByColumn = "TransferredToken.created_at";
                else
                    $orderByColumn = "TransferredToken.{$this->request->query('columns')[$orderIndex]['data']}";
            }else{
                $orderByColumn = "TransferredToken.id";
                $dir = "DESC";
            }
            $options['order'] = [$orderByColumn =>$dir];
            $options['limit'] = $limit;
            $options['offset'] = $offset;
            $TransferredToken = $TransferredTokenCount->find('all',$options)
                ->select(
                    ['created_date' => $TransferredTokenCount->func()->date_format([
                        'TransferredToken.created_at' => 'identifier',
                        "'%m-%d-%Y'" => 'literal'
                    ]),'tokens','token_aude','token_audb',

                    // 'tokens' => $TransferredTokenCount->func()->sum('tokens'),
                    // 'token_aude' => $TransferredTokenCount->func()->sum('token_aude'),
                    // 'token_audb' => $TransferredTokenCount->func()->sum('token_audb'),
                        
                        'id'=>'TransferredToken.id',
                        'email'=>'Users.email'
                    ])->contain('Users');


        // print_r($stakes); die;
            $data["data"] = $TransferredToken;
            echo json_encode($data);

        }
    }

    public function stakeHistory($id = 0){ 
 
        if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';

        $this->loadModel("Users");
        // count total earn from interest
        $this->loadModel("Settings");
        $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
        if(!empty($defaultSetting)){
            $setting = json_decode($defaultSetting->setting_value);
            if(isset($setting->aud_percentage)){
                $monthlyPercentage  = $setting->$token_type.'_percentage';
            }else{
                $monthlyPercentage = 10;
            }
        }else{
            $monthlyPercentage = 10;
        }

        $perDayPercentage = $monthlyPercentage/30;
        $this->loadModel('UserStake');
        $total_earn_from_interest = $this->UserStake->getTotalIntrestInDollars($id,$perDayPercentage);
        //end

        // count purchased token
        $user = $this->Users->find()->where(['id' => $id])->first();
        $this->set('passive_stake',$user->passive_stake);
         $user_helper        =   new UserHelper(new \Cake\View\View());
        $purchased_token       =   $user_helper->getPurchasedTokens($id,$token_type);
        // end
        
        // $purchased_token = $this->User->getPurchasedTokens($id);
        $airdrop_token_approveded = $user_helper->getApprovedTokens($id, false);
        $airdrop_token_approved = $airdrop_token_approveded['amount'];


        $unapproved_airdrop_token = $user_helper->comissionFromSocialNotApproved($id);
        // dd($unapproved_airdrop_token);

        // Added By Ashutosh
        $airdrop_token_approveded_aude = $user_helper->comissionFromSocial($id, false);
        $airdrop_token_approved_aude = $airdrop_token_approveded_aude['amount'];

        $this->set("airdrop_token_approved_aude",$airdrop_token_approved_aude );
     

        $this->set("token_type", $token_type);
        $this->set('purchased_token',$purchased_token);


        $this->set('airdrop_token_approved',$airdrop_token_approved);
        $this->set('airdrop_token_unapproved',$unapproved_airdrop_token);

        // $this->set("active_tokens_aud", $this->activeTokens($id));

        $this->set("active_tokens", $this->activeTokens($id));
        $this->set("active_tokens_aude", $this->activeTokensAUDE($id));
        $this->set("active_tokens_audb", $this->activeTokensAUDB($id));

        $this->set("passive_tokens", $this->passiveTokens($id));
        $this->set("passive_tokens_aude", $this->passiveTokensAUDE($id));
        $this->set("passive_tokens_audb", $this->passiveTokensAUDB($id));
        $this->set("data",$setting);
        $this->set('earn_from_interest',number_format((float)$total_earn_from_interest, 2, '.', ''));
        $this->request->session()->write("user_id_unique", $id);
         $this->set("user_id_unique_id", $id);
    }


    public function stakeHistoryArchive($id = 0){ 
        if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';

        $this->loadModel("Users");
        // count total earn from interest
        $this->loadModel("Settings");
        $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
        if(!empty($defaultSetting)){
            $setting = json_decode($defaultSetting->setting_value);
            if(isset($setting->aud_percentage)){
                $monthlyPercentage  = $setting->$token_type.'_percentage';
            }else{
                $monthlyPercentage = 10;
            }
        }else{
            $monthlyPercentage = 10;
        }
        $this->set("user_id_unique_id", $id);
        $this->set("data",$setting);
    //echo "asAS"; DIE;
    }


    public function transferTokenUpdate(){

        $this->autoRender = false;
       if ($this->request->is('post')) {

           $id = $this->request->data("id");
           $audToken = $this->request->data("audToken");
           $audeToken = $this->request->data("audeToken");
           $audbToken = $this->request->data("audbToken");

            $this->loadModel('TransferredToken');

       try
       { 

           $data = $this->TransferredToken->get($id);
           $data->tokens = $audToken;
           $data->token_aude = $audeToken;
           $data->token_audb = $audbToken;

       
           $check =  $this->TransferredToken->save($data);
           if($check){
            echo json_encode(["status" => true, "message" => "Stake token has been updated successfully."]);
                die;
          }else{
              echo json_encode(["status" => false, "message" => ""]);
                die;
          }
        }
    catch(\Exception $exception){
        // echo $exception->getMessage();die;
        echo json_encode(["status" => false, "message" => $exception->getMessage()]);
                die;
    }

    }
}

/**
 * Update token BY Ashtosh k
 */
    public function stakeTokenUpdate(){
     
       $this->autoRender = false;
       if ($this->request->is('post')) {

           $id = $this->request->data("data_id");
           $amountStaked = $this->request->data("amountStaked");
           $maturityInterest = $this->request->data("maturityInterest");
           $status = $this->request->data("status");

       // if (!empty($id) and !empty($amountStaked) and !empty($maturityInterest)) {
       if (!empty($id) and !empty($amountStaked)) {

            $this->loadModel('UserStake');

       try{ 

            if($this->request->query['token'] == 'aude')
            $token_type = 'aude';
        elseif($this->request->query['token'] == 'audb')
            $token_type = 'audb';
        else
            $token_type = 'aud';

            $this->loadModel('Settings');

            $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
            $monthlyPercentage = 10;
            if(!empty($defaultSetting)){

                $setting = json_decode($defaultSetting->setting_value);
                // if(isset($setting->aud_percentage)){
                if(!empty($setting)){
                    // $monthlyPercentage  = $setting->aud_percentage;
                    $per = $token_type.'_amount';
                    // $per = 'aud_amount';
                    $monthlyPercentage  = $setting->$per;
                }

            }

           $data = $this->UserStake->get($id);
           $data->tokens_in_dollar = $amountStaked;
           // $data->tokens = $amountStaked/$monthlyPercentage;//convert into token
           $data->tokens = $amountStaked/$monthlyPercentage;//convert into token
           $data->mature_intrest = $maturityInterest*100;
           if(($status == 1 || $status == 0) && $status!='on'){ 
           $data->status = $status;

       }
       
       $check =  $this->UserStake->save($data);
       if($check){
        echo true;
      }else{
          echo false;
      }
    }
    catch(\Exception $exception){
        echo $exception->getMessage();

    }
       }

       }else{
        echo false;
       }

    }

    public function stakeHistoryLoad(){ 
        $user_id = $this->request->session()->read('user_id_unique');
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
            $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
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
            // $user_id    =   $this->Auth->user('id');
            $this->loadModel('UserStake');
            $UserStakeCount = $this->UserStake->find();
            if($user_id){
                $UserStakeCount->where(['UserStake.user_id' => $user_id,'UserStake.coin_type' => $token_type,'UserStake.is_deleted' => 0]);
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
                        "'%m-%d-%Y'" => 'literal'
                    ]),
                        'mature_date' => $UserStakeCount->func()->date_format([
                            'UserStake.maturity_date' => 'identifier',
                            "'%m-%d-%Y'" => 'literal'
                        ]),
                        
                        'tokens','status','user_id',
                        'current_value' => "UserStake.tokens+(DATEDIFF(NOW(),UserStake.created)*UserStake.tokens*$percentage)",
                        'total_value' => '(CASE WHEN NOW() >= UserStake.maturity_date THEN UserStake.tokens+UserStake.mature_intrest ELSE "-" END)',
                        'duration','mature_intrest',
                        'id'=>'UserStake.id',
                    ])->contain('Users');


        // print_r($stakes); die;
            $data["data"] = $stakes;
            echo json_encode($data);

        }
    }


    /**
     * Added By Ashutosh 
     */
    public function stakeHistoryLoadArchive(){ 
        $user_id = $this->request->session()->read('user_id_unique');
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
            $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
            if(!empty($defaultSetting)){
                $setting = json_decode($defaultSetting->setting_value);
                if(isset($setting->aud_percentage)){
                    $monthlyPercentage  = $setting->$token_type.'_percentage';
                }else{
                    $monthlyPercentage = 10;
                }
            }else{
                $monthlyPercentage = 10;
            }

            $perDayPercentage = $monthlyPercentage/30;

            $offset     =   $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit      =   $this->request->query['length'] ;
            // $user_id    =   $this->Auth->user('id');
            $this->loadModel('UserStakeArchive');
            
            $UserStakeCount = $this->UserStakeArchive->find();
            if($user_id){
                $UserStakeCount->where(['UserStakeArchive.user_id' => $user_id,'UserStakeArchive.is_deleted' => 0]);
            }

            $data['recordsTotal']       =   $UserStakeCount->count();
            $data['recordsFiltered']    =   $UserStakeCount->count();

            $options    =   array();
            if($user_id){
                $options['conditions'] = ['UserStakeArchive.user_id' => $user_id,'UserStakeArchive.is_deleted' => 0];
            }
            $orderIndex = $this->request->query("order") ?$this->request->query("order")[0]["column"] : 0;
            $dir = $this->request->query("order") && $this->request->query("order")[0]["dir"] ? $this->request->query("order")[0]["dir"] : "DESC";
            
            if ($this->request->query("columns")[$orderIndex]["data"]) {
                if($this->request->query('columns')[$orderIndex]['data'] == 'created_date')
                    $orderByColumn = "UserStakeArchive.created";
                else
                    $orderByColumn = "UserStakeArchive.{$this->request->query('columns')[$orderIndex]['data']}";
            }else{
                $orderByColumn = "UserStakeArchive.user_stake_archive_id";
                $dir = "DESC";
            }
            $options['order'] = [$orderByColumn =>$dir];
            $options['limit'] = $limit;
            $options['offset'] = $offset;
            $percentage = $perDayPercentage/100;
          
            $stakes = $UserStakeCount->find('all',$options)
                ->select(
                    ['created_date' => $UserStakeCount->func()->date_format([
                        'UserStakeArchive.created' => 'identifier',
                        "'%m-%d-%Y'" => 'literal'
                    ]),
                        'mature_date' => $UserStakeCount->func()->date_format([
                            'UserStakeArchive.maturity_date' => 'identifier',
                            "'%m-%d-%Y'" => 'literal'
                        ]),
                        
                        'coin_type','tokens','status',
                        'current_value' => "UserStakeArchive.tokens+(DATEDIFF(NOW(),UserStakeArchive.created)*UserStakeArchive.tokens*$percentage)",
                        'total_value' => '(CASE WHEN NOW() >= UserStakeArchive.maturity_date THEN UserStakeArchive.tokens+UserStakeArchive.mature_intrest ELSE "-" END)',
                        'duration','mature_intrest',
                        'id'=>'UserStakeArchive.user_stake_archive_id',
                        'Users.username', 'Users.name',
                    ])->contain('Users');

                   // echo "asds"; die;
                  //print_r($stakes); die;
            $data["data"] = $stakes;
            echo json_encode($data);

        }
    }
    /**
     * Delete By Ashutosh k
     * Accept ajax request and delete the state token 
     * @param number $id
     *
     * @return Json
     */
    public function stakeHistoryLoadDelete() {
        $this->autoRender = false;
        $userID =  $_SESSION['Auth']['User']->id;
      //  echo "<pre>";
       // print_r($_SESSION); die;

        if ($this->request->is('ajax') && $this->request->is('post')) {
            $this->loadModel('UserStake');
            $users = $this->request->data("ids");
            // Get all Stake Data //
            $where = ['id' => $users];

        $stake = $this->UserStake->find('all')->select([
            'id','created','user_id','tokens','duration','maturity_date','coin_type','mature_intrest','updated_at','updated_by','status','is_deleted'])->where($where)->toArray();
            $this->loadModel('UserStakeArchive'); 
            $UserStake            =   $this->UserStakeArchive->newEntity();
            $UserStake->user_stake_id = $stake[0]->id;
            $UserStake->created = $stake[0]->created;
            $UserStake->user_id= $stake[0]->user_id;
            $UserStake->tokens= $stake[0]->tokens;
            $UserStake->duration= $stake[0]->duration;
            $UserStake->maturity_date= $stake[0]->maturity_date;
            $UserStake->coin_type= $stake[0]->coin_type;
            $UserStake->mature_intrest= $stake[0]->mature_intrest;
            $UserStake->updated_at=$stake[0]->updated_at;
            $UserStake->updated_by=$stake[0]->updated_by;
            $UserStake->status=$stake[0]->status;
            $UserStake->is_deleted=$stake[0]->is_deleted;
            $this->UserStakeArchive->save($UserStake);

            $this->loadModel('Users');
            $activeToken = $this->Users->get($stake[0]->user_id);
// echo $UserStake->coin_type;die;
            if($UserStake->coin_type == 'AUDE'){
                $final_active_token_aude = $activeToken->active_stake_aude - $stake[0]->tokens;
                $final_passive_token_aude = $activeToken->passive_stake_aude + $stake[0]->tokens;
                $this->Users->updateAll(['active_stake_aude' => $final_active_token_aude,'percent_aude_status' => 'N'], ['id' => $stake[0]->user_id]);
                $this->Users->updateAll(['passive_stake_aude' => $final_passive_token_aude], ['id' => $stake[0]->user_id]);
            }
            elseif($UserStake->coin_type == 'AUDB'){
                $final_active_token_audb = $activeToken->active_stake_audb - $stake[0]->tokens;
                $final_passive_token_audb = $activeToken->passive_stake_audb + $stake[0]->tokens;
                $this->Users->updateAll(['active_stake_audb' => $final_active_token_audb,'percent_audb_status' => 'N'], ['id' => $stake[0]->user_id]);
                $this->Users->updateAll(['passive_stake_audb' => $final_passive_token_audb], ['id' => $stake[0]->user_id]);
            }
            else{
                $final_active_token_aud = $activeToken->active_stake - $stake[0]->tokens;
                $final_passive_token_aud = $activeToken->passive_stake + $stake[0]->tokens;
                $this->Users->updateAll(['active_stake' => $final_active_token_aud,'percent_aud_status' => 'N'], ['id' => $stake[0]->user_id]);
                $this->Users->updateAll(['passive_stake' => $final_passive_token_aud], ['id' => $stake[0]->user_id]);
            }
    

            /* Delete By Ashutosh k  */
            $user = $this->UserStake->find('all', ['conditions' => ['id' => $users]])
                                ->delete()
                                ->execute();
            if ($user) {
                $status = true;
            } else {
                $status = false;
            }
        }

    //     $this->autoRender = false;
    //     if ($this->request->is('post')) {
    //     $id = $this->request->data("ids");
        
    //     if (!empty($id)) {
    //     $this->loadModel('UserStake');
    //     try{  
    //     $data = $this->UserStake->get($id);
    //    // echo $userID; die;
    //     $data->is_deleted = 1;
    //     $data->updated_by = $userID;
    //     $data->updated_at = date('Y-m-d H:i:s');
    //     $check =  $this->UserStake->save($data);
    //         $status = true;
    //    }
    //    catch(\Exception $exception){
    //     $status = $exception->getMessage();
    //   }
     
    //  }  else{
    //     $status = false;
    //    }
     
    //     }
 
    //     else{
    //         $status = false;
    //     }
         echo json_encode(array("status" => $status));
    }


     /**
     * Delete By Ashutosh k
     * Accept ajax request and delete the state token 
     * @param number $id
     *
     * @return Json
     */
    public function stakeHistoryLoadArchiveDelete() {
        $this->autoRender = false;
        $userID =  $_SESSION['Auth']['User']->id;
      //  echo "<pre>";
       // print_r($_SESSION); die;

        if ($this->request->is('ajax') && $this->request->is('post')) {
            $this->loadModel('UserStakeArchive');
            $users = $this->request->data("ids");
            // Get all Stake Data //
            $where = ['user_stake_archive_id' => $users];

        $stake = $this->UserStakeArchive->find('all')->select([
            'user_stake_id','created','user_id','tokens','duration','maturity_date','coin_type','mature_intrest','updated_at','updated_by','status','is_deleted'])->where($where)->toArray();
            $this->loadModel('UserStake'); 
            $UserStake            =   $this->UserStake->newEntity();
            // $UserStake->id = $stake[0]->user_stake_id;
            $UserStake->created = $stake[0]->created;
            $UserStake->user_id= $stake[0]->user_id;
            $UserStake->tokens= $stake[0]->tokens;
            $UserStake->duration= $stake[0]->duration;
            $UserStake->maturity_date= $stake[0]->maturity_date;
            $UserStake->coin_type= $stake[0]->coin_type;
            $UserStake->mature_intrest= $stake[0]->mature_intrest;
            $UserStake->updated_at=$stake[0]->updated_at;
            $UserStake->updated_by=$stake[0]->updated_by;
            $UserStake->status=$stake[0]->status;
            $UserStake->is_deleted=$stake[0]->is_deleted;
            $this->UserStake->save($UserStake);

            $this->loadModel('Users');
            $activeToken = $this->Users->get($stake[0]->user_id);

            if($UserStake->coin_type == 'AUDE'){
                $final_active_token_aude = $activeToken->active_stake_aude + $stake[0]->tokens;
                $final_passive_token_aude = $activeToken->passive_stake_aude - $stake[0]->tokens;
                $this->Users->updateAll(['active_stake_aude' => $final_active_token_aude], ['id' => $stake[0]->user_id]);
                $this->Users->updateAll(['passive_stake_aude' => $final_passive_token_aude], ['id' => $stake[0]->user_id]);
            }
            elseif($UserStake->coin_type == 'AUDB'){
                $final_active_token_audb = $activeToken->active_stake_audb + $stake[0]->tokens;
                $final_passive_token_audb = $activeToken->passive_stake_audb - $stake[0]->tokens;
                $this->Users->updateAll(['active_stake_audb' => $final_active_token_audb], ['id' => $stake[0]->user_id]);
                $this->Users->updateAll(['passive_stake_audb' => $final_passive_token_audb], ['id' => $stake[0]->user_id]);
            }
            else{
                $final_active_token_aud = $activeToken->active_stake + $stake[0]->tokens;
                $final_passive_token_aud = $activeToken->passive_stake - $stake[0]->tokens;
                $this->Users->updateAll(['active_stake' => $final_active_token_aud], ['id' => $stake[0]->user_id]);
                $this->Users->updateAll(['passive_stake' => $final_passive_token_aud], ['id' => $stake[0]->user_id]);
            }

            /* Delete By Ashutosh k  */
            $user = $this->UserStakeArchive->find('all', ['conditions' => ['user_stake_archive_id' => $users]])
                                ->delete()
                                ->execute();
            if ($user) {
                $status = true;
            } else {
                $status = false;
            }
        }

  
         echo json_encode(array("status" => $status));
    }


    
    public function superdropUsersList(){
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel("Users");
            $this->loadModel("SuperdropForm");

            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $searchKeyword = $this->request->query['search']['value'];
            $filter_by_two_factor = $this->request->query('filter_by_two_factor');

            $searchstring = implode(",", ['Users.username', 'Users.name', 'Users.email', 'Users.phone_number']);
            if ($searchKeyword) {
                $where["Concat($searchstring) LIKE"] = "%$searchKeyword%";
            }
            $where['id IN'] = $this->SuperdropForm->find('all')->select('user_id')->group('user_id');
            if(in_array($filter_by_two_factor,array('Y','N'))){
                $where['second_verification'] = $filter_by_two_factor;
            }
            $users = $this->Users->find("all",[
                'conditions' => [$where],
                'limit' => $limit,
                'offset' => $offset,

            ]);
            $users->select([
                'Users.id',
                'Users.email',
                'Users.username',
                'Users.enabled',
                'Users.name',
                'Users.phone_number',
                'Users.is_stake',
                'Users.second_verification',
                'joining_date' => $users->func()->date_format([
                    'created' => 'identifier',
                    "'%m-%d-%Y'" => 'literal'])
            ]);

            $data['recordsTotal'] =     $users->count();
            $data['recordsFiltered'] = $users->count();
            $data["data"] = $users;
            echo json_encode($data);

        }
    }
    public function approveForStaking(){
        $this->autoRender = false;
        if($this->request->is("ajax")){
            $this->loadModel("Users");
            try {
                $users = $this->Users->get($this->request->data("data_id"));
                $users->is_stake = 1;
                if($this->Users->save($users)){
                    echo json_encode(['status' => true,'message' => 'Approved Successfully.']);
                }else{
                    echo json_encode(['status' => false,'message' => 'Please try again.']);
                }
            }catch (\Exception $exception){
                echo json_encode(['status' => false,'message' => 'Please try again.']);
            }
        }
    }

    public function ViewTeam($id = 0){
        $this->request->session()->write("team_user_id", $id);
    }

    public function fetchTeam(){
        if($this->request->is('ajax')){

            $id = $this->request->session()->read('team_user_id');
            $level = $this->request->query('level');
            if(!$level) {$level = 1;} // set default level to level 1
            $this->loadModel('Users');

            $response = array();

            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;

            $limit = $this->request->query['length'];

            $response['draw'] = (int)$this->request->query['draw'];

            $options = array('limit' => $limit, 'offset' => $offset);

            // $team = $this->Users->fetchTeam($this->Auth->user('id'), $level , $options);
            $team = $this->Users->fetchTeam($id, $level , $options);

            $response['recordsTotal'] = $this->Users->fetchTeam($id, $level , $options, true);

            $response['recordsFiltered'] = $response['recordsTotal'];

            $response['data'] = $this->Users->fetchTeam($id, $level , $options, false);

            echo json_encode($response); die;
        } else {
            $this->redirect('/user/team');
        }
    }


    public function updateMatureInterest(){

        if($this->request->is('ajax')){


            $this->loadModel("UserStake");
            $this->loadModel("Daily_stake_interest_history");

            $amount = $this->request->data("amount");
            $token_type = $this->request->data("token");
            $id = $this->request->data("id");



            $userStakes = $this->UserStake->find()
            ->select(['UserStake.id','UserStake.tokens','UserStake.tokens_in_dollar','UserStake.coin_type','UserStake.created',
                'maturity' => 'DATE_FORMAT(UserStake.maturity_date, "%Y, %m, %d %H:%i:%s")',
                'maturity_format' => 'DATE_FORMAT(UserStake.maturity_date, "%d/%m/%Y")',
                'days_diff' => 'DATEDIFF(UserStake.maturity_date,UserStake.created)'])->where(['UserStake.id' => $id,'UserStake.status' => '0','UserStake.coin_type' => $token_type,'created > "2023-10-14 11:59:59"',]
            )->toArray();


              ## get the list of user stake before daily interest set
            $StakesDataBeforeDailyInterest = $this->UserStake->find()
            ->select(['UserStake.id','duration','UserStake.tokens','UserStake.coin_type','UserStake.created',
                'maturity' => 'DATE_FORMAT(UserStake.maturity_date, "%Y, %m, %d %H:%i:%s")'])->where(
                ['UserStake.id' => $id,'created <= "2023-10-14 11:59:59"','status' => '0','coin_type' => $token_type]
            )->toArray();

            

            $defaultSettingDaily = $this->Daily_stake_interest_history->find('all',['order'=>'id desc'])->first();
            // daily interest count
            if(!empty($defaultSettingDaily)){
                $setting_daily = json_decode($defaultSettingDaily->setting_value);
                // $data_daily_interest = $this->get_daily_interest($setting_daily,$token_type);
            }
            //end

            $userStakesCurrentValue = number_format($this->get_current_value_interest($StakesDataBeforeDailyInterest,$userStakes,$setting_daily,$token_type,$amount),2);
            
            echo json_encode(['status' => true, 'interest' => $userStakesCurrentValue]); die;

        }else{
            $this->redirect('/user/team');
        }

    }


    /*
     * added by Vibhor
     * 
     */

    public function get_current_value_interest($StakesDataBeforeDailyInterest,$userStakes,$setting_daily,$token_type,$amount){

        $daily_interest_current_val = 0;
        $before_daily_interest_current_val = 0;
        $current_val = 0;

        foreach($userStakes as $us){

           
            $daily_interest_current_val = $this->get_daily_interest_for_current_value($us->maturity,$setting_daily,$token_type,$us->id,$amount);

            // $before_daily_interest_current_val = $this->get_token_interest_before_daily_interest_for_current_value($StakesDataBeforeDailyInterest,$token_type,$us->id);

            $current_val += $daily_interest_current_val/100;

        }

   

        foreach($StakesDataBeforeDailyInterest as $us){

            
            // $daily_interest_current_val = $this->get_daily_interest_for_current_value($us->maturity,$setting_daily,$token_type,$us->id);
            
            $before_daily_interest_current_val = $this->get_token_interest_before_daily_interest_for_current_value($StakesDataBeforeDailyInterest,$token_type,$us->id,$amount,$us->duration);

            $current_val += $before_daily_interest_current_val;

        }

        return $current_val;

        

    }


    /*
     * added by Vibhor
     * */

    public function get_daily_interest_for_current_value($maturity_date,$setting_daily,$token_type,$stake_id = '',$amount){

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
            if(date('Y-m-d',strtotime($maturity_date)) == date('Y-m-d',strtotime($dt->interestDate))){
                
               break;
            }
            $perDayPercentageDaily = $dt->$token_type;
            
            $total_earn_daily += $this->getTotalIntrestInDollarsDailyForCurrentValue($perDayPercentageDaily,$token_type,date('Y-m-d',strtotime($dt->interestDate)),$stake_id,$amount);
            // echo $total_earn_daily;die;
        }

        return $total_earn_daily;

    }

    public function getTotalIntrestInDollarsDailyForCurrentValue($perDayPercentage,$coin_type = '',$interest_day = '',$stake_id = '',$amount){
        
        $this->loadModel("UserStake");
        $users = $this->UserStake->find();
        $sum = 0;
            //here 1 is date diff
            $data = $users->select(['interest_value' => "(1*$amount*$perDayPercentage/100)",'UserStake.created'])
            ->where(['DATEDIFF(UserStake.maturity_date,UserStake.created) <= UserStake.duration','coin_type' => $coin_type,'UserStake.id' => $stake_id,'status' => '0'])->toArray();
        
      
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


    private function get_token_interest_before_daily_interest_for_current_value($before_daily_interest,$token_type,$stake_id = '',$amount,$duration){

        $default = 0.33;
        $total_earn = 0;
        $current_date = date("Y-m-d");
        foreach($before_daily_interest as $interest){
            $total_earn += $this->getTotalIntrestInDollarsForCurrentValue($default,$token_type,$stake_id,$amount,$duration);
        }
        return $total_earn;

    }


    public function getTotalIntrestInDollarsForCurrentValue($perDayPercentage,$coin_type = '',$stake_id = '',$amount,$duration){

        // if($coin_type == 'aud' || $coin_type == 'aude')
        //     $coin_type = 'aud';
        //raw query
        //        SELECT (DATEDIFF(NOW(),created)*tokens*0.33/100) as interest_rate FROM `user_stake` WHERE DATEDIFF(NOW(),created) <= duration AND user_id=5
        $this->loadModel("UserStake");
        $users = $this->UserStake->find();
        // $users = $this->find();
        $sum = 0;
       

        $data = $users->select(['interest_value' => "($duration*$amount*$perDayPercentage/100)",'UserStake.created'])
            ->where(['DATEDIFF(UserStake.maturity_date,UserStake.created) <= UserStake.duration','UserStake.created <= "2023-10-14 11:59:59"','coin_type' => $coin_type,'UserStake.id' => $stake_id])->toArray();

        
        

        if(!empty($data)){
            foreach($data as $dt){
                $sum += $dt['interest_value'];
            }
            // echo "vibhor ".$sum;die;
            return $sum;
            // $columns_value = array_column($data,'interest_value');
            // return array_sum($columns_value)*0.01;
        }else{
            return '0.00';
        }

    }



}
