<?php
use Migrations\AbstractMigration;

class ModifyReferralComissionTransasctions extends AbstractMigration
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
        $table = $this->table('referral_comisson_transactions');
        $table->changeColumn('tokens','decimal',[
            'precision'=>10,
            'scale'=>2,
            'default' => 0,
            'comment' => 'Tokens transferred as referral comission'
        ])->save();
    }
}
