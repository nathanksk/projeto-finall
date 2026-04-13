CREATE DATABASE IF NOT EXISTS portal_fofocas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portal_fofocas;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    noticia TEXT NOT NULL,
    data DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    autor INT NOT NULL,
    imagem VARCHAR(255) DEFAULT NULL,
    visualizacoes INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_noticias_autor
        FOREIGN KEY (autor) REFERENCES usuarios(id)
        ON DELETE CASCADE
);

CREATE TABLE curtidas_noticias (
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
);

INSERT INTO usuarios (id, nome, email, senha) VALUES
(
    1,
    'Redacao Fofoca',
    'admin@fofoca.local',
    '$2y$10$3wHq/dtKR3tUcE6J5qQWaeT/aSZgCnznwUQBGu2t3tebxj22OC7.G'
);

INSERT INTO noticias (id, titulo, noticia, data, autor, imagem, visualizacoes) VALUES
(
    1,
    'Cantora famosa surge em jantar secreto e acende rumores de romance',
    'Uma aparicao discreta em um restaurante badalado bastou para movimentar as redes. Fas e paginas de celebridades passaram a especular um novo casal depois de fotos e relatos de testemunhas.',
    NOW(),
    1,
    NULL,
    18
),
(
    2,
    'Influenciadora revela bastidores de festa luxuosa com convidados inesperados',
    'Videos publicados nas redes mostraram momentos curiosos da noite e levantaram duvidas sobre tretas, reconciliacoes e aliancas inesperadas entre famosos.',
    NOW(),
    1,
    NULL,
    11
);

INSERT INTO curtidas_noticias (usuario_id, noticia_id) VALUES
(1, 1),
(1, 2);
