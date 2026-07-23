<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/** @return array<int, array<string, mixed>> */
function all_menu_items(bool $visibleOnly = false): array
{
    $sql = 'SELECT * FROM menu_items';
    if ($visibleOnly) {
        $sql .= ' WHERE is_visible = 1';
    }
    $sql .= ' ORDER BY sort_order ASC, id ASC';
    return db()->query($sql)->fetchAll();
}

/** @return array<string, mixed>|null */
function find_menu_item(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM menu_items WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** @param array<string, mixed> $data */
function save_menu_item(array $data, ?int $id = null): int
{
    $sql = $id
        ? 'UPDATE menu_items SET label=:label, url=:url, target=:target, sort_order=:sort_order, is_visible=:is_visible WHERE id=:id'
        : 'INSERT INTO menu_items (label, url, target, sort_order, is_visible) VALUES (:label, :url, :target, :sort_order, :is_visible)';
    $stmt = db()->prepare($sql);
    $params = [
        'label' => $data['label'],
        'url' => $data['url'],
        'target' => $data['target'],
        'sort_order' => $data['sort_order'],
        'is_visible' => $data['is_visible'],
    ];
    if ($id) {
        $params['id'] = $id;
    }
    $stmt->execute($params);
    return $id ?: (int) db()->lastInsertId();
}

function delete_menu_item(int $id): void
{
    $stmt = db()->prepare('DELETE FROM menu_items WHERE id = :id');
    $stmt->execute(['id' => $id]);
}
