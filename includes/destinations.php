<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function destination_slug(string $value): string
{
    $value = trim(mb_strtolower($value, 'UTF-8'));
    $converted = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
    $value = $converted !== false ? $converted : $value;
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-');
}

function unique_destination_slug(string $title, ?int $ignoreId = null): string
{
    $base = destination_slug($title);
    $base = $base !== '' ? $base : 'destino';
    $slug = $base;
    $suffix = 2;

    while (true) {
        $sql = 'SELECT id FROM destinations WHERE slug = :slug';
        $params = ['slug' => $slug];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $statement = db()->prepare($sql . ' LIMIT 1');
        $statement->execute($params);

        if (!$statement->fetch()) {
            return $slug;
        }

        $slug = $base . '-' . $suffix;
        $suffix++;
    }
}

function all_destinations(bool $publishedOnly = false): array
{
    $sql = 'SELECT * FROM destinations';

    if ($publishedOnly) {
        $sql .= ' WHERE is_published = 1';
    }

    $sql .= ' ORDER BY sort_order ASC, created_at DESC, id DESC';
    return db()->query($sql)->fetchAll();
}

function featured_destinations(): array
{
    $statement = db()->query(
        'SELECT * FROM destinations
         WHERE is_published = 1 AND is_featured = 1
         ORDER BY sort_order ASC, created_at DESC, id DESC'
    );

    return $statement->fetchAll();
}

function destination_count(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM destinations')->fetchColumn();
}

function find_destination(int $id): ?array
{
    $statement = db()->prepare('SELECT * FROM destinations WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $id]);
    $destination = $statement->fetch();

    return $destination ?: null;
}

function save_destination(array $data, ?int $id = null): int
{
    $title = trim((string) ($data['title'] ?? ''));
    $slug = unique_destination_slug($title, $id);

    $payload = [
        'title' => $title,
        'slug' => $slug,
        'category' => trim((string) ($data['category'] ?? '')),
        'short_description' => trim((string) ($data['short_description'] ?? '')),
        'description' => trim((string) ($data['description'] ?? '')),
        'price' => trim((string) ($data['price'] ?? '')),
        'image' => trim((string) ($data['image'] ?? '')),
        'button_text' => trim((string) ($data['button_text'] ?? 'Solicitar orçamento')),
        'button_link' => trim((string) ($data['button_link'] ?? '')),
        'is_featured' => !empty($data['is_featured']) ? 1 : 0,
        'is_published' => !empty($data['is_published']) ? 1 : 0,
        'sort_order' => max(0, (int) ($data['sort_order'] ?? 0)),
    ];

    if ($id === null) {
        $statement = db()->prepare(
            'INSERT INTO destinations
                (title, slug, category, short_description, description, price, image, button_text, button_link, is_featured, is_published, sort_order)
             VALUES
                (:title, :slug, :category, :short_description, :description, :price, :image, :button_text, :button_link, :is_featured, :is_published, :sort_order)'
        );
        $statement->execute($payload);
        return (int) db()->lastInsertId();
    }

    $payload['id'] = $id;
    $statement = db()->prepare(
        'UPDATE destinations SET
            title = :title,
            slug = :slug,
            category = :category,
            short_description = :short_description,
            description = :description,
            price = :price,
            image = :image,
            button_text = :button_text,
            button_link = :button_link,
            is_featured = :is_featured,
            is_published = :is_published,
            sort_order = :sort_order
         WHERE id = :id'
    );
    $statement->execute($payload);

    return $id;
}

function delete_destination(int $id): void
{
    $statement = db()->prepare('DELETE FROM destinations WHERE id = :id');
    $statement->execute(['id' => $id]);
}

function store_destination_image(array $file): string
{
    $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

    if ($error === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Não foi possível enviar a imagem.');
    }

    if ((int) ($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('A imagem deve ter no máximo 5 MB.');
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Envie uma imagem JPG, PNG ou WEBP.');
    }

    $uploadDir = __DIR__ . '/../uploads/destinations';

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
        throw new RuntimeException('Não foi possível criar a pasta de imagens.');
    }

    $filename = date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
    $destination = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($tmpName, $destination)) {
        throw new RuntimeException('Não foi possível salvar a imagem enviada.');
    }

    return 'uploads/destinations/' . $filename;
}

function delete_uploaded_destination_image(string $path): void
{
    if (!str_starts_with($path, 'uploads/destinations/')) {
        return;
    }

    $fullPath = realpath(__DIR__ . '/../' . $path);
    $uploadDir = realpath(__DIR__ . '/../uploads/destinations');

    if ($fullPath && $uploadDir && str_starts_with($fullPath, $uploadDir) && is_file($fullPath)) {
        @unlink($fullPath);
    }
}
