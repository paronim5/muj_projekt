<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260120210215 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pobocka ADD COLUMN jmeno_vedouciho VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__pobocka AS SELECT id_pobocka, cislo_popisne, ulice, mesto, kod_zeme FROM pobocka');
        $this->addSql('DROP TABLE pobocka');
        $this->addSql('CREATE TABLE pobocka (id_pobocka INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, cislo_popisne VARCHAR(50) NOT NULL, ulice VARCHAR(255) NOT NULL, mesto VARCHAR(255) NOT NULL, kod_zeme VARCHAR(10) NOT NULL)');
        $this->addSql('INSERT INTO pobocka (id_pobocka, cislo_popisne, ulice, mesto, kod_zeme) SELECT id_pobocka, cislo_popisne, ulice, mesto, kod_zeme FROM __temp__pobocka');
        $this->addSql('DROP TABLE __temp__pobocka');
    }
}
