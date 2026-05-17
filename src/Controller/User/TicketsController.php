<?php

namespace App\Controller\User;

use App\Controller\UserController;
use Cake\Event\Event;
use Cake\Network\Exception\NotFoundException;
use Cake\I18n\Date;
use Cake\Mailer\Email;
use Cake\Core\Configure;

class TicketsController extends UserController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * load the default view to list all the tickets raised by the current logged in user
     * @return View
     */
    public function index(){

    }

    /**
     * fetch all the tickets raised by users
     * @return Json
     */
    public function fetchTickets(){
    	$this->autoRender = false;
        if ($this->request->is('ajax')) {
            $this->loadModel('Tickets');
            $response = array();
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
        	$response['draw'] = (int)$this->request->query['draw'];
            $options = array('limit' => $limit, 'offset' => $offset);
            //code to apply the order by to the data returned
            if(!empty($this->request->query['order']) && $this->request->query['order']['0']['column'] > 0){
                $order_column = $this->request->query['columns'][$this->request->query['order']['0']['column']]['data'];
                $order_direction = $this->request->query['order']['0']['dir'];
                $options['order'] = array("Tickets.{$order_column} {$order_direction}");
            }else{
                $options['order'] = ["Tickets.id DESC"];
            } 

            // fetch the transactions of the current logged in user
            $options['conditions'][] = ['Tickets.user_id' => $this->Auth->user('id')];

            $tickets = $this->Tickets->find('all', $options)->contain(['Users','Subject']);
            $response['recordsTotal'] = $this->Tickets->find('all', $options)->count();
            $tickets = $tickets->toArray();
        	$response['data'] = $tickets;
        	$response['recordsFiltered'] = $response['recordsTotal'];
        	echo json_encode($response);
        }
    }

    /**
     * fetch the details of the tickets along with the replies and provide an option to admin to send a reply on the tickets
     * @param  integer $id Primary key for the Tickets Entity
     * @return View
     */
    public function viewAndReply($id = null){
    	$this->loadModel('Tickets');
    	$this->loadModel('TicketsReply');
        $entity = $this->Tickets->findById($id)->contain(['Users','Subject', 'TicketsReply' => ['sort' => ['TicketsReply.created' => 'DESC']
    	], 'TicketsReply.Users'])->first();

        if (!$entity) {
            throw new NotFoundException('Invalid Ticket');
        }

        $ticket_reply = $this->TicketsReply->newEntity();
        if ($this->request->is('post')) {
            $this->request->data['comment'] = htmlspecialchars($this->request->data['comment']);
            $validate = $this->TicketsReply->patchEntity($ticket_reply, $this->request->data);
            $ticket_reply->set('is_admin_replied', '0');
            $ticket_reply->set('user_id', $this->Auth->user('id'));
            $ticket_reply->set('ticket_id', $id);
            if ($this->TicketsReply->save($ticket_reply)) {
                //send the email notification to the admin 

                /*$email = new Email('default');
                $email
                    ->viewVars([
                        'ticket' =>$entity,
                        'message' => $ticket_reply->comment
                    ])
                    ->subject("{$entity->subject->subject} : {$entity->user->name} replied")
                    ->template('ticket_replied_from_user')
                    ->emailFormat('html')
                    ->to(Configure::read('Emails.admin'))
                    ->from(Configure::read('Emails.admin'));
                $email->send();*/

            	//update the is_replied to true here for the ticket
            	$entity->set('is_replied', '0');
            	$this->Tickets->save($entity);
                $this->Flash->success("Your reply has been submitted successfully.");
                $this->redirect('/user/view-and-reply/'.$id);
            }
        }

        $this->set('ticket', $entity);
        $this->set('ticket_reply',$ticket_reply);
    }

    /**
     * raise the new ticket from here and this will be listed to the admin panel.
     * @return View
     */
    public function create(){
	 	$this->loadModel('Tickets');
	 	$this->loadModel('Subject');
        $ticket = $this->Tickets->newEntity();
     	$this->set('subjects', $this->Subject->find('list', ['id'=>'subject']));
        if ($this->request->is('post')) {
            
        	$ticket->set('user_id',$this->Auth->user('id'));
        	$ticket->set('is_replied','0');
                $this->request->data['title'] = htmlspecialchars($this->request->data['title']);
            $ticket = $this->Tickets->patchEntity($ticket, $this->request->data);
            if ($this->Tickets->save($ticket)) {

                $email = new Email('default');
                $email
                    ->viewVars([
                        'user' => $this->Auth->user('name'),
                        'ticket' =>$ticket
                    ])
                    ->subject("New ticket raised : Ticket# {$ticket->id}")
                    ->template('ticket_raised')
                    ->emailFormat('html')
                    ->to([$this->Auth->user('email'),Configure::read('Emails.admin')])
                    ->from(Configure::read('Emails.admin'));
                $email->send();

                $this->Flash->success("Your ticket has been raised successfully. One of our representatives will connect to you soon.");
                $this->redirect('/user/view-all-tickets');
            }
        }
        $this->set("ticket", $ticket);
    }

    /**
     * function to close a ticket by the user who has created the ticket...
     * @param  integer $id Primary key for the ticket
     * @return Json
     */
    public function closeTicket($id = null){
        if($this->request->is('ajax')) {
            $this->loadModel('Tickets');
            $entity = $this->Tickets->findById($id)->first();
            if (!$entity) {
                throw new NotFoundException('Invalid Ticket');
            }

            if($entity->user_id != $this->Auth->user('id')) {
                throw new NotFoundException('Invalid Ticket');   
            }

            $entity->set('status', '0');
            if($this->Tickets->save($entity)) {
                echo json_encode(["status"=>true]); die;
            } else {
                echo json_encode(["status"=>false]); die;
            }
        }
    }
}
