<?php
use Migrations\AbstractMigration;

class AddStatusToUserStake extends AbstractMigration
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
        $table = $this->table('user_stake');
        $table->addColumn('coin_type', 'enum', [
            'values'=>['AUD','DGP','DGR'],
            'default'=>'AUD',
            'null'=>false, 
        ]);
        $table->addColumn('status', 'boolean', [
            'default' => 1,
            'null' => false,
        ]);
        $table->update();
    }
}
