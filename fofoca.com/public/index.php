<?php
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/conexao.php';

$usuarioLogado = usuario_logado();

$stmt = $pdo->query(
    'SELECT noticias.id, noticias.titulo, noticias.noticia, noticias.data, noticias.imagem, noticias.visualizacoes,
            usuarios.nome AS autor_nome,
            (SELECT COUNT(*) FROM curtidas_noticias WHERE curtidas_noticias.noticia_id = noticias.id) AS total_curtidas
     FROM noticias
     INNER JOIN usuarios ON usuarios.id = noticias.autor
     ORDER BY noticias.data DESC'
);
$noticias = $stmt->fetchAll();
$destaque = $noticias[0] ?? null;
$secundarias = array_slice($noticias, 1);
$ranking = buscar_ranking_noticias($pdo, 5);
$totalVisualizacoes = array_sum(array_map(static fn ($noticia) => (int) $noticia['visualizacoes'], $noticias));
$totalCurtidas = array_sum(array_map(static fn ($noticia) => (int) $noticia['total_curtidas'], $noticias));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fofoca.com</title>
    <link rel="stylesheet" href="../editorial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body.public-home{margin:0;background:#f3f5f8;color:#202124;font-family:Arial,Helvetica,sans-serif}
        body.public-home .container{width:min(1180px,calc(100% - 2rem));margin:0 auto}
        .portal-header{background:#fff;border-top:4px solid #f37021;border-bottom:1px solid #dbe2ea}
        .portal-header-top{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:1rem 0}
        .portal-brand{font-size:clamp(2rem,4vw,2.9rem);font-weight:900;letter-spacing:-.03em;color:#f37021;text-decoration:none}
        .portal-header-note{font-size:.8rem;text-transform:uppercase;letter-spacing:.14em;color:#6a7280;font-weight:700}
        .portal-header-navline{border-top:1px solid #eef2f6}
        .portal-nav{display:flex;gap:1rem;align-items:center;flex-wrap:wrap;padding:.85rem 0}
        .portal-nav a{color:#0b4ea2;text-decoration:none;font-size:.84rem;text-transform:uppercase;letter-spacing:.06em;font-weight:700}
        .top-strip{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem;padding:1rem 0}
        .top-strip-card{background:#fff;border:1px solid #dfe6ee;border-radius:10px;padding:1rem 1.1rem;box-shadow:0 8px 24px rgba(15,23,42,.05)}
        .top-strip-card span{display:block;font-size:.76rem;text-transform:uppercase;letter-spacing:.08em;color:#697586;font-weight:700}
        .top-strip-card strong{display:block;margin-top:.4rem;font-size:1.8rem;color:#f37021}
        .home-layout{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(280px,.75fr);gap:1.25rem;padding:0 0 1.25rem}
        .feature-story,.ranking-column,.story-list-card,.mini-story{background:#fff;border:1px solid #dfe6ee;border-radius:10px;box-shadow:0 10px 28px rgba(15,23,42,.05)}
        .feature-story{overflow:hidden}
        .feature-media{display:block;width:100%;height:340px;object-fit:cover;background:#e8ecf3}
        .feature-body{padding:1.3rem}
        .kicker{display:inline-flex;align-items:center;gap:.4rem;font-size:.76rem;text-transform:uppercase;letter-spacing:.08em;color:#f37021;font-weight:800}
        .feature-body h1{margin:.55rem 0 .8rem;font-size:clamp(2rem,4vw,3.3rem);line-height:1.02;font-family:Arial,Helvetica,sans-serif}
        .feature-body p{margin:0;color:#556070;line-height:1.7}
        .meta-row{display:flex;flex-wrap:wrap;gap:.75rem;margin-top:1rem;color:#697586;font-size:.84rem}
        .meta-row strong{color:#202124}
        .cta-row{display:flex;flex-wrap:wrap;gap:.75rem;margin-top:1.1rem}
        .cta-button{display:inline-flex;align-items:center;gap:.45rem;padding:.82rem 1rem;border-radius:8px;border:1px solid #f37021;background:#f37021;color:#fff;text-decoration:none;font-weight:800}
        .cta-button.alt{background:#fff;border-color:#d7dee7;color:#0b4ea2}
        .ranking-column{padding:1.2rem}
        .ranking-column h2,.story-list-header h2{margin:.3rem 0 .85rem;font-size:1.35rem}
        .ranking-item{display:grid;grid-template-columns:34px 1fr;gap:.8rem;padding:.9rem 0;border-bottom:1px solid #edf1f5}
        .ranking-item:last-child{border-bottom:0}
        .ranking-pos{font-size:1.35rem;font-weight:900;color:#f37021}
        .ranking-item a{text-decoration:none;color:#202124;font-weight:800;line-height:1.35}
        .ranking-item p{margin:.3rem 0 0;color:#697586;font-size:.82rem}
        .story-list-card{padding:1.2rem}
        .story-list-header{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding-bottom:.9rem;border-bottom:2px solid #0b4ea2;margin-bottom:1rem}
        .story-list-header p{margin:0;font-size:.76rem;text-transform:uppercase;letter-spacing:.08em;color:#697586;font-weight:700}
        .story-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem}
        .mini-story{overflow:hidden}
        .mini-story img{display:block;width:100%;height:180px;object-fit:cover;background:#e8ecf3}
        .mini-story-body{padding:1rem}
        .mini-story h3{margin:.45rem 0 .55rem;font-size:1.25rem;line-height:1.15}
        .mini-story p{margin:0;color:#556070;line-height:1.65}
        .mini-story .meta-row{margin-top:.85rem;font-size:.8rem}
        .empty-state{padding:2rem;text-align:center}
        @media (max-width: 900px){
            .top-strip,.home-layout,.story-grid{grid-template-columns:1fr}
            .portal-header-top{flex-direction:column;align-items:flex-start}
            .feature-media{height:240px}
        }
    </style>
</head>
<body class="public-home <?= $usuarioLogado ? 'logged-in' : 'guest-mode'; ?>">
<?php
$layoutArea = 'public';
$publicHeaderVariant = 'home';
require __DIR__ . '/../backend/includes/header.php';
?>
<main class="container">
    <section class="top-strip">
        <article class="top-strip-card">
            <span>Total de publicacoes</span>
            <strong><?= count($noticias); ?></strong>
        </article>
        <article class="top-strip-card">
            <span>Visualizacoes</span>
            <strong><?= $totalVisualizacoes; ?></strong>
        </article>
        <article class="top-strip-card">
            <span>Curtidas</span>
            <strong><?= $totalCurtidas; ?></strong>
        </article>
    </section>

    <section class="home-layout">
        <div>
            <?php if ($destaque): ?>
                <article class="feature-story">
                    <?php if (!empty($destaque['imagem'])): ?>
                        <img class="feature-media" src="../imagens/<?= escapar($destaque['imagem']); ?>" alt="Imagem da fofoca <?= escapar($destaque['titulo']); ?>">
                    <?php else: ?>
                        <div class="feature-media"></div>
                    <?php endif; ?>
                    <div class="feature-body">
                        <span class="kicker"><i class="fa-solid fa-bolt"></i> Destaque</span>
                        <h1><?= escapar($destaque['titulo']); ?></h1>
                        <p><?= escapar(resumir_texto($destaque['noticia'], 240)); ?></p>
                        <div class="meta-row">
                            <span><strong>Por</strong> <?= escapar($destaque['autor_nome']); ?></span>
                            <span><?= escapar(formatar_data_br($destaque['data'])); ?></span>
                            <span><?= (int) $destaque['visualizacoes']; ?> views</span>
                            <span><?= (int) $destaque['total_curtidas']; ?> curtidas</span>
                        </div>
                        <div class="cta-row">
                            <a class="cta-button" href="noticia.php?id=<?= (int) $destaque['id']; ?>">Ler agora</a>
                            <?php if (!$usuarioLogado): ?>
                                <a class="cta-button alt" href="cadastro.php">Criar conta</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php else: ?>
                <article class="feature-story empty-state">
                    <h1>Sem fofocas publicadas</h1>
                    <p>As proximas noticias vao aparecer aqui assim que forem cadastradas.</p>
                </article>
            <?php endif; ?>
        </div>

        <aside class="ranking-column">
            <span class="kicker"><i class="fa-solid fa-ranking-star"></i> Ranking</span>
            <h2>Mais lidas do momento</h2>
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

    <section class="story-list-card" id="ultimas">
        <div class="story-list-header">
            <div>
                <p>Atualizado agora</p>
                <h2>Ultimas fofocas</h2>
            </div>
            <?php if (!$usuarioLogado): ?>
                <a class="cta-button" href="login.php">Entrar no portal</a>
            <?php endif; ?>
        </div>

        <div class="story-grid">
            <?php foreach ($secundarias as $noticia): ?>
                <article class="mini-story">
                    <?php if (!empty($noticia['imagem'])): ?>
                        <img src="../imagens/<?= escapar($noticia['imagem']); ?>" alt="Imagem da fofoca <?= escapar($noticia['titulo']); ?>">
                    <?php endif; ?>
                    <div class="mini-story-body">
                        <span class="kicker">Babado</span>
                        <h3><?= escapar($noticia['titulo']); ?></h3>
                        <p><?= escapar(resumir_texto($noticia['noticia'], 130)); ?></p>
                        <div class="meta-row">
                            <span><?= escapar($noticia['autor_nome']); ?></span>
                            <span><?= (int) $noticia['visualizacoes']; ?> views</span>
                            <span><?= (int) $noticia['total_curtidas']; ?> curtidas</span>
                        </div>
                        <div class="cta-row">
                            <a class="cta-button" href="noticia.php?id=<?= (int) $noticia['id']; ?>">Abrir</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php
$layoutArea = 'public';
require __DIR__ . '/../backend/includes/footer.php';
?>
</body>
</html>
