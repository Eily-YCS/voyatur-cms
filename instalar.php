<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$success = '';
$error = '';

try {
    $userCount = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
} catch (Throwable $e) {
    $userCount = -1;
    $error = 'O banco ainda não foi preparado. Importe primeiro o arquivo database/install.sql no phpMyAdmin.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $userCount === 0) {
    if (!validate_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Sessão expirada. Atualize a página e tente novamente.';
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $error = 'Preencha um nome, um e-mail válido e uma senha com pelo menos 8 caracteres.';
        } else {
            try {
                $stmt = db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
                $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $success = 'Administrador criado com sucesso. Agora entre no painel.';
                $userCount = 1;
            } catch (PDOException $e) {
                $error = 'Não foi possível criar o administrador. Talvez esse e-mail já exista.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Instalação | Voyatur CMS</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="auth-body">
<main class="auth-card">
    <span class="brand-mark">V</span>
    <h1>Voyatur CMS</h1>
    <p class="muted">Crie o primeiro acesso administrativo.</p>

    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <?php if ($userCount === 0): ?>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <label>Nome<input name="name" required maxlength="120"></label>
            <label>E-mail<input type="email" name="email" required maxlength="190"></label>
            <label>Senha<input type="password" name="password" required minlength="8"></label>
            <button type="submit">Criar administrador</button>
        </form>
    <?php elseif ($userCount > 0): ?>
        <a class="button-link" href="admin/login.php">Ir para o login</a>
    <?php endif; ?>
</main>
</body>
</html>
