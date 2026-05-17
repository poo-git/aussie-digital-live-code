<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;

class LoginLogsController extends UserController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * Default function to list the login logs
     * @return View
     */
    public function index() {

    }

    /**
     * Accept ajax request and fetch all the long logs
     * $param number $start
     * $param number $length
     *
     * @return json
     */
    public function logsList(){
         $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $loginLogsCount = $this->LoginLogs
                    ->find()
                    ->where(['LoginLogs.user_id' => $this->Auth->user('id')])
                    ->count();

            $data['recordsTotal'] = $loginLogsCount;
            $data['recordsFiltered'] = $loginLogsCount;
            $logs = $this->LoginLogs->find('all',
                    [
                        'conditions' => ['LoginLogs.user_id' => $this->Auth->user('id')],
                        'contain' => ['Users'],
                        'limit' => $limit,
                        'offset' => $offset
                    ]);
            $i = $offset + 1;
            foreach ($logs as $log) {
                $data['data'][] = [$i, $log->user->username, $log->ip_address, $log->created_at];
                $i++;
            }
            echo json_encode($data);
        }
    }
}
