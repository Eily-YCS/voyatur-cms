<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/settings.php';
require_login();

$fields = [
    'site_name' => 'Nome da empresa',
    'hero_title' => 'Título principal do banner',
    'hero_subtitle' => 'Subtítulo do banner',
    'hero_button_text' => 'Texto do botão principal',
    'hero_button_link' => 'Link do botão principal',
    'instagram_url' => 'Link do Instagram',
    'whatsapp_number' => 'WhatsApp (somente números)',
    'contact_email' => 'E-mail de contato',
    'contact_phone' => 'Telefone exibido',
    'address' => 'Endereço',
    'viaje_com_elas_url' => 'Link do Viaje com Elas',
];

$settings = all_settings();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } else {
        $values = [];

        foreach ($fields as $key => $label) {
            $values[$key] = trim((string) ($_POST[$key] ?? ''));
        }

        if ($values['site_name'] === '' || $values['hero_title'] === '') {
            $error = 'Preencha pelo menos o nome da empresa e o título principal.';
        } elseif ($values['contact_email'] !== '' && !filter_var($values['contact_email'], FILTER_VALIDATE_EMAIL)) {
            $error = 'Digite um e-mail de contato válido.';
        } elseif ($values['hero_button_link'] !== '' && !filter_var($values['hero_button_link'], FILTER_VALIDATE_URL)) {
            $error = 'O link do botão principal precisa começar com http:// ou https://.';
        } elseif ($values['instagram_url'] !== '' && !filter_var($values['instagram_url'], FILTER_VALIDATE_URL)) {
            $error = 'O link do Instagram precisa começar com http:// ou https://.';
        } elseif ($values['viaje_com_elas_url'] !== '' && !filter_var($values['viaje_com_elas_url'], FILTER_VALIDATE_URL)) {
            $error = 'O link do Viaje com Elas precisa começar com http:// ou https://.';
        } else {
            $values['whatsapp_number'] = preg_replace('/\D+/', '', $values['whatsapp_number']) ?? '';

            try {
                save_settings($values);
                $settings = all_settings();
                $success = 'Alterações salvas com sucesso.';
            } catch (Throwable $e) {
                $error = 'Não foi possível salvar as alterações. Tente novamente.';
            }
        }
    }
}

function field_value(array $settings, string $key): string
{
    return htmlspecialchars((string) ($settings[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar site | Voyatur CMS</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="dashboard-body">
<aside class="sidebar">
    <div class="sidebar-brand">VOYATUR <small>CMS</small></div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a class="active" href="settings.php">Banner e contatos</a>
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
            <p class="eyebrow">Conteúdo institucional</p>
            <h1>Editar site</h1>
        </div>
        <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr((string) $_SESSION['user_name'], 0, 1))) ?></div>
    </header>

    <?php if ($error): ?><div class="alert error page-alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert success page-alert"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <form method="post" class="settings-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">

        <section class="settings-card">
            <div class="settings-heading">
                <p class="eyebrow">Identidade e banner</p>
                <h2>Informações principais</h2>
                <p>Esses dados aparecerão na página inicial da Voyatur.</p>
            </div>

            <div class="form-grid">
                <label class="full">Nome da empresa
                    <input name="site_name" maxlength="120" required value="<?= field_value($settings, 'site_name') ?>">
                </label>
                <label class="full">Título principal do banner
                    <input name="hero_title" maxlength="180" required value="<?= field_value($settings, 'hero_title') ?>">
                </label>
                <label class="full">Subtítulo do banner
                    <textarea name="hero_subtitle" rows="4" maxlength="500"><?= field_value($settings, 'hero_subtitle') ?></textarea>
                </label>
                <label>Texto do botão principal
                    <input name="hero_button_text" maxlength="80" value="<?= field_value($settings, 'hero_button_text') ?>">
                </label>
                <label>Link do botão principal
                    <input type="url" name="hero_button_link" placeholder="https://..." value="<?= field_value($settings, 'hero_button_link') ?>">
                </label>
            </div>
        </section>

        <section class="settings-card">
            <div class="settings-heading">
                <p class="eyebrow">Contato e redes</p>
                <h2>Links gerais</h2>
                <p>Ao alterar um dado aqui, ele poderá ser reutilizado em todo o site.</p>
            </div>

            <div class="form-grid">
                <label>Instagram
                    <input type="url" name="instagram_url" placeholder="https://instagram.com/..." value="<?= field_value($settings, 'instagram_url') ?>">
                </label>
                <label>WhatsApp
                    <input name="whatsapp_number" inputmode="numeric" placeholder="5534999999999" value="<?= field_value($settings, 'whatsapp_number') ?>">
                </label>
                <label>E-mail
                    <input type="email" name="contact_email" value="<?= field_value($settings, 'contact_email') ?>">
                </label>
                <label>Telefone exibido
                    <input name="contact_phone" maxlength="40" value="<?= field_value($settings, 'contact_phone') ?>">
                </label>
                <label class="full">Endereço
                    <textarea name="address" rows="3" maxlength="500"><?= field_value($settings, 'address') ?></textarea>
                </label>
                <label class="full">Viaje com Elas
                    <input type="url" name="viaje_com_elas_url" placeholder="https://viajecomelas.com.br" value="<?= field_value($settings, 'viaje_com_elas_url') ?>">
                </label>
            </div>
        </section>

        <div class="form-actions">
            <a class="secondary-button" href="dashboard.php">Cancelar</a>
            <button class="primary-button" type="submit">Salvar alterações</button>
        </div>
    </form>
</main>
</body>
</html>
