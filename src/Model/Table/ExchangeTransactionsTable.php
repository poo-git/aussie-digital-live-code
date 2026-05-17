<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\Datasource\EntityInterface;
use Cake\I18n\Date;
use ArrayObject;
use Cake\Event\Event;
use Cake\ORM\Behavior;
use Cake\ORM\Entity;
use Cake\Datasource\ConnectionManager;

class ExchangeTransactionsTable extends Table {
	public function initialize(array $config) {

        $this->belongsTo('Users')->setForeignKey('user_id')->setProperty('user');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                    'modified' => 'always',
                ],
            ]
        ]);
    }

    /**
     * Validation rules for a Transaction
     * @param  Cake\Validation\Validator $validator
     * @return Mixed Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator) {
        $validator
        		->notEmpty('user_id','User cannot be blank.')
        		->notEmpty('token','Token cannot be empty.')
        		->notEmpty('from_address', 'From address cannot be empty.')
        		->notEmpty('to_address', 'To address cannot be empty.')
                ->notEmpty('amount', 'Amount cannot be empty.')
                ->decimal('amount');

        return $validator;
    }
}
