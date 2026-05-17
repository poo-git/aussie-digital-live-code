<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\Network\Exception\NotFoundException;
use Cake\I18n\Date;

class SubjectsController extends AdminController {

	public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * Default function to fetch all the Subjects
     * @return View
     */
    public function index() {}

    /**
     * fetch all the subjects created by the admin 
     * @return Json
     */
    public function fetchSubjects() {
    	$this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel('Subject');
            $response = array();
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
        	$response['draw'] = (int)$this->request->query['draw'];
        	$response['recordsTotal'] = $this->Subject->find()->count();
            $options = array('limit' => $limit, 'offset' => $offset);

            //code to apply the order by to the data returned
            if(!empty($this->request->query['order']) && $this->request->query['order']['0']['column'] > 0){
                $order_column = $this->request->query['columns'][$this->request->query['order']['0']['column']]['data'];
                $order_direction = $this->request->query['order']['0']['dir'];
                $options['order'] = array("{$order_column} {$order_direction}");
            }else{
                $options['order'] = ["id DESC"];
            } 
            $subjects = $this->Subject->find('all', $options);
            $subjects = $subjects->toArray();
        	$response['data'] = $subjects;
        	$response['recordsFiltered'] = $response['recordsTotal'];
        	echo json_encode($response);
        }
    }

    /**
     * create the subject for which users will raise the tickets
     * @return View 
     */
    public function create() {
        $this->loadModel('Subject');
        $subject = $this->Subject->newEntity();
        if ($this->request->is('post')) {
            $validate = $this->Subject->patchEntity($subject, $this->request->data);
            if ($this->Subject->save($subject)) {
                $this->Flash->success("Subject has been created successfully.");
                $this->redirect('/admin/subjects');
            }
        }
        $this->set("subject", $subject);
    }

    /**
     * toggle the status of the subject here....
     * @return JSON
     */
    public function changeStatus($id){
    	$this->autoRender = false;
        if ($this->request->is('ajax')) {
        	$this->loadModel('Subject');
        	$entity = $this->Subject->findById($id)->first();
	        if (!$entity) {
	            throw new NotFoundException('Invalid Subject');
	        }

	        if ($this->request->is(array('post', 'put'))) {
	        	$validate = $this->Subject->patchEntity($entity, $this->request->data);
	        	if ($this->Subject->save($entity)) {
	        		echo json_encode(["status"=>true]);
	        	} else {
	        		echo json_encode(["status"=>false]);
	        	}
	        }
        }
    }

    /**
     * load the form to update a particular subject entity
     * @param  integer $id Primary key for the subject entity
     * @return View
     */
    public function edit($id){

    	$this->loadModel('Subject');
        $entity = $this->Subject->findById($id)->first();
        if (!$entity) {
            throw new NotFoundException('Invalid Subject');
        }

        if ($this->request->is(array('post', 'put'))) {
            $validate = $this->Subject->patchEntity($entity, $this->request->data);
            if ($this->Subject->save($entity)) {
                $this->Flash->success("Subject has been updated successfully.");
                $this->redirect('/admin/subjects');
            }
        }

        $this->set('subject', $entity);
	}
}