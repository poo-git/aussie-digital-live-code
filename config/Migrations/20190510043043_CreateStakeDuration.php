<?php
use Migrations\AbstractMigration;

class CreateStakeDuration extends AbstractMigration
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
        $table = $this->table('stake_duration');
        $table->addColumn('created', 'datetime', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('duration', 'integer', [
            'default' => null,
            'null' => false,
        ]);
        $table->create();
    }
}
