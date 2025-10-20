<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251019191129 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table book avec la clé étrangère vers author';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE book (
            id INT AUTO_INCREMENT NOT NULL,
            author_id INT NOT NULL,
            title VARCHAR(50) DEFAULT NULL,
            publication_date DATETIME NOT NULL,
            published TINYINT(1) DEFAULT NULL,
            INDEX IDX_CBE5A331F675F31B (author_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('ALTER TABLE book ADD CONSTRAINT FK_CBE5A331F675F31B FOREIGN KEY (author_id) REFERENCES author (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_CBE5A331F675F31B');
        $this->addSql('DROP TABLE book');
    }
}
