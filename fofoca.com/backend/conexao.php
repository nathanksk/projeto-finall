<?php
$config = require __DIR__ . '/config.php';

$host = $config['db_host'];
$banco = $config['db_name'];
$usuario = $config['db_user'];
$senha = $config['db_pass'];

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$banco};charset=utf8mb4",
        $usuario,
        $senha
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $colunaVisualizacoes = $pdo->query("SHOW COLUMNS FROM noticias LIKE 'visualizacoes'")->fetch();

    if (!$colunaVisualizacoes) {
        $pdo->exec("ALTER TABLE noticias ADD COLUMN visualizacoes INT NOT NULL DEFAULT 0 AFTER imagem");
    }

    $tabelaCurtidas = $pdo->query("SHOW TABLES LIKE 'curtidas_noticias'")->fetchColumn();

    if (!$tabelaCurtidas) {
        $pdo->exec(
            'CREATE TABLE curtidas_noticias (
                usuario_id INT NOT NULL,
                noticia_id INT NOT NULL,
                criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (usuario_id, noticia_id),
                CONSTRAINT fk_curtidas_usuario
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_curtidas_noticia
                    FOREIGN KEY (noticia_id) REFERENCES noticias(id)
                    ON DELETE CASCADE
            )'
        );
    }
} catch (PDOException $e) {
    die('Erro ao conectar ao banco de dados. Verifique as credenciais em config.php.');
}


