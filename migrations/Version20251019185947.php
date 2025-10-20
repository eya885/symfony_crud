<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251019185947 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Table author déjà créée manuellement, migration vide pour Doctrine';
    }

    public function up(Schema $schema): void
    {
        // Rien à faire : la table author existe déjà
    }

    public function down(Schema $schema): void
    {
        // Ne rien supprimer
    }
}
