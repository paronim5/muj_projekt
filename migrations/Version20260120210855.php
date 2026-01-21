<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260120210855 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE product (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, price DOUBLE PRECISION NOT NULL, description CLOB DEFAULT NULL, in_stock BOOLEAN NOT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE TABLE produkt (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nazev VARCHAR(255) NOT NULL, cena DOUBLE PRECISION NOT NULL, popis CLOB DEFAULT NULL, skladem BOOLEAN NOT NULL, kategorie CLOB NOT NULL)');
        $this->addSql('CREATE TABLE sklad (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nazev VARCHAR(255) NOT NULL, adresa VARCHAR(255) NOT NULL, kapacita INTEGER NOT NULL, aktivni BOOLEAN NOT NULL, poznamka CLOB DEFAULT NULL)');
        $this->addSql('CREATE TABLE warehouse (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, location VARCHAR(255) NOT NULL, capacity INTEGER NOT NULL, manager VARCHAR(255) NOT NULL, is_open BOOLEAN NOT NULL, open_date DATE NOT NULL)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE product');
        $this->addSql('DROP TABLE produkt');
        $this->addSql('DROP TABLE sklad');
        $this->addSql('DROP TABLE warehouse');
    }
}
