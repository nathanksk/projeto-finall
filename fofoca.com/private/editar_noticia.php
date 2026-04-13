<?php
require_once __DIR__ . '/verifica_login.php';
require_once __DIR__ . '/conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirecionar('private/dashboard.php');
}

$stmt = $pdo->prepare(
    'SELECT id, titulo, noticia, imagem, autor
     FROM noticias
     WHERE id = :id AND autor = :autor
     LIMIT 1'
);
$stmt->execute([
    'id' => $id,
    'autor' => obter_usuario_id(),
]);
$noticia = $stmt->fetch();

if (!$noticia) {
    definir_flash('erro', 'Voce nao pode editar esta fofoca.');
    redirecionar('private/dashboard.php');
}

$erros = [];
$titulo = $noticia['titulo'];
$conteudo = $noticia['noticia'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $conteudo = trim($_POST['noticia'] ?? '');
    $imagemAtual = $noticia['imagem'];

    if ($titulo === '') {
        $erros[] = 'Informe o titulo da fofoca.';
    }

    if ($conteudo === '') {
        $erros[] = 'Informe o conteudo da fofoca.';
    }

    if (!$erros) {
        try {
            $novaImagem = processar_upload_imagem($_FILES['imagem'] ?? []);
        } catch (RuntimeException $e) {
            $erros[] = $e->getMessage();
        }
    }

    if (!$erros) {
        $imagemFinal = $novaImagem ?? $imagemAtual;

        $stmt = $pdo->prepare(
            'UPDATE noticias
             SET titulo = :titulo, noticia = :noticia, imagem = :imagem
             WHERE id = :id AND autor = :autor'
        );
        $stmt->execute([
            'titulo' => $titulo,
            'noticia' => $conteudo,
            'imagem' => $imagemFinal,
            'id' => $id,
            'autor' => obter_usuario_id(),
        ]);

        definir_flash('sucesso', 'Fofoca atualizada com sucesso.');
        redirecionar('private/dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Fofoca | Fofoca.com</title>
    <link rel="stylesheet" href="../editorial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="editorial-page">
    <?php
    $layoutArea = 'private';
    $privateCurrentPage = 'nova_noticia';
    require __DIR__ . '/../backend/includes/header.php';
    ?>
    <main class="container page">
        <section class="dashboard-hero">
            <div>
                <p class="eyebrow">Edicao de fofoca</p>
                <h1>Editar fofoca</h1>
                <p class="hero-text">Atualize titulo, conteudo e imagem mantendo a fofoca alinhada com a apresentacao da capa do portal.</p>
            </div>
            <div class="dashboard-badge">
                <span class="dashboard-badge-number"><i class="fa-solid fa-pen-to-square"></i></span>
                <span class="dashboard-badge-text">fofoca em revisao</span>
            </div>
        </section>

        <section class="form-preview-layout">
            <div class="form-wrapper">
                <?php if ($erros): ?>
                    <div class="alert alert-error">
                        <?php foreach ($erros as $erro): ?>
                            <p><?= escapar($erro); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form class="form-card" action="editar_noticia.php?id=<?= (int) $id; ?>" method="post" enctype="multipart/form-data">
                    <p class="eyebrow">Edicao</p>
                    <h2>Informacoes da fofoca</h2>

                    <label for="titulo">Titulo</label>
                    <input id="titulo" name="titulo" type="text" value="<?= escapar($titulo); ?>">

                    <label for="noticia">Conteudo</label>
                    <textarea id="noticia" name="noticia" rows="8"><?= escapar($conteudo); ?></textarea>

                    <label for="imagem">Nova imagem</label>
                    <input id="imagem" name="imagem" type="file" accept="image/*">

                    <button type="submit"><i class="fa-solid fa-floppy-disk"></i> Salvar alteracoes</button>
                </form>
            </div>

            <aside class="preview-panel">
                <div class="panel-card">
                    <p class="eyebrow">Visao da materia</p>
                    <h2>Resumo da atualizacao</h2>
                    <article class="preview-card">
                        <div class="preview-image-shell">
                            <?php if (!empty($noticia['imagem'])): ?>
                                <img class="preview-image" src="../imagens/<?= escapar($noticia['imagem']); ?>" alt="Imagem atual da noticia">
                            <?php else: ?>
                                <div class="preview-placeholder">
                                    <i class="fa-regular fa-image"></i>
                                    <span>Sem imagem atual</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="preview-card-body">
                            <p class="preview-kicker">Fofoca em edicao</p>
                            <h3><?= escapar($titulo); ?></h3>
                            <p class="preview-excerpt"><?= escapar(resumir_texto($conteudo)); ?></p>
                        </div>
                    </article>
                </div>
            </aside>
        </section>
    </main>
    <?php
    $layoutArea = 'private';
    require __DIR__ . '/../backend/includes/footer.php';
    ?>
</body>
</html>
