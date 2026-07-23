<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/menu.php';
require_login();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:null;
$item=$id?find_menu_item((int)$id):null;
if($id&&!$item){http_response_code(404);exit('Item não encontrado.');}
$data=$item?:['label'=>'','url'=>'#','target'=>'_self','sort_order'=>0,'is_visible'=>1];
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!validate_csrf($_POST['csrf_token']??null))$error='Sua sessão expirou. Atualize a página.';
 else{
  $data=['label'=>trim((string)($_POST['label']??'')),'url'=>trim((string)($_POST['url']??'')),'target'=>($_POST['target']??'_self')==='_blank'?'_blank':'_self','sort_order'=>max(0,(int)($_POST['sort_order']??0)),'is_visible'=>isset($_POST['is_visible'])?1:0];
  if($data['label']===''||$data['url']==='')$error='Preencha o nome e o link.';
  else{save_menu_item($data,$id?(int)$id:null);header('Location: menu-items.php?success='.urlencode($id?'Item atualizado com sucesso.':'Item cadastrado com sucesso.'));exit;}
 }
}
function mv(array $d,string $k):string{return htmlspecialchars((string)($d[$k]??''),ENT_QUOTES,'UTF-8');}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Item do menu | Voyatur CMS</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="dashboard-body"><aside class="sidebar"><div class="sidebar-brand">VOYATUR <small>CMS</small></div><nav><a href="dashboard.php">Dashboard</a><a href="settings.php">Banner e contatos</a><a href="site-content.php">Conteúdo do site</a><a class="active" href="menu-items.php">Menu</a><a href="destinations.php">Destinos</a><a href="services.php">Serviços</a></nav><a class="logout" href="logout.php">Sair</a></aside><main class="dashboard-main"><header class="topbar"><div><p class="eyebrow">Navegação</p><h1><?=$id?'Editar item':'Novo item'?></h1></div><div class="avatar"><?=htmlspecialchars(mb_strtoupper(mb_substr((string)$_SESSION['user_name'],0,1)))?></div></header><?php if($error):?><div class="alert error page-alert"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post" class="settings-form"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrf_token())?>"><section class="settings-card"><div class="settings-heading"><p class="eyebrow">Cabeçalho e rodapé</p><h2>Dados do item</h2></div><div class="form-grid"><label>Nome exibido<input name="label" maxlength="100" required value="<?=mv($data,'label')?>"></label><label>Link<input name="url" maxlength="255" required placeholder="#sobre ou https://..." value="<?=mv($data,'url')?>"></label><label>Abertura<select name="target"><option value="_self" <?=$data['target']==='_self'?'selected':''?>>Mesma aba</option><option value="_blank" <?=$data['target']==='_blank'?'selected':''?>>Nova aba</option></select></label><label>Ordem<input type="number" min="0" name="sort_order" value="<?=(int)$data['sort_order']?>"></label></div><div class="check-grid"><label class="check-card"><input type="checkbox" name="is_visible" value="1" <?=!empty($data['is_visible'])?'checked':''?>><span><strong>Item visível</strong><small>Desmarque para ocultar sem excluir.</small></span></label></div></section><div class="form-actions"><a class="secondary-button" href="menu-items.php">Cancelar</a><button class="primary-button">Salvar item</button></div></form></main></body></html>
