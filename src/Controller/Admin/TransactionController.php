<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\Network\Exception\NotFoundException;
use Cake\I18n\Date;

class TransactionController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * Default function to fetch all the Transactions
     * @return View
     */
    public function index() {
        
    }

    /**
     * fetch the transactions along with the status 
     * @return JSON
     */
    public function fetchTransactions() { 
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel('Transactions');
            $response = array();
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $response['draw'] = (int) $this->request->query['draw'];
            $response['recordsTotal'] = $this->Transactions->find()->count();
            $options = array('limit' => $limit, 'offset' => $offset);

            //code to apply the order by to the data returned
            if (!empty($this->request->query['order']) && $this->request->query['order']['0']['column'] > 0) {
                $order_column = $this->request->query['columns'][$this->request->query['order']['0']['column']]['data'];
                $order_direction = $this->request->query['order']['0']['dir'];
                if ($order_column == "user.name") {
                    $options['order'] = ['Users.name' => $order_direction];
                } else if($order_column=='user.email'){
                    $options['order'] = ["Users.email" => $order_direction];
                }
                else {
                    $options['order'] = ["Transactions.{$order_column}" => $order_direction];
                    
                }
            } else {
                $options['order'] = ["Transactions.id DESC"];
            }

            //apply the filters here
            if (isset($this->request->query['user']) && trim($this->request->query['user']['name']) != "") {
                // $options['conditions'][] = ['Users.name LIKE' => '%' . $this->request->query['user']['name'] . '%'];

                $options['conditions'][] = array(
                    'OR' => array(
                            'Users.name LIKE' => '%' . $this->request->query['user']['name'] . '%',
                            'Users.email LIKE' => '%' . $this->request->query['user']['name'] . '%',
                            'Users.username LIKE' => '%' . $this->request->query['user']['name'] . '%'
                    
                                    ));
                $optionsTotal['conditions'][] = array(
                    'OR' => array(
                            'Users.name LIKE' => '%' . $this->request->query['user']['name'] . '%',
                            'Users.email LIKE' => '%' . $this->request->query['user']['name'] . '%',
                            'Users.username LIKE' => '%' . $this->request->query['user']['name'] . '%'
                    
                                    ));
            }

            // if (isset($this->request->query['token_type']) && trim($this->request->query['token_type']) != "") {
            //     if($this->request->query['token_type'] == 'tokens'){
            //         $options['conditions'][] = ['Transactions.tokens' =>  $this->request->query['token_type']];
            //     }
            //     if($this->request->query['token_type'] == 'extra_audb'){
            //         $options['conditions'][] = ['Transactions.extra_audb' =>  $this->request->query['token_type']];
            //     }
            //     if($this->request->query['token_type'] == 'extra_aude'){
            //         $options['conditions'][] = ['Transactions.extra_aude' =>  $this->request->query['token_tDATEype']];
            //     }
            // }

            if (isset($this->request->query['from_date']) && trim($this->request->query['from_date']) != "") {
                $from_date = new Date($this->request->query['from_date']);
                $from_date = $from_date->format('Y-m-d');
                $options['conditions'][] = ['DATE(Transactions.created) >' => $from_date];
                $optionsTotal['conditions'][] = ['DATE(Transactions.created) >' => $from_date];
            }

            if (isset($this->request->query['to_date']) && trim($this->request->query['to_date']) != "") {
                $to_date = new Date($this->request->query['to_date']);
                $to_date = $to_date->format('Y-m-d');
                $options['conditions'][] = ['DATE(Transactions.created) <=' => $to_date];
                $optionsTotal['conditions'][] = ['DATE(Transactions.created) <=' => $to_date];
            }
            if (isset($this->request->query['status']) && trim($this->request->query['status']) != "") {
                $status = $this->request->query['status'];
              
                $options['conditions'][] = ['Transactions.status =' => $status];
                $optionsTotal['conditions'][] = ['Transactions.status =' => $status];
            }
            if(isset($this->request->query['status']) || isset($this->request->query['to_date']) || isset($this->request->query['user'])){
                $transactionsTotal = $this->Transactions->find('all', $optionsTotal)->contain(['Users']);
                $response['recordsTotal'] = $transactionsTotal->count();
            }

            
           //  print_r($options);die;

            $transactions = $this->Transactions->find('all', $options)->contain(['Users']);
            // echo "<pre>";
            // print_r($transactions ); die;

            $transactions = $transactions->toArray();

            foreach($transactions as $tran){

                if($tran->status != 'confirmed'){
                    $tran->extra_aude = '';
                    $tran->extra_audb = '';
                }
                

            }

            $response['data'] = $transactions;

            $response['recordsFiltered'] = $response['recordsTotal'];

            echo json_encode($response);
        }
    }

    /**
     * make the changes to a particular Transation entity
     * @param  integer $id Primary key for any particular Transaction
     * @return View
     */
    public function edit($id = null) {
       
        $this->loadModel('Transactions');
        $entity = $this->Transactions->findById($id)->contain(['Users'])->first();
        // dd($entity);
        if (!$entity) {
            throw new NotFoundException('Invalid Transaction');
        }

        if ($this->request->is(array('post', 'put'))) {
            $validate = $this->Transactions->patchEntity($entity, $this->request->data);
            if ($this->Transactions->save($entity)) {

                if($this->request->data('status') == 'confirmed'){
                    $this->loadModel('Users');
                    $users = $this->Users->get($entity->user_id);
                    $users->is_stake = '1';
                    $this->Users->save($users);
                }
             

                $this->Flash->success("Transactions has been updated successfully.");
                $this->redirect('/admin/transactions');
            }
        }

        $this->set('transaction', $entity);
    }

    public function claimTransactions() {
        
    }

    public function fetchClaimTransactions() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel('ClaimTokens');
            $response = array();
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $response['draw'] = (int) $this->request->query['draw'];
            $response['recordsTotal'] = $this->ClaimTokens->find()->count();
            $options = array('limit' => $limit, 'offset' => $offset, 'order' => 'ClaimTokens.id DESC');
            $transactions = $this->ClaimTokens->find('all', $options)->contain(['Users']);
            $transactions = $transactions->toArray();
            $response['data'] = $transactions;
            $response['recordsFiltered'] = $response['recordsTotal'];

            echo json_encode($response);
        }
    }

}
