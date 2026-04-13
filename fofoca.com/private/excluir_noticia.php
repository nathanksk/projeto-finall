<?php
require_once __DIR__ . '/verifica_login.php';
require_once __DIR__ . '/conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirecionar('private/dashboard.php');
}

$stmt = $pdo->prepare(
    'SELECT id, titulo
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
    definir_flash('erro', 'Voce nao pode excluir esta fofoca.');
    redirecionar('private/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM noticias WHERE id = :id AND autor = :autor');
    $stmt->execute([
        'id' => $id,
        'autor' => obter_usuario_id(),
    ]);

    definir_flash('sucesso', 'Fofoca excluida com sucesso.');
    redirecionar('private/dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Fofoca | Fofoca.com</title>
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
        <section class="panel-card warning-card">
            <p class="eyebrow">Remocao</p>
            <h1>Excluir fofoca</h1>
            <p>Tem certeza que deseja excluir a fofoca <strong><?= escapar($noticia['titulo']); ?></strong>?</p>
            <form class="button-stack" action="excluir_noticia.php?id=<?= (int) $id; ?>" method="post">
                <button class="danger" type="submit">Confirmar exclusao</button>
                <a class="link-button secondary" href="dashboard.php">Cancelar</a>
            </form>
        </section>
    </main>
    <?php
    $layoutArea = 'private';
    require __DIR__ . '/../backend/includes/footer.php';
    ?>
</body>
</html>
