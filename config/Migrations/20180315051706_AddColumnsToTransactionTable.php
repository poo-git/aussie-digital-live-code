<?php
use Migrations\AbstractMigration;

class AddColumnsToTransactionTable extends AbstractMigration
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

        $table->addColumn('timeout','string');

        $table->addColumn('confirms_needed','string');

        $table->addColumn('qrcode_url', 'string');

        $table->addColumn('status_url', 'string');

        $table->addColumn('currency','string');

        $table->addColumn('address','string',[
            'comment' => 'address to which the user needs to send the amount'
        ]);

        $table->addColumn('tokens','decimal',['precision'=>20, 'scale'=>8, 'comment' => 'The number of tokens shown to the user for the purchase']);

        $table->update();
    }
}
