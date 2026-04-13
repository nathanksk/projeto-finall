<?php
$usuarioLogado = $usuarioLogado ?? false;
?>
<footer class="site-footer public-footer">
    <div class="container site-footer-inner portal-footer-inner">
        <div class="portal-footer-branding">
            <p class="site-footer-brand">Fofoca.com</p>
            <p class="site-footer-note">Portal de entretenimento com rumores, bastidores e as noticias mais comentadas do dia.</p>
        </div>
        <nav class="site-footer-nav portal-footer-nav">
            <a href="index.php">Inicio</a>
            <a href="index.php#ultimas">Ultimas</a>
            <?php if ($usuarioLogado): ?>
                <a href="../private/dashboard.php">Dashboard</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="cadastro.php">Cadastro</a>
            <?php endif; ?>
        </nav>
    </div>
</footer>
