<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;

class InterestController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * List all the interests and add, update the new interest
     * @param number $record_id
     * 
     * @return View
     */
    public function index() {
        if ($this->request->is('post')) {
            if ($this->request->data['record_id'] > 0) {
                $interest = $this->Interest->get($this->request->data['record_id']);
                $status = "updated";
            } else {
                $interest = $this->Interest->newEntity();
                $interest = $this->Interest->patchEntity($interest, [
                    'interest_date' => strtotime($this->request->data['interest_date']),
                    'percentage' => $this->request->data['percentage']
                        ], ['validate' => 'Data']
                );
                $status = "added";
            }



            if ($interest->errors()) {
                if (isset($interest->errors('interest_date')['custom_error'])) {
                    $this->Flash->error($interest->errors('interest_date')['custom_error']);
                } elseif (isset($interest->errors('percentage')['validFormat'])) {
                    $this->Flash->error($interest->errors('percentage')['validFormat']);
                } else {
                    $this->Flash->error("Some error occured.");
                }
            } else {
                $interest->add_date = date('Y-m-d',strtotime($this->request->data['interest_date']));
                $interest->percent = $this->request->data['percentage'];
                $interest->created_at = date("Y-m-d h:i:s");
                if ($this->Interest->save($interest)) {
                    $this->Flash->success("Record $status successfully.");
                } else {
                    $this->Flash->error("Some error occured.");
                }
            }
        }
    }

    /**
     * Accept ajax request and fetch interest list
     * @param number $start
     * @param number $length
     * 
     * @return json
     */
    public function interestList() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $data['recordsTotal'] = $this->Interest->find()->count();
            $interests = $this->Interest->find('all', array('limit' => $limit, 'offset' => $offset, 'order' => 'id DESC'));
            $data['data'] = $interests;
            $data['recordsFiltered'] = count($interests);

            echo json_encode($data);
        }
    }

    /**
     * Accept ajax request and delete the interest
     * @param type $id
     * 
     * @return json
     */
    public function delete($id) {
        $this->autoRender = false;
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $entity = $this->Interest->get($id);
            if ($this->Interest->delete($entity)) {
                $success = true;
            } else {
                $success = false;
            }
        } 
        echo json_encode(["success" => $success]);
    }

}
