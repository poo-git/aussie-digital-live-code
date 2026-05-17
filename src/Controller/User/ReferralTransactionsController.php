<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Mailer\Email;
use Cake\Routing\Router;
use Cake\Utility\Security;
use Cake\Utility\Text;
use Cake\I18n\Date;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Core\Configure;

class ReferralTransactionsController extends UserController {
	public $paginate = [
        'limit' => 2,
        'order' => [
            'Transactions.id' => 'asc'
        ]
    ];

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
     * load the view to list down the transactions generated via referrals...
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
            $this->loadModel('ReferralComissonTransactions');
            $response = array();
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
        	$response['draw'] = (int)$this->request->query['draw'];
        	
            $options = array('limit' => $limit, 'offset' => $offset);

            //code to apply the order by to the data returned
            if(!empty($this->request->query['order']) && $this->request->query['order']['0']['column'] > 0){
                
                $order_column = $this->request->query['columns'][$this->request->query['order']['0']['column']]['data'];
                
                $order_direction = $this->request->query['order']['0']['dir'];
                
            	$options['order'] = ["ReferralComissonTransactions.{$order_column}" => $order_direction];
                
            }

            // fetch the transactions of the current logged in user
            $options['conditions'][] = ['ReferralComissonTransactions.user_id' => $this->Auth->user('id')];

            $transactions = $this->ReferralComissonTransactions->find('all', $options)->contain(['Transactions' ,'Transactions.Users']);

            $response['recordsTotal'] = $this->ReferralComissonTransactions->find('all', $options)->count();

            $transactions = $transactions->toArray();

        	$response['data'] = $transactions;

        	$response['recordsFiltered'] = $response['recordsTotal'];

        	echo json_encode($response);
        }
    }

    /**
     * generate the transaction for the comission transfer for a particular comission transaction
     * @param  integer $id Referral Transaction Comission Id
     * @return View
     */
    public function claim($id = null){
    	if($id) {
    		$this->loadModel('ReferralComissonTransactions');
    		$transaction = $this->ReferralComissonTransactions->find('all',['conditions' => [
    			'id' => $id,
    			'user_id'	=> $this->Auth->user('id')
    		]])->first();
    		if($transaction) {
				if($transaction->wallet_id !="" && $transaction->status == "pending"){
					$return = $this->Currency->transfer($transaction->tokens, $transaction->wallet_id);
					if($return["status"]) { 
						//update the transaction hash and the status of the transaction ..
						$transaction->set('txn_id', $return["hash"]);
						$transaction->set('status', "generated");
						$this->ReferralComissonTransactions->save($transaction);
						$this->Flash->success("Transfer transaction for the comisson has been generated. Please click on the check status button to check the status of the transaction.");
						$this->redirect('/user/referral-transactions');       
					} else {
						$this->Flash->error("Something went wrong please try again.");
                        $this->redirect('/user/referral-transactions');       
					}
				} else {
					if($transaction->status == "generated") {
						$this->Flash->error("Transfer transaction for this transaction has been already generated.");
    					$this->redirect('/user/referral-transactions');	
					} else {
						$this->Flash->error("Please add the comission wallet on your dashboard to which you want to receive your comission tokens.");
    					$this->redirect('/user/referral-transactions');	
					}
				}
    		} else {
    			$this->Flash->error("Invalid Transaction.");
    			$this->redirect('/user/referral-transactions');
    		}
    	}
    }
}