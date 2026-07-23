<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/destinations.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$destination = $id ? find_destination((int) $id) : null;

if ($id && !$destination) {
    http_response_code(404);
    exit('Destino não encontrado.');
}

$data = $destination ?: [
    'title' => '',
    'category' => '',
    'short_description' => '',
    'description' => '',
    'price' => '',
    'image' => '',
    'button_text' => 'Solicitar orçamento',
    'button_link' => '',
    'is_featured' => 1,
    'is_published' => 1,
    'sort_order' => 0,
];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Sua sessão expirou. Atualize a página e tente novamente.';
    } else {
        $data = [
            'title' => trim((string) ($_POST['title'] ?? '')),
            'category' => trim((string) ($_POST['category'] ?? '')),
            'short_description' => trim((string) ($_POST['short_description'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'image' => (string) ($destination['image'] ?? ''),
            'button_text' => trim((string) ($_POST['button_text'] ?? 'Solicitar orçamento')),
            'button_link' => trim((string) ($_POST['button_link'] ?? '')),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
            'sort_order' => max(0, (int) ($_POST['sort_order'] ?? 0)),
        ];

        if ($data['title'] === '' || $data['short_description'] === '') {
            $error = 'Preencha o nome e a descrição curta do destino.';
        } elseif ($data['button_link'] !== '' && !filter_var($data['button_link'], FILTER_VALIDATE_URL)) {
            $error = 'O link do botão precisa começar com http:// ou https://.';
        } else {
            $newImage = '';

            try {
                $newImage = store_destination_image($_FILES['image'] ?? []);

                if ($newImage !== '') {
                    $data['image'] = $newImage;
                }

                if ($data['image'] === '') {
                    throw new RuntimeException('Selecione uma imagem para o destino.');
                }

                save_destination($data, $id ? (int) $id : null);

                if ($newImage !== '' && $destination && !empty($destination['image'])) {
                    delete_uploaded_destination_image((string) $destination['image']);
                }

                header('Location: destinations.php?success=' . urlencode($id ? 'Destino atualizado com sucesso.' : 'Destino cadastrado com sucesso.'));
                exit;
            } catch (Throwable $e) {
                if ($newImage !== '') {
                    delete_uploaded_destination_image($newImage);
                }
                $error = $e instanceof RuntimeException ? $e->getMessage() : 'Não foi possível salvar o destino.';
            }
        }
    }
}

function form_value(array $data, string $key): string
{
    return htmlspecialchars((string) ($data[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id ? 'Editar' : 'Novo' ?> destino | Voyatur CMS</title>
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
            <p class="eyebrow">Destinos</p>
            <h1><?= $id ? 'Editar destino' : 'Novo destino' ?></h1>
        </div>
        <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr((string) $_SESSION['user_name'], 0, 1))) ?></div>
    </header>

    <?php if ($error): ?><div class="alert error page-alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="settings-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">

        <section class="settings-card">
            <div class="settings-heading">
                <p class="eyebrow">Informações principais</p>
                <h2>Conteúdo do destino</h2>
                <p>O nome, a categoria, a imagem e a descrição curta serão exibidos no carrossel da página inicial.</p>
            </div>

            <div class="form-grid">
                <label>Nome do destino
                    <input name="title" maxlength="180" required value="<?= form_value($data, 'title') ?>">
                </label>
                <label>Categoria
                    <input name="category" maxlength="100" placeholder="Ex.: Brasil, Internacional, Ecoturismo" value="<?= form_value($data, 'category') ?>">
                </label>
                <label class="full">Descrição curta
                    <textarea name="short_description" rows="3" maxlength="500" required><?= form_value($data, 'short_description') ?></textarea>
                </label>
                <label class="full">Descrição completa <span class="optional">(preparada para a futura página individual)</span>
                    <textarea name="description" rows="7"><?= form_value($data, 'description') ?></textarea>
                </label>
                <label>Preço ou chamada
                    <input name="price" maxlength="100" placeholder="Ex.: A partir de R$ 2.990" value="<?= form_value($data, 'price') ?>">
                </label>
                <label>Ordem de exibição
                    <input type="number" min="0" name="sort_order" value="<?= (int) ($data['sort_order'] ?? 0) ?>">
                </label>
            </div>
        </section>

        <section class="settings-card">
            <div class="settings-heading">
                <p class="eyebrow">Imagem e ação</p>
                <h2>Apresentação</h2>
                <p>Use imagens horizontais ou verticais de boa qualidade, com no máximo 5 MB.</p>
            </div>

            <?php if (!empty($data['image'])): ?>
                <div class="image-preview"><img src="../<?= form_value($data, 'image') ?>" alt="Imagem atual"><span>Imagem atual</span></div>
            <?php endif; ?>

            <div class="form-grid">
                <label class="full">Imagem <?= $id ? '(selecione apenas para substituir)' : '' ?>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" <?= $id ? '' : 'required' ?>>
                </label>
                <label>Texto do botão
                    <input name="button_text" maxlength="100" value="<?= form_value($data, 'button_text') ?>">
                </label>
                <label>Link do botão
                    <input type="url" name="button_link" placeholder="https://..." value="<?= form_value($data, 'button_link') ?>">
                </label>
            </div>

            <div class="check-grid">
                <label class="check-card"><input type="checkbox" name="is_featured" value="1" <?= !empty($data['is_featured']) ? 'checked' : '' ?>><span><strong>Destacar na página inicial</strong><small>Inclui o destino no carrossel principal.</small></span></label>
                <label class="check-card"><input type="checkbox" name="is_published" value="1" <?= !empty($data['is_published']) ? 'checked' : '' ?>><span><strong>Destino publicado</strong><small>Desmarque para ocultar sem excluir.</small></span></label>
            </div>
        </section>

        <div class="form-actions">
            <a class="secondary-button" href="destinations.php">Cancelar</a>
            <button class="primary-button" type="submit">Salvar destino</button>
        </div>
    </form>
</main>
</body>
</html>
