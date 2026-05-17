<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\Network\Exception\NotFoundException;
use Cake\I18n\Date;
use Cake\Mailer\Email;

class TicketsController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * function to load the default to load all the raised tickets from users...
     * @return View
     */
    public function index(){}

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
            $where['Tickets.status'] = '1';
            $response['recordsTotal'] = $this->Tickets->find()->where([$where])->count();
   
            $options = array('limit' => $limit, 'offset' => $offset);
            $options['conditions'] = [$where];
            //code to apply the order by to the data returned
            if(!empty($this->request->query['order']) && $this->request->query['order']['0']['column'] > 0){
                $order_column = $this->request->query['columns'][$this->request->query['order']['0']['column']]['data'];
                $order_direction = $this->request->query['order']['0']['dir'];
                $options['order'] = array("Tickets.{$order_column} {$order_direction}");
            }else{
                 $options['order'] = ["Tickets.id DESC"];
            } 

            $tickets = $this->Tickets->find('all', $options)->contain(['Users','Subject']);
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
            $validate = $this->TicketsReply->patchEntity($ticket_reply, $this->request->data);
            $ticket_reply->set('is_admin_replied', '1');
            if ($this->TicketsReply->save($ticket_reply)) {
                //send the email notification to the user here who has raised the ticket
                $email = new Email('default');
                $email
                    ->viewVars([
                        'ticket' =>$entity,
                        'message' => $ticket_reply->comment
                    ])
                    ->subject("{$entity->subject->subject} : Admin replied")
                    ->template('ticket_replied_from_admin')
                    ->emailFormat('html')
                    ->to($entity->user->email);
                $email->send();

            	//update the is_replied to true here for the ticket
            	$entity->set('is_replied', '1');
            	$this->Tickets->save($entity);
                $this->Flash->success("Reply has been submitted successfully.");
                $this->redirect('/admin/view-and-reply/'.$id);
            }
        }

        $this->set('ticket', $entity);
        $this->set('ticket_reply',$ticket_reply);
        $this->set('admin_id',$this->Auth->user('id'));
    }

    public function closeTicket($id = null)
    {
        # code...
        if($id){
            $this->loadModel('Tickets');
            $entity = $this->Tickets->findById($id)->first();
            $this->Tickets->updateAll(
                array('status' => 0),
                array('id' => $entity->id)
            );

            //$this->Flash->success("Ticket has been closed successfully.");
            //$this->redirect('admin/tickets');
            $response['status'] = true;
            echo json_encode($response);
        }else{
            $response['status'] = false;
            echo json_encode($response);
        }
        exit;
    }
}