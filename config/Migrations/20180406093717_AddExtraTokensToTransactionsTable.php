<?php
use Migrations\AbstractMigration;

class AddExtraTokensToTransactionsTable extends AbstractMigration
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
        $table->addColumn('extra_tokens', 'decimal', ['precision'=>40, 'scale'=>18 , 'default' => 0]);
        $table->update();
    }
}
