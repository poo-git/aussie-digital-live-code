<?php
namespace App\Shell;

use Cake\Console\Shell;

/**
 * Users shell command.
 */
class UsersShell extends Shell
{

    /**
     * Manage the available sub-commands along with their arguments and help
     *
     * @see http://book.cakephp.org/3.0/en/console-and-shells.html#configuring-options-and-generating-help
     *
     * @return \Cake\Console\ConsoleOptionParser
     */
    public function getOptionParser()
    {
        $parser = parent::getOptionParser();

        return $parser;
    }

    /**
     * main() method.
     *
     * @return bool|int|null Success or error code.
     */
    public function main()
    {
        //load model
        $this->loadModel("Users");

        //conditions to be applied
        $where['enabled'] = 'N';
        $where["DATEDIFF(NOW(),created) >"] = '7';

        // delete multiple record at a time with conditions
        $users = $this->Users->find('all',[
          'conditions' => $where
        ])->delete()->execute();

        // $this->out($this->OptionParser->help());
        $this->out("Deleted all users");
    }
}
