<?php
use Migrations\AbstractMigration;

class AddMatureIntrestToUserStake extends AbstractMigration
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
        $table->addColumn('mature_intrest', 'float', [
            'after' => 'coin_type',
            'default' => null
        ]);
        $table->update();
    }
}
