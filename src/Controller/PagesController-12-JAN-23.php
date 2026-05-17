<?php

namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\Event;
use Cake\Mailer\Email;
use Cake\Core\Configure;

/**
 * Home page controller
 */
class PagesController extends AppController {

    public function initialize() {
        parent::initialize();
        $this->loadComponent('Currency');
    }

    /**
     * Default function to show home page
     * @return View
     */
    public function home() {

        $uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri_segments = explode('/', $uri_path);

        $code = $uri_segments[2];
        if($uri_segments[1] == 'referral'){
            header("Location: /user/register?referral=".$code); 
            exit();
        }
        
        $this->loadModel('Tokens');
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();
        $ico = $this->Tokens->find('all', ['order' => 'id ASC']);
        $this->set('ico', $ico);
        $this->set('current_distribution', $data);
        $this->set('refer_code', $refer_code);
        $this->set('countries', $countryArray);
        $this->set('title', 'Cryptocurrency Trading Exchange, AUD Coin , ICO - Aussie Digital');
        $this->set('description', 'Aussie digital is a top of the line cryptocurrency exchange, advertising, Ecommerce and trading platform, providing ground-breaking solutions to all its investors.');  
    }

    //written by vibhor(16-12-2019)
    public function dashboard($refer_code = null){
        
        $this->loadModel('Tokens');
        $this->loadModel('Country');
        $this->loadModel('Transactions');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $data = $this->Tokens->find('all', array('conditions' => array('current_date() BETWEEN Tokens.start_date AND Tokens.end_date')))->first();
        $ico = $this->Tokens->find('all', ['order' => 'id ASC']);

            // $date = date('Y-m-d H:i:s');
            $date = "2019-12-17 07:21:30";
           $records = $this->Transactions->find(
              'all',
              array(
                'conditions' => array(
                  'Transactions.created >' => $date,
                  'status' => 'confirmed'
                ),
              )
            );
           $tokens = 0;
           foreach($records as $rec){
                
                $tokens+= $rec->tokens;

           }
        $this->set('ico', $ico);
        $this->set('tokens', $tokens);
        $this->set('current_distribution', $data);
        $this->set('refer_code', $refer_code);
        $this->set('countries', $countryArray);
        $this->set('title', 'Cryptocurrency Trading Exchange, AUD Coin , ICO - Aussie Digital');
        $this->set('description', 'Aussie digital is a top of the line cryptocurrency exchange, advertising, Ecommerce and trading platform, providing ground-breaking solutions to all its investors.');
    }
    /**
     * Trading Exchange function to show the  page
     * @return View
     */
    public function tradeoExchange() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);

    }




/**
     * Tradezy function to show the about us page
     * @return View
     */
    public function tradezyEcommerce() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);

    }




/**
     * Reward Us function to show the reward us page
     * @return View
     */
    public function rewardProgram() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);

    }



/**
     * chatezy Social Media function to show the about us page
     * @return View
     */
    public function socialMedia() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);

    }




    /**
     * About Us function to show the about us page
     * @return View
     */
    public function aboutUs() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);

    }

    /**
     * Affiliate function to show the affiliate page
     * @return View
     */
    public function affiliate() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);
        $this->set('title', 'Get Lucrative Rewards to Earn Cryptocurrency at Aussie Digital');
        $this->set('description', 'Affiliate programs are an excellent way to earn some extra money. Coin purchase is not required; bonuses are paid directly in member’s account.');
    }

    /**
     * Contact Us function to show the contact us page
     * @return View
     */
    public function contactUs() {

        $this->loadModel("ContactUs");
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);
        
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $this->request->data['contact_name'] = htmlspecialchars($this->request->getData('contact_name'));
            $this->request->data['contact_email'] = htmlspecialchars($this->request->getData('contact_email'));
            $this->request->data['contact_phone'] = htmlspecialchars($this->request->getData('contact_phone'));
            $this->request->data['contact_comment'] = htmlspecialchars($this->request->getData('contact_comment'));

            $contactUs = $this->ContactUs->newEntity();
            $contactUs = $this->ContactUs->patchEntity($contactUs, $this->request->getData());

            if ($this->Recaptcha->verify() && $this->ContactUs->save($contactUs)) {
                $content['name'] = $this->request->getData('contact_name');
                $content['email'] = $this->request->getData('contact_email');
                $content['phone'] = $this->request->getData('contact_phone');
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
            } else {
                echo json_encode(["status" => 0, "message" => "Pleas verify the reCaptcha."]);
                die;
            }
        }
    }

    /**
     * News function to list the all news on the news page
     * @return View
     */
    public function news() {
        $this->loadModel("News");
        $news = $this->Paginator->paginate($this->News, [
            'order' => ['News.id' => 'desc'],
            'limit' => 10,
        ]);
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);
        $this->set("news", $news);
        $this->set('title', 'Latest News About Cryptocurrency Market - Aussie Digital');
        $this->set('description', 'Check all the latest and breaking news of cryptocurrency world from here and stay up-to-date about the current situations of your trading markets.');
    }

    /**
     * News detail function to show the selected news detail
     * @param type $id
     * @throws NotFoundException
     *
     * @return View
     */
    public function newsDetail($slug) {

        $this->loadModel('News');
        $news = $this->News->find()->where(["slug" => $slug])->first();
        if (!$news) {

            throw new NotFoundException('Invalid news');
        }
        $this->set('title', $news->page_title);
        $this->set('description', $news->page_description);
        $this->set('alt_tag', $news->image_alt_tag);

        $this->set("news", $news);
    }

    /**
     * Privacy Policy function to show the privacy policy page
     */
    public function privacyPolicy() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);
    }

    /**
     * Term and condition to show the terms & condition page
     */
    public function termConditions() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);
    }


    public function howToBuy(){
        
    }

    /**
     * Verify the user account
     * @param string $verification_code
     *
     * @return View
     */
    public function verification($verification_code = NUll) {
        $this->loadModel("Users");
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);
        $user = $this->Users->find()->where(["reg_verify_code" => $verification_code])->first();
        if ($user) {
            $user->enabled = "Y";
            $user->reg_verify_code = "";
            if ($this->Users->save($user)) {
                $msg = "Congratulations, You account has been verified successfully.";
            } else {
                $msg = "Link has been expired";
            }
        } else {
            $msg = "Invalid link or account has been already verified.";
        }
        $this->set("msg", $msg);
    }

    /**
     * fetch the number of current distributed tokens and the total supply as well...
     * @return Json
     */
    public function getDistributedTokens() {
        if ($this->request->is('ajax')) {
            $token = isset($this->request->query['token']) ? $this->request->query['token'] : "AUD";
            $data = $this->Currency->getDistributedTokens($token);
            echo json_encode($data);
            die;
        } else {
            $this->redirect("/");
        }
    }

    /**
     * here to download the white paper
     * @return file
     */
    public function downloadWhitePaper() {

        if ($this->request->is('post')) {
            if ($this->request->data['whitepaper_email']) {

                $this->loadModel("Users");
                $user = $this->Users->find()->where(["email" => $this->request->data['whitepaper_email']])->first();
                if ($user) {
                    $file_path = WWW_ROOT . 'uploads' . DS . 'Whitepaper.pdf';
                    $this->response->file($file_path, array(
                        'download' => true,
                        'name' => 'white_paper.pdf',
                    ));
                    return $this->response;
                } else {
                    $this->Flash->whitepaper("Please register with us to download white paper.");
                    $this->redirect("/");
                }
            } else {
                $this->Flash->whitepaper("Please enter email address.");
                $this->redirect("/");
            }
        } else {
            $this->Flash->whitepaper("Invalid request.");
            $this->redirect("/");
        }
    }

    public function staking() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);
        $this->set('title', 'Earn Interest from AUD Coin Through Staking - Aussie Digital');
        $this->set('description', 'You can hold AUD coin in your staking wallet and earn 10% extra per month on your investment at Aussie Digital. The longer the stake duration, the higher the returns.');
    }

    public function ourStory() {

        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);
        $this->set('title', 'Aussie Digital Foundation Story');
        $this->set('description', 'The vision of Aussie Digital is to decentralize the e-commerce industry, sure for a brighter future for importers and traders all around the globe.');
    }

    public function sendVerificationCode() {
        $this->viewBuilder()->autoLayout(false);
        if ($this->request->is("post") && $this->request->is("ajax")) {
            $this->loadModel("Users");
            $user = $this->Users->findById($this->request->data['id'])->first();
            if ($user) {
                $content['rand'] = mt_rand(100000, 999999);
                $content['username'] = $user->username;
                $user->two_step_code = $content['rand'];
                if ($this->Users->save($user)) {
                    $email = new Email('default');
                    $email
                            ->viewVars(['content' => $content])
                            ->template('second_step')
                            ->emailFormat('html')
                            ->from(Configure::read('Emails.admin'))
                            ->to($user['email'])
                            ->subject("2-step Verification");
                    if ($email->send()) {
                        $msg = "Verification code sent successfully.";
                    } else {
                        $msg = "Email server not configured. Please contact to administrator.";
                    }
                } else {
                    $msg = "Some error occured. Please try later.";
                }
            } else {
                $msg = "Invalid user.";
            }
        }
        echo json_encode(["message" => $msg]);
        die;
    }

    public function joinTeam() {
        if ($this->request->is("post") && $this->request->is("ajax")) {
            $name = $this->request->data['team_name'];
            $linkedIn = $this->request->data['team_linkdn_add'];
            $phone = $this->request->data['team_phone'];
            $email = $this->request->data['team_email'];
            $interest = $this->request->data['team_interest'];

            $content['name'] = $name;
            $content['linkedIn'] = $linkedIn;
            $content['phone'] = $phone;
            $content['email'] = $email;
            $content['interest'] = $interest;

            $email = new Email('default');
            $email
                    ->viewVars(['content' => $content])
                    ->template('join_team')
                    ->emailFormat('html')
                    ->to("hariom@yopmail.com")
                    ->from(Configure::read('Emails.admin'))
                    ->subject("Join as a team member");
            if ($email->send()) {
                echo 1;
            } else {
                echo -1;
            }
            die;
        }
    }

    public function promotion($id = "bm9uZQ==") {

        $this->viewBuilder()->autoLayout(false);
        $this->set("id", $id);
    }

    public function promotionContact() {

        if ($this->request->is('ajax') && $this->request->is('post')) {
            $this->loadModel('PromotionContact');
            $this->loadModel('Users');
            if ($this->PromotionContact->find()->where(["email" => $this->request->getData("email")])->first() || $this->Users->find()->where(["email" => $this->request->getData("email")])->first()) {
                print_r(json_encode(["success" => FALSE, "message" => "Your detail is already submitted with this email Id."]));
                die;
            }

            $nameArray = explode(" ", $this->request->getData("name"));
            if (isset($nameArray[0])) {
                $userName = $nameArray[0];
            } else {
                $userName = "Aussie";
            }

            do {
                $userName = $userName . date("is");
                $userdetail = $this->Users->find()->where(["username" => $userName])->first();
            } while ($userdetail);

            $user = $this->Users->newEntity();
            $user->email = $this->request->getData("email");
            $user->name = $this->request->getData("name");
            $user->username = $userName;
            $user->password = 123456;
            $user->user_type = "U";
            $user->enabled = "Y";
            $user->second_verification = "N";
            $user->is_deleted = "N";
            $user->social_id = base64_decode($this->request->getData("social_id"));

            $contactUs = $this->PromotionContact->newEntity();
            $contactUs = $this->PromotionContact->patchEntity($contactUs, $this->request->getData());
            $contactUs->social_id = base64_decode($this->request->getData("social_id"));
            $contactUs->created = date("Y-m-d h:s:i");
            if ($this->PromotionContact->save($contactUs) && $this->Users->save($user)) {
                print_r(json_encode(["success" => TRUE, "message" => "Thanks for Pre booking."]));
                $content['name'] = $this->request->getData("name");
                $content['email'] = $this->request->getData("email");
                $content['about'] = $this->request->getData("about");
                $email = new Email('default');
                $email
                        ->viewVars(['content' => $content])
                        ->template('promotion_contact')
                        ->emailFormat('html')
                        ->to("hello@aussiedigital.io")
                        ->cc("aussiedigital123@gmail.com")
                        ->from(Configure::read('Emails.admin'))
                        ->subject("Pre-Booking");
//                $email->send();
            } else {
                print_r(json_encode(["success" => FALSE, "message" => "Something went be wrong."]));
            }
        } else {
            print_r(json_encode(["success" => FALSE, "message" => "Invalid request."]));
        }
        die;
    }

    public function airdrop() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);

        // $this->viewBuilder()->autoLayout(false);

    }

    public function airdropTermCondition() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);

        // $this->viewBuilder()->autoLayout(false);

    }

    public function airdropFaq() {
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);

        // $this->viewBuilder()->autoLayout(false);

    }

    public function airdropHowTo() {

        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);

    }


    public function airdropPromotion($code =''){

       $this->viewBuilder()->autoLayout(false);
        $this->set("code", $code);
    }

    public function superDrop(){
        $this->loadModel('Country');
        $countries = $this->Country->find('list');
        foreach ($countries->toArray() as $count) {
            $countryArray[$count] = $count;
        }
        $this->set('countries', $countryArray);
    }

    public function SendNotificationEmail(){

            $this->loadModel('Transactions');
            $this->loadModel('Users');

       // $qryDate = date('Y-m-d H:i:s',strtotime('-1 days')); //1 day before today date
        //$qryDateEnd = date('Y-m-d H:i:s',strtotime('-2 days')); //2 days before today date
           $where = array("Transactions.created >=" => "( CURDATE() - INTERVAL 1 DAY )", "Transactions.status" => "pending");



           $records = $this->Transactions->find(
              'all',
              array(
                'conditions' => array(
                  'Transactions.created >' => date('Y-m-d H:i:s', strtotime('-3 days')),
                  'status' => 'pending',
                  'currency' => 'USD'
                ),
                'order' => array('Transactions.created DESC'),
                'group' => array('Transactions.user_id')
              )
            );



           if(!empty($records)){
            $i =1;
                foreach($records as $record){
                    if($i > 1){
                    $user_id = $record->user_id;

                    $user_email = $this->Users->find('all', ['conditions' => ['id' => $user_id]])->first();


                     $email = new Email('default');
                            $email
                                ->viewVars([
                                    'status' => 'pending',
                                    'name' => $user_email->name
                                ])
                                ->subject("Payment pending")
                                ->template('funds_received_for_token_purchase')
                                ->emailFormat('html')
                                ->to($user_email->email)
                                ->from(Configure::read('Emails.admin'));
                        $email->send();
                        
                    }

                    $i++;
                }
            }

          die();



  
    }

    public function SendNotificatioEmailForPending(){

        $this->loadModel('Transactions');
            $this->loadModel('Users');

       // $qryDate = date('Y-m-d H:i:s',strtotime('-1 days')); //1 day before today date
        //$qryDateEnd = date('Y-m-d H:i:s',strtotime('-2 days')); //2 days before today date
           $where = array("Transactions.created >=" => "( CURDATE() - INTERVAL 1 DAY )", "Transactions.status" => "pending");


            $date = date('Y-m-d H:i:s', strtotime('-2 days'));

           $records = $this->Transactions->find(
              'all',
              array(
                'conditions' => array(
                  'Transactions.created <' =>  $date,
                  'status' => 'pending',
                  'currency' => 'USD',

                ),
                'order' => array('Transactions.created DESC'),
              )
            );
            


           if(!empty($records)){
                $i = 1;
                foreach($records as $record){
                     if($i>1){
                    $id = $record->id;       

                    $users = $this->Transactions->get($id);
                    $users->status = "cancelled";
                
                    $this->Transactions->save($users);
              
                    $user_id = $record->user_id;


                    $user_email = $this->Users->find('all', ['conditions' => ['id' => $user_id]])->first();

                  

                      // $email = new Email('default');
                      //   $email
                      //           ->viewVars([
                      //               'transaction' => $transaction
                      //           ])
                      //           ->subject("Transaction Cancelled / Timed Out ")
                      //           ->template('transasction_cancelled_or_timed_out')
                      //           ->emailFormat('html')
                      //           ->to($user_email->email)
                      //           ->from(Configure::read('Emails.admin'));
                      //   $email->send();

                    }
                    $i++;
                }
            }

          die();

    }
}
