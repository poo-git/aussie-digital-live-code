<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Abraham\TwitterOAuth\TwitterOAuth;

class SocialController extends UserController {

    /*
     * @constant value to for different social login
     */
//    const SERVER_URL = "http://localhost:8765/";
//    const SERVER_URL = "http://aud.flexsin.org/";
    const SERVER_URL = "https://www.aussiedigital.io/";

    /*
     * Linked in constant value which is required
     * */


    const LINKEDIN_CLIENT_ID = "78w0q1w2yjsbqr";
    const LINKEDIN_SECRET_ID = "zCOJRQ9yQkE6LzSL";
    const LINKEDIN_REDIRECT_URL = "user/social/linkedIn-callback";

    /*
     * Google constant value which is required fields
     * */

    const GOOGLE_CLIENT_ID = "992572485628-g3eo7c6ih6fkp96ec7m1o403p9nlemi2.apps.googleusercontent.com";
    const GOOGLE_SECRET_ID = "E5ODJtrAFxDDB-UDy9bxpAMO";
    const GOOGLE_API_KEY = "AIzaSyACo_7bXbDJ5ZFON9pNuqpBO3job7MIZMY";
    const GOOGLE_REDIRECT_URL = "user/social/youtube-callback";

    /*
     * Redit constant value which is required fields
     * */
    const REDIT_CLIENT_ID = "EHKaaiJ8wXkBwQ";
    const REDIT_SECRET_ID = "3y2pZbXhxb7VDVNN781UFfonRhE";
    const REDIT_REDIRECT_URL = "user/social/redit-callback";
    const REDIT_SCOPE_STRING = "identity,flair,history,modflair,modlog,modposts,modwiki,mysubreddits,read,report,vote,wikiread";

    /*
     * Facebook constant value which is required fields
     *
     * */
    const FACEBOOK_APP_ID = "570217543386554";
    const FACEBOOK_SECRET_ID = "7f3f3fed586eeb3bb9d857a46d8581a9";
    const FACEBOOK_REDIRECT_URL = "user/social/facebook-callback";

  /*  const FACEBOOK_APP_ID = "707878966336075";
    const FACEBOOK_SECRET_ID = "6da18041edc7c7e2fd5139d4a5a5725e";
    const FACEBOOK_REDIRECT_URL = "user/social/facebook-callback";*/

    /*
     * Twitter constant value which is required fields
     *
     * */
    const TWITTER_APP_ID = "D2lxJUqmUV1mYDMgmUVGo4Sfx"; //api key
    const TWITTER_SECRET_ID = "L5X3TYEYwK9trHGUPGO31oAiKQmk9jkkx5dGE970JJa1pXwtUV";
    const TWITTER_REDIRECT_URL = "user/social/twitter-callback";
    const TWITTER_ACCESS_TOKEN = "993682149986336769-AZyOFvM8Fvcxqv20y9a8qQUJUzCUzd6";
    const TWITTER_ACCESSTOKEN_SECRET ="Ma4YWXMyza8IZbK243p35XWK8Wj568xrI45r70F6qemfl";
    /*
     * constant value ends here
     * */

    /*
     * public variable
     * */
    public $twitterOathToken = "";
    public $twitterOathSecretToken = "";

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);

    }

    public function index(){
//            $this->Flash->error("Opps! something went wrong. Please try again.");
        return $this->redirect('user/dashboard');
    }

    /*
     * Default function to render the facbook login button.
     * @return View
     * composer require facebook/graph-sdk
     */

    public function facebook() {
        $fb = new \Facebook\Facebook([
            'app_id' => self::FACEBOOK_APP_ID,
            'app_secret' => self::FACEBOOK_SECRET_ID,
            'default_graph_version' => 'v2.10',
            //'default_access_token' => '{access-token}', // optional
        ]);



        try {

            $helper = $fb->getRedirectLoginHelper();
            $permissions = ['email','user_likes','user_posts','user_gender','user_friends','user_birthday']; // Optional information that your app can access, such as 'email'
            $loginUrl = $helper->getLoginUrl(self::SERVER_URL.self::FACEBOOK_REDIRECT_URL, $permissions);
                
//            echo '<a href="' . htmlspecialchars($loginUrl) . '">Log in with Facebook</a>';

            return htmlspecialchars($loginUrl);

        } catch(\Facebook\Exceptions\FacebookResponseException $e) {
            // When Graph returns an error
//            echo 'Graph returned an error: ' . $e->getMessage();
            return false;
            exit;
        } catch(\Facebook\Exceptions\FacebookSDKException $e) {
            // When validation fails or other local issues
            return false;
//            echo 'Facebook SDK returned an error: ' . $e->getMessage();
            exit;
        }

        return false;

    }

    /*
     * facebook callback function
     * @param code
     *
     * */

    public function facebookCallback()
    {
        try {
            $fb = new \Facebook\Facebook([
                'app_id' => self::FACEBOOK_APP_ID,
                'app_secret' => self::FACEBOOK_SECRET_ID,
                'default_graph_version' => 'v2.10',
                //'default_access_token' => '{access-token}', // optional
            ]);


            $helper = $fb->getRedirectLoginHelper();

            $accessToken = $helper->getAccessToken();


            if (!isset($accessToken)) {

                $this->Flash->error("Opps! something went wrong. Please try again.");
                return $this->redirect('user/dashboard');

                exit;
            }
            // The OAuth 2.0 client handler helps us manage access tokens
            $oAuth2Client = $fb->getOAuth2Client();

            // Get the access token metadata from /debug_token
            $tokenMetadata = $oAuth2Client->debugToken($accessToken);

            // Get user’s Facebook ID
//            $userId = $tokenMetadata->getField('user_id');

            $response = $fb->get('/me?fields=id,name,email,friends,posts,gender,birthday', $accessToken);
            $user_data = $response->getDecodedBody();

            $this->loadModel("SuperdropForm");

            $superDropForm = $this->SuperdropForm->newEntity();

            $superDropForm->source = "FB";
            $superDropForm->source_id = $user_data['id'];
            $superDropForm->source_data = json_encode(
                array(
                    'name' => $user_data['name'],
                    'email' => $user_data['email'],
                    'gender' => $user_data['gender'],
                    'birthday' => $user_data['birthday'],
                    'friends' => $user_data['friends']['summary']['total_count']
                )
            );
            $superDropForm->user_id = $this->Auth->user('id');
            $superDropForm->source_accesstoken = $accessToken;
            //if($user_data['friends']['summary']['total_count'] > 100) {
                if ($this->SuperdropForm->save($superDropForm)) {
                    $this->Flash->success("Successfully loggedIn with Facebook");

                } else{
                    $this->Flash->error("Opps! something went wrong. Please try again.");
                    return $this->redirect('user/dashboard');
                }
           // }else{
          //      $this->Flash->error("Sorry! you have not sufficient friends to participate in superdrop");
            //}
            return $this->redirect('user/dashboard');

        } catch(Facebook\Exceptions\FacebookResponseException $e) {
            echo 'Graph returned an error: ' . $e->getMessage();
            exit;
        } catch(Facebook\Exceptions\FacebookSDKException $e) {
            echo 'Facebook SDK returned an error: ' . $e->getMessage();
            exit;
        }
        exit;

    }

    /*
     * Default function to render the linkedIn login button.
     * @return View
     *
     */
    public function linkedIn(){

//        $scope = "r_liteprofile%20r_emailaddress%20w_member_social%20r_basicprofile";
//        $scope = "r_emailaddress,w_member_social,r_liteprofile";
        try{
            $scope = "r_emailaddress,r_liteprofile";
            $params = array(
                'response_type' => 'code',
                'client_id' => self::LINKEDIN_CLIENT_ID,
                'redirect_uri' => self::SERVER_URL.self::LINKEDIN_REDIRECT_URL,
                'scope' => $scope
            );

            $linkedInUrl ="https://www.linkedin.com/oauth/v2/authorization?";
    //        $apiUrl = $linkedInUrl."&client_id=".self::LINKEDIN_CLIENT_ID."&redirect_uri=".self::SERVER_URL.self::LINKEDIN_REDIRECT_URL."&scope=".urlencode($scope);

            $apiUrl = $linkedInUrl.http_build_query($params);
            return $apiUrl;

            /*echo "<a href='".$apiUrl."'>Login with linkedIn</a>";*/
            exit;
        }catch (\Exception $exception){
            dd($exception->getMessage());
        }
    }

    /*
    * linkedIn callback function
    * @param code
    *
    * */


    public function  linkedInCallback(){


        if(isset($_GET['code'])) {
            $getCode = $_GET['code'];

            /*
             * get access token
             * @param code
             *  using curl
             * */
            $requestArray = array(
                'grant_type' => 'authorization_code',
                'code' => $getCode,
                'redirect_uri' => self::SERVER_URL.self::LINKEDIN_REDIRECT_URL,
                'client_id' => self::LINKEDIN_CLIENT_ID,
                'client_secret' => self::LINKEDIN_SECRET_ID
            );
            $accessTokenUrl = "https://www.linkedin.com/oauth/v2/accessToken";

            try {
                $curl = curl_init();

                curl_setopt_array($curl, array(
                    CURLOPT_URL => $accessTokenUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_POSTFIELDS => http_build_query($requestArray)
                ));

                $response = curl_exec($curl);
                $err = curl_error($curl);

                curl_close($curl);

                if ($err) {
                    echo "cURL Error #:" . $err;
                } else {
                    $token = json_decode($response);

                    if (!empty($token)) {
                        // get profile details
                        $profileUrl = "https://api.linkedin.com/v2/me?projection=(id,firstName,lastName,following,date-of-birth)";
                        $curl = curl_init();

                        curl_setopt_array($curl, array(
                            CURLOPT_URL => $profileUrl,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 30,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => "GET",
                            CURLOPT_HTTPHEADER => array(
                                "Authorization: Bearer " . $token->access_token,
                                "Content-Type: application/json",
                                "Accept: application/json"
                            ),
                        ));

                        $profileResponse = curl_exec($curl);
                        $profileErr = curl_error($curl);
                        curl_close($curl);

                        if ($profileErr) {
                            echo "cURL Error #:" . $profileErr;
                        } else {
                            $profileResponse = json_decode($profileResponse, true);

                            $this->loadModel("SuperdropForm");

                            $superDropForm = $this->SuperdropForm->newEntity();

                            $superDropForm->source = "LINKEDIN";
                            $superDropForm->source_id = $profileResponse["id"];
                            $superDropForm->source_data = json_encode(
                                array(
                                    'firstName' => $profileResponse['firstName']['localized']['en_US'],
                                    'lastName' => $profileResponse['lastName']['localized']['en_US'],

                                )
                            );
                            $superDropForm->user_id = $this->Auth->user('id');
                            $superDropForm->source_accesstoken = $token->access_token;

                            if ($this->SuperdropForm->save($superDropForm)) {
                                $this->Flash->success("Successfully loggedIn with LinkedIn");
                                return $this->redirect('user/dashboard');

                            }else{
                                $this->Flash->error("Opps! something went wrong. Please try again.");
                                return $this->redirect('user/dashboard');
                            }
                            dd("redirect");

                            $connectionUrl = "https://api.linkedin.com/v2/people/~?format=json";
                            //get connections
                            $curl = curl_init();

                            curl_setopt_array($curl, array(
                                CURLOPT_URL => $connectionUrl,
                                CURLOPT_RETURNTRANSFER => true,
                                CURLOPT_ENCODING => "",
                                CURLOPT_MAXREDIRS => 10,
                                CURLOPT_TIMEOUT => 30,
                                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                CURLOPT_CUSTOMREQUEST => "GET",
                                CURLOPT_HTTPHEADER => array(
                                    "Authorization: Bearer " . $token->access_token,
                                    "Content-Type: application/json",
                                    "Accept: application/json"
                                ),
                            ));

                            $connectionResponse = curl_exec($curl);
                            $connectionErr = curl_error($curl);
                            curl_close($curl);
                            if ($connectionErr) {
                                echo "cURL Error #:" . $connectionErr;
                            } else {
                                dd($connectionResponse);
                            }
                        }
                    }else{
                        $this->Flash->error("Opps! something went wrong. Please try again.");
                        return $this->redirect('user/dashboard');
                    }
                }
            } catch (\Exception $e) {
                echo $e->getMessage();
            }
        }else{
            $this->Flash->error("Opps Looks like you decline the permission. Please try again.");
            return $this->redirect('user/dashboard');
        }
        exit;
    }
    /*
     * Default function to render the youtube login button.
     * @return View
     * composer require google/apiclient:"^2.0"
     * client_id.json is required file download after app create in developer console of google
     */

    public function youtube(){

        try {
            $scopes = array(
                \Google_Service_YouTube::YOUTUBE_READONLY,
                \Google_Service_PlusDomains::USERINFO_EMAIL,
                \Google_Service_PlusDomains::USERINFO_PROFILE
            );
            $client = new \Google_Client();
            $client->setAuthConfig('client_id.json');//download file form app url after register app
            $client->addScope($scopes);
            $client->setRedirectUri(self::SERVER_URL.self::GOOGLE_REDIRECT_URL);
            $client->setAccessType('offline');        // offline access
            $client->setIncludeGrantedScopes(true);   // incremental auth
            $auth_url = $client->createAuthUrl();
            return $auth_url;
           /* echo  "<a href='".$auth_url."'>Login with url</a>";*/
        }catch (\Exception $exception){
            return false;
            dd($exception->getMessage());
        }catch (\Google_Exception $exceptionG){
            return false;
            dd($exceptionG);
        }
        return false;
        exit;

    }

    public function youtubeCallback(){

        $client = new \Google_Client();
        $client->setAuthConfig('client_id.json');

        if (isset($_GET['code'])) {

            try{
                $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

                $client->setAccessToken($token);
                if ($client->getAccessToken()) {
                    $youtube = new \Google_Service_YouTube($client);

                    // Call the YouTube Data API's channels.list method to retrieve your channel.
                    $listOfChannels = $youtube->channels->listChannels('brandingSettings',array('mine' => true));

                    $channelName = $listOfChannels['items'][0]['brandingSettings']['channel']['title'];

                    $basic = new \Google_Service_Plus($client);
                    $basicInfo = $basic->people->get('me');

                    $dataCollect = array(
                        'name' => $basicInfo['displayName'],
                        'birthday' => $basicInfo['birthday'],
                        'id' => $basicInfo['id'],
                        'gender' => $basicInfo['gender'],
                        'email' => $basicInfo['emails'][0]['value'],
                        'channelName' => $channelName
                    );

                    $this->loadModel("SuperdropForm");

                    $superDropForm = $this->SuperdropForm->newEntity();

                    $superDropForm->source = "YOUTUBE";
                    $superDropForm->source_id = $basicInfo['id'];
                    $superDropForm->source_data = json_encode($dataCollect);
                    $superDropForm->user_id = $this->Auth->user('id');
                    $superDropForm->source_accesstoken = $token['access_token'];

                    if($this->SuperdropForm->save($superDropForm)){
                        $this->Flash->success("Successfully loggedIn with Youtube");
                        return $this->redirect('user/dashboard');

                    }else{
                        $this->Flash->error("Opps something went wrong. Please try again");
                        return $this->redirect('user/dashboard');
                    }
                    dd($dataCollect);

                }else{
                    $this->Flash->error("Opps something went wrong. Please try again");
                    return $this->redirect('user/dashboard');
                }
            }catch (Google_Service_Exception $e) {
                echo sprintf('<p>A service error occurred: <code>%s</code></p>',
                    htmlspecialchars($e->getMessage()));
            } catch (Google_Exception $e) {
                echo sprintf('<p>An client error occurred: <code>%s</code></p>',
                    htmlspecialchars($e->getMessage()));
            }
        }else{
            $this->Flash->error("Opps Looks like you decline the permission. Please try again.");
            return $this->redirect('user/dashboard');
        }
        exit;
    }
    /*
     * Default function to render the Redit login button.
     * @return View
     *
     */

    public function redit(){

        $str = rand();
        $result = md5($str);
        $url = "https://www.reddit.com/api/v1/authorize?";
        $auth_url = $url."client_id=".self::REDIT_CLIENT_ID."&response_type=code&state=$result&redirect_uri=".self::SERVER_URL.self::REDIT_REDIRECT_URL."&duration=permanent&scope=".self::REDIT_SCOPE_STRING;

        return htmlspecialchars($auth_url);
        /*echo  "<a href='".$auth_url."'>Login with Redit</a>";*/
        exit;

    }
    /*
     * redit login callback function
     * @param code
     * get accesstokens
     * */

    public function reditCallback(){

        $url ='https://ssl.reddit.com/api/v1/access_token';

        if(isset($_GET['code'])) {

            // post variables
            $fields = array(
                'grant_type' => 'authorization_code',
                'code' => $_GET['code'],
                'redirect_uri' => self::SERVER_URL.self::REDIT_REDIRECT_URL
            );

            $userAgent = 'sometext:Aussiedigital v0.1 by cramen';
            $field_string = http_build_query($fields);
            try {
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Basic ' . base64_encode(self::REDIT_CLIENT_ID . ':' . self::REDIT_SECRET_ID)));
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($curl, CURLOPT_USERAGENT, $userAgent);
                curl_setopt($curl, CURLOPT_POST, 1);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $field_string);

                $response = curl_exec($curl);
                $err = curl_error($curl);
                curl_close($curl);

                $response = json_decode($response, true);
                $accessToken = $response['access_token'];

                /*
                 * get user basic details
                 * */
                if(!empty($accessToken)) {

                    $basicInfoUrl = "https://oauth.reddit.com/api/v1/me";

                    $ch = curl_init($basicInfoUrl);

                    $options = array(
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_CONNECTTIMEOUT => 5,
                        CURLOPT_TIMEOUT => 10
                    );
                    if (!empty($_SERVER['HTTP_USER_AGENT'])) {
                        $options[CURLOPT_USERAGENT] = $_SERVER['HTTP_USER_AGENT'];
                    }
                    $headers = array("Authorization: Bearer {$accessToken}");
                    $options[CURLOPT_HEADER] = false;
                    $options[CURLINFO_HEADER_OUT] = false;
                    $options[CURLOPT_HTTPHEADER] = $headers;

                    curl_setopt_array($ch, $options);
                    $apiResponseDetail = curl_exec($ch);
                    $responseDetail = json_decode($apiResponseDetail, true);


                    $this->loadModel("SuperdropForm");

                    $superDropForm = $this->SuperdropForm->newEntity();

                    $superDropForm->source = "REDIT";
                    $superDropForm->source_id = $responseDetail['id'];
                    $superDropForm->source_data = json_encode($responseDetail);
                    $superDropForm->user_id = $this->Auth->user('id');
                    $superDropForm->source_accesstoken = $accessToken;
                    if($responseDetail['comment_karma'] < 15){
                        $this->Flash->error("Sorry! you have not sufficient comment karma to participate in airdrop");
                    }else{
                        if ($this->SuperdropForm->save($superDropForm)) {
                            $this->Flash->success("Successfully loggedIn with Redit");

                        }else{
                            $this->Flash->error("Opps something went wrong. Please try again");
                        }

                    }
                    return $this->redirect('user/dashboard');

                }
            }catch (\Exception $exception){
                $this->Flash->error("Opps something went wrong".$exception->getMessage());
                return $this->redirect('user/dashboard');
            }
        }else{
            $this->Flash->error("Opps Looks like you decline the permission. Please try again.");
            return $this->redirect('user/dashboard');
        }

        exit;
    }

    public function twitter(){

        $connection = $connection = new TwitterOAuth(self::TWITTER_APP_ID, self::TWITTER_SECRET_ID);

        $url = "https://api.twitter.com/oauth/request_token";
        $consumer_key = self::TWITTER_APP_ID;
        $consumer_secret = self::TWITTER_SECRET_ID;

        $nonce = md5(microtime() . mt_rand());
        $oauthSignatureMethod = "HMAC-SHA1";
        $oauthTimestamp =  time();
        $oauthVersion = "1.0";

        $sigBase = "GET&" . rawurlencode($url) . "&"
            . rawurlencode("oauth_consumer_key=" . rawurlencode($consumer_key)
                . "&oauth_nonce=" . rawurlencode($nonce)
                . "&oauth_signature_method=" . rawurlencode($oauthSignatureMethod)
                . "&oauth_timestamp=" . $oauthTimestamp
                . "&oauth_version=" . $oauthVersion);

        $sigKey = $consumer_secret . "&";
        $oauthSig = base64_encode(hash_hmac("sha1", $sigBase, $sigKey, true));

        $requestUrl = $url . "?"
            . "oauth_consumer_key=" . rawurlencode($consumer_key)
            . "&oauth_nonce=" . rawurlencode($nonce)
            . "&oauth_signature_method=" . rawurlencode($oauthSignatureMethod)
            . "&oauth_timestamp=" . rawurlencode($oauthTimestamp)
            . "&oauth_version=" . rawurlencode($oauthVersion)
            . "&oauth_signature=" . rawurlencode($oauthSig);
        try {
            $response = file_get_contents($requestUrl);
            $response = explode("=", $response);

            $accessToken = explode("&", $response[1]);
            $secretToken = explode("&", $response[2]);
            if(!empty($accessToken[0]) and !empty($secretToken[0])){

                $_SESSION["requestToken"] = $accessToken[0];
                $_SESSION["requestTokenSecret"] = $secretToken[0];

                // generate the URL to make request to authorize our application
                $redirectUrl = $connection->url(
                    'oauth/authorize', [
                        'oauth_token' => $_SESSION["requestToken"]
                    ]
                );
                return htmlspecialchars($redirectUrl);
            }

            return false;

        }catch (\Exception $exception){
            return false;
        }
        return false;

    }

    public function twitterCallback(){
        if($_GET['oauth_token'] || $_GET['oauth_verifier']) {
            try {

                $connection = new TwitterOAuth(self::TWITTER_APP_ID, self::TWITTER_SECRET_ID, $_SESSION["requestToken"], $_SESSION["requestTokenSecret"]);
                $access_token = $connection->oauth("oauth/access_token", ["oauth_verifier" => $_GET['oauth_verifier'], 'oauth_token' => $_GET['oauth_token']]);


                $connection = new TwitterOAuth(self::TWITTER_APP_ID, self::TWITTER_SECRET_ID, $access_token['oauth_token'], $access_token['oauth_token_secret']);
                $user_info = $connection->get('account/verify_credentials');

                $this->loadModel("SuperdropForm");

                $superDropForm = $this->SuperdropForm->newEntity();

                $superDropForm->source = "TWITTER";
                $superDropForm->source_id = $access_token['user_id'];
                $superDropForm->source_data = json_encode($user_info);
                $superDropForm->user_id = $this->Auth->user('id');
                $superDropForm->source_accesstoken = $access_token['oauth_token'];
                if($user_info->followers_count < 100){
                    $this->Flash->error("Sorry! you have insufficient followers to participate in superdrop.");
                }else{
                    if ($this->SuperdropForm->save($superDropForm)) {

                        $this->Flash->success("Successfully loggedIn with Twitter");

                    }else{
                        $this->Flash->error("Opps something went wrong. Please try again");
                    }

                }
                return $this->redirect('user/dashboard');

            } catch (\Exception $exception) {

                $this->Flash->error("Opps Looks like you decline the permission. Please try again.");
                return $this->redirect('user/dashboard');
            }
        }else{
            $this->Flash->error("Opps Looks like you decline the permission. Please try again.");
            return $this->redirect('user/dashboard');
        }
        exit;
    }
    public function update(){
        if ($this->request->is('post')) {
            $this->loadModel("SuperdropForm");
            $fb = $this->request->getData("facebook");
            $twitter = $this->request->getData("twitter");
            $reddit = $this->request->getData("redit");
            $youtube = $this->request->getData("youtube");
            $linkedIn =$this->request->getData("linkedIn");
            if(!empty($fb) and is_array($fb) and !empty($fb[0])){

                $superDropForm = $this->SuperdropForm->find()->where(["user_id" => $this->Auth->user('id'),"source" => "FB"])->first();
                $superDropForm->participated_url = implode(',',$fb);
                $this->SuperdropForm->save($superDropForm);
            }
            if(!empty($linkedIn) and is_array($linkedIn) and !empty($linkedIn[0])){
                $superDropForm = $this->SuperdropForm->find()->where(["user_id" => $this->Auth->user('id'),"source" => "LINKEDIN"])->first();
                $superDropForm->participated_url = implode(',',$linkedIn);
                $this->SuperdropForm->save($superDropForm);
            }
            if(!empty($youtube) and is_array($youtube) and !empty($youtube[0])){
                $superDropForm = $this->SuperdropForm->find()->where(["user_id" => $this->Auth->user('id'),"source" => "YOUTUBE"])->first();
                $superDropForm->participated_url = implode(',',$youtube);
                $this->SuperdropForm->save($superDropForm);
            }
            if(!empty($reddit) and is_array($reddit) and !empty($reddit[0])){
                $superDropForm = $this->SuperdropForm->find()->where(["user_id" => $this->Auth->user('id'),"source" => "REDIT"])->first();
                $superDropForm->participated_url = implode(',',$reddit);
                $this->SuperdropForm->save($superDropForm);
            }
            if(!empty($twitter) and is_array($twitter) and !empty($twitter[0])){
                $superDropForm = $this->SuperdropForm->find()->where(["user_id" => $this->Auth->user('id'),"source" => "TWITTER"])->first();
                $superDropForm->participated_url = implode(',',$twitter);
                $this->SuperdropForm->save($superDropForm);
            }
            $this->Flash->success("Successfully updated");
            return $this->redirect('user/dashboard');

        }
        return $this->redirect('user/dashboard');
    }



}
