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
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;

class TransactionsTable extends Table {

	public function initialize(array $config) {

        $this->belongsTo('Users')->setForeignKey('user_id')->setProperty('user');

        $this->hasOne('ClaimTokens',[
            'foreignKey' => 'txn_id',
            'bindingKey' => 'txn_id'
        ])->setProperty('claim');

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
                ->notEmpty('amount', 'Amount cannot be empty.')
                ->decimal('amount');

        return $validator;
    }

    /**
     * fetch the sponsors to whom the commision for the purchased tokens needs to be transferred..
     * @param  integer $userId User ID for which the sponsors are needed to fetched
     * @return Array         User IDs of the sponsors at the different levels will be returned in an array
     */
    public function fetchSponsors($userId = null){
        if($userId){
            $connection = ConnectionManager::get('default');
            $sql = "SELECT `t2`.`id` AS `lev1` , `t3`.`id` AS `lev2` , `t4`.`id` AS `lev3`
                    FROM users AS t1
                    LEFT JOIN users AS t2 ON t2.id = t1.referral_user_id
                    LEFT JOIN users AS t3 ON t3.id = t2.referral_user_id
                    LEFT JOIN users AS t4 ON t4.id = t3.referral_user_id
                    WHERE t1.id = :id"; 
            $results = $connection->execute($sql,[':id' => $userId])->fetchAll('assoc');
            if(!empty($results) && isset($results['0'])) {
                return $results['0'];
            }
            return $results;
        } else {
          return [];  
        }
    }

    /**
     * check if the user can make the order today or not..
     * @param  integer $userId User id for which user we need to check if the user can place the order
     * @return Array with status and message
     */
    public function checkOrderStatus($userId = null, $request_token = null, $tokens = null){
        try{
            if($userId && $tokens) {
                $settings = TableRegistry::get('Settings');
                $dailyLimit = $settings->findById(1)->first();
                
                $limit = $dailyLimit->setting_value;

                if(((float)$tokens) > ((float)$limit)) { return ["status" => true, "message" => "The maximum daily purchase limit is {$limit} tokens."];}

                $connection = ConnectionManager::get('default');
                $sql = "SELECT sum(`tokens`) as `total_todays_claimed` FROM `transactions` WHERE `modified` >= now() - INTERVAL 1 DAY  and `status` ='confirmed' and `is_claimed` = '1' and `user_id` =:id"; 
                $results = $connection->execute($sql,[':id' => $userId])->fetchAll('assoc');
                if(!empty($results) && isset($results['0'])) {
                    if($results['0']['total_todays_claimed']) {
                        if(((float)$results['0']['total_todays_claimed'] + (float) $request_token) > (float)$limit ) {
                            return ["status"=>true, "message" => "You have reached your maximum daily purchase limit."];
                        } else {
                            return  ["status"=>false];
                        }

                    } else {
                        return  ["status"=>false];
                    }
                }
            } else {
                return  ["status"=>false];
            }
        } catch (\Exception $e) {
            echo $e->getMessage(); die;
        }        
    }

    /**
     * get the total number of tokens sold for the current ICO by the start and the end date and the number of tokens that user is trying to purchase
     * status false means that the tokens are still remaining and use can purchase the tokens
     * @return Array with status and message
     */
    public function getTotalSaleForCurrentIco($start_date = null, $end_date = null, $tokens = 0, $total_purchase = null){
        if($start_date && $end_date && $total_purchase) {
            
            $start_date = date("Y-m-d", strtotime($start_date));
            $end_date = date("Y-m-d", strtotime($end_date));

            $connection = ConnectionManager::get('default');
            $sql = "SELECT sum(`tokens`) as `total_claimed` FROM `transactions` WHERE date(`modified`) between '{$start_date}' and '{$end_date}' and `status` ='confirmed' and `is_claimed` = '1'";
            $results = $connection->execute($sql,[':id' => $userId])->fetchAll('assoc');//get sum of already purchased tokens

            // pr($results);die;

            if(!empty($results) && isset($results['0'])) { 
                if($results['0']['total_claimed']) {

                    if(((float)$results['0']['total_claimed'] + (float)$tokens) > (float)$total_purchase ) {
                        return ["status"=>true, "message" => "All the tokens in the current ICO has been sold out."];
                    } else {
                        return ["status" => false];
                    }

                } else {
                    return  ["status"=>false];
                }
            }
        } else {
            return ["status" => false];
        }
    }
}