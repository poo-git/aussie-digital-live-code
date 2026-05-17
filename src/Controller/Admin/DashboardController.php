<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;

class DashboardController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /*
     * Default function to render the dashboard.
     * @return View
     */

    public function index() {

        $this->loadModel("LoginLogs");
        $this->loadModel("Users");
        $this->loadModel("Transactions");
        $this->loadModel("UserStake");

        // Login logs
        $loginLogs = $this->LoginLogs->find("all", ['contain' => ['Users'], "limit" => 8, "order" => ["LoginLogs.id" => "DESC"]]);
        $this->set("loginLogs", $loginLogs);
        //Registered users detail
        $userCount = $this->Users->find("all", ['conditions' => ['user_type' => 'U']])->count();
        $activeUser = $this->Users->find("all", ['conditions' => ['user_type' => 'U', 'enabled' => 'Y']])->count();
        $inactiveUser = $this->Users->find("all", ['conditions' => ['user_type' => 'U', 'enabled' => 'N']])->count();

        $stakedTokensAude = $this->UserStake->find()->where(["is_deleted" => 0,'coin_type' => 'AUDE'])->select(['total_token'=>"Sum(tokens)"])->first();

        $stakedTokensAudb = $this->UserStake->find()->where(["is_deleted" => 0,'coin_type' => 'AUDB'])->select(['total_token'=>"Sum(tokens)"])->first();

        $stakedTokensAud = $this->UserStake->find()->where(["is_deleted" => 0,'coin_type' => 'AUD'])->select(['total_token'=>"Sum(tokens)"])->first();


        $this->set("stakeTokenaude",$stakedTokensAude->total_token);
        $this->set("stakeTokenaudb",$stakedTokensAudb->total_token);
        $this->set("stakeTokenaud",$stakedTokensAud->total_token);
        $this->set("userCount",$userCount);
        $this->set("activeUser",$activeUser);
        $this->set("inactiveUser",$inactiveUser);
    }

}
