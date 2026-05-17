<?php
use Migrations\AbstractMigration;

class AddUserStakeToUserTable extends AbstractMigration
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
        $table = $this->table('users');
        $table->addColumn('active_stake', 'float', [
            'after' => 'market_place_token',
            'default' => null,
            'null' => false
        ]);
        $table->addColumn('passive_stake', 'float', [
            'after' => 'market_place_token',
            'default' => null,
            'null' => false
        ]);
        $table->update();
    }
}
