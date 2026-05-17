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

class TokensTable extends Table {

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

    /**
     * Validation rules for a ICO Tokens
     * @param  Cake\Validation\Validator $validator
     * @return Mixed Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator) {
        $validator
                ->notEmpty('title', 'Please select title.')
                ->notEmpty('start_range', 'Please enter start range for the launch.')
                ->notEmpty('end_range', 'Please enter end range for the launch.')
                ->notEmpty('start_date', 'Please enter start date for the launch.')
                ->notEmpty('end_date', 'Please enter end date for the launch.')
                ->notEmpty('price', 'Please enter price for the lowest unit of token.')
                ->numeric('start_range')
                ->numeric('end_range')
                ->date('start_date','mdy')
                ->date('end_date','mdy')
                ->add('end_range', [
                    'custom_error' => [
                        'rule' => function($value, $context) {
                            if ($context['data']['start_range'] < $context['data']['end_range']) {
                                return true;
                            }
                            return false;
                        },
                        'message' => 'End range should be greater than start range.',
                    ]
                ])
                ->add('end_date', [
                    'custom_error' => [
                        'rule' => function($value, $context) {
                            $start_date = new Date($context['data']['start_date']);
                            $end_date = new Date($context['data']['end_date']);
                            if($end_date > $start_date) {
                                return true;
                            }
                            return false;
                        },
                        'message' => 'End date should be greater than start date.',
                    ]
                ]);

        return $validator;
    }

    /**
     * Convert the dates format for the start date and end date for the ICO Launch
     * @param  Event           $event   
     * @param  EntityInterface $entity  
     * @param  ArrayObject     $options 
     */
    public function beforeSave(Event $event, EntityInterface $entity, ArrayObject $options)
    {
        $start_date = new Date($entity->get('start_date'));
        $end_date = new Date($entity->get('end_date'));
        $entity->set('start_date', $start_date->format('Y-m-d'));
        $entity->set('end_date', $end_date->format('Y-m-d'));
    }
}