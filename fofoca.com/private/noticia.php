<?php
$query = $_SERVER['QUERY_STRING'] ?? '';
$destino = '../public/noticia.php' . ($query !== '' ? '?' . $query : '');
header('Location: ' . $destino);
exit;
