<?php
require_once __DIR__ . '/verifica_login.php';
require_once __DIR__ . '/conexao.php';

$usuario = obter_usuario();
$erros = [];
$nome = $usuario['nome'];
$email = $usuario['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome === '') {
        $erros[] = 'Informe seu nome completo.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail valido.';
    }

    if ($senha !== '' && mb_strlen($senha) < 6) {
        $erros[] = 'A nova senha deve ter pelo menos 6 caracteres.';
    }

    if (!$erros) {
        $stmt = $pdo->prepare(
            'SELECT id
             FROM usuarios
             WHERE email = :email AND id <> :id
             LIMIT 1'
        );
        $stmt->execute([
            'email' => $email,
            'id' => $usuario['id'],
        ]);

        if ($stmt->fetch()) {
            $erros[] = 'Ja existe outro usuario com esse e-mail.';
        }
    }

    if (!$erros) {
        if ($senha !== '') {
            $stmt = $pdo->prepare(
                'UPDATE usuarios
                 SET nome = :nome, email = :email, senha = :senha
                 WHERE id = :id'
            );
            $stmt->execute([
                'nome' => $nome,
                'email' => $email,
                'senha' => password_hash($senha, PASSWORD_DEFAULT),
                'id' => $usuario['id'],
            ]);
        } else {
            $stmt = $pdo->prepare(
                'UPDATE usuarios
                 SET nome = :nome, email = :email
                 WHERE id = :id'
            );
            $stmt->execute([
                'nome' => $nome,
                'email' => $email,
                'id' => $usuario['id'],
            ]);
        }

        definir_usuario_logado([
            'id' => $usuario['id'],
            'nome' => $nome,
            'email' => $email,
        ]);

        definir_flash('sucesso', 'Conta atualizada com sucesso.');
        redirecionar('private/dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Conta | Fofoca.com</title>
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
        <section class="dashboard-hero">
            <div>
                <p class="eyebrow">Conta do usuario</p>
                <h1>Editar conta</h1>
                <p class="hero-text">Atualize seus dados basicos de acesso para continuar publicando fofocas no portal.</p>
            </div>
            <div class="dashboard-badge">
                <span class="dashboard-badge-number"><i class="fa-solid fa-user-pen"></i></span>
                <span class="dashboard-badge-text">conta em revisao</span>
            </div>
        </section>

        <section class="form-preview-layout single-column-layout">
            <div class="form-wrapper">
                <?php if ($erros): ?>
                    <div class="alert alert-error">
                        <?php foreach ($erros as $erro): ?>
                            <p><?= escapar($erro); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form class="form-card" action="editar_usuario.php" method="post">
                    <p class="eyebrow">Conta</p>
                    <h2>Informacoes do usuario</h2>

                    <label for="nome">Nome completo</label>
                    <input id="nome" name="nome" type="text" placeholder="Seu nome" value="<?= escapar($nome); ?>">

                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" placeholder="voce@exemplo.com" value="<?= escapar($email); ?>">

                    <label for="senha">Nova senha</label>
                    <input id="senha" name="senha" type="password" placeholder="Opcional">

                    <button type="submit"><i class="fa-solid fa-floppy-disk"></i> Salvar alteracoes</button>
                </form>
            </div>
        </section>
    </main>
    <?php
    $layoutArea = 'private';
    require __DIR__ . '/../backend/includes/footer.php';
    ?>
</body>
</html>
