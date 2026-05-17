<?php
use Migrations\AbstractMigration;

class AddContactCommentToContactUs extends AbstractMigration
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
        $table = $this->table('contact_us');
        $table->addColumn('contact_comment', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->update();
    }
}
