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

class ReferralComissonTransactionsTable extends Table {

	public function initialize(array $config) {

        $this->belongsTo('Users')->setForeignKey('user_id')->setProperty('user');

        $this->belongsTo('Transactions')->setForeignKey('transaction_id')->setProperty('transaction');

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