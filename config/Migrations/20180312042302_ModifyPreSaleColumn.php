<?php
use Migrations\AbstractMigration;

class ModifyPreSaleColumn extends AbstractMigration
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
        $table->changeColumn('pre_sale','enum',[
            'values' => ['Y', 'N'],
            'default' => 'N'
        ])->save();
    }
}
