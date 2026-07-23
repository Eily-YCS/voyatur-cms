<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/destinations.php';
$destinationCount = destination_count();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Voyatur CMS</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="dashboard-body">
<aside class="sidebar">
    <div class="sidebar-brand">VOYATUR <small>CMS</small></div>
    <nav>
        <a class="active" href="dashboard.php">Dashboard</a>
        <a href="settings.php">Editar site</a>
        <span class="disabled">Blog — próxima etapa</span>
        <a href="destinations.php">Destinos</a>
        <span class="disabled">Serviços — próxima etapa</span>
    </nav>
    <a class="logout" href="logout.php">Sair</a>
</aside>
<main class="dashboard-main">
    <header class="topbar">
        <div>
            <p class="eyebrow">Painel administrativo</p>
            <h1>Olá, <?= htmlspecialchars((string) $_SESSION['user_name']) ?>!</h1>
        </div>
        <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr((string) $_SESSION['user_name'], 0, 1))) ?></div>
    </header>

    <section class="welcome-card">
        <h2>O conteúdo do site está ganhando vida 🎉</h2>
        <p>Agora você também pode cadastrar, editar, organizar, publicar e excluir destinos pelo painel.</p>
    </section>

    <section class="stat-grid">
        <article><strong>1</strong><span>Administrador</span></article>
        <article><strong>0</strong><span>Artigos</span></article>
        <article><strong><?= $destinationCount ?></strong><span>Destinos</span></article>
    </section>
</main>
</body>
</html>
