<?php
use Migrations\AbstractMigration;

class ModifyTxnIdColumnToFromAddress extends AbstractMigration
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
        $table->changeColumn('txn_id', 'string', [
            'default' => null,
            'null' => true,
        ])->save();
    }
}
