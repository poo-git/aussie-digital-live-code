<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;

class NewsController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->loadModel("News");
        $this->Auth->allow([]);
    }

    /**
     * List all the news
     *
     * @return View
     */
    public function index() {

    }

    /**
     * Accept ajax request and fetch all the news
     * @param number $start
     * @param number $length
     *
     * @return json
     */
    public function newsList() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $orderIndex = $this->request->query("order") ?$this->request->query("order")[0]["column"] : 0;
            $dir = $this->request->query("order") && $this->request->query("order")[0]["dir"] ? $this->request->query("order")[0]["dir"] : "DESC";
            // echo $dir;die;
            // echo $this->request->query('columns')[$orderIndex]['data'];die;
            if ($this->request->query("columns")[$orderIndex]["data"]) {

                 $orderByColumn = "News.{$this->request->query('columns')[$orderIndex]['data']}";

            }else{
              $orderByColumn = "News.id";
              $dir = "DESC";
            }
        
            $data['recordsTotal'] = $this->News->find()->count();
            $data['recordsFiltered'] = $this->News->find()->count();
            $news = $this->News->find('all', array('limit' => $limit, 'offset' => $offset, 'order' => "$orderByColumn $dir"));
            $data['data'] = $news;
            echo json_encode($data);
        }
    }

    /**
     * Create new news
     * @param string $title
     * @param text $description
     * @param file $image
     *
     * @return View
     */
    public function create() {
        $news = $this->News->newEntity();
        if ($this->request->is(['post', 'put'])) {
            $news = $this->News->patchEntity($news, $this->request->data);

            if (true) {
            // if ($this->News->save($news)) {
                $this->loadModel("Users");
                $news->slug = $this->Users->slugify($this->request->data["title"]);
//                $news->slug = str_replace(" ", "-", strtolower(trim(substr($this->request->data['title'], 0, 30))));
                $this->News->save($news);
                $this->Flash->success("News has been added successfully.");
                $this->redirect("admin/news");
            } else {
                $this->Flash->success("Sorry!! Some error occured, Please try later.");
            }
        }
        $this->set("news", $news);
    }

    /**
     * Show the selected news
     * @param type $id
     * @throws NotFoundException
     *
     * @return View
     */
    public function edit($id) {
        $entity = $this->News->findById($id)->first();
        if (!$entity) {
            throw new NotFoundException('Invalid News');
        }
        if ($this->request->is(array('post', 'put'))) {

            $validate = $this->News->patchEntity($entity, $this->request->data);

            if ($this->News->save($entity)) {
                $this->Flash->success("News has been updated successfully.");
            }
        }
        $this->set('news', $entity);
    }

    /**
     * Accept the user request and delete the user
     * @param number $id
     *
     * @return json
     */
    public function delete($id) {
        $this->autoRender = false;
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $entity = $this->News->get($id);
            if ($this->News->delete($entity)) {
                unlink(WWW_ROOT . "uploads/news/" . $entity->image);
                $status = true;
            } else {
                $status = false;
            }
        }
        echo json_encode(array("status" => $status));
    }

}
