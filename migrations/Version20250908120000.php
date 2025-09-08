<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250908120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create product table for demo shop';
    }

    public function up(Schema $schema): void
    {
        // Create product table if it does not exist
        if ($schema->hasTable('product')) {
            return;
        }

        $table = $schema->createTable('product');
        $table->addColumn('id', 'integer', ['autoincrement' => true]);
        $table->setPrimaryKey(['id']);
        $table->addColumn('name', 'string', ['length' => 255]);
        $table->addColumn('description', 'text', ['notnull' => false]);
        $table->addColumn('price', 'decimal', ['precision' => 10, 'scale' => 2]);
        $table->addColumn('created_at', 'datetime');
    }

    public function down(Schema $schema): void
    {
        // Drop product table on rollback
        if ($schema->hasTable('product')) {
            $schema->dropTable('product');
        }
    }
}
