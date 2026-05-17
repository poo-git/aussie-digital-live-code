<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserStake Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property int $user_id
 * @property int $tokens
 * @property int $duration
 * @property string $coin_type
 * @property bool $status
 *
 * @property \App\Model\Entity\User $user
 */
class UserStakeArchive extends Entity
{

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        'created' => true,
        'user_id' => true,
        'tokens' => true,
        'duration' => true,
        'coin_type' => true,
        'status' => true,
        'user' => true
    ];

}
