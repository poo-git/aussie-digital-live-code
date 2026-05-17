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

class TicketsTable extends Table {

	public function initialize(array $config) {

        $this->belongsTo('Users')->setForeignKey('user_id')->setProperty('user');

        $this->belongsTo('Subject')->setForeignKey('subject_id')->setProperty('subject');

        $this->hasMany('TicketsReply')->setForeignKey('ticket_id')->setProperty('replies');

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
                ->notEmpty('subject_id', 'Please select a subject.')
                // ->existsIn('subject_id', 'Subject')
                // ->existsIn('user_id', 'Users')
                ->notEmpty('priority','Please assign priority for the ticket.')
                ->notEmpty('status', 'Please select status for the ticket.')
                ->notEmpty('title', 'Please provide your issue.');

        return $validator;
    }
}