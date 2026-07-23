<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/services.php';
require_login();
$id = filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT) ?: null;
$service = $id ? find_service((int)$id) : null;
if ($id && !$service) { http_response_code(404); exit('Serviço não encontrado.'); }
$data = $service ?: ['title'=>'','icon'=>'plane','description'=>'','link'=>'','sort_order'=>0,'is_published'=>1];
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 if (!validate_csrf($_POST['csrf_token'] ?? null)) $error='Sua sessão expirou. Atualize a página.';
 else {
  $data=['title'=>trim((string)($_POST['title']??'')),'icon'=>trim((string)($_POST['icon']??'circle')),'description'=>trim((string)($_POST['description']??'')),'link'=>trim((string)($_POST['link']??'')),'sort_order'=>max(0,(int)($_POST['sort_order']??0)),'is_published'=>isset($_POST['is_published'])?1:0];
  if ($data['title']==='' || $data['description']==='') $error='Preencha o nome e a descrição.';
  elseif ($data['link']!=='' && !filter_var($data['link'],FILTER_VALIDATE_URL)) $error='O link precisa começar com http:// ou https://.';
  else { save_service($data,$id?(int)$id:null); header('Location: services.php?success='.urlencode($id?'Serviço atualizado com sucesso.':'Serviço cadastrado com sucesso.')); exit; }
 }
}
function sv(array $d,string $k):string{return htmlspecialchars((string)($d[$k]??''),ENT_QUOTES,'UTF-8');}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Serviço | Voyatur CMS</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="dashboard-body">
<aside class="sidebar"><div class="sidebar-brand">VOYATUR <small>CMS</small></div><nav><a href="dashboard.php">Dashboard</a><a href="settings.php">Banner e contatos</a><a href="site-content.php">Conteúdo do site</a><a href="menu-items.php">Menu</a><a href="destinations.php">Destinos</a><a class="active" href="services.php">Serviços</a></nav><a class="logout" href="logout.php">Sair</a></aside>
<main class="dashboard-main"><header class="topbar"><div><p class="eyebrow">Serviços</p><h1><?= $id?'Editar serviço':'Novo serviço' ?></h1></div><div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr((string)$_SESSION['user_name'],0,1))) ?></div></header><?php if($error):?><div class="alert error page-alert"><?=htmlspecialchars($error)?></div><?php endif;?>
<form method="post" class="settings-form"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token())?>"><section class="settings-card"><div class="settings-heading"><p class="eyebrow">Card da página inicial</p><h2>Dados do serviço</h2><p>O ícone usa nomes da biblioteca Lucide, como plane, hotel, globe, ticket ou shield-check.</p></div><div class="form-grid"><label>Nome<input name="title" required maxlength="160" value="<?=sv($data,'title')?>"></label><label>Ícone Lucide<input name="icon" maxlength="80" value="<?=sv($data,'icon')?>"></label><label class="full">Descrição<textarea name="description" rows="4" required><?=sv($data,'description')?></textarea></label><label>Link opcional<input type="url" name="link" value="<?=sv($data,'link')?>"></label><label>Ordem<input type="number" min="0" name="sort_order" value="<?=(int)$data['sort_order']?>"></label></div><div class="check-grid"><label class="check-card"><input type="checkbox" name="is_published" value="1" <?=!empty($data['is_published'])?'checked':''?>><span><strong>Serviço publicado</strong><small>Desmarque para ocultar sem excluir.</small></span></label></div></section><div class="form-actions"><a class="secondary-button" href="services.php">Cancelar</a><button class="primary-button">Salvar serviço</button></div></form></main></body></html>
