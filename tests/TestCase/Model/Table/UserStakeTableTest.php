<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\UserStakeTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\UserStakeTable Test Case
 */
class UserStakeTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\UserStakeTable
     */
    public $UserStake;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.user_stake',
        'app.users'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('UserStake') ? [] : ['className' => UserStakeTable::class];
        $this->UserStake = TableRegistry::getTableLocator()->get('UserStake', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->UserStake);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     */
    public function testInitialize()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test historyLoad method
     *
     * @return void
     */
    public function testHistoryLoad()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
