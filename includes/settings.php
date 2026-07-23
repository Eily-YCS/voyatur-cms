<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/** @return array<string, string> */
function all_settings(): array
{
    $rows = db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
    $settings = [];

    foreach ($rows as $row) {
        $settings[(string) $row['setting_key']] = (string) ($row['setting_value'] ?? '');
    }

    return $settings;
}

function setting(string $key, string $default = ''): string
{
    static $cache = null;

    if (!is_array($cache)) {
        $cache = all_settings();
    }

    return $cache[$key] ?? $default;
}

/** @param array<string, string> $values */
function save_settings(array $values): void
{
    $sql = 'INSERT INTO settings (setting_key, setting_value)
            VALUES (:setting_key, :setting_value)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)';
    $stmt = db()->prepare($sql);

    db()->beginTransaction();

    try {
        foreach ($values as $key => $value) {
            $stmt->execute([
                'setting_key' => $key,
                'setting_value' => $value,
            ]);
        }

        db()->commit();
    } catch (Throwable $e) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        throw $e;
    }
}
