<?php
$query = $_SERVER['QUERY_STRING'] ?? '';
$destino = '../public/login.php' . ($query !== '' ? '?' . $query : '');
header('Location: ' . $destino);
exit;
