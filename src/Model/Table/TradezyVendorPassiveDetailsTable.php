<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use App\View\Helper\UserHelper;
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;

class TradezyVendorPassiveDetailsTable extends Table {

	public function initialize(array $config) {
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new'
                ]
            ]
        ]);

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        // $this->loadHelper('UserHelper');
        $this->Users = TableRegistry::get('Users');
        
    }
	
}