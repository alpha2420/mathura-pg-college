<?php

/**
 * The database: one SQLite file inside /data. It is created on first use.
 */

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = open_db(database_file());
        migrate($pdo);
    }
    return $pdo;
}

/** Runs a query and returns the first row, or false. */
function one(string $sql, array $args = []): array|false
{
    $query = db()->prepare($sql);
    $query->execute($args);
    return $query->fetch();
}

/** Runs a query that changes something. */
function run(string $sql, array $args = []): void
{
    db()->prepare($sql)->execute($args);
}

/** Notes who changed what, for the History screen. Keeps the last 1000 entries. */
function log_activity(string $who, string $what): void
{
    run('INSERT INTO activity (at, who, what) VALUES (?, ?, ?)', [time(), $who, $what]);
    run('DELETE FROM activity WHERE id <= (SELECT MAX(id) FROM activity) - 1000');
}

function open_db(string $file): PDO
{
    return new PDO('sqlite:' . $file, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);
}

/**
 * Finds the database file, or makes a new one.
 * Its name is random, so it cannot be guessed on servers that ignore .htaccess.
 */
function database_file(): string
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0750, true);
    }

    $find = fn() => (glob(DATA_DIR . '/college-*.sqlite') ?: [null])[0];
    $file = $find();
    if ($file !== null) {
        return $file;
    }

    // Two visitors may arrive at the same moment. Only one of them creates the file.
    $lock = fopen(DATA_DIR . '/.lock', 'c');
    flock($lock, LOCK_EX);
    $file = $find();
    if ($file === null) {
        $file = DATA_DIR . '/college-' . bin2hex(random_bytes(12)) . '.sqlite';
        $new = open_db("$file.new");
        create_schema($new);
        migrate($new);
        $new = null;
        rename("$file.new", $file);
    }
    flock($lock, LOCK_UN);
    return $file;
}

/** The content a new database starts with. */
function starting_content(): array
{
    return json_decode((string) file_get_contents(ROOT . '/assets/data/site.json'), true);
}

function create_schema(PDO $db): void
{
    $db->exec("
        CREATE TABLE users (
            id INTEGER PRIMARY KEY,
            username TEXT UNIQUE NOT NULL,
            pass TEXT NOT NULL
        );
        CREATE TABLE attempts (
            ip TEXT NOT NULL,
            kind TEXT NOT NULL,
            at INTEGER NOT NULL
        );
        CREATE TABLE settings (
            k TEXT PRIMARY KEY,
            v TEXT NOT NULL
        );
        CREATE TABLE notices (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            body TEXT NOT NULL DEFAULT '',
            category TEXT NOT NULL,
            notice_date TEXT NOT NULL,
            last_date TEXT NOT NULL DEFAULT '',
            hide_after TEXT NOT NULL DEFAULT '',
            file TEXT NOT NULL DEFAULT '',
            link TEXT NOT NULL DEFAULT '',
            pinned INTEGER NOT NULL DEFAULT 0,
            published INTEGER NOT NULL DEFAULT 1,
            posted_at INTEGER NOT NULL,
            updated_at INTEGER NOT NULL
        );
        CREATE TABLE photos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            file TEXT NOT NULL,
            caption TEXT NOT NULL,
            sort INTEGER NOT NULL
        );
        CREATE TABLE messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT NOT NULL,
            subject TEXT NOT NULL,
            message TEXT NOT NULL,
            at INTEGER NOT NULL,
            seen INTEGER NOT NULL DEFAULT 0
        );
    ");

    $start = starting_content();

    $add_notice = $db->prepare('
        INSERT INTO notices (title, body, category, notice_date, last_date, file, link, pinned, posted_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ');
    foreach (array_reverse($start['notices']) as $notice) {
        $posted = strtotime($notice['date']);
        $add_notice->execute([
            $notice['title'], $notice['body'], $notice['category'], $notice['date'], $notice['last_date'],
            $notice['file'], $notice['link'], (int) $notice['pinned'], $posted, $posted,
        ]);
    }

    $add_photo = $db->prepare('INSERT INTO photos (file, caption, sort) VALUES (?, ?, ?)');
    foreach ($start['photos'] as $i => $photo) {
        $add_photo->execute([$photo['file'], $photo['caption'], $i]);
    }
}

/**
 * Brings an older database up to date. Nothing is ever removed.
 * PRAGMA user_version holds the number of the last step that was done.
 */
function migrate(PDO $db): void
{
    $version = fn() => (int) $db->query('PRAGMA user_version')->fetchColumn();
    if ($version() >= 1) {
        return;
    }

    $db->exec('BEGIN IMMEDIATE');
    try {
        if ($version() < 1) {
            migrate_to_1($db);
        }
        $db->exec('COMMIT');
    } catch (Throwable $e) {
        $db->exec('ROLLBACK');
        throw $e;
    }
}

/** Step 1: page text, documents, history and account roles. */
function migrate_to_1(PDO $db): void
{
    $db->exec("
        ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'admin';

        CREATE TABLE content (
            k TEXT PRIMARY KEY,
            v TEXT NOT NULL,
            at INTEGER NOT NULL,
            who TEXT NOT NULL
        );
        CREATE TABLE revisions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            k TEXT NOT NULL,
            v TEXT,
            at INTEGER NOT NULL,
            who TEXT NOT NULL
        );
        CREATE INDEX revisions_k ON revisions (k, id);
        CREATE TABLE documents (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            section TEXT NOT NULL,
            title TEXT NOT NULL,
            url TEXT NOT NULL,
            sort INTEGER NOT NULL,
            published INTEGER NOT NULL DEFAULT 1,
            at INTEGER NOT NULL
        );
        CREATE TABLE activity (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            at INTEGER NOT NULL,
            who TEXT NOT NULL,
            what TEXT NOT NULL
        );
    ");

    $add = $db->prepare('INSERT INTO documents (section, title, url, sort, at) VALUES (?, ?, ?, ?, ?)');
    foreach (starting_content()['documents'] ?? [] as $i => $document) {
        $add->execute([$document['section'], $document['title'], $document['url'], $i, time()]);
    }

    $db->exec('PRAGMA user_version = 1');
}
