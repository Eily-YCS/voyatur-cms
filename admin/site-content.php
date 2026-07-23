<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings.php';
require_login();

$groups = [
    'Sobre' => [
        'about_eyebrow' => ['label' => 'Chamada pequena', 'type' => 'text'],
        'about_title' => ['label' => 'Título', 'type' => 'text'],
        'about_text_1' => ['label' => 'Primeiro parágrafo', 'type' => 'textarea'],
        'about_text_2' => ['label' => 'Segundo parágrafo', 'type' => 'textarea'],
        'about_item_1' => ['label' => 'Diferencial 1', 'type' => 'text'],
        'about_item_2' => ['label' => 'Diferencial 2', 'type' => 'text'],
        'about_item_3' => ['label' => 'Diferencial 3', 'type' => 'text'],
    ],
    'Destinos' => [
        'destinations_eyebrow' => ['label' => 'Chamada pequena', 'type' => 'text'],
        'destinations_title' => ['label' => 'Título da seção', 'type' => 'text'],
        'destinations_text' => ['label' => 'Texto da seção', 'type' => 'textarea'],
    ],
    'Serviços' => [
        'services_eyebrow' => ['label' => 'Chamada pequena', 'type' => 'text'],
        'services_title' => ['label' => 'Título da seção', 'type' => 'text'],
        'services_text' => ['label' => 'Texto da seção', 'type' => 'textarea'],
    ],
    'Como funciona' => [
        'steps_eyebrow' => ['label' => 'Chamada pequena', 'type' => 'text'],
        'steps_title' => ['label' => 'Título da seção', 'type' => 'text'],
        'steps_text' => ['label' => 'Texto introdutório', 'type' => 'textarea'],
        'step_1_title' => ['label' => 'Etapa 1 — título', 'type' => 'text'],
        'step_1_text' => ['label' => 'Etapa 1 — texto', 'type' => 'textarea'],
        'step_2_title' => ['label' => 'Etapa 2 — título', 'type' => 'text'],
        'step_2_text' => ['label' => 'Etapa 2 — texto', 'type' => 'textarea'],
        'step_3_title' => ['label' => 'Etapa 3 — título', 'type' => 'text'],
        'step_3_text' => ['label' => 'Etapa 3 — texto', 'type' => 'textarea'],
    ],
    'Social e chamada final' => [
        'social_eyebrow' => ['label' => 'Chamada do Instagram', 'type' => 'text'],
        'social_title' => ['label' => 'Título do Instagram', 'type' => 'text'],
        'social_text' => ['label' => 'Texto do Instagram', 'type' => 'textarea'],
        'lightwidget_url' => ['label' => 'URL do widget do Instagram', 'type' => 'url'],
        'cta_title' => ['label' => 'Título da chamada final', 'type' => 'text'],
        'cta_text' => ['label' => 'Texto da chamada final', 'type' => 'textarea'],
    ],
    'Rodapé e localização' => [
        'footer_title' => ['label' => 'Título do rodapé', 'type' => 'text'],
        'footer_text' => ['label' => 'Texto institucional do rodapé', 'type' => 'textarea'],
        'footer_button_text' => ['label' => 'Texto do botão do rodapé', 'type' => 'text'],
        'instagram_handle' => ['label' => 'Usuário do Instagram', 'type' => 'text'],
        'maps_embed_url' => ['label' => 'URL incorporada do Google Maps', 'type' => 'url'],
        'copyright_text' => ['label' => 'Texto após o nome e o ano', 'type' => 'text'],
    ],
];

$settings = all_settings();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } else {
        $values = [];
        foreach ($groups as $fields) {
            foreach ($fields as $key => $config) {
                $values[$key] = trim((string) ($_POST[$key] ?? ''));
            }
        }
        foreach (['lightwidget_url', 'maps_embed_url'] as $urlKey) {
            if ($values[$urlKey] !== '' && !str_starts_with($values[$urlKey], '//') && !filter_var($values[$urlKey], FILTER_VALIDATE_URL)) {
                $error = 'Confira os links informados. Eles devem começar com https://.';
                break;
            }
        }
        if ($error === '') {
            try {
                save_settings($values);
                $settings = all_settings();
                $success = 'Conteúdo institucional salvo com sucesso.';
            } catch (Throwable $e) {
                $error = 'Não foi possível salvar as alterações.';
            }
        }
    }
}

function content_value(array $settings, string $key): string
{
    return htmlspecialchars((string) ($settings[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Conteúdo do site | Voyatur CMS</title><link rel="stylesheet" href="../assets/css/admin.css"></head>
<body class="dashboard-body">
<aside class="sidebar"><div class="sidebar-brand">VOYATUR <small>CMS</small></div><nav>
<a href="dashboard.php">Dashboard</a><a href="settings.php">Banner e contatos</a><a class="active" href="site-content.php">Conteúdo do site</a><a href="menu-items.php">Menu</a><a href="destinations.php">Destinos</a><a href="services.php">Serviços</a><span class="disabled">Blog — próxima etapa</span>
</nav><a class="logout" href="logout.php">Sair</a></aside>
<main class="dashboard-main">
<header class="topbar"><div><p class="eyebrow">Página inicial</p><h1>Conteúdo institucional</h1></div><div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr((string) $_SESSION['user_name'],0,1))) ?></div></header>
<?php if ($error): ?><div class="alert error page-alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert success page-alert"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<form method="post" class="settings-form"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
<?php foreach ($groups as $title => $fields): ?><section class="settings-card"><div class="settings-heading"><p class="eyebrow">Editar seção</p><h2><?= htmlspecialchars($title) ?></h2></div><div class="form-grid">
<?php foreach ($fields as $key => $config): ?><label class="full"><?= htmlspecialchars($config['label']) ?>
<?php if ($config['type'] === 'textarea'): ?><textarea name="<?= htmlspecialchars($key) ?>" rows="4"><?= content_value($settings,$key) ?></textarea><?php else: ?><input type="<?= htmlspecialchars($config['type']) ?>" name="<?= htmlspecialchars($key) ?>" value="<?= content_value($settings,$key) ?>"><?php endif; ?>
</label><?php endforeach; ?></div></section><?php endforeach; ?>
<div class="form-actions"><a class="secondary-button" href="dashboard.php">Cancelar</a><button class="primary-button" type="submit">Salvar conteúdo</button></div></form>
</main></body></html>
