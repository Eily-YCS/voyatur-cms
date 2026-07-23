<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/menu.php';
require_login();
$items=all_menu_items();
$success=trim((string)($_GET['success']??''));
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Menu | Voyatur CMS</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="dashboard-body">
<aside class="sidebar"><div class="sidebar-brand">VOYATUR <small>CMS</small></div><nav><a href="dashboard.php">Dashboard</a><a href="settings.php">Banner e contatos</a><a href="site-content.php">Conteúdo do site</a><a class="active" href="menu-items.php">Menu</a><a href="destinations.php">Destinos</a><a href="services.php">Serviços</a><span class="disabled">Blog — próxima etapa</span></nav><a class="logout" href="logout.php">Sair</a></aside>
<main class="dashboard-main"><header class="topbar"><div><p class="eyebrow">Cabeçalho e rodapé</p><h1>Menu do site</h1></div><div class="topbar-actions"><a class="primary-button" href="menu-item-form.php">Novo item</a><div class="avatar"><?=htmlspecialchars(mb_strtoupper(mb_substr((string)$_SESSION['user_name'],0,1)))?></div></div></header><?php if($success):?><div class="alert success page-alert"><?=htmlspecialchars($success)?></div><?php endif;?>
<section class="settings-card"><div class="settings-heading"><p class="eyebrow">Navegação</p><h2>Itens cadastrados</h2><p>Altere nomes, links, ordem, visibilidade e abertura em nova aba.</p></div><div class="table-wrap"><table class="admin-table"><thead><tr><th>Nome</th><th>Link</th><th>Nova aba</th><th>Status</th><th>Ordem</th><th class="actions-column">Ações</th></tr></thead><tbody>
<?php foreach($items as $item):?><tr><td><strong><?=htmlspecialchars((string)$item['label'])?></strong></td><td><code><?=htmlspecialchars((string)$item['url'])?></code></td><td><?=$item['target']==='_blank'?'Sim':'Não'?></td><td><span class="status <?=$item['is_visible']?'published':'draft'?>"><?=$item['is_visible']?'Visível':'Oculto'?></span></td><td><?=(int)$item['sort_order']?></td><td><div class="row-actions"><a href="menu-item-form.php?id=<?=(int)$item['id']?>">Editar</a><form method="post" action="menu-item-delete.php" onsubmit="return confirm('Excluir este item do menu?');"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token())?>"><input type="hidden" name="id" value="<?=(int)$item['id']?>"><button class="danger-link">Excluir</button></form></div></td></tr><?php endforeach;?></tbody></table></div></section></main></body></html>
