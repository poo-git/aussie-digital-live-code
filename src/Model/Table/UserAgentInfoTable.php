<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Utility\Text;
use Cake\Mailer\Email;
use Cake\Datasource\ConnectionManager;
use Slince\CakePermission\Model\Table\UsersTableTrait;

class UserAgentInfoTable extends Table {

    //use UsersTableTrait;  // Use `UsersTableTrait`

    public function initialize(array $config) {
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                    'modified' => 'always',
                ],
            ]
        ]);

    }


}
