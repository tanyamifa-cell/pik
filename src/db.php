<?php
declare(strict_types=1);

/**
 * Ленивое подключение к SQLite. Если база отсутствует — создаёт схему и
 * заполняет демо-данными.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!is_dir(STORAGE_DIR)) {
        mkdir(STORAGE_DIR, 0775, true);
    }

    $needsInit = !file_exists(DB_PATH) || filesize(DB_PATH) === 0;

    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');

    if ($needsInit) {
        create_schema($pdo);
        seed_database($pdo);
    }

    return $pdo;
}

/**
 * Полностью пересоздаёт демо-базу. Используется в scripts/seed.php.
 */
function reset_database(): void
{
    if (file_exists(DB_PATH)) {
        unlink(DB_PATH);
    }
    db();
}
