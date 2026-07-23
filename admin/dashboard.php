<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/destinations.php';
require_once __DIR__ . '/../includes/services.php';
require_once __DIR__ . '/../includes/menu.php';
$destinationCount = destination_count();
$serviceCount = service_count();
$menuCount = count(all_menu_items());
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
        <a href="settings.php">Banner e contatos</a>
        <a href="site-content.php">Conteúdo do site</a>
        <a href="menu-items.php">Menu</a>
        <a href="destinations.php">Destinos</a>
        <a href="services.php">Serviços</a>
        <span class="disabled">Blog — próxima etapa</span>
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
        <h2>O site da Voyatur está cada vez mais administrável 🎉</h2>
        <p>Edite os textos institucionais, organize o menu, gerencie serviços e mantenha os destinos atualizados.</p>
    </section>

    <section class="stat-grid">
        <article><strong><?= $destinationCount ?></strong><span>Destinos</span></article>
        <article><strong><?= $serviceCount ?></strong><span>Serviços</span></article>
        <article><strong><?= $menuCount ?></strong><span>Itens de menu</span></article>
    </section>
</main>
</body>
</html>
