<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260324152958 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE click_stats (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, clicked_at DATETIME NOT NULL, referer VARCHAR(2048) DEFAULT NULL, user_agent VARCHAR(512) DEFAULT NULL, country VARCHAR(100) DEFAULT NULL, ip_address VARCHAR(45) DEFAULT NULL, link_id INTEGER NOT NULL, CONSTRAINT FK_22C20706ADA40271 FOREIGN KEY (link_id) REFERENCES links (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_22C20706ADA40271 ON click_stats (link_id)');
        $this->addSql('CREATE TABLE links (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, original_url VARCHAR(2048) NOT NULL, short_code VARCHAR(10) NOT NULL, clicks INTEGER NOT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D182A11817D2FE0D ON links (short_code)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE click_stats');
        $this->addSql('DROP TABLE links');
    }
}
