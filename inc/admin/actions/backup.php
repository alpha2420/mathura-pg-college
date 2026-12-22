<?php

/** Action for the backup: one ZIP with the database and all uploaded files. */

declare(strict_types=1);

function send_backup(array $user): never
{
    // Backups that were not finished
    foreach (glob(DATA_DIR . '/backup-*') ?: [] as $old) {
        if (filemtime($old) < time() - 3600) {
            @unlink($old);
        }
    }

    $base = DATA_DIR . '/backup-' . bin2hex(random_bytes(12));
    db()->exec('VACUUM INTO ' . db()->quote("$base.sqlite"));
    $file = "$base.sqlite";
    $extension = 'sqlite';

    // Without the PHP extension "zip", only the database is sent.
    if (class_exists('ZipArchive')) {
        $file = "$base.zip";
        $extension = 'zip';
        $zip = new ZipArchive();
        $zip->open($file, ZipArchive::CREATE);
        $zip->addFile("$base.sqlite", 'data/' . basename(database_file()));
        foreach (glob(UPLOAD_DIR . '/*.*') ?: [] as $upload) {
            if (is_file($upload)) {
                $zip->addFile($upload, 'uploads/' . basename($upload));
            }
        }
        $zip->close();
    }

    log_activity($user['username'], 'Downloaded a backup');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="college-backup-' . date('Y-m-d') . '.' . $extension . '"');
    header('Content-Length: ' . filesize($file));
    readfile($file);
    @unlink("$base.sqlite");
    @unlink("$base.zip");
    exit;
}
