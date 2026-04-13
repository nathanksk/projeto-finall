<?php
require_once __DIR__ . '/../backend/funcoes.php';
if (!usuario_logado()) {
    header('Location: ../public/login.php');
    exit;
}
