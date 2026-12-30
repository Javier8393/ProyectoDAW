<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261230132008 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Esquema inicial de transporte, turnos y asignaciones para SQLite';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE furgoneta (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nombre_furgoneta VARCHAR(255) NOT NULL, marca VARCHAR(255) NOT NULL, matricula VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE pasajero (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, furgoneta_m_id INTEGER DEFAULT NULL, furgoneta_t_id INTEGER DEFAULT NULL, nombre_pasajero VARCHAR(255) NOT NULL, apellidos_pasajero VARCHAR(255) NOT NULL, telefono_pasajero VARCHAR(255) NOT NULL, direccion_pasajero VARCHAR(255) NOT NULL, movilidad_pasajero VARCHAR(255) NOT NULL, ruta_m VARCHAR(255) DEFAULT NULL, horario_m TIME DEFAULT NULL, ruta_t VARCHAR(255) DEFAULT NULL, horario_t TIME DEFAULT NULL, CONSTRAINT FK_17D4512BAE27062A FOREIGN KEY (furgoneta_m_id) REFERENCES furgoneta (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_17D4512B83361E3F FOREIGN KEY (furgoneta_t_id) REFERENCES furgoneta (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_17D4512BAE27062A ON pasajero (furgoneta_m_id)');
        $this->addSql('CREATE INDEX IDX_17D4512B83361E3F ON pasajero (furgoneta_t_id)');
        $this->addSql('CREATE TABLE trabajador (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, furgoneta_id INTEGER DEFAULT NULL, usuario VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, rol VARCHAR(255) NOT NULL, nombre_trabajador VARCHAR(255) NOT NULL, apellidos_trabajador VARCHAR(255) NOT NULL, telefono_trabajador VARCHAR(255) NOT NULL, CONSTRAINT FK_42157CDF65C299F3 FOREIGN KEY (furgoneta_id) REFERENCES furgoneta (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_42157CDF2265B05D ON trabajador (usuario)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_42157CDF65C299F3 ON trabajador (furgoneta_id)');
        // Doctrine lee estos comentarios de tipo hasta LF, también en Windows.
        $this->addSql(
            'CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, '
            .'body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, '
            ."created_at DATETIME NOT NULL --(DC2Type:datetime_immutable)\n"
            .", available_at DATETIME NOT NULL --(DC2Type:datetime_immutable)\n"
            .", delivered_at DATETIME DEFAULT NULL --(DC2Type:datetime_immutable)\n)"
        );
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE pasajero');
        $this->addSql('DROP TABLE trabajador');
        $this->addSql('DROP TABLE furgoneta');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
