<?php
use Migrations\AbstractMigration;

class AudTransaction extends AbstractMigration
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
      $table = $this->table('aud_transaction');
      $table->addColumn('user_id', 'integer', [
          'default' => null,
          'null' => false,
      ]);
      $table->addColumn('marketplace_user_id', 'integer', [
          'default' => null,
          'null' => false,
      ]);
      $table->addColumn('order_temp_id', 'string', [
          'default' => null,
          'null' => false,
      ]);
      $table->addColumn('transaction_id', 'string', [
          'default' => null,
          'null' => false,
      ]);
      $table->addColumn('order_number', 'string', [
          'default' => null,
          'null' => false,
      ]);
      $table->addColumn('total_price', 'float', [
          'default' => null,
          'null' => false,
      ]);

      $table->addColumn('token', 'float', [
          'default' => null,
          'null' => false,
      ]);
      $table->addColumn('currency', 'string', [
          'default' => null,
          'null' => false,
      ]);
      $table->addColumn('status', 'enum',[,
          'default' => '0',
          'values' =>[0,1]
      ]);
      $table->addColumn('created_at', 'timestamp', [
          'null' => false,
      ]);
      $table->create();
    }
}
