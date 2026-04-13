<?php
require_once __DIR__ . '/funcoes.php';

if (!usuario_logado()) {
    redirecionar('public/login.php');
}
