<?php
$publicHeaderVariant = $publicHeaderVariant ?? 'home';
$publicSecondaryLink = $publicSecondaryLink ?? null;
$usuarioLogado = $usuarioLogado ?? false;
?>
<header class="site-header portal-header">
    <div class="container portal-header-top">
        <a class="brand portal-brand" href="index.php">Fofoca.com</a>
        <div class="portal-header-note">Famosos, realities e o assunto do momento</div>
    </div>
    <div class="container portal-header-navline">
        <nav class="nav portal-nav">
            <a href="index.php"><i class="fa-solid fa-house"></i> Inicio</a>
            <a href="index.php#ultimas"><i class="fa-solid fa-bolt"></i> Ultimas</a>
            <?php if ($publicHeaderVariant === 'home' || $publicHeaderVariant === 'article'): ?>
                <?php if ($usuarioLogado): ?>
                    <a class="dashboard-link" href="../private/dashboard.php"><i class="fa-solid fa-table-columns"></i> Dashboard</a>
                <?php else: ?>
                    <a class="guest-link" href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
                    <a class="guest-link" href="cadastro.php"><i class="fa-solid fa-user-plus"></i> Cadastro</a>
                <?php endif; ?>
            <?php elseif (is_array($publicSecondaryLink)): ?>
                <a href="<?= htmlspecialchars($publicSecondaryLink['href'] ?? '#', ENT_QUOTES, 'UTF-8'); ?>">
                    <?php if (!empty($publicSecondaryLink['icon'])): ?>
                        <i class="<?= htmlspecialchars($publicSecondaryLink['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                    <?php endif; ?>
                    <?= htmlspecialchars($publicSecondaryLink['label'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php endif; ?>
        </nav>
    </div>
</header>
