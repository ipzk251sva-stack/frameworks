<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240616120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create countries table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE countries (
            id INT AUTO_INCREMENT NOT NULL, 
            name VARCHAR(255) NOT NULL UNIQUE, 
            code VARCHAR(3) NOT NULL UNIQUE, 
            capital VARCHAR(255) NOT NULL, 
            population INT DEFAULT NULL, 
            created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', 
            updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', 
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE countries');
    }
}
