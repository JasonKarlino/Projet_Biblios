<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261129013328 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE livre ADD langue_enum VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE livre DROP langue');
        $this->addSql('ALTER TABLE livre ALTER categorie SET NOT NULL');
        $this->addSql('ALTER TABLE livre ALTER poids DROP DEFAULT');
        $this->addSql('ALTER TABLE livre ALTER poids SET NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE livre ADD langue VARCHAR(255) DEFAULT \'Français\'');
        $this->addSql('ALTER TABLE livre DROP langue_enum');
        $this->addSql('ALTER TABLE livre ALTER categorie DROP NOT NULL');
        $this->addSql('ALTER TABLE livre ALTER poids SET DEFAULT 250');
        $this->addSql('ALTER TABLE livre ALTER poids DROP NOT NULL');
    }
}
