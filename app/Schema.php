<?php
declare(strict_types=1);

final class Schema
{
    public static function ensure(PDO $pdo): void
    {
        $driver = Database::driver($pdo);

        if ($driver === 'sqlite') {
            self::createSqliteTables($pdo);
        } else {
            self::createMysqlTables($pdo);
        }
    }

    private static function createSqliteTables(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username VARCHAR(64) NOT NULL UNIQUE,
                email VARCHAR(120) NOT NULL UNIQUE,
                password_hash VARCHAR(256) NOT NULL,
                is_verified INTEGER NOT NULL DEFAULT 0,
                verification_code VARCHAR(12) NULL,
                score INTEGER NOT NULL DEFAULT 0,
                is_leader INTEGER NOT NULL DEFAULT 0,
                is_founder INTEGER NOT NULL DEFAULT 0,
                role VARCHAR(20) NOT NULL DEFAULT 'unregistered',
                failed_login_attempts INTEGER NOT NULL DEFAULT 0,
                is_suspended INTEGER NOT NULL DEFAULT 0,
                verification_code_expires_at DATETIME NULL,
                reset_token VARCHAR(64) NULL,
                reset_token_expires_at DATETIME NULL,
                totp_secret VARCHAR(64) NULL,
                two_factor_enabled INTEGER NOT NULL DEFAULT 0,
                assigned_team VARCHAR(20) NOT NULL DEFAULT 'unassigned',
                created_at DATETIME NOT NULL
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS labs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug VARCHAR(64) NOT NULL UNIQUE,
                title VARCHAR(128) NOT NULL,
                category VARCHAR(32) NOT NULL,
                sub_category VARCHAR(64) NULL,
                difficulty VARCHAR(32) NOT NULL DEFAULT 'Başlangıç',
                points INTEGER NOT NULL DEFAULT 100,
                time_limit_sec INTEGER NOT NULL DEFAULT 600,
                description TEXT NOT NULL,
                scenario TEXT NOT NULL,
                instructions TEXT NOT NULL,
                hint TEXT NULL,
                hint1 TEXT NULL,
                hint2 TEXT NULL,
                flag VARCHAR(128) NOT NULL,
                lab_type VARCHAR(32) NOT NULL DEFAULT 'standard',
                is_published INTEGER NOT NULL DEFAULT 1
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS user_lab_progress (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                lab_id INTEGER NOT NULL,
                is_completed INTEGER NOT NULL DEFAULT 0,
                is_first_blood INTEGER NOT NULL DEFAULT 0,
                hint1_unlocked INTEGER NOT NULL DEFAULT 0,
                hint2_unlocked INTEGER NOT NULL DEFAULT 0,
                earned_points INTEGER NOT NULL DEFAULT 0,
                solved_tasks TEXT NOT NULL DEFAULT '[]',
                completed_at DATETIME NULL,
                started_at DATETIME NULL,
                speed_bonus INTEGER NOT NULL DEFAULT 0,
                solve_time_sec INTEGER NOT NULL DEFAULT 0,
                attempts INTEGER NOT NULL DEFAULT 0,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (lab_id) REFERENCES labs(id) ON DELETE CASCADE
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS lab_writeups (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                lab_id INTEGER NOT NULL,
                title VARCHAR(150) NOT NULL,
                content TEXT NOT NULL,
                created_at DATETIME NOT NULL,
                upvotes INTEGER NOT NULL DEFAULT 0,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (lab_id) REFERENCES labs(id) ON DELETE CASCADE
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS cyber_events (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title VARCHAR(150) NOT NULL,
                description TEXT NOT NULL,
                event_type VARCHAR(32) NOT NULL DEFAULT 'CTF',
                location VARCHAR(120) NOT NULL DEFAULT 'NÖHÜ Siber Lab / Çevrimiçi',
                event_date DATETIME NOT NULL,
                end_date DATETIME NULL,
                external_link VARCHAR(255) NULL,
                organizer VARCHAR(100) NOT NULL DEFAULT 'NÖHÜ Siber Güvenlik Kulübü',
                created_at DATETIME NOT NULL
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS user_feedbacks (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NULL,
                sender_name VARCHAR(80) NOT NULL,
                sender_email VARCHAR(120) NULL,
                category VARCHAR(32) NOT NULL DEFAULT 'Genel',
                rating INTEGER NOT NULL DEFAULT 5,
                message TEXT NOT NULL,
                is_public INTEGER NOT NULL DEFAULT 1,
                created_at DATETIME NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            )
        ");
    }

    private static function createMysqlTables(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(64) NOT NULL,
                email VARCHAR(120) NOT NULL,
                password_hash VARCHAR(256) NOT NULL,
                is_verified TINYINT(1) NOT NULL DEFAULT 0,
                verification_code VARCHAR(12) NULL,
                score INT NOT NULL DEFAULT 0,
                is_leader TINYINT(1) NOT NULL DEFAULT 0,
                is_founder TINYINT(1) NOT NULL DEFAULT 0,
                role VARCHAR(20) NOT NULL DEFAULT 'unregistered',
                failed_login_attempts INT NOT NULL DEFAULT 0,
                is_suspended TINYINT(1) NOT NULL DEFAULT 0,
                verification_code_expires_at DATETIME NULL,
                reset_token VARCHAR(64) NULL,
                reset_token_expires_at DATETIME NULL,
                totp_secret VARCHAR(64) NULL,
                two_factor_enabled TINYINT(1) NOT NULL DEFAULT 0,
                assigned_team VARCHAR(20) NOT NULL DEFAULT 'unassigned',
                created_at DATETIME NOT NULL,
                UNIQUE KEY uq_users_username (username),
                UNIQUE KEY uq_users_email (email)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS labs (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                slug VARCHAR(64) NOT NULL,
                title VARCHAR(128) NOT NULL,
                category VARCHAR(32) NOT NULL,
                sub_category VARCHAR(64) NULL,
                difficulty VARCHAR(32) NOT NULL DEFAULT 'Başlangıç',
                points INT NOT NULL DEFAULT 100,
                time_limit_sec INT NOT NULL DEFAULT 600,
                description TEXT NOT NULL,
                scenario TEXT NOT NULL,
                instructions TEXT NOT NULL,
                hint TEXT NULL,
                hint1 TEXT NULL,
                hint2 TEXT NULL,
                flag VARCHAR(128) NOT NULL,
                lab_type VARCHAR(32) NOT NULL DEFAULT 'standard',
                is_published TINYINT(1) NOT NULL DEFAULT 1,
                UNIQUE KEY uq_labs_slug (slug)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS user_lab_progress (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id INT UNSIGNED NOT NULL,
                lab_id INT UNSIGNED NOT NULL,
                is_completed TINYINT(1) NOT NULL DEFAULT 0,
                is_first_blood TINYINT(1) NOT NULL DEFAULT 0,
                hint1_unlocked TINYINT(1) NOT NULL DEFAULT 0,
                hint2_unlocked TINYINT(1) NOT NULL DEFAULT 0,
                earned_points INT NOT NULL DEFAULT 0,
                solved_tasks TEXT NOT NULL,
                completed_at DATETIME NULL,
                started_at DATETIME NULL,
                speed_bonus INT NOT NULL DEFAULT 0,
                solve_time_sec INT NOT NULL DEFAULT 0,
                attempts INT NOT NULL DEFAULT 0,
                KEY idx_ulp_user (user_id),
                KEY idx_ulp_lab (lab_id),
                CONSTRAINT fk_ulp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                CONSTRAINT fk_ulp_lab FOREIGN KEY (lab_id) REFERENCES labs(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS lab_writeups (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id INT UNSIGNED NOT NULL,
                lab_id INT UNSIGNED NOT NULL,
                title VARCHAR(150) NOT NULL,
                content TEXT NOT NULL,
                created_at DATETIME NOT NULL,
                upvotes INT NOT NULL DEFAULT 0,
                KEY idx_lw_lab (lab_id),
                CONSTRAINT fk_lw_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                CONSTRAINT fk_lw_lab FOREIGN KEY (lab_id) REFERENCES labs(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS cyber_events (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(150) NOT NULL,
                description TEXT NOT NULL,
                event_type VARCHAR(32) NOT NULL DEFAULT 'CTF',
                location VARCHAR(120) NOT NULL DEFAULT 'NÖHÜ Siber Lab / Çevrimiçi',
                event_date DATETIME NOT NULL,
                end_date DATETIME NULL,
                external_link VARCHAR(255) NULL,
                organizer VARCHAR(100) NOT NULL DEFAULT 'NÖHÜ Siber Güvenlik Kulübü',
                created_at DATETIME NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS user_feedbacks (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id INT UNSIGNED NULL,
                sender_name VARCHAR(80) NOT NULL,
                sender_email VARCHAR(120) NULL,
                category VARCHAR(32) NOT NULL DEFAULT 'Genel',
                rating INT NOT NULL DEFAULT 5,
                message TEXT NOT NULL,
                is_public TINYINT(1) NOT NULL DEFAULT 1,
                created_at DATETIME NOT NULL,
                KEY idx_uf_user (user_id),
                CONSTRAINT fk_uf_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }
}
