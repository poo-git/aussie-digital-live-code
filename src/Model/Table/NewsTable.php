<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\Utility\Text;

class NewsTable extends Table {

	public function initialize(array $config) {
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ]
        ]);
        $this->addBehavior('Josegonzalez/Upload.Upload', [
            'image' => [
                "path" => "webroot/uploads/news/",
                'nameCallback' => function(array $data, array $settings) {
                    $ext = substr(strrchr($data['name'], '.'), 1);
                    return Text::uuid() . '.' . $ext;
                },
            ],
        ]);
    }

        public function validationDefault(Validator $validator) {
        $validator
                ->allowEmpty("image");
        return $validator;
    }
}