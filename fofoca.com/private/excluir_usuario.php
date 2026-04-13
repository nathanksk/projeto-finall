<?php
require_once __DIR__ . '/verifica_login.php';
require_once __DIR__ . '/conexao.php';

$usuario = obter_usuario();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = :id');
    $stmt->execute(['id' => $usuario['id']]);

    encerrar_sessao();
    redirecionar('public/login.php?conta=excluida');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Conta | Fofoca.com</title>
    <link rel="stylesheet" href="../editorial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="editorial-page">
    <?php
    $layoutArea = 'private';
    $privateCurrentPage = 'perfil';
    require __DIR__ . '/../backend/includes/header.php';
    ?>

    <main class="container page">
        <section class="warning-shell">
            <section class="panel-card warning-card warning-hero">
                <p class="eyebrow">Conta</p>
                <h1>Excluir conta</h1>
                <p>
                    Tem certeza que deseja excluir a conta de <strong><?= escapar($usuario['nome']); ?></strong>?
                    Suas fofocas tambem serao removidas.
                </p>
                <form class="button-stack" action="excluir_usuario.php" method="post">
                    <button class="danger" type="submit"><i class="fa-solid fa-trash"></i> Confirmar exclusao</button>
                    <a class="link-button secondary" href="dashboard.php">Cancelar</a>
                </form>
            </section>

            <aside class="panel-card side-card">
                <p class="eyebrow">Atencao</p>
                <h2>Acao permanente</h2>
                <p>Depois da exclusao, o acesso a conta e o conteudo vinculado ao autor serao removidos do sistema.</p>
            </aside>
        </section>
    </main>
    <?php
    $layoutArea = 'private';
    require __DIR__ . '/../backend/includes/footer.php';
    ?>
</body>
</html>

