<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Slince\CakePermission\Model\Entity\Role;
use Slince\CakePermission\Model\Entity\Permission;
use Cake\Mailer\Email;
use Cake\Core\Configure;

class SubAdminController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->loadModel("Users");
        $this->Auth->allow([]);
    }

    /**
     * List all the sub Admin
     *
     * @return View
     */
    public function index() {

    }

    /**
     * Accept ajax request and fetch all the sub Admin
     * @param number $start
     * @param number $length
     *
     * @return json
     */
    public function subAdminsList() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $offset = $this->request->query['start'] ? $this->request->query['start'] : 0;
            $limit = $this->request->query['length'];
            $orderIndex = $this->request->query("order") ?$this->request->query("order")[0]["column"] : 0;
            $dir = $this->request->query("order") && $this->request->query("order")[0]["dir"] ? $this->request->query("order")[0]["dir"] : "DESC";
            // echo $this->request->query('columns')[$orderIndex]['data'];die;
            if ($this->request->query("columns")[$orderIndex]["data"]) {
              if($this->request->query('columns')[$orderIndex]['data'] != 'joining_date')
                 $orderByColumn = "Users.{$this->request->query('columns')[$orderIndex]['data']}";
              else
                  $orderByColumn = "Users.created";

            }else{
              $orderByColumn = "Users.id";
              $dir = "DESC";
            }
            $data['recordsTotal'] = $this->Users->find()->where(["user_type" => "A", "id !=" => 1])->count();
            $data['recordsFiltered'] = $this->Users->find()->where(["user_type" => "A", "id !=" => 1])->count();
            $news = $this->Users->find('all', array('conditions' => ["user_type" => "A", "id !=" => 1], 'limit' => $limit, 'offset' => $offset, 'order' => "$orderByColumn $dir"));
            $news->select([
              'Users.id',
              'Users.email',
              'Users.username',
              'Users.enabled',
              'Users.name',
              'Users.phone_number',
              'joining_date' => $news->func()->date_format([
                'created' => 'identifier',
                "'%e, %b %Y'" => 'literal']),
              ]);

            $data['data'] = $news;
            echo json_encode($data);
        }
    }

    /**
     * Create new Sub Admin
     * @param string $title
     * @param text $description
     * @param file $image
     *
     * @return View
     */
    public function create() {
        $entity = $this->Users->newEntity();
        if ($this->request->is(['post'])) {
            $entity->user_type = "A";
            $user = $this->Users->patchEntity($entity, $this->request->data);

            if ($this->Users->save($user)) {

                $content['username'] = $this->request->data['username'];
                $content['name'] = $this->request->data['name'];
                $content['email'] = $this->request->data['email'];
                $content['phone_number'] = $this->request->data['phone_number'];
                $content['password'] = $this->request->data['password'];

                $email = new Email('default');
                $email
                        ->viewVars(['content' => $content])
                        ->template('sub_admin_registration')
                        ->emailFormat('html')
                        ->from(Configure::read('Emails.admin'))
                        ->to($user['email'])
                        ->subject("New Sub-admin Registration")
                        ->send();

                $this->Flash->success("Sub Admin has been created successfully.");
                $this->redirect("admin/sub-admin/edit-permission/$user->id");
            } else {
                $this->Flash->error("Sorry!! Some error occured, Please try later.");
            }
        }
        $this->set("user", $entity);
    }

    /**
     * check username in the database via ajax
     * @param string $username
     *
     * @return json
     */
    public function checkUsername() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $userName = $this->request->data['username'] ? $this->request->data['username'] : '';
            $isExist = $this->Users->find()->where(["username" => $userName, "user_type" => "A"])->first();
            if ($isExist) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    public function checkPhonenumber(){

      $this->autoRender = false;
      if ($this->request->is('ajax')) {
          $phone = $this->request->data['phone'] ? $this->request->data['phone'] : '';
          $isExist = $this->Users->find()->where(["phone_number" => $phone, "user_type" => "A"])->first();
          if ($isExist) {
              echo 1;
          } else {
              echo 0;
          }
      }

    }

    /**
     * check email in the database via ajax
     * @param string $email
     *
     * @return json
     */
    public function checkEmail() {
        $this->autoRender = false;
        if ($this->request->is('ajax')) {
            $email = $this->request->data['email'] ? $this->request->data['email'] : '';
            $isExist = $this->Users->find()->where(["email" => $email, "user_type" => "A"])->first();
            if ($isExist) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    /**
     * Edit the sub admin detail
     * @param number $id
     *
     * @return View
     */
    public function edit($id = 0) {
        $this->loadModel("Users");
        $user = $this->Users->get($id);
        if ($this->request->is(['post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->data);
            if ($this->Users->save($user)) {
                $this->Flash->success("Sub Admin has been updated successfully.");
            } else {
                $this->Flash->error("Oops!!.Some error occured.");
            }
        }
        $this->set("user", $user);
    }

    /**
     * Accept ajax request and delete the user
     * @param number $id
     *
     * @return Json
     */
    public function delete($id) {
        $this->autoRender = false;
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $this->loadModel("Users");
            $entity = $this->Users->get($id);
            if ($this->Users->delete($entity)) {
                $status = true;
            } else {
                $status = false;
            }
        }
        echo json_encode(array("status" => $status));
    }

    /**
     * Assign permission after create subadmin
     * @param number $id
     */
    public function editPermission($id) {

        if ($this->request->is("post")) {
            $permission = [];
            if ($this->request->getData("permission")) {
                $permission = array_keys($this->request->getData("permission"));
                array_push($permission, "Default");
                array_push($permission, "Dashboard");
                $this->loadModel("Users");
                $user = $this->Users->get($id);
                $role = Role::findOrCreate("admin $id");
                $role->givePermission($permission);
                $user->assignRole($role);
                $this->Flash->success("Permissions have been updated successfully.");
                $this->redirect("/admin/sub-admin");
            } else {
                $this->Flash->error("Sorry!!, No any check box selected.");
            }
        }
    }

    /**
     * Update the subadmin permissions
     * @param number $id
     */
    public function updatePermission($id) {

        if ($this->request->is("post")) {
            $permission = [];
            if ($this->request->getData("permission")) {
                $this->loadModel("Users");
                $this->loadModel("RolesPermissions");
                $permission = array_keys($this->request->getData("permission"));
                array_push($permission, "Default");
                array_push($permission, "Dashboard");
                array_push($permission, "Users");
                $user = $this->Users->get($id);
                $role = Role::findOrCreate("admin $id");
                $this->RolesPermissions->deleteAll(["role_id" => $role->id]);

                $role->givePermission($permission);
                $user->assignRole($role);
                $this->Flash->success("Permissions have been updated successfully.");
                $this->redirect("/admin/sub-admin");
            } else {
                $this->Flash->error("Sorry!!, No any check box selected.");
            }
        }

        $this->set("id", $id);
    }

}
