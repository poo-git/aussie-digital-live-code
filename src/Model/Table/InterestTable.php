<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class InterestTable extends Table {

    public function validationData(Validator $validator) {
        $validator
                ->notEmpty('interest_date', 'Please select date')
                ->notEmpty('percentage', 'Please enter percentage')
                ->add('percentage', 'validFormat', [
                    'rule' => 'numeric',
                    'message' => 'Invalid percentage format.'
                ])
                ->add('interest_date', [
                    'custom_error' => [
                        'rule' => function($value, $context) {
                            $interest = $this->find()->where(["add_date" => $context['data']['interest_date']])->first();
                            if ($interest) {
                                return false;
                            }
                            return true;
                        },
                        'message' => 'Interest already added on this date.',
                    ]
                ]);

        return $validator;
    }

}
