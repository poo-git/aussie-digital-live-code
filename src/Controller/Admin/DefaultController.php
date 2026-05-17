<?php

namespace App\Controller\Admin;

use App\Controller\AdminController;
use Cake\Event\Event;
use Cake\Validation\Validation;

class DefaultController extends AdminController {

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->viewBuilder()->autoLayout(false);
        $this->Auth->allow(['index']);
    }

    /**
     * This is the default function that render the login page or dashboard page.
     * @return View
     */
    public function index() {
        if (!$this->Auth->user()) {
            $this->redirect("admin/login");
        } else {
            $this->redirect("admin/dashboard");
        }
    }

}
