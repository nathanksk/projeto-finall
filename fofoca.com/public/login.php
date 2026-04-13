<?php
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/conexao.php';

if (usuario_logado()) {
    redirecionar('private/dashboard.php');
}

$flash = obter_flash();
$erro = null;
$email = '';

if (!$flash && isset($_GET['conta']) && $_GET['conta'] === 'excluida') {
    $flash = [
        'tipo' => 'sucesso',
        'mensagem' => 'Conta excluida com sucesso.',
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erro = 'Informe e-mail e senha para entrar.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, nome, email, senha
             FROM usuarios
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch();

        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            $erro = 'Credenciais invalidas.';
        } else {
            session_regenerate_id(true);
            definir_usuario_logado($usuario);
            definir_flash('sucesso', 'Login realizado com sucesso.');
            redirecionar('private/dashboard.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Fofoca.com</title>
    <link rel="stylesheet" href="../editorial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="editorial-page">
    <?php
    $layoutArea = 'public';
    $publicHeaderVariant = 'auth';
    $publicSecondaryLink = [
        'href' => 'cadastro.php',
        'label' => 'Cadastro',
        'icon' => 'fa-solid fa-user-plus',
    ];
    require __DIR__ . '/../backend/includes/header.php';
    ?>
    <main class="auth-shell">
        <section class="auth-panel">
            <div class="auth-intro">
                <p class="eyebrow">Acesso ao portal</p>
                <h1>Entrar no Fofoca.com</h1>
                <p class="hero-text">Entre com sua conta para publicar, editar e acompanhar o desempenho das fofocas do portal.</p>
                <div class="auth-benefits">
                    <span><i class="fa-solid fa-heart"></i> Acompanhe curtidas</span>
                    <span><i class="fa-solid fa-pen"></i> Gerencie suas fofocas</span>
                    <span><i class="fa-solid fa-ranking-star"></i> Veja o ranking</span>
                </div>
            </div>

            <div class="form-wrapper">
                <?php if ($flash): ?>
                    <div class="alert alert-success">
                        <p><?= escapar($flash['mensagem']); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($erro): ?>
                    <div class="alert alert-error">
                        <p><?= escapar($erro); ?></p>
                    </div>
                <?php endif; ?>

                <form class="form-card" action="login.php" method="post">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" placeholder="voce@exemplo.com" value="<?= escapar($email); ?>">

                    <label for="senha">Senha</label>
                    <input id="senha" name="senha" type="password" placeholder="Digite sua senha">

                    <button type="submit"><i class="fa-solid fa-right-to-bracket"></i> Entrar</button>
                    <a class="text-link" href="cadastro.php">Criar conta</a>
                </form>
            </div>
        </section>
    </main>
    <?php
    $layoutArea = 'public';
    require __DIR__ . '/../backend/includes/footer.php';
    ?>
</body>
</html>
