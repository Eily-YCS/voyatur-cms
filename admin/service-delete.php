<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/services.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validate_csrf($_POST['csrf_token'] ?? null)) { http_response_code(403); exit('Ação inválida.'); }
$id = filter_var($_POST['id'] ?? null,FILTER_VALIDATE_INT);
if ($id) delete_service((int)$id);
header('Location: services.php?success='.urlencode('Serviço excluído com sucesso.'));
