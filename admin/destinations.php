<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/destinations.php';
require_login();

$destinations = all_destinations();
$success = isset($_GET['success']) ? trim((string) $_GET['success']) : '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Destinos | Voyatur CMS</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="dashboard-body">
<aside class="sidebar">
    <div class="sidebar-brand">VOYATUR <small>CMS</small></div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="settings.php">Banner e contatos</a>
        <a href="site-content.php">Conteúdo do site</a>
        <a href="menu-items.php">Menu</a>
        <a class="active" href="destinations.php">Destinos</a>
        <a href="services.php">Serviços</a>
        <span class="disabled">Blog — próxima etapa</span>
    </nav>
    <a class="logout" href="logout.php">Sair</a>
</aside>
<main class="dashboard-main">
    <header class="topbar">
        <div>
            <p class="eyebrow">Conteúdo da página inicial</p>
            <h1>Destinos</h1>
        </div>
        <div class="topbar-actions">
            <a class="primary-button" href="destination-form.php">Novo destino</a>
            <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr((string) $_SESSION['user_name'], 0, 1))) ?></div>
        </div>
    </header>

    <?php if ($success !== ''): ?>
        <div class="alert success page-alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <section class="settings-card">
        <div class="settings-heading list-heading">
            <div>
                <p class="eyebrow">Gerenciamento</p>
                <h2><?= count($destinations) ?> destino(s) cadastrado(s)</h2>
                <p>Os destinos publicados e marcados como destaque aparecem no carrossel da página inicial.</p>
            </div>
        </div>

        <?php if (!$destinations): ?>
            <div class="empty-state">
                <h3>Nenhum destino cadastrado</h3>
                <p>Cadastre o primeiro destino para exibi-lo no site.</p>
                <a class="primary-button" href="destination-form.php">Cadastrar destino</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                    <tr>
                        <th>Destino</th>
                        <th>Status</th>
                        <th>Destaque</th>
                        <th>Ordem</th>
                        <th class="actions-column">Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($destinations as $destination): ?>
                        <tr>
                            <td>
                                <div class="destination-cell">
                                    <img src="../<?= htmlspecialchars((string) $destination['image']) ?>" alt="">
                                    <div>
                                        <strong><?= htmlspecialchars((string) $destination['title']) ?></strong>
                                        <span><?= htmlspecialchars((string) $destination['category']) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status <?= $destination['is_published'] ? 'published' : 'draft' ?>"><?= $destination['is_published'] ? 'Publicado' : 'Oculto' ?></span></td>
                            <td><?= $destination['is_featured'] ? 'Sim' : 'Não' ?></td>
                            <td><?= (int) $destination['sort_order'] ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="destination-form.php?id=<?= (int) $destination['id'] ?>">Editar</a>
                                    <form method="post" action="destination-delete.php" onsubmit="return confirm('Excluir este destino? Esta ação não poderá ser desfeita.');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $destination['id'] ?>">
                                        <button class="danger-link" type="submit">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
