<?php
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/conexao.php';

$usuarioLogado = usuario_logado();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirecionar('public/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'curtir') {
    if (!$usuarioLogado) {
        definir_flash('erro', 'Faca login para curtir esta fofoca.');
        redirecionar('public/login.php');
    }

    $curtidaAtiva = alternar_curtida_noticia($pdo, (int) $id, (int) obter_usuario_id());
    definir_flash('sucesso', $curtidaAtiva ? 'Curtida registrada.' : 'Curtida removida.');
    redirecionar('public/noticia.php?id=' . (int) $id);
}

registrar_visualizacao_noticia($pdo, (int) $id);

$stmt = $pdo->prepare(
    'SELECT noticias.id, noticias.titulo, noticias.noticia, noticias.data, noticias.imagem, noticias.visualizacoes,
            usuarios.nome AS autor_nome,
            (SELECT COUNT(*) FROM curtidas_noticias WHERE curtidas_noticias.noticia_id = noticias.id) AS total_curtidas
     FROM noticias
     INNER JOIN usuarios ON usuarios.id = noticias.autor
     WHERE noticias.id = :id
     LIMIT 1'
);
$stmt->execute(['id' => $id]);
$noticia = $stmt->fetch();

if (!$noticia) {
    redirecionar('public/index.php');
}

$ranking = buscar_ranking_noticias($pdo, 4);
$curtidaAtiva = noticia_curtida_por_usuario($pdo, (int) $noticia['id'], obter_usuario_id());
$flash = obter_flash();
$flashClasse = ($flash && ($flash['tipo'] ?? '') === 'erro') ? 'alert-error' : 'alert-success';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar($noticia['titulo']); ?> | Fofoca.com</title>
    <link rel="stylesheet" href="../editorial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body.public-article{margin:0;background:#f3f5f8;color:#202124;font-family:Arial,Helvetica,sans-serif}
        body.public-article .container{width:min(1180px,calc(100% - 2rem));margin:0 auto}
        .portal-header{background:#fff;border-top:4px solid #f37021;border-bottom:1px solid #dbe2ea}
        .portal-header-top{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:1rem 0}
        .portal-brand{font-size:clamp(2rem,4vw,2.9rem);font-weight:900;letter-spacing:-.03em;color:#f37021;text-decoration:none}
        .portal-header-note{font-size:.8rem;text-transform:uppercase;letter-spacing:.14em;color:#6a7280;font-weight:700}
        .portal-header-navline{border-top:1px solid #eef2f6}
        .portal-nav{display:flex;gap:1rem;align-items:center;flex-wrap:wrap;padding:.85rem 0}
        .portal-nav a{color:#0b4ea2;text-decoration:none;font-size:.84rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700}
        .article-layout{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(280px,.75fr);gap:1.25rem;padding:1.2rem 0 2rem}
        .article-panel,.article-side{background:#fff;border:1px solid #dfe6ee;border-radius:10px;box-shadow:0 10px 28px rgba(15,23,42,.05)}
        .article-panel{overflow:hidden}
        .article-body{padding:1.35rem}
        .article-kicker{display:inline-flex;align-items:center;gap:.45rem;font-size:.76rem;text-transform:uppercase;letter-spacing:.08em;color:#f37021;font-weight:800}
        .article-body h1{margin:.55rem 0 .85rem;font-size:clamp(2rem,4vw,3.4rem);line-height:1.02}
        .article-lead{margin:0;color:#556070;line-height:1.7;font-size:1.03rem}
        .article-meta{display:flex;flex-wrap:wrap;gap:.75rem;margin:1rem 0;color:#697586;font-size:.84rem}
        .article-meta strong{color:#202124}
        .article-image{display:block;width:100%;max-height:420px;object-fit:cover;background:#e8ecf3;border-top:1px solid #e8edf3;border-bottom:1px solid #e8edf3}
        .article-content{padding:1.35rem;line-height:1.9;color:#333}
        .article-actions{display:flex;flex-wrap:wrap;gap:.75rem;padding:0 1.35rem 1.35rem}
        .action-button{display:inline-flex;align-items:center;gap:.45rem;padding:.82rem 1rem;border-radius:8px;border:1px solid #f37021;background:#f37021;color:#fff;text-decoration:none;font-weight:800;cursor:pointer}
        .action-button.alt{background:#fff;border-color:#d7dee7;color:#0b4ea2}
        .article-side{padding:1.2rem}
        .article-side h2{margin:.3rem 0 .85rem;font-size:1.3rem}
        .ranking-item{display:grid;grid-template-columns:34px 1fr;gap:.8rem;padding:.9rem 0;border-bottom:1px solid #edf1f5}
        .ranking-item:last-child{border-bottom:0}
        .ranking-pos{font-size:1.35rem;font-weight:900;color:#f37021}
        .ranking-item a{text-decoration:none;color:#202124;font-weight:800;line-height:1.35}
        .ranking-item p{margin:.3rem 0 0;color:#697586;font-size:.82rem}
        @media (max-width:900px){
            .portal-header-top{flex-direction:column;align-items:flex-start}
            .article-layout{grid-template-columns:1fr}
        }
    </style>
</head>
<body class="public-article">
<?php
$layoutArea = 'public';
$publicHeaderVariant = 'article';
require __DIR__ . '/../backend/includes/header.php';
?>
<main class="container">
    <section class="article-layout">
        <article class="article-panel">
            <div class="article-body">
                <?php if ($flash): ?>
                    <div class="alert <?= escapar($flashClasse); ?>"><p><?= escapar($flash['mensagem']); ?></p></div>
                <?php endif; ?>
                <span class="article-kicker"><i class="fa-solid fa-star"></i> Leitura principal</span>
                <h1><?= escapar($noticia['titulo']); ?></h1>
                <p class="article-lead">A fofoca completa com repercussao, comentarios do publico e tudo o que esta movimentando o universo das celebridades.</p>
                <div class="article-meta">
                    <span><strong>Por</strong> <?= escapar($noticia['autor_nome']); ?></span>
                    <span><?= escapar(formatar_data_br($noticia['data'])); ?></span>
                    <span><?= (int) $noticia['visualizacoes']; ?> views</span>
                    <span><?= (int) $noticia['total_curtidas']; ?> curtidas</span>
                </div>
            </div>

            <?php if (!empty($noticia['imagem'])): ?>
                <img class="article-image" src="../imagens/<?= escapar($noticia['imagem']); ?>" alt="Imagem da fofoca <?= escapar($noticia['titulo']); ?>">
            <?php endif; ?>

            <div class="article-content">
                <p><?= nl2br(escapar($noticia['noticia'])); ?></p>
            </div>

            <div class="article-actions">
                <form action="noticia.php?id=<?= (int) $noticia['id']; ?>" method="post">
                    <input type="hidden" name="acao" value="curtir">
                    <button class="action-button" type="submit">
                        <i class="fa<?= $curtidaAtiva ? 's' : 'r'; ?> fa-heart"></i>
                        <?= $curtidaAtiva ? 'Descurtir' : 'Curtir'; ?>
                    </button>
                </form>
                <a class="action-button alt" href="index.php">Voltar para capa</a>
            </div>
        </article>

        <aside class="article-side">
            <span class="article-kicker"><i class="fa-solid fa-ranking-star"></i> Ranking</span>
            <h2>Mais lidas agora</h2>
            <?php foreach ($ranking as $indice => $item): ?>
                <div class="ranking-item">
                    <div class="ranking-pos">#<?= $indice + 1; ?></div>
                    <div>
                        <a href="noticia.php?id=<?= (int) $item['id']; ?>"><?= escapar($item['titulo']); ?></a>
                        <p><?= (int) $item['visualizacoes']; ?> views - <?= (int) $item['total_curtidas']; ?> curtidas</p>
                    </div>
                </div>
            <?php endforeach; ?>
        </aside>
    </section>
</main>
<?php
$layoutArea = 'public';
require __DIR__ . '/../backend/includes/footer.php';
?>
</body>
</html>
