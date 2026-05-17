<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;

class ContactUsController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->loadModel("ContactUs");
        $this->Auth->allow([]);
    }

    public function index() {

    }

    public function contactList() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];

            $orderIndex = $this->request->query("order") ?$this->request->query("order")[0]["column"] : 0;
            $dir = $this->request->query("order") && $this->request->query("order")[0]["dir"] ? $this->request->query("order")[0]["dir"] : "DESC";
            // echo $this->request->query('columns')[$orderIndex]['data'];die;
            if ($this->request->query("columns")[$orderIndex]["data"]) {
              if($this->request->query('columns')[$orderIndex]['data'] != 'joining_date')
                 $orderByColumn = "ContactUs.{$this->request->query('columns')[$orderIndex]['data']}";
              else
                  $orderByColumn = "ContactUs.created";

            }else{
              $orderByColumn = "ContactUs.id";
              $dir = "DESC";
            }


            $searchKeyword = $this->request->query['search']['value'];
            $searchstring = implode(",", ['contact_name', 'contact_email', 'contact_phone', 'contact_comment']);
            $where['id !='] = 0;
            if ($searchKeyword) {
                $where["Concat($searchstring) LIKE"] = "%$searchKeyword%";
            }
            $data['recordsTotal'] = $this->ContactUs->find()->where([$where])->count();
            $data['recordsFiltered'] = $this->ContactUs->find()->where([$where])->count();
            $contactUs = $this->ContactUs->find('all', [
                'conditions' => [$where],
                'limit' => $limit,
                'offset' => $offset,
                'order' => "$orderByColumn $dir",
                    ]
            );
            $contactUs->select([
              'ContactUs.id',
              'ContactUs.contact_name',
              'ContactUs.contact_email',
              'ContactUs.contact_phone',
              'ContactUs.contact_comment',
              'ContactUs.is_view',
              'joining_date' => $contactUs->func()->date_format([
                'created' => 'identifier',
                "'%e, %b %Y'" => 'literal']),
              ]);


            $data['data'] = $contactUs;
            echo json_encode($data);
        }
    }

    public function view($id = null) {
      $detail = $this->ContactUs->get($id);
      $detail->is_view = 1;
      $this->ContactUs->save($detail);
      $this->set("detail", $detail);
    }

}
