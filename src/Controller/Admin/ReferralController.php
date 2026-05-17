<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\Datasource\ConnectionManager;
use Cake\View\ViewBuilder;
use Cake\Filesystem\File;

class ReferralController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /*
     * Default function to render the dashboard.
     * @return View
     */

    public function index() {



    }

	public function referralReport(){
		set_time_limit(0);
		if($this->request->is('post')){
			$conn = ConnectionManager::get('default');
			$sql = "SELECT
						U.email,
						U.username,
						count(Distinct U1.id) as 1_level_ref,
						((count(Distinct U1.id) * 5000) * 10/100) as 1_level,
						count(Distinct U2.id),
						((count(Distinct U2.id) * 5000) * 3/100) as 2_level,
						count(Distinct U3.id),
						((count(Distinct U3.id) * 5000) * 1/100) as 3_level,
						IF(USH.facebook IS NULL,0,500) AS facebook,
						IF(USH.twitter IS NULL,0,500) AS twitter,
						IF(USH.instagram IS NULL,0,500) AS instagram,
						IF(USH.linkedin IS NULL,0,500) AS linkedin,
						IF(USH.medium IS NULL,0,500) AS medium,
						IF(USH.sharing_embed_code IS NULL,0,500) AS sharing_embed_code,
						IF(USH.telegram_group IS NULL,0,5000) AS telegram,
						IF(USH.blogger IS NULL,0,10000) AS blogger,
                        IF(USH.video_for_us IS NULL,0,5000) AS video_for_us,
						(
						((count(Distinct U1.id) * 5000) * 10/100) + ((count(Distinct U2.id) * 5000) * 3/100) + ((count(Distinct U3.id) * 5000) * 1/100)
						+ IF(USH.telegram_group IS NULL,0,5000) + IF(USH.twitter IS NULL,0,500) + IF(USH.facebook IS NULL,0,500) + IF(USH.instagram IS NULL,0,500)
						+ IF(USH.linkedin IS NULL,0,500) + IF(USH.sharing_embed_code IS NULL,0,500) + IF(USH.medium IS NULL,0,500) + IF(USH.blogger IS NULL,0,10000) + IF(USH.video_for_us IS NULL,0,5000)
						)
						as total

						FROM `users` U
						Left Join `users` U1
						ON U1.referral_user_id = U.id and U1.enabled = 'Y' and U1.is_deleted = 'N'
						Left Join `users` U2
						ON U2.referral_user_id = U1.id and U2.enabled = 'Y' and U2.is_deleted = 'N'
						Left Join `users` U3
						ON U3.referral_user_id = U2.id and U3.enabled = 'Y' and U3.is_deleted = 'N'
						Left Join `user_social_share` USH
						ON USH.user_id = U.id

						Where U.enabled = 'Y' and U.is_deleted = 'N' and U.id != 1
						Group By U.id
						Order By 1_level_ref DESC";
			$stmt = $conn->execute($sql);

			$data = $stmt->fetchAll();

		    $_serialize = 'data';
		    $_header = [
		    	'User Email',
		    	'UserName',
		    	'First level referral count',
		    	'First level AUD',
		    	'Second level referral count',
		    	'Second level AUD',
		    	'Third level referral count',
		    	'Third level AUD',
		    	'Facebook Amount',
		    	'Twitter Amount',
		    	'Instagram Amount',
		    	'Linkedin Amount',
		    	'Medium Amount',
		    	'Embed Code Amount',
		    	'Telegram Amount',
		    	'Blogger Amount',
                'Video for Us Amount',
		    	'Totla Amount'
		    ];

 			$this->setResponse($this->getResponse()->withDownload('referral_report.csv'));
		    $this->viewBuilder()->setClassName('CsvView.Csv');
		    $this->set(compact('data', '_serialize', '_header'));
		}else{
			die("Method Not Allowed.");
		}
	}

    public function getClient(){
        $client = new \Google_Client();

        $client->setApplicationName('Aussie Digital Airdrop');
        $client->setScopes(\Google_Service_Sheets::SPREADSHEETS_READONLY);
        $client->setAuthConfig(__DIR__."/../../../webroot/uploads/credentials.json");
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        // Load previously authorized token from a file, if it exists.
        // The file token.json stores the user's access and refresh tokens, and is
        // created automatically when the authorization flow completes for the first
        // time.
        $tokenPath = __DIR__."/../../../webroot/uploads/token.json";

        if (file_exists($tokenPath)) {
            $accessToken = json_decode(file_get_contents($tokenPath), true);
            $client->setAccessToken($accessToken);
        }


        // If there is no previous token or it's expired.
        if ($client->isAccessTokenExpired()) {
            // Refresh the token if possible, else fetch a new one.
            if ($client->getRefreshToken()) {

                $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
            } else {
                // Request authorization from the user.
                $authUrl = $client->createAuthUrl();
                printf("Open the following link in your browser:\n%s\n", $authUrl);
                print 'Enter verification code: ';

                $authCode = "4/IgFs9WBPhHc0pWVbOu-0wb-sX7ayKy9INSniK5SPUFzWf0JbdG-BZ88";
                // Exchange authorization code for an access token.
                $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
                $client->setAccessToken($accessToken);

                // Check to see if there was an error.
                if (array_key_exists('error', $accessToken)) {
                    throw new Exception(join(', ', $accessToken));
                }
            }
            // Save the token to a file.
            if (!file_exists(dirname($tokenPath))) {
                mkdir(dirname($tokenPath), 0700, true);
            }
            file_put_contents($tokenPath, json_encode($client->getAccessToken()));
        }
        return $client;
    }

    public function insertSocialSharing(){
    	set_time_limit(0);
        $client = $this->getClient();
        $service = new \Google_Service_Sheets($client);

        // Prints the names and majors of students in a sample spreadsheet:
        // https://docs.google.com/spreadsheets/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms/edit
        $spreadsheetId = '1vjphWh67t0qQhwdW3J6FRMSl1pDpatin3tHFuIzIGlg';
        $range = 'A2:P';
        $response = $service->spreadsheets_values->get($spreadsheetId, $range);
        $values = $response->getValues();

        if (empty($values)) {
            print "No data found.\n";
        } else {
                $this->loadModel("Users");
                $this->loadModel("UserSocialShare");
                $conn = ConnectionManager::get('default');
                $stmt = $conn->execute("Select
                	U.id,
                	REPLACE(U.username, ',', ' '),
                	REPLACE(US.personal_wallet, ',', ' '),
                	REPLACE(US.bitcointalk, ',', ' '),
                	REPLACE(US.telegram_username, ',', ' '),
                	REPLACE(US.telegram_group, ',', ' '),
                	REPLACE(US.twitter, ',', ' '),
                	REPLACE(US.facebook, ',', ' '),
                	REPLACE(US.instagram, ',', ' '),
                	REPLACE(US.linkedin, ',', ' '),
                	REPLACE(US.sharing_embed_code, ',', ' '),
                	REPLACE(US.medium, ',', ' '),
                	REPLACE(US.blogger, ',', ' '),
                    REPLACE(US.video_for_us, ',', ' '),
                	REPLACE(US.full_name, ',', ' '),
                	REPLACE(US.form_submitted_at, ',', ' ')

                	From user_social_share US Left Join users U
                	On U.id = US.user_id");
                $userSocialShareRecords = $stmt->fetchAll();

				$_serialize = 'userSocialShareRecords';
				$_delimiter = ';';
				$_enclosure = '"';
				// $_newline = '\r\n';
				$_header = [
			    	'user_id',
			    	'username',
			    	'personal wallet',
			    	'bitcointalk',
			    	'telegram username',
			    	'telegram group',
			    	'twitter',
			    	'facebook',
			    	'instagram',
			    	'linkedin',
			    	'sharing embed code',
			    	'medium',
			    	'blogger',
                    'video for us',
			    	'full name',
			    	'form submitted at'
			    ];

				// Create the builder
				$builder = new ViewBuilder;
				$builder
				    ->setLayout(false)
				    ->setClassName('CsvView.Csv');

				// Then the view
				$view = $builder->build($userSocialShareRecords);
				$view->set(compact('userSocialShareRecords', '_serialize','_header', '_delimiter', '_enclosure'));

				// // And Save the file
				$file = new File('/var/www/html/webroot/csv/'.date('d_M_Y_H_i_s').'.csv', true, 0644);
				$file->write($view->render());


                $not_email = [];
                $conn = ConnectionManager::get('default');
                //$conn->execute("Truncate user_social_share");
                foreach ($values as $row) {

                    if(strlen($row[12]) > 0){
                    $user = $this->Users->find()->where(["email" => $row[12]])->first();
                    if($user){

                        // $userSocialShare = $this->UserSocialShare->find()->where(["user_id" => $user->id])->first();
                        // if(!$userSocialShare){
                            $entity = $this->UserSocialShare->newEntity();
                            $entity->set('user_id', $user->id);
                            $entity->set('personal_wallet', strlen($row[3]) > 0 ? $row[3] : NULL);
                            $entity->set('bitcointalk', strlen($row[1]) > 0 ? $row[1] : NUll);
                            $entity->set('telegram_username', strlen($row[2]) > 0 ? $row[2] : NUll);
                            $entity->set('telegram_group', strlen($row[4]) > 0 ? $row[4] : NUll);
                            $entity->set('twitter', strlen($row[5]) > 0 ? $row[5] : NUll);
                            $entity->set('facebook', strlen($row[6]) > 0 ? $row[6] : NUll);
                            $entity->set('instagram', strlen($row[7]) > 0 ? $row[7] : NUll);
                            $entity->set('linkedin', strlen($row[8]) > 0 ? $row[8] : NUll);
                            $entity->set('sharing_embed_code', strlen($row[9]) > 0 ? $row[9] : NUll);
                            $entity->set('medium', strlen($row[10]) > 0 ? $row[10] : NUll);
                            $entity->set('blogger', strlen($row[11]) > 0 ? $row[11] : NUll);
                            $entity->set('video_for_us', strlen($row[15]) > 0 ? $row[15] : NUll);
                            $entity->set('full_name', strlen($row[13]) > 0 ? $row[13] : NUll);
                            $entity->set('form_submitted_at', date('Y-m-d H:i:s', strtotime($row[0])));

                            $this->UserSocialShare->save($entity);
                        // }
                    }else{
                        $not_email[] = $row[12];
                    }
                }
            }        }
        echo json_encode(['status' => false, 'message' => 'Data fetch successfully.']);
        die;
	}
	public function getSocialReferral()
    {
        # code...
        if ($this->request->is('post')) {
            $this->loadModel("UserSocialShareAudb");
            $_record = $this->UserSocialShareAudb->find('all')->where(['user_id' => $this->request->data['user_id']])->first();
            $response['status'] = true;
            $response['detail'] = $_record;
            echo json_encode($response);
            exit;
        }

        exit;
	}

	public function deleteReferral(){

		if ($this->request->is('post')) {
			$id = $this->request->data['id'];
			$field = $this->request->data['field'].'_status';
			if(empty($id) || empty($field)){
				$response['status'] = false;
				echo json_encode($response);
				exit;
			}
			$this->loadModel("UserSocialShareAudb");

			$entity = $this->UserSocialShareAudb->find()->where(['id'=>$id])->first();
            $entity->$field = 0;
			if ($this->UserSocialShareAudb->save($entity)) {
                $response['status'] = true;
            } else {
                $response['status'] = false;
            }
			echo json_encode($response);
			exit;
		}
	}
}
