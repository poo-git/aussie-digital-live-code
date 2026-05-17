<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Validation\Validation;

class TeamController extends UserController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * load the default for the Teams....
     * @return View
     */
    public function index(){

    }

    /**
     * fetch the team members at different levels....
     * @return Json
     */
    public function fetchTeam(){
    	if($this->request->is('ajax')){
    		$level = $this->request->query('level');
	    	if(!$level) {$level = 1;} // set default level to level 1
	    	$this->loadModel('Users');

	    	$response = array();

	    	$offset = $this->request->query['start'] ? $this->request->query['start'] : 0;

            $limit = $this->request->query['length'];

        	$response['draw'] = (int)$this->request->query['draw'];

        	$options = array('limit' => $limit, 'offset' => $offset);

	    	$team = $this->Users->fetchTeam($this->Auth->user('id'), $level , $options);

	    	$response['recordsTotal'] = $this->Users->fetchTeam($this->Auth->user('id'), $level , $options, true);

	    	$response['recordsFiltered'] = $response['recordsTotal'];

	    	$response['data'] = $this->Users->fetchTeam($this->Auth->user('id'), $level , $options, false);

	    	echo json_encode($response); die;
    	} else {
    		$this->redirect('/user/team');
    	}
    }
}
