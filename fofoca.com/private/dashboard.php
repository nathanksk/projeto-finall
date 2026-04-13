<?php
require_once __DIR__ . '/verifica_login.php';
require_once __DIR__ . '/conexao.php';

$usuario = obter_usuario();
$flash = obter_flash();
$flashClasse = 'alert-success';

if ($flash && ($flash['tipo'] ?? '') === 'erro') {
    $flashClasse = 'alert-error';
}

$stmt = $pdo->prepare(
    'SELECT noticias.id, noticias.titulo, noticias.data, noticias.visualizacoes,
            (SELECT COUNT(*) FROM curtidas_noticias WHERE curtidas_noticias.noticia_id = noticias.id) AS total_curtidas
     FROM noticias
     WHERE autor = :autor
     ORDER BY data DESC'
);
$stmt->execute(['autor' => $usuario['id']]);
$minhasNoticias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Fofoca.com</title>
    <link rel="stylesheet" href="../editorial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="editorial-page">
    <?php
    $layoutArea = 'private';
    $privateCurrentPage = 'dashboard';
    require __DIR__ . '/../backend/includes/header.php';
    ?>

    <main class="container page">
        <section class="dashboard-hero">
            <div>
                <p class="eyebrow">Painel da redacao</p>
                <h1>Seu painel de fofocas</h1>
                <p class="hero-text">Gerencie suas noticias, acompanhe curtidas e veja o total de visualizacoes das suas publicacoes.</p>
            </div>
            <div class="dashboard-badge">
                <span class="dashboard-badge-number"><?= count($minhasNoticias); ?></span>
                <span class="dashboard-badge-text">fofocas publicadas</span>
            </div>
        </section>

        <section class="panel-grid">
            <article class="panel-card profile-panel">
                <p class="eyebrow">Conta</p>
                <h1><?= escapar($usuario['nome'] ?? 'Autor'); ?></h1>
                <?php if ($flash): ?>
                    <div class="alert <?= escapar($flashClasse); ?>">
                        <p><?= escapar($flash['mensagem']); ?></p>
                    </div>
                <?php endif; ?>

                <div class="profile-summary">
                    <div class="profile-avatar-fallback">
                        <?= escapar(strtoupper(substr($usuario['nome'] ?? 'A', 0, 1))); ?>
                    </div>
                    <div class="profile-meta">
                        <p><?= escapar($usuario['email'] ?? ''); ?></p>
                    </div>
                </div>

                <div class="editorial-note">
                    <p>Apenas usuarios logados podem publicar. Aqui voce pode acompanhar e administrar suas proprias fofocas.</p>
                </div>
            </article>

            <article class="panel-card actions-panel">
                <p class="eyebrow">Acoes rapidas</p>
                <h2>Atalhos do painel</h2>
                <div class="button-stack">
                    <a class="link-button" href="nova_noticia.php">Publicar fofoca</a>
                    <a class="link-button secondary" href="editar_usuario.php">Editar conta</a>
                    <a class="link-button danger" href="excluir_usuario.php">Excluir conta</a>
                </div>
            </article>

            <article class="panel-card panel-full">
                <p class="eyebrow">Minhas fofocas</p>
                <h2>Publicacoes recentes</h2>
                <?php if (!$minhasNoticias): ?>
                    <p>Voce ainda nao publicou nenhuma fofoca.</p>
                <?php else: ?>
                    <div class="dashboard-list">
                        <?php foreach ($minhasNoticias as $noticia): ?>
                            <div class="dashboard-item">
                                <div>
                                    <strong><?= escapar($noticia['titulo']); ?></strong>
                                    <p><?= escapar(formatar_data_br($noticia['data'])); ?> - <?= (int) $noticia['visualizacoes']; ?> views - <?= (int) $noticia['total_curtidas']; ?> curtidas</p>
                                </div>
                                <div class="button-stack">
                                    <a class="link-button secondary" href="../public/noticia.php?id=<?= (int) $noticia['id']; ?>">Ver</a>
                                    <a class="link-button" href="editar_noticia.php?id=<?= (int) $noticia['id']; ?>">Editar</a>
                                    <a class="link-button danger" href="excluir_noticia.php?id=<?= (int) $noticia['id']; ?>">Excluir</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </section>
    </main>
    <?php
    $layoutArea = 'private';
    require __DIR__ . '/../backend/includes/footer.php';
    ?>
</body>
</html>
