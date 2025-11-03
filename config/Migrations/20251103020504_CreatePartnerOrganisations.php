<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreatePartnerOrganisations extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/4/en/migrations.html#the-change-method
     *
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('partner_organisations');
        $table->addColumn('business_name', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('business_address', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('contact_full_name', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('contact_email', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('contact_phone', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('industry', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('help_with', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addIndex([
            'industry',
        
            ], [
            'name' => 'BY_INDUSTRY',
            'unique' => false,
        ]);
        $table->addIndex([
            'help_with',
        
            ], [
            'name' => 'BY_HELP_WITH',
            'unique' => false,
        ]);
        $table->create();
    }
}
