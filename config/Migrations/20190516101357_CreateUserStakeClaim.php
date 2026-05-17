<?php
use Migrations\AbstractMigration;

class CreateUserStakeClaim extends AbstractMigration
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
        $table = $this->table('user_stake_claim');
        $table->addColumn('user_id', 'integer', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('tokens', 'float', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('created_at', 'timestamp', [
            'default' => null,
            'null' => false,
        ]);
        $table->create();
    }
}
