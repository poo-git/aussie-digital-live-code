<?php
use Migrations\AbstractMigration;

class AddComissionWalletColumnToUsers extends AbstractMigration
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
        $table->addColumn('comission_wallet','string',[
            'comment'    => 'Wallet address to which comission for the referrals will be sent.',
            'default'=>null,
            'null' => true
        ]);
        $table->update();
    }
}
