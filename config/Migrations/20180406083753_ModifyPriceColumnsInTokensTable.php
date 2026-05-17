<?php
use Migrations\AbstractMigration;

class ModifyPriceColumnsInTokensTable extends AbstractMigration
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
        $table = $this->table('tokens');
        $table->changeColumn('price','decimal',['precision'=>20, 'scale'=>6])->save();
    }
}
