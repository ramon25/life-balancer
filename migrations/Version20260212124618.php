<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260212124618 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE daily_reflection (id INT AUTO_INCREMENT NOT NULL, date DATE NOT NULL, energy_level INT NOT NULL, balance_ratings JSON NOT NULL, highlight LONGTEXT DEFAULT NULL, gratitude LONGTEXT DEFAULT NULL, sandra_note LONGTEXT DEFAULT NULL, ai_summary LONGTEXT DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, UNIQUE INDEX UNIQ_CD2CE4D1AA9E377A (date), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE entry (id INT AUTO_INCREMENT NOT NULL, life_area VARCHAR(255) NOT NULL, type VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, source VARCHAR(255) NOT NULL, priority VARCHAR(255) DEFAULT NULL, due_date DATETIME DEFAULT NULL, completed_at DATETIME DEFAULT NULL, tags JSON DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE important_date (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, date DATE NOT NULL, life_area VARCHAR(255) NOT NULL, is_recurring_yearly TINYINT NOT NULL, reminder_days_before INT NOT NULL, notes LONGTEXT DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE nora_milestone (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, date DATE NOT NULL, category VARCHAR(100) DEFAULT NULL, media JSON DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE nudge (id INT AUTO_INCREMENT NOT NULL, life_area VARCHAR(255) NOT NULL, type VARCHAR(255) NOT NULL, message LONGTEXT NOT NULL, priority VARCHAR(255) NOT NULL, trigger_reason VARCHAR(500) DEFAULT NULL, delivered_at DATETIME DEFAULT NULL, acknowledged_at DATETIME DEFAULT NULL, snoozed_until DATETIME DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sandra_memory (id INT AUTO_INCREMENT NOT NULL, category VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, mentioned_at DATETIME DEFAULT NULL, reminder_date DATE DEFAULT NULL, is_recurring TINYINT NOT NULL, recurrence_rule VARCHAR(255) DEFAULT NULL, last_acted_on DATETIME DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, settings JSON DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE weekly_report (id INT AUTO_INCREMENT NOT NULL, week_number INT NOT NULL, year INT NOT NULL, area_scores JSON NOT NULL, ai_analysis LONGTEXT DEFAULT NULL, highlights JSON DEFAULT NULL, improvement_areas JSON DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, UNIQUE INDEX unique_week_year (week_number, year), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE daily_reflection');
        $this->addSql('DROP TABLE entry');
        $this->addSql('DROP TABLE important_date');
        $this->addSql('DROP TABLE nora_milestone');
        $this->addSql('DROP TABLE nudge');
        $this->addSql('DROP TABLE sandra_memory');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE weekly_report');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
