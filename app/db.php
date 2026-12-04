<?php
declare(strict_types=1);

/**
 * Database access. MySQL on Hostinger; SQLite works too (handy for local testing).
 * All SQL here is portable between the two.
 */
final class DB
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo) {
            return self::$pdo;
        }
        global $CONFIG;
        $db = $CONFIG['db'] ?? [];
        if (($db['driver'] ?? 'mysql') === 'sqlite') {
            $path = $db['path'] ?? (ROOT . '/data/site.sqlite');
            self::$pdo = new PDO('sqlite:' . $path);
        } else {
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $db['host'] ?? 'localhost', (int)($db['port'] ?? 3306), $db['name'] ?? '');
            self::$pdo = new PDO($dsn, $db['user'] ?? '', $db['pass'] ?? '');
        }
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return self::$pdo;
    }

    public static function isSqlite(): bool
    {
        return self::pdo()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
    }

    public static function run(string $sql, array $args = []): PDOStatement
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($args);
        return $st;
    }

    public static function all(string $sql, array $args = []): array
    {
        return self::run($sql, $args)->fetchAll();
    }

    public static function one(string $sql, array $args = []): ?array
    {
        $r = self::run($sql, $args)->fetch();
        return $r === false ? null : $r;
    }

    public static function createTables(): void
    {
        $sqlite = self::isSqlite();
        $auto = $sqlite ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';
        $text = $sqlite ? 'TEXT' : 'MEDIUMTEXT';
        $tail = $sqlite ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

        self::pdo()->exec("CREATE TABLE IF NOT EXISTS content (
            owner VARCHAR(80) NOT NULL,
            fkey VARCHAR(80) NOT NULL,
            lang VARCHAR(2) NOT NULL,
            value $text,
            locked TINYINT NOT NULL DEFAULT 0,
            src_hash VARCHAR(32) NOT NULL DEFAULT '',
            updated_at INT NOT NULL DEFAULT 0,
            PRIMARY KEY (owner, fkey, lang)
        )$tail");

        self::pdo()->exec("CREATE TABLE IF NOT EXISTS items (
            id $auto,
            collection VARCHAR(40) NOT NULL,
            sort INT NOT NULL DEFAULT 0,
            active TINYINT NOT NULL DEFAULT 1,
            created_at INT NOT NULL DEFAULT 0
        )$tail");

        self::pdo()->exec("CREATE TABLE IF NOT EXISTS users (
            id $auto,
            username VARCHAR(60) NOT NULL UNIQUE,
            pass_hash VARCHAR(255) NOT NULL
        )$tail");
    }
}
