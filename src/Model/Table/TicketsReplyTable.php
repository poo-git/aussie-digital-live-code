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

class TicketsReplyTable extends Table {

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
     * Validation rules for Tickets Reply
     * @param  Cake\Validation\Validator $validator
     * @return Mixed Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator) {
        $validator
                ->notEmpty('comment', 'Please select title.');
        return $validator;
    }

}