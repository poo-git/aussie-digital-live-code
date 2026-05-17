<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Utility\Text;
use Cake\Mailer\Email;
use Cake\Datasource\ConnectionManager;
use Slince\CakePermission\Model\Table\UsersTableTrait;

class UsersTable extends Table {

    use UsersTableTrait;  // Use `UsersTableTrait`

    public function initialize(array $config) {
        $this->addBehavior('Timestamp');
        $this->hasMany('LoginLogs', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('TransferredToken',[
            'foreignKey' => 'user_id',
        ]);
//        $this->addBehavior('Josegonzalez/Upload.Upload', [
//            'image' => [
//                "path" => "webroot/uploads/user/",
//                'nameCallback' => function(array $data, array $settings) {
//                    $ext = substr(strrchr($data['name'], '.'), 1);
//                    return Text::uuid() . '.' . $ext;
//                },
//            ],
//        ]);
        $this->buildPermissionRelationship(); // Creats the relationship
    }

    public function validationDefault(Validator $validator) {
        $validator
                ->allowEmpty("image");
        return $validator;
    }

    public function validationPassword(Validator $validator) {
        $validator
                ->notEmpty('old_password', 'Please enter old password')
                ->notEmpty('new_password', 'Please enter new password')
                ->notEmpty('confirm_password', 'Please enter confirm password')
                ->add('old_password', [
                    'custom_error' => [
                        'rule' => function($value, $context) {
                            $user = $this->get($context['data']['id']);
                            if ($user) {
                                if ((new DefaultPasswordHasher)->check($value, $user->password)) {
                                    return true;
                                }
                            }
                            return false;
                        },
                        'message' => 'The old password is not correct!',
                    ]
                ])
                ->add('confirm_password', [
                    'custom_error' => [
                        'rule' => ['compareWith', 'new_password'],
                        'message' => "Confirm password does not match.",
                    ]
        ]);

        return $validator;
    }

    public function validationEmail(Validator $validator) {
        $validator
                ->requirePresence('email')
                ->add('email', 'validFormat', [
                    'rule' => 'email',
                    'message' => 'Please enter valid email'
        ]);

        return $validator;
    }

    public function findByUsername($username) {  
        
        return $this->find()->where(["username" => $username])->first();
    }


    public function findByEmail($email) {  

        return $this->find()->where(["email" => $email])->first();
    }

    function import($filename) {
        $filename = $filename['tmp_name'];

        if ($filename) {
            $lastUser = $this->find()->order(["id" => "DESC"])->first();
            $userNameId = $lastUser->id + 1;
            $data = [];
            $file = fopen($filename, "r");
            $header = fgetcsv($file);
            $i = 0;
            while (($row = fgetcsv($file)) !== FALSE) {
                $exitstingEmial = $this->findByEmail($row[0]);
                if (!$exitstingEmial) {
                    $data[$i]["email"] = $row[0];
                    $data[$i]["name"] = $row[1];
                    $data[$i]["phone_number"] = $row[2];
                    $data[$i]["user_type"] = "U";
                    $data[$i]["enabled"] = "Y";
                    $data[$i]["pre_sale"] = 1;
                    $data[$i]["username"] = "User" . $userNameId;
                    $data[$i]["password"] = 123456;
                    $data[$i]["pre_sale"] = 'Y';
                    $userNameId++;
                    $i++;
                }
            }
        }
        fclose($file);

        $user = $this->newEntity();
        $entities = $this->newEntities($data);
        $this->getConnection()->transactional(function () use ($user, $entities) {
            foreach ($entities as $entity) {
                $this->save($entity, ['atomic' => false]);
                $email = new Email('default');
                $email
                        ->viewVars(['content' => $entity->username])
                        ->template('upload_users')
                        ->emailFormat('html')
                        ->to($entity->email)
                        ->send();
            }
        });

        return true;
    }

    public function validationRegister(Validator $validator) {
        $validator
                ->notEmpty('username', 'Please enter user name')
                ->notEmpty('name', 'Please enter name')
                ->notEmpty('email', 'Please enter email')
                // ->notEmpty('phone_number', 'Please enter phone number')
                ->notEmpty('password', 'Please enter password')
                ->notEmpty('confirm_password', 'Please enter new password')
                ->notEmpty('agree_condition', 'Please agree terms & conditions')
                ->add('email', [
                    'custom_error' => [
                        'rule' => function($value, $context) {
                            $user = $this->find()->where(["email" => $value])->first();
                            if ($user) {
                                return false;
                            }
                            return true;
                        },
                        'message' => 'Email id already registered!',
                    ]
                ])
                // ->add('password' , [
                //     'custom_error' => [
                //         'rule' => ['minLength', 8],
                //         'message' => 'Minimum length of 8 characters.'
                //     ]
                // ])
                ->add('username', [
                    'custom_error' => [
                        'rule' => function($value, $context) {
                            $user = $this->find()->where(["username" => $value])->first();
                            if ($user) {
                                return false;
                            }
                            return true;
                        },
                        'message' => 'User name already registered!',
                    ]
                ])
                ->add('confirm_password', [
                    'custom_error' => [
                        'rule' => ['compareWith', 'password'],
                        'message' => "Confirm password does not match.",
                    ]
        ]);

        return $validator;
    }

    /**
     * genrate the slug for the usrename of the users that can be used to populate the referral code of the users....
     * @param  string $username Username of the user....
     * @return string converted string from the username...
     */
    public function slugify($username = null) {

        // replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $username);

        // transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);

        // trim
        $text = trim($text, '-');

        // remove duplicate -
        $text = preg_replace('~-+~', '-', $text);

        // lowercase
        $text = strtolower($text);

        if (empty($text)) {
            return 'n-a';
        }

        return $text;
    }

    /**
     * fetch the team members of a user with the user id
     * @param  integer $userid primary key of the user table
     * @param  integer  $level     level number for which the referrals will be fetched..
     * @param  array   $options    all the options containing the filters and the pagination options as well.
     * @param  boolean $isForCount will be true if the total number of records is required. If true the where conditions and the paginations will not be applied to the query
     * @return Mixed
     */
    public function fetchTeam($userid = null, $level = null, $options = [], $isForCount = false) {
        if ($userid) {
            if (!$level) {
                $level = 1;
            } // set default level to level 1
            $connection = ConnectionManager::get('default');

            if ($level == 1) {
                if($isForCount){
                    $sql = "SELECT `t2`.`username`, `t2`.`name`, `t2`.`id`, `t2`.`email`, `t1`.`name` as `sponsor_name`, `t1`.`id` as `sponsor_id` FROM users AS t1 LEFT JOIN users AS t2 ON t2.referral_user_id  =  t1.id WHERE t1.id =  :id AND `t2`.`id` is not null";
                }else{
                    $limit = $options['limit'];
                    $offset = $options['offset'];
                    //users for level 1
                    $sql = "SELECT `t2`.`username`, `t2`.`name`, `t2`.`id`, `t2`.`email`, `t1`.`name` as `sponsor_name`, `t1`.`id` as `sponsor_id` FROM users AS t1 LEFT JOIN users AS t2 ON t2.referral_user_id  =  t1.id WHERE t1.id =  :id AND `t2`.`id` is not null limit $offset, $limit";
                }
            }

            if ($level == 2) {
                if($isForCount){
                    //users at the referral level 2
                    $sql = "SELECT `t3`.`username`, `t3`.`name`, `t3`.`id`, `t3`.`email`, `t2`.`name` as `sponsor_name`, `t2`.`id` as `sponsor_id` FROM users AS t1 LEFT JOIN users AS t2 ON t2.referral_user_id  =  t1.id LEFT JOIN users AS t3 ON t3.referral_user_id = t2.id WHERE t1.id =  :id AND `t3`.`id` is not null";
                }else{
                    $limit = $options['limit'];
                    $offset = $options['offset'];
                    $sql = "SELECT `t3`.`username`, `t3`.`name`, `t3`.`id`, `t3`.`email`, `t2`.`name` as `sponsor_name`, `t2`.`id` as `sponsor_id` FROM users AS t1 LEFT JOIN users AS t2 ON t2.referral_user_id  =  t1.id LEFT JOIN users AS t3 ON t3.referral_user_id = t2.id WHERE t1.id =  :id AND `t3`.`id` is not null limit $offset, $limit";
                }
            }

            if ($level == 3) {
                if($isForCount){
                    //users at the referral level 2
                    $sql = "SELECT `t4`.`username`, `t4`.`name`, `t4`.`id`, `t4`.`email`, `t3`.`name` as `sponsor_name`, `t3`.`id` as `sponsor_id` FROM users AS t1 LEFT JOIN users AS t2 ON t2.referral_user_id  =  t1.id LEFT JOIN users AS t3 ON t3.referral_user_id = t2.id  LEFT JOIN users AS t4 ON t4.referral_user_id = t3.id WHERE t1.id =  :id AND `t4`.`id` is not null";
                    }else{
                        $limit = $options['limit'];
                        $offset = $options['offset'];
                        //users at the referral level 2
                        $sql = "SELECT `t4`.`username`, `t4`.`name`, `t4`.`id`, `t4`.`email`, `t3`.`name` as `sponsor_name`, `t3`.`id` as `sponsor_id` FROM users AS t1 LEFT JOIN users AS t2 ON t2.referral_user_id  =  t1.id LEFT JOIN users AS t3 ON t3.referral_user_id = t2.id  LEFT JOIN users AS t4 ON t4.referral_user_id = t3.id WHERE t1.id =  :id AND `t4`.`id` is not null limit $offset, $limit";

                    }
            }

            $results = $connection->execute($sql, [':id' => $userid])->fetchAll('assoc');
            if ($isForCount) {
                return count($results);
            } else {
                return $results;
            }
        } else {
            return false;
        }
    }

}
