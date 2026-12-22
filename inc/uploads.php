<?php

/**
 * Files that the office uploads: checking, storing, shrinking and deleting.
 */

declare(strict_types=1);

/** A name that nobody can guess, such as uploads/2026-07-1a2b3c4d5e6f7a8b.pdf */
function new_upload_path(string $extension): string
{
    return 'uploads/' . date('Y-m') . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
}

/**
 * Stores the file of one form field.
 * Returns its path, or '' when no file was chosen. Throws a message for the user when it cannot be used.
 */
function store_upload(string $field, array $types): string
{
    $file = $_FILES[$field] ?? null;
    if (!$file || is_array($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    $too_big = in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);
    if ($too_big || $file['size'] > MAX_UPLOAD) {
        throw new RuntimeException('This file is too big. Choose one smaller than 15 MB.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('The file did not upload completely. Try again.');
    }

    // The type comes from the content of the file, not from its name.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime])) {
        $allowed = implode(', ', array_map('strtoupper', $types));
        throw new RuntimeException("This type of file cannot be used. Choose $allowed.");
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $path = new_upload_path($types[$mime]);
    if (!move_uploaded_file($file['tmp_name'], ROOT . '/' . $path)) {
        throw new RuntimeException(
            'The file could not be saved. Check that the "uploads" folder on the server is writable.'
        );
    }
    return $path;
}

/** Deletes a file, but only if it was uploaded here and nothing uses it any more. */
function remove_upload(string $path): void
{
    if (!preg_match('~^uploads/[A-Za-z0-9-]+\.[a-z]+$~', $path)) {
        return;
    }
    $used = one('
        SELECT (SELECT COUNT(*) FROM notices WHERE file = ?1)
             + (SELECT COUNT(*) FROM photos WHERE file = ?1)
             + (SELECT COUNT(*) FROM documents WHERE url = ?1)
             + (SELECT COUNT(*) FROM content WHERE instr(v, ?1))
             + (SELECT COUNT(*) FROM revisions WHERE instr(v, ?1)) AS n
    ', [$path]);
    if ((int) $used['n'] === 0) {
        @unlink(ROOT . '/' . $path);
    }
}

/**
 * Makes a large photo from a phone or camera smaller, so that pages open quickly.
 * Returns the path to use. When the photo cannot be changed, that is the same path.
 */
function shrink_photo(string $path, int $max = 2000): string
{
    $file = ROOT . '/' . $path;
    $size = $path === '' ? false : @getimagesize($file);
    if (!$size || !function_exists('imagewebp')) {
        return $path;
    }

    [$width, $height, $type] = $size;
    $turn = $type === IMAGETYPE_JPEG ? photo_rotation($file) : 0;
    if (max($width, $height) <= $max && filesize($file) < 700 * 1024 && $turn === 0) {
        return $path;
    }

    @ini_set('memory_limit', '512M');
    $memory = bytes_from_ini((string) ini_get('memory_limit'));
    if ($memory > 0 && $width * $height * 10 > $memory) {
        return $path;
    }

    $source = @imagecreatefromstring((string) file_get_contents($file));
    if (!$source) {
        return $path;
    }
    if (!imageistruecolor($source)) {
        imagepalettetotruecolor($source);
    }
    if ($turn !== 0) {
        $source = imagerotate($source, $turn, 0);
        $width = imagesx($source);
        $height = imagesy($source);
    }

    $scale = min(1, $max / max($width, $height));
    $new_width = max(1, (int) round($width * $scale));
    $new_height = max(1, (int) round($height * $scale));
    $small = imagecreatetruecolor($new_width, $new_height);
    imagealphablending($small, false);
    imagesavealpha($small, true);
    imagecopyresampled($small, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

    $new_path = new_upload_path('webp');
    if (!@imagewebp($small, ROOT . '/' . $new_path, 82)) {
        return $path;
    }
    @unlink($file);
    return $new_path;
}

/** Phones save photos sideways and add a note on how to turn them. Returns the angle. */
function photo_rotation(string $file): int
{
    if (!function_exists('exif_read_data')) {
        return 0;
    }
    $exif = @exif_read_data($file) ?: [];
    return [3 => 180, 6 => 270, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
}

/** Turns a php.ini size such as "128M" into bytes. */
function bytes_from_ini(string $value): int
{
    $units = ['k' => 1024, 'm' => 1024 ** 2, 'g' => 1024 ** 3];
    return (int) $value * ($units[strtolower(substr(trim($value), -1))] ?? 1);
}
