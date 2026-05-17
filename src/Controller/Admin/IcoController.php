<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\Network\Exception\NotFoundException;
use Cake\I18n\Date;

class IcoController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * Default function to fetch all the ICO Launches
     * @return View
     */
    public function index() {
        // $this->redirect('admin/');
    }

    /**
     * fetch the ICO Launches from database and return as the JSON
     * data will be returned after applying the pagination
     * @return Json Data
     */
    public function fetchLaunches() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel('Tokens');
            $response = array();
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
        	$response['draw'] = (int)$this->request->query['draw'];
        	$response['recordsTotal'] = $this->Tokens->find()->count();
            $options = array('limit' => $limit, 'offset' => $offset);
            //code to apply the order by to the data returned
            if(!empty($this->request->query['order']) && $this->request->query['order']['0']['column'] > 0){
                $order_column = $this->request->query['columns'][$this->request->query['order']['0']['column']]['data'];
                $order_direction = $this->request->query['order']['0']['dir'];
                $options['order'] = array("{$order_column} {$order_direction}");
            }else{
                $options['order'] = ["id DESC"];
            }
            $tokens = $this->Tokens->find('all', $options);
            $tokens = $tokens->toArray();
        	$response['data'] = $tokens;
        	$response['recordsFiltered'] = $response['recordsTotal'];
        	echo json_encode($response);
        }
    }

    /**
     * create the ico launch level
     * @return View
     */
    public function create() {
        try{
            $this->loadModel('Tokens');
            $token = $this->Tokens->newEntity();
            if ($this->request->is('post')) {
                $validate = $this->Tokens->patchEntity($token, $this->request->data);
                if(!$token->errors()) {
                    $token->set('extra', (float) $this->request->data['extra']);
                }
                if ($this->Tokens->save($token)) {
                    $this->Flash->success("Token Launch has been saved successfully.");
                    $this->redirect('/admin/ico');
                }
            }
            $this->set("token", $token);
        } catch (\Exception $e){
            pr($e);
        }
    }

    /**
     * Function to edit the ICO Launch entity
     * @param  integer $id Entity Id
     * @return View
     */
    public function edit($id = null) {
        $this->loadModel('Tokens');
        $entity = $this->Tokens->findById($id)->first();
        if (!$entity) {
            throw new NotFoundException('Invalid Tokens');
        }

        //change the dates format here

        $start_date = new Date($entity->get('start_date'));
        $end_date = new Date($entity->get('end_date'));
        $entity->set('start_date', $start_date->format('m/d/Y'));
        $entity->set('end_date', $end_date->format('m/d/Y'));
        /*if(!$entity->errors()) {
            $entity->set('extra', (float) $this->request->data['extra']);
        }*/
        if ($this->request->is(array('post', 'put'))) {
            $validate = $this->Tokens->patchEntity($entity, $this->request->data);
            if ($this->Tokens->save($entity)) {
                $this->Flash->success("Token Launch has been updated successfully.");
                $this->redirect('/admin/ico');
            }
        }

        $this->set('token', $entity);
    }

    /**
     * delete the ICO launch from the database
     * @return Json
     */
    public function delete($id) {
        $this->autoRender = false;
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $this->loadModel("Tokens");
            $entity = $this->Tokens->get($id);
            if ($this->Tokens->delete($entity)) {
                $status = true;
            } else {
                $status = false;
            }
            echo json_encode(array("status" => $status));
        }
    }

}
