<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;

class SettingController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * Accept ajax request and fetch CMS list
     * @param number $start
     * @param number $length
     *
     * @return json
     */
    public function affiliate() {
        $this->loadModel("Affiliate");
        $this->set("affiliate", $this->Affiliate->findById(1)->first());
    }

    public function editAffiliate() {
        $this->loadModel("Affiliate");
        $entity = $this->Affiliate->findById(1)->first();
        if (!$entity) {
            throw new NotFoundException('Invalid page');
        }
        if ($this->request->is(['post', 'put'])) {
            $validate = $this->Affiliate->patchEntity($entity, $this->request->data);
            if ($this->Affiliate->save($entity)) {
                $this->Flash->success("Percentage has been updated successfully.");
                $this->redirect("admin/setting/affiliate");
            }
        }
        $this->set('affiliate', $entity);
    }

    /**
     * Set daily token purchase limit for users
     */
    public function dailyPurchaseLimit() {
        /*print_r($this->request->data);
        die;*/
        $this->loadModel("Settings");
        $dailyLimit = $this->Settings->findById(1)->first();
        if ($this->request->is(['post', 'put'])) {
            $validate = $this->Settings->patchEntity($dailyLimit, $this->request->data);
            if ($this->Settings->save($dailyLimit)) {
                $this->Flash->success("Daily limit has been updated successfully.");
                $this->redirect("admin/setting/daily-purchase-limit");
            }
        }
        $this->set("dailyLimit", $dailyLimit);
    }

    public function countries() {

    }

    public function fetchCountries() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel("Country");
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $orderIndex = $this->request->query("order") ?$this->request->query("order")[0]["column"] : 0;
            $dir = $this->request->query("order") && $this->request->query("order")[0]["dir"] ? $this->request->query("order")[0]["dir"] : "DESC";

            if ($this->request->query("columns")[$orderIndex]["data"]) {
                   $orderByColumn = "Country.{$this->request->query('columns')[$orderIndex]['data']}";

            }else{
              $orderByColumn = "Country.id";
              $dir = "DESC";
            }
            $data['recordsTotal'] = $this->Country->find()->count();
            $data['recordsFiltered'] = $this->Country->find()->count();
            $countries = $this->Country->find('all', array('limit' => $limit, 'offset' => $offset, 'order' => "$orderByColumn $dir"));
            $data['data'] = $countries;
            echo json_encode($data);
        }
    }

    public function createCountry() {
        $this->loadModel("Country");
        $country = $this->Country->newEntity();
        if ($this->request->is(['post'])) {
            $news = $this->Country->patchEntity($country, $this->request->data);
            if ($this->Country->save($country)) {
                $this->Flash->success("Country has been added successfully.");
                $this->redirect("admin/countries");
            } else {
                $this->Flash->success("Sorry!! Some error occured, Please try later.");
            }
        }
        $this->set("country", $country);
    }

    public function checkCountry(){

      $this->autoRender = false;
      $this->loadModel("Country");
      if ($this->request->is('ajax')) {
          $countryname = $this->request->data['countryname'] ? $this->request->data['countryname'] : '';
          $isExist = $this->Country->find()->where(["name" => $countryname])->first();
          if ($isExist) {
              echo 1;
          } else {
              echo 0;
          }
      }

    }

    public function deleteCountry($id) {
        $this->autoRender = false;
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $this->loadModel("Country");
            $entity = $this->Country->get($id);
            if ($this->Country->delete($entity)) {
                $status = true;
            } else {
                $status = false;
            }
        }
        echo json_encode(array("status" => $status));
    }

    public function editCountry($id) {
        $this->loadModel("Country");
        $entity = $this->Country->findById($id)->first();
        if (!$entity) {
            throw new NotFoundException('Invalid Country');
        }
        if ($this->request->is(array('post', 'put'))) {
            $validate = $this->Country->patchEntity($entity, $this->request->data);
            if ($this->Country->save($entity)) {
                $this->Flash->success("Country has been updated successfully.");
                $this->redirect("admin/countries");
            }
        }
        $this->set('country', $entity);
    }

    public function stakeLimits(){
        $this->loadModel("Settings");
        $minStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'min_stake_limit'])->first();
        $maxStakeLimit = $this->Settings->find('all')->where(['Settings.name' => 'max_stake_limit'])->first();
        $stakeConfiguration = $this->Settings->find('all')->where(['Settings.name' => 'stake-configuration'])->first();
        $dailyStakeInterest = $this->Settings->find('all')->where(['Settings.name' => 'daily_stake_interest'])->first();
        
        if ($this->request->is(['post', 'put'])) {
            if($minStakeLimit){
                $minStakeLimit->set('name', 'min_stake_limit');
                $minStakeLimit->set('setting_value', $this->request->data('min_stake_limit'));
                $this->Settings->save($minStakeLimit);
            } else {
                $setting = $this->Settings->newEntity();
                $setting->set('name', 'min_stake_limit');
                $setting->set('setting_value', $this->request->data('min_stake_limit'));
                $this->Settings->save($setting);
            }

            if($maxStakeLimit){
                $maxStakeLimit->set('name', 'max_stake_limit');
                $maxStakeLimit->set('setting_value', empty($this->request->data('max_stake_limit')) ? 0 :$this->request->data('max_stake_limit') );
                $this->Settings->save($maxStakeLimit);
            } else {
                $setting = $this->Settings->newEntity();
                $setting->set('name', 'max_stake_limit');
                $setting->set('setting_value', empty($this->request->data('max_stake_limit')) ? 0 : $this->request->data('max_stake_limit'));
                $this->Settings->save($setting);
            }

            $this->Flash->success("Stake Limits have been updated successfully.");
            $this->redirect("admin/setting/stake-limits");

        }


        if(is_null($minStakeLimit)) {
            $this->set("minStakeLimit", null);
        } else {
            $this->set("minStakeLimit", $minStakeLimit->setting_value);
        }

        if(is_null($maxStakeLimit)) {
            $this->set("maxStakeLimit", null);
        } else {
            $this->set("maxStakeLimit", $maxStakeLimit->setting_value);
        }
        $this->set('stakeConfiguration',$stakeConfiguration);
        $this->set('dailyStakeInterest',$dailyStakeInterest);
        
    }

    public function dailyStakeInterestHistory(){
        $this->loadModel("Daily_stake_interest_history");
        $allData = $this->Daily_stake_interest_history->find('all',['order'=>'id desc']);
        $this->set('allData',$allData);
    }


    public function stakeConfiguration()
    {
        if($this->request->is("post")){
            $this->loadModel("Settings");
            $data = array();
            if(!empty($this->request->data('aud_percentage')))
                $data['aud_percentage'] = $this->request->data('aud_percentage');

            if(!empty($this->request->data('aud_amount')))
                $data['aud_amount'] = $this->request->data('aud_amount');

            if(!empty($this->request->data('aude_percentage')))
                $data['aude_percentage'] = $this->request->data('aude_percentage');

            if(!empty($this->request->data('aude_amount')))
                $data['aude_amount'] = $this->request->data('aude_amount');

            if(!empty($this->request->data('audb_percentage')))
                $data['audb_percentage'] = $this->request->data('audb_percentage');

            if(!empty($this->request->data('audb_amount')))
                $data['audb_amount'] = $this->request->data('audb_amount');


            if(!empty($this->request->data('dgp_percentage')))
                $data['dgp_percentage'] = $this->request->data('dgp_percentage');

            if(!empty($this->request->data('dgp_amount')))
                $data['dgp_amount'] = $this->request->data('dgp_amount');

            if(!empty($this->request->data('dgr_percentage')))
                $data['dgr_percentage'] = $this->request->data('dgr_percentage');

            if(!empty($this->request->data('dgr_amount')))
                $data['dgr_amount'] = $this->request->data('dgr_amount');

            if(!empty($this->request->data('moq_amount')))
                $data['moq_amount'] = $this->request->data('moq_amount');
            if(!empty($this->request->data('moq_percentage')))
                $data['moq_percentage'] = $this->request->data('moq_percentage');

            if(empty($data)){
                $this->Flash->error('All fields cannot be empty');
                $this->redirect(['controller' => 'Setting','action' => 'stakeLimits']);
            }

            $defaultSetting = $this->Settings->find()->where(['name' => 'stake-configuration'])->first();
            if(!empty($defaultSetting)){
                $defaultSetting->setting_value = json_encode($data);
                $this->Settings->save($defaultSetting);
                $this->Flash->success('Successfully updated');
            }else{
                $defaultSetting = $this->Settings->newEntity();
                $defaultSetting->name = 'stake-configuration';
                $defaultSetting->setting_value = json_encode($data);
                $this->Settings->save($defaultSetting);
                $this->Flash->success('Successfully added');
            }
            $this->redirect(['controller' => 'Setting','action' => 'stakeLimits']);
        }
    }
/**
 * Added By Ashutosh
 */
    public function stakeConfigurationNew()
    {
        if($this->request->is("post")){
            $this->loadModel("Settings");
            $this->loadModel("Daily_stake_interest_history");
            
            $data = array();

            // echo "<pre>";
            // print_r($_POST);  
            // echo $_POST['intSDate'][0];
            // echo end($_POST['intSDate']);

            // die;

            if(empty($this->request->data('daterange'))){
                $this->Flash->error('All fields cannot be empty');
                $this->redirect(['controller' => 'Setting','action' => 'stakeLimits']);
            }

            if(!empty($this->request->data('daterange')))
              
              $data['daterange'] = $this->request->data('daterange');
              $dateRange =  $this->request->data('daterange');
              $aud =  $this->request->data('aud');
              $aude =  $this->request->data('aude');
              $audb =  $this->request->data('audb');
              $intSDate =  $this->request->data('intSDate');

             $dateRange =  explode('to',$dateRange); 
            //  $data['currentDate']=$dateRange[0];
            //  $data['endDate']=$dateRange[1];
            $data['currentDate']=$intSDate[0] ;
             $data['endDate']=end($intSDate) ;
             $data['aud_defaultValue']='';
            // echo $dateRange[0]; die;
            // $start_date =  $dateRange[0] ;
            // $end_date   =  $dateRange[1] ;
            $start_date =  $intSDate[0] ;
            $end_date   =  end($intSDate) ;
            $i=0;
            $dailyInterest = $this->Daily_stake_interest_history->find()->where(['endDate' => $end_date])->first();
            if($dailyInterest){
                // $this->Daily_stake_interest_history->find()->where(['endDate' => $end_date])->delete()->execute();
            }
            while (strtotime($start_date) <= strtotime($end_date)) {
              // $start_date;
            //   if($i==6){
            //     $data['aud_defaultValue']=$aud[$i];
            //     $data['aude_defaultValue']=$aude[$i];
            //     $data['audb_defaultValue']=$audb[$i];  
            //   }
              if(strtotime($start_date)==strtotime($end_date) && $i==6){
                $data['aud_defaultValue']=$aud[$i];
                $data['aude_defaultValue']=$aude[$i];
                $data['audb_defaultValue']=$audb[$i];  
              }
              $new_aud  = $aud[$i];
              if(empty($aud[$i])){
                $new_aud  = 0;
              }
              $new_audb  = $audb[$i];
              if(empty($audb[$i])){
                $new_audb  = 0;
              }
              $new_aude  = $aude[$i];
              if(empty($aude[$i])){
                $new_aude  = 0;
              }
               $data['dayData'][] = array("interestDate"=>$start_date,"aud"=>$aud[$i],"aude"=>$aude[$i],"audb"=>$audb[$i]); 

                $start_date = date ("Y-m-d", strtotime("+1 days", strtotime($start_date)));
              
                $defaultSettingHistory = $this->Daily_stake_interest_history->newEntity();
                $defaultSettingHistory->currentDate = date ("Y-m-d", strtotime("-1 days", strtotime($start_date)));;
                $defaultSettingHistory->endDate = $end_date;
                $defaultSettingHistory->interestDate = date ("Y-m-d", strtotime("-1 days", strtotime($start_date)));;
                $defaultSettingHistory->aud = $new_aud;
                $defaultSettingHistory->audb = $new_audb;
                $defaultSettingHistory->aude = $new_aude;
                $defaultSettingHistory->createdDate = date('Y-m-d H:i:s');
                $getlastID =  $this->Daily_stake_interest_history->save($defaultSettingHistory);
                $getlastid[] = $getlastID->id ;
                $i++; 
            }
 
            //   $defaultSettingHistoryName = $this->Daily_stake_interest_history->find()->where(['id in' => $getlastid])->first();
            //   $defaultSettingHistoryName->setting_value = json_encode($data);
            //   $this->Daily_stake_interest_history->save($defaultSettingHistoryName);
            $this->Daily_stake_interest_history->updateAll(
                 array('setting_value' =>  json_encode($data)), 
                 array(
                    'id in' => $getlastid,
                 )   
            );
              $defaultSetting = $this->Settings->find()->where(['name' => 'daily_stake_interest'])->first();
            if(!empty($defaultSetting)){
                $defaultSetting->setting_value = json_encode($data);
                $this->Settings->save($defaultSetting);
                $this->Flash->success('Daily Stake interest Stake has been updated Successfully.');
            }else{
                $defaultSetting = $this->Settings->newEntity();
                $defaultSetting->name = 'daily_stake_interest';
                $defaultSetting->setting_value = json_encode($data);
                $this->Settings->save($defaultSetting);
                $this->Flash->success('Daily Stake interest Stake has been saved Successfully.');
            }
            $this->redirect(['controller' => 'Setting','action' => 'stakeLimits']);
        }
    }

}
