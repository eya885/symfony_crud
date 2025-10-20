<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251003101109 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Table product déjà créée manuellement, migration vide pour Doctrine';
    }

    public function up(Schema $schema): void
    {
        // Rien à faire : la table product existe déjà
    }

    public function down(Schema $schema): void
    {
        // Ne rien supprimer
    }
}
