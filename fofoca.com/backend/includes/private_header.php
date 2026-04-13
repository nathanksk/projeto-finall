<?php
$privateCurrentPage = $privateCurrentPage ?? '';
$privateHomePath = $privateHomePath ?? 'dashboard.php';
$privateNewsCreatePath = $privateNewsCreatePath ?? 'nova_noticia.php';
$privateProfilePath = $privateProfilePath ?? 'editar_usuario.php';
$privateLogoutPath = $privateLogoutPath ?? 'logout.php';
?>
<header class="site-header">
    <div class="container">
        <a class="brand" href="../public/index.php">Fofoca.com</a>
        <nav class="nav">
            <a href="<?= escapar($privateHomePath); ?>"<?= $privateCurrentPage === 'dashboard' ? ' aria-current="page"' : ''; ?>><i class="fa-solid fa-table-columns"></i> Dashboard</a>
            <a href="<?= escapar($privateNewsCreatePath); ?>"<?= $privateCurrentPage === 'nova_noticia' ? ' aria-current="page"' : ''; ?>><i class="fa-solid fa-pen-nib"></i> Nova fofoca</a>
            <a href="<?= escapar($privateProfilePath); ?>"<?= $privateCurrentPage === 'perfil' ? ' aria-current="page"' : ''; ?>><i class="fa-solid fa-id-card"></i> Minha conta</a>
            <a href="<?= escapar($privateLogoutPath); ?>"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
        </nav>
    </div>
</header>
