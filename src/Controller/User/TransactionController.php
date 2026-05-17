<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Network\Exception\NotFoundException;
use Cake\I18n\Date;

class TransactionController extends UserController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

	/**
	 * Default function to fetch all the Transactions
	 * @return View
	 */
    public function index(){}

    /**
     * fetch the transactions along with the status 
     * @return JSON
     */
    public function fetchTransactions(){
    	$this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel('Transactions');
            $response = array();
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
        	$response['draw'] = (int)$this->request->query['draw'];
        	
            $options = array('limit' => $limit, 'offset' => $offset);

            //code to apply the order by to the data returned
            if(!empty($this->request->query['order']) && $this->request->query['order']['0']['column'] > 0){
                $order_column = $this->request->query['columns'][$this->request->query['order']['0']['column']]['data'];
                $order_direction = $this->request->query['order']['0']['dir'];
                if($order_column == "user.name") {
                	$options['order'] = ['Users.name' => $order_direction];
                } else {
                	$options['order'] = ["Transactions.{$order_column}" => $order_direction];
                }
            }else{
                $options['order'] = ["Transactions.id DESC"];
            } 

            // fetch the transactions of the current logged in user
            $options['conditions'][] = ['Transactions.user_id' => $this->Auth->user('id')];

            //apply the filters here
            if(isset($this->request->query['user']) && trim($this->request->query['user']['name']) != "") {
            	$options['conditions'][] = ['Users.name LIKE' => '%'.$this->request->query['user']['name'].'%'];
            }

            if(isset($this->request->query['from_date']) && trim($this->request->query['from_date'])!=""){
            	$from_date = new Date($this->request->query['from_date']);
        		$from_date = $from_date->format('Y-m-d');
            	$options['conditions'][] = ['DATE(Transactions.created) >'=> $from_date];
            }

            if(isset($this->request->query['to_date']) && trim($this->request->query['to_date'])!=""){
            	$to_date = new Date($this->request->query['to_date']);
        		$to_date = $to_date->format('Y-m-d');
            	$options['conditions'][] = ['DATE(Transactions.created) <='=> $to_date];
            }

            $transactions = $this->Transactions->find('all', $options)->contain(['Users']);

            $response['recordsTotal'] = $this->Transactions->find('all', $options)->count();

            $transactions = $transactions->toArray();

        	$response['data'] = $transactions;

        	$response['recordsFiltered'] = $response['recordsTotal'];

        	echo json_encode($response);
        }
    }

    /**
     * fetch the details for a single transaction..
     * @return Json
     */
    public function fetchTransaction($txn_id = null){
        if(!$txn_id) {
            throw new NotFoundException('Invalid txn id');
        }
        $this->loadModel('Transactions');
        $options['conditions'][] = ['Transactions.user_id' => $this->Auth->user('id')];
        $options['conditions'][] = ['Transactions.txn_id' => $txn_id];
        $transaction = $this->Transactions->find('all', $options)->first();
        if(!$transaction) {
            echo json_encode(["status"=>false]); die;
        } else {
            echo json_encode(["status"=>true, "data"=>$transaction]); die;
        }
    }
}