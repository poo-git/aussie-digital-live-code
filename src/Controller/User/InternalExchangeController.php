<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Network\Exception\NotFoundException;
use Cake\I18n\Date;

class InternalExchangeController extends UserController {

	public function initialize()
    {
        parent::initialize();
        $this->loadComponent('Currency');
        $this->loadComponent('Paginator');
    }

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

	/**
	 * function to load the view for the users to show the exchange transactions made by them and to load the form to create the transfer
	 * Also, if the post exists than we also need to save the data and create the transaction
	 * @return View
	 */
    public function index(){
    	try{
    		
    		$this->loadModel('ExchangeTransactions');
		    $transaction = $this->ExchangeTransactions->newEntity();
		    if ($this->request->is('post')) {

		        $validate = $this->ExchangeTransactions->patchEntity($transaction, $this->request->data);
		        $transaction->set('status', 'pending');
		        $transaction->set('user_id', $this->Auth->user('id'));
		        if (!$transaction->errors()) { 
		        	//check the balance of the wallet address here...
		        	$balance = $this->Currency->getBalance(trim($this->request->data["from_address"]), trim($this->request->data["token"]));
		        	if((float) $balance["balance"] > (float) $this->request->data['amount']) {
		        		if ($this->ExchangeTransactions->save($transaction)) {
		        			// raise the transfer request to the blockChain..
				        	$approved = $this->Currency->approve(trim($this->request->data["from_address"]) , trim($this->request->data["amount"]), trim($this->request->data["token"]));
				        	if($approved["status"]) {
				        		$approved = $this->Currency->transferFrom($this->request->data);

				        		var_dump($approved); die;

				        	} else {
				        		$this->Flash->error("Something went wrong please try again later.");		
				        	}
				        }
		        	} else {
		        		$this->Flash->error("You don't have sufficient balance to make this transfer.");
		        	}
		        }
		    }
		    $this->set('transaction', $transaction);

    	} catch(\Exception $e) {
    		print_r($e); die;
    	}
    }
}