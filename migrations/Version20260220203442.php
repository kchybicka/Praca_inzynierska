<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260220203442 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE CzasTrwania (id INT AUTO_INCREMENT NOT NULL, poczatek_zdarzenia DATETIME NOT NULL, koniec_zdarzenia DATETIME DEFAULT NULL, ID_zdarzenia INT NOT NULL, INDEX IDX_395A721AD1CF6862 (ID_zdarzenia), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE Hydrant (id INT AUTO_INCREMENT NOT NULL, szerokosc_geograficzna NUMERIC(10, 7) NOT NULL, dlugosc_geograficzna NUMERIC(10, 7) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE Rozmieszczenie_strazakow (ID_Czasu_trwania INT NOT NULL, ID_Strazaka INT NOT NULL, INDEX IDX_42A457ADECC526 (ID_Czasu_trwania), INDEX IDX_42A457AD2C254F9C (ID_Strazaka), PRIMARY KEY (ID_Czasu_trwania, ID_Strazaka)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE Strazak (id INT AUTO_INCREMENT NOT NULL, dostepnosc TINYINT NOT NULL, ostatniaAktualizacjaDostepnosci DATETIME DEFAULT NULL, ID_uzytkownika INT NOT NULL, UNIQUE INDEX UNIQ_E08A4FFAC294440 (ID_uzytkownika), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE Uzytkownik (id INT AUTO_INCREMENT NOT NULL, imie VARCHAR(100) NOT NULL, nazwisko VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, haslo VARCHAR(255) NOT NULL, rola VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_D1AD1B86E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE Zdarzenie (id INT AUTO_INCREMENT NOT NULL, typ_zdarzenia VARCHAR(100) NOT NULL, data DATETIME NOT NULL, szerokosc_geograficzna NUMERIC(10, 7) NOT NULL, dlugosc_geograficzna NUMERIC(10, 7) NOT NULL, status VARCHAR(50) NOT NULL, adres VARCHAR(255) DEFAULT NULL, opis LONGTEXT DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE CzasTrwania ADD CONSTRAINT FK_395A721AD1CF6862 FOREIGN KEY (ID_zdarzenia) REFERENCES Zdarzenie (id)');
        $this->addSql('ALTER TABLE Rozmieszczenie_strazakow ADD CONSTRAINT FK_42A457ADECC526 FOREIGN KEY (ID_Czasu_trwania) REFERENCES CzasTrwania (id)');
        $this->addSql('ALTER TABLE Rozmieszczenie_strazakow ADD CONSTRAINT FK_42A457AD2C254F9C FOREIGN KEY (ID_Strazaka) REFERENCES Strazak (id)');
        $this->addSql('ALTER TABLE Strazak ADD CONSTRAINT FK_E08A4FFAC294440 FOREIGN KEY (ID_uzytkownika) REFERENCES Uzytkownik (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE CzasTrwania DROP FOREIGN KEY FK_395A721AD1CF6862');
        $this->addSql('ALTER TABLE Rozmieszczenie_strazakow DROP FOREIGN KEY FK_42A457ADECC526');
        $this->addSql('ALTER TABLE Rozmieszczenie_strazakow DROP FOREIGN KEY FK_42A457AD2C254F9C');
        $this->addSql('ALTER TABLE Strazak DROP FOREIGN KEY FK_E08A4FFAC294440');
        $this->addSql('DROP TABLE CzasTrwania');
        $this->addSql('DROP TABLE Hydrant');
        $this->addSql('DROP TABLE Rozmieszczenie_strazakow');
        $this->addSql('DROP TABLE Strazak');
        $this->addSql('DROP TABLE Uzytkownik');
        $this->addSql('DROP TABLE Zdarzenie');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
