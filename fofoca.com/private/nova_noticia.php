<?php
require_once __DIR__ . '/verifica_login.php';
require_once __DIR__ . '/conexao.php';

$usuario = obter_usuario();
$erros = [];
$titulo = '';
$conteudo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $conteudo = trim($_POST['noticia'] ?? '');

    if ($titulo === '') {
        $erros[] = 'Informe o titulo da fofoca.';
    }

    if ($conteudo === '') {
        $erros[] = 'Informe o conteudo da fofoca.';
    }

    if (!$erros) {
        try {
            $imagem = processar_upload_imagem($_FILES['imagem'] ?? []);
        } catch (RuntimeException $e) {
            $erros[] = $e->getMessage();
        }
    }

    if (!$erros) {
        $stmt = $pdo->prepare(
            'INSERT INTO noticias (titulo, noticia, autor, imagem)
             VALUES (:titulo, :noticia, :autor, :imagem)'
        );
        $stmt->execute([
            'titulo' => $titulo,
            'noticia' => $conteudo,
            'autor' => obter_usuario_id(),
            'imagem' => $imagem ?? null,
        ]);

        definir_flash('sucesso', 'Fofoca publicada com sucesso.');
        redirecionar('private/dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Fofoca | Fofoca.com</title>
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
                <p class="eyebrow">Redacao de fofocas</p>
                <h1>Publique uma nova fofoca</h1>
                <p class="hero-text">Escreva a fofoca e acompanhe ao lado uma pre-visualizacao simples do card que sera exibido na capa do portal.</p>
            </div>
            <div class="dashboard-badge">
                <span class="dashboard-badge-number"><i class="fa-regular fa-newspaper"></i></span>
                <span class="dashboard-badge-text">rascunho em preparacao</span>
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

                <form class="form-card" action="nova_noticia.php" method="post" enctype="multipart/form-data">
                    <p class="eyebrow">Publicacao</p>
                    <h2>Informacoes da fofoca</h2>

                    <label for="titulo">Titulo</label>
                    <input id="titulo" name="titulo" type="text" placeholder="Digite o titulo da fofoca" value="<?= escapar($titulo); ?>">

                    <label for="noticia">Conteudo</label>
                    <textarea id="noticia" name="noticia" rows="10" placeholder="Escreva a fofoca"><?= escapar($conteudo); ?></textarea>

                    <label for="imagem">Imagem</label>
                    <input id="imagem" name="imagem" type="file" accept="image/*">

                    <button type="submit"><i class="fa-solid fa-upload"></i> Salvar fofoca</button>
                </form>
            </div>

            <aside class="preview-panel">
                <div class="panel-card">
                    <p class="eyebrow">Pre-visualizacao</p>
                    <h2>Card da capa do portal</h2>
                    <p class="hero-text">A capa destaca titulo, resumo e data da publicacao. O preview abaixo acompanha sua edicao em tempo real.</p>

                    <article class="preview-card">
                        <div class="preview-image-shell">
                            <img id="preview-image" class="preview-image" src="" alt="Pre-visualizacao da imagem da noticia" hidden>
                            <div id="preview-placeholder" class="preview-placeholder">
                                <i class="fa-regular fa-image"></i>
                                <span>Imagem da capa</span>
                            </div>
                        </div>

                        <div class="preview-card-body">
                            <p class="preview-kicker">Babado do momento</p>
                            <h3 id="preview-title">Seu titulo aparecera aqui</h3>
                            <p id="preview-excerpt" class="preview-excerpt">O resumo do card sera montado automaticamente com as primeiras linhas da fofoca.</p>
                            <div class="preview-meta">
                                <span><i class="fa-regular fa-user"></i> <?= escapar($usuario['nome'] ?? 'Autor'); ?></span>
                                <span><i class="fa-regular fa-clock"></i> Agora</span>
                            </div>
                            <a class="preview-link" href="javascript:void(0)">Ler fofoca completa</a>
                        </div>
                    </article>
                </div>
            </aside>
        </section>
    </main>

    <script>
        const titleInput = document.getElementById('titulo');
        const contentInput = document.getElementById('noticia');
        const imageInput = document.getElementById('imagem');
        const previewTitle = document.getElementById('preview-title');
        const previewExcerpt = document.getElementById('preview-excerpt');
        const previewImage = document.getElementById('preview-image');
        const previewPlaceholder = document.getElementById('preview-placeholder');

        const buildExcerpt = (value) => {
            const normalized = value.replace(/\s+/g, ' ').trim();
            if (!normalized) {
                return 'O resumo do card sera montado automaticamente com as primeiras linhas da fofoca.';
            }

            return normalized.length > 170 ? normalized.slice(0, 167) + '...' : normalized;
        };

        const syncPreview = () => {
            previewTitle.textContent = titleInput.value.trim() || 'Seu titulo aparecera aqui';
            previewExcerpt.textContent = buildExcerpt(contentInput.value);
        };

        imageInput.addEventListener('change', () => {
            const [file] = imageInput.files;

            if (!file) {
                previewImage.hidden = true;
                previewImage.src = '';
                previewPlaceholder.hidden = false;
                return;
            }

            previewImage.src = URL.createObjectURL(file);
            previewImage.hidden = false;
            previewPlaceholder.hidden = true;
        });

        titleInput.addEventListener('input', syncPreview);
        contentInput.addEventListener('input', syncPreview);
        syncPreview();
    </script>
    <?php
    $layoutArea = 'private';
    require __DIR__ . '/../backend/includes/footer.php';
    ?>
</body>
</html>
