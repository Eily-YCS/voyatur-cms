<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/destinations.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validate_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Requisição inválida.');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$destination = $id ? find_destination((int) $id) : null;

if (!$destination) {
    header('Location: destinations.php?success=' . urlencode('O destino informado não existe mais.'));
    exit;
}

delete_destination((int) $id);
delete_uploaded_destination_image((string) $destination['image']);

header('Location: destinations.php?success=' . urlencode('Destino excluído com sucesso.'));
exit;
