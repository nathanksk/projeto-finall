<?php
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/conexao.php';

if (usuario_logado()) {
    redirecionar('private/dashboard.php');
}

$erros = [];
$nome = '';
$email = '';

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

    if (mb_strlen($senha) < 6) {
        $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
    }

    if (!$erros) {
        $stmt = $pdo->prepare(
            'SELECT id
             FROM usuarios
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);

        if ($stmt->fetch()) {
            $erros[] = 'Ja existe uma conta com esse e-mail.';
        }
    }

    if (!$erros) {
        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (nome, email, senha)
             VALUES (:nome, :email, :senha)'
        );
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
        ]);

        definir_flash('sucesso', 'Conta criada com sucesso. Agora faca seu login.');
        redirecionar('public/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Fofoca.com</title>
    <link rel="stylesheet" href="../editorial.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="editorial-page">
    <?php
    $layoutArea = 'public';
    $publicHeaderVariant = 'auth';
    $publicSecondaryLink = [
        'href' => 'login.php',
        'label' => 'Login',
        'icon' => 'fa-solid fa-right-to-bracket',
    ];
    require __DIR__ . '/../backend/includes/header.php';
    ?>

    <main class="auth-shell">
        <section class="auth-panel">
            <div class="auth-intro">
                <p class="eyebrow">Entrada no portal</p>
                <h1>Criar conta</h1>
                <p class="hero-text">Crie sua conta para publicar fofocas, acompanhar curtidas e gerenciar suas noticias com simplicidade.</p>
                <div class="auth-benefits">
                    <span><i class="fa-solid fa-user-plus"></i> Cadastro rapido</span>
                    <span><i class="fa-solid fa-heart"></i> Curtidas por noticia</span>
                    <span><i class="fa-solid fa-eye"></i> Visualizacoes publicas</span>
                </div>
            </div>

            <div class="form-wrapper">
                <?php if ($erros): ?>
                    <div class="alert alert-error">
                        <?php foreach ($erros as $erro): ?>
                            <p><?= escapar($erro); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form class="form-card" action="" method="post">
                    <label for="nome">Nome completo</label>
                    <input id="nome" name="nome" type="text" placeholder="Seu nome" value="<?= escapar($nome); ?>">

                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" placeholder="voce@exemplo.com" value="<?= escapar($email); ?>">

                    <label for="senha">Senha</label>
                    <input id="senha" name="senha" type="password" placeholder="Crie uma senha">

                    <button type="submit"><i class="fa-solid fa-user-plus"></i> Cadastrar</button>
                    <a class="text-link" href="login.php">Ja tenho conta</a>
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
