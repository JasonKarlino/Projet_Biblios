<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261125234921 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE livre DROP CONSTRAINT fk_ac634f99fb88e14f');
        $this->addSql('DROP INDEX idx_ac634f99fb88e14f');
        $this->addSql('ALTER TABLE livre RENAME COLUMN utilisateur_id TO created_by_id');
        $this->addSql('ALTER TABLE livre ADD CONSTRAINT FK_AC634F99B03A8386 FOREIGN KEY (created_by_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_AC634F99B03A8386 ON livre (created_by_id)');
        $this->addSql('ALTER TABLE utilisateur DROP CONSTRAINT fk_1d1c63b337d925cb');
        $this->addSql('DROP INDEX idx_1d1c63b337d925cb');
        $this->addSql('ALTER TABLE utilisateur DROP livre_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE livre DROP CONSTRAINT FK_AC634F99B03A8386');
        $this->addSql('DROP INDEX IDX_AC634F99B03A8386');
        $this->addSql('ALTER TABLE livre RENAME COLUMN created_by_id TO utilisateur_id');
        $this->addSql('ALTER TABLE livre ADD CONSTRAINT fk_ac634f99fb88e14f FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_ac634f99fb88e14f ON livre (utilisateur_id)');
        $this->addSql('ALTER TABLE utilisateur ADD livre_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE utilisateur ADD CONSTRAINT fk_1d1c63b337d925cb FOREIGN KEY (livre_id) REFERENCES livre (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_1d1c63b337d925cb ON utilisateur (livre_id)');
    }
}
