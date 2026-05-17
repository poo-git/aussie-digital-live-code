<?php

/**
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link      http://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\Event;
use Cake\Routing\Router;
use Cake\Mailer\Email;
use Cake\Core\Configure;
use Slince\CakePermission\Model\Entity\Role;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link http://book.cakephp.org/3.0/en/controllers.html#the-app-controller
 */
class AdminController extends Controller {

    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('Security');`
     *
     * @return void
     */
    public function initialize() {
        parent::initialize();
        $this->loadComponent('RequestHandler');
        $this->loadComponent('Flash');
        $this->loadComponent('Cookie');
        $this->loadComponent('Auth', [
            'authorize' => ['Controller'],
            'loginRedirect' => [
                'controller' => 'Default',
                'action' => 'index'
            ],
            'logoutRedirect' => [
                'controller' => 'Default',
                'action' => 'index'
            ]
        ]);
        $this->loadComponent('Recaptcha.Recaptcha', [
            'enable' => true,
            'sitekey' => '6LfurU0UAAAAAMhykga8WlovPDkCaNHoqLVxE704',
            'secret' => '6LfurU0UAAAAAB0X7hQxdm2gd-r0Gyg0DiNhlkGj',
            'type' => 'image',
            'theme' => 'light',
//            'lang' => 'vi', // default en
            'size' => 'normal'  // normal/compact
        ]);
    }

    /**
     * Before render callback.
     *
     * @param \Cake\Event\Event $event The beforeRender event.
     * @return void
     */
    public function beforeRender(Event $event) {
        $this->viewBuilder()->layout('admin');
        $this->Auth->allow(['login']);
    }

    public function isAuthorized($user) {
        if (isset($user) && ($user['user_type'] == "A")) {
// return true;
            $id = $user['id'];
            $role = Role::findOrCreate("admin $id");
            // $role->givePermission([
              //   'TransferToken'
            // ]);
            //dd($this->request->action);
            if ($this->request->action == "logout") {
                $this->set("Auth", $user);
                return true;
            } elseif ($role->hasPermission($this->request->controller)) {
                $this->set("Auth", $user);
                return true;
            } else {
                if($this->request->action == 'changePassword'){
                    $this->set("Auth", $user);
                    return true;
                }
                $this->redirect($this->Auth->logout());
                return false;
            }
        } else {

            $this->redirect($this->Auth->logout());
            return false;
        }
    }

}
