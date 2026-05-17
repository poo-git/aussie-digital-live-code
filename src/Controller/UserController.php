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

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link http://book.cakephp.org/3.0/en/controllers.html#the-app-controller
 */
class UserController extends Controller {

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
      // echo "hello";die;
        parent::initialize();
        $this->loadComponent('Flash');
        $this->loadComponent('Cookie');
        $this->loadComponent('Currency');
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
        $this->viewBuilder()->layout('user');
        $this->Auth->allow(['login']);
    }

    public function isAuthorized($user) {
        // check if user delete from admin
        $this->loadModel('Users');
        $this->loadModel('UserStake');

        $data = $this->Currency->audRateUpdate();
        $aud_price = 0;
        if($data['status']){
            $aud_price = number_format($data['price'],4); 
        }

        $user['aud_rate'] = $aud_price;
        $this->set("Auth", $user);

        $user_record   =   $this->Users->get($user['id']);
        if($user_record && $user_record->is_deleted == 'Y'){
             $this->redirect('user/login');
        }
        // end

        // stake token convert into dollar and update into column with respect to user_record

             $where = ['user_id' => $user['id'],'tokens_in_dollar IS NULL'];
                $stake = $this->UserStake->find('all')
                    ->select(['tokens' => 'tokens*.01','id'])->where($where)->toArray();

            foreach($stake as $sta){
                if(isset($sta->tokens) && !empty($sta->tokens)){
                    $conditions = array('id'=>$sta->id);
                    $fields = array('tokens_in_dollar'=>$sta->tokens);
                    $this->UserStake->updateAll($fields, $conditions);
                }
            }

        // end


        // check kyc verified or not
                $return = $this->Currency->ExchangeGetKYCStatus($user["email"]);
                $status = 'Unverified';
                if($return['status'] && $return['data'] == 'APPROVED'){

                    $status = 'Verified';

               }
        //end

        if (isset($user) && ($user['user_type'] == "U") && ($user['is_deleted'] == "N")) {
            
            $user['kyc_status'] = $status;
            $this->set("Auth", $user);
            return TRUE;
        }else{
            $this->redirect('user/login');
        }

    }

}
