<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/services.php';
require_login();
$services = all_services();
$success = trim((string) ($_GET['success'] ?? ''));
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Serviços | Voyatur CMS</title><link rel="stylesheet" href="../assets/css/admin.css"></head>
<body class="dashboard-body"><aside class="sidebar"><div class="sidebar-brand">VOYATUR <small>CMS</small></div><nav><a href="dashboard.php">Dashboard</a><a href="settings.php">Banner e contatos</a><a href="site-content.php">Conteúdo do site</a><a href="menu-items.php">Menu</a><a href="destinations.php">Destinos</a><a class="active" href="services.php">Serviços</a><span class="disabled">Blog — próxima etapa</span></nav><a class="logout" href="logout.php">Sair</a></aside>
<main class="dashboard-main"><header class="topbar"><div><p class="eyebrow">Página inicial</p><h1>Serviços</h1></div><div class="topbar-actions"><a class="primary-button" href="service-form.php">Novo serviço</a><div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr((string)$_SESSION['user_name'],0,1))) ?></div></div></header>
<?php if ($success): ?><div class="alert success page-alert"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<section class="settings-card"><div class="settings-heading list-heading"><div><p class="eyebrow">Gerenciamento</p><h2>Serviços cadastrados</h2></div></div>
<?php if (!$services): ?><div class="empty-state"><h3>Nenhum serviço cadastrado</h3><a class="primary-button" href="service-form.php">Cadastrar serviço</a></div><?php else: ?><div class="table-wrap"><table class="admin-table"><thead><tr><th>Serviço</th><th>Ícone</th><th>Status</th><th>Ordem</th><th class="actions-column">Ações</th></tr></thead><tbody>
<?php foreach ($services as $service): ?><tr><td><strong><?= htmlspecialchars((string)$service['title']) ?></strong><br><small><?= htmlspecialchars((string)$service['description']) ?></small></td><td><?= htmlspecialchars((string)$service['icon']) ?></td><td><span class="status <?= $service['is_published'] ? 'published':'draft' ?>"><?= $service['is_published'] ? 'Publicado':'Oculto' ?></span></td><td><?= (int)$service['sort_order'] ?></td><td><div class="row-actions"><a href="service-form.php?id=<?= (int)$service['id'] ?>">Editar</a><form method="post" action="service-delete.php" onsubmit="return confirm('Excluir este serviço?');"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$service['id'] ?>"><button class="danger-link">Excluir</button></form></div></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section></main></body></html>
