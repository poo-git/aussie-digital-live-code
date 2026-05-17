<?php
use Migrations\AbstractMigration;

class AddIsCreatedByAdminToTransactions extends AbstractMigration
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
        $table = $this->table('transactions');
        $table->addColumn('is_created_by_admin', 'boolean', [
            'default' => null,
            'null' => false,
        ]);
        $table->update();
    }
}
