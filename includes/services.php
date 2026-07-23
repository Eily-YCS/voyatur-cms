<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/** @return array<int, array<string, mixed>> */
function all_services(bool $publishedOnly = false): array
{
    $sql = 'SELECT * FROM services';
    if ($publishedOnly) {
        $sql .= ' WHERE is_published = 1';
    }
    $sql .= ' ORDER BY sort_order ASC, id ASC';
    return db()->query($sql)->fetchAll();
}

function service_count(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM services')->fetchColumn();
}

/** @return array<string, mixed>|null */
function find_service(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM services WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** @param array<string, mixed> $data */
function save_service(array $data, ?int $id = null): int
{
    if ($id) {
        $sql = 'UPDATE services SET title=:title, icon=:icon, description=:description, link=:link, sort_order=:sort_order, is_published=:is_published WHERE id=:id';
    } else {
        $sql = 'INSERT INTO services (title, icon, description, link, sort_order, is_published) VALUES (:title, :icon, :description, :link, :sort_order, :is_published)';
    }
    $stmt = db()->prepare($sql);
    $params = [
        'title' => $data['title'],
        'icon' => $data['icon'],
        'description' => $data['description'],
        'link' => $data['link'],
        'sort_order' => $data['sort_order'],
        'is_published' => $data['is_published'],
    ];
    if ($id) {
        $params['id'] = $id;
    }
    $stmt->execute($params);
    return $id ?: (int) db()->lastInsertId();
}

function delete_service(int $id): void
{
    $stmt = db()->prepare('DELETE FROM services WHERE id = :id');
    $stmt->execute(['id' => $id]);
}
