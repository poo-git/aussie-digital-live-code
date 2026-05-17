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

class ClaimTokensTable extends Table {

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
     * Validation rules for a Support Ticket
     * @param  Cake\Validation\Validator $validator
     * @return Mixed Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator) {
        $validator
                ->notEmpty('user_id', 'User not provided.')
                ->notEmpty('tokens', 'Invalid tokens.')
                ->notEmpty('address', 'Invalid wallet address.')
                ->notEmpty('txn_id','Invalid transaction.');
        return $validator;
    }

}