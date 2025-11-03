<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\EventsVolunteersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\EventsVolunteersTable Test Case
 */
class EventsVolunteersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\EventsVolunteersTable
     */
    protected $EventsVolunteers;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.EventsVolunteers',
        'app.Events',
        'app.Volunteers',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('EventsVolunteers') ? [] : ['className' => EventsVolunteersTable::class];
        $this->EventsVolunteers = $this->getTableLocator()->get('EventsVolunteers', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->EventsVolunteers);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\EventsVolunteersTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\EventsVolunteersTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
