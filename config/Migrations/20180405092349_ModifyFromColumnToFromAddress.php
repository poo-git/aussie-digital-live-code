<?php
use Migrations\AbstractMigration;

class ModifyFromColumnToFromAddress extends AbstractMigration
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
        $table = $this->table('exchange_transactions');
        $table->renameColumn('from', 'from_address')->update();
        $table->renameColumn('to', 'to_address')->update();
    }
}
