<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;

class CmsController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    }

    /**
     * List all the CMS pages
     * 
     * @return View
     */
    public function index() {
        
    }

    /**
     * Accept ajax request and fetch CMS list
     * @param number $start
     * @param number $length
     * 
     * @return json
     */
    public function cmsList() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $data['recordsTotal'] = $this->Cms->find()->count();
            $data['recordsFiltered'] = $this->Cms->find()->count();
            $interests = $this->Cms->find('all', array('limit' => $limit, 'offset' => $offset));
            $data['data'] = $interests;
            

            echo json_encode($data);
        }
    }

    public function edit($id = Null) {
        $entity = $this->Cms->findById($id)->first();
        if (!$entity) {
            throw new NotFoundException('Invalid page');
        }
        if ($this->request->is(['post','put'])) {
            $validate = $this->Cms->patchEntity($entity, $this->request->data);
            if ($this->Cms->save($entity)) {
                $this->Flash->success("Page has been updated successfully.");
            }
        }
        $this->set('cms', $entity);
    }

}
