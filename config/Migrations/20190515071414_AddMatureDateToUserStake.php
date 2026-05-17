<?php
use Migrations\AbstractMigration;

class AddMatureDateToUserStake extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-change-method
     * @return void
     */
    public function change()
    {   
        //ALTER TABLE `user_stake` ADD `maturity_date` DATE NOT NULL AFTER `duration`;
        $table = $this->table('user_stake');
        $table->addColumn('maturity_date', 'timestamp',
        [   'after' =>  'duration',
            'default' => null,
            'null' => false
        ]);
        $table->update();
    }
}
