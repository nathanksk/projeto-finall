<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function base_url(string $path = ''): string
{
    $scriptName = str_replace(chr(92), '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $base = dirname(dirname($scriptName));

    if ($base === '/' || $base === chr(92) || $base === '.') {
        $base = '';
    }

    $base = rtrim($base, '/');
    $path = ltrim($path, '/');

    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return $base === '' ? '/' . $path : $base . '/' . $path;
}

function redirecionar(string $destino): void
{
    header('Location: ' . base_url($destino));
    exit;
}

function usuario_logado(): bool
{
    return isset($_SESSION['usuario_id']);
}

function obter_usuario(): ?array
{
    if (!usuario_logado()) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['usuario_id'],
        'nome' => $_SESSION['usuario_nome'] ?? '',
        'email' => $_SESSION['usuario_email'] ?? '',
    ];
}

function obter_usuario_id(): ?int
{
    return usuario_logado() ? (int) $_SESSION['usuario_id'] : null;
}

function definir_usuario_logado(array $usuario): void
{
    $_SESSION['usuario_id'] = (int) $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_email'] = $usuario['email'];
}

function definir_flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = [
        'tipo' => $tipo,
        'mensagem' => $mensagem,
    ];
}

function obter_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function escapar(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function resumir_texto(string $texto, int $limite = 160): string
{
    $texto = trim(strip_tags($texto));

    if (mb_strlen($texto) <= $limite) {
        return $texto;
    }

    return rtrim(mb_substr($texto, 0, $limite)) . '...';
}

function formatar_data_br(?string $data): string
{
    if (!$data) {
        return '';
    }

    $dateTime = new DateTime($data);
    return $dateTime->format('d/m/Y H:i');
}

function processar_upload_imagem(array $arquivo): ?string
{
    if (($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($arquivo['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Nao foi possivel enviar a imagem.');
    }

    $tiposPermitidos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($arquivo['tmp_name']);

    if (!isset($tiposPermitidos[$mime])) {
        throw new RuntimeException('Envie uma imagem JPG, PNG ou WEBP.');
    }

    $nomeArquivo = uniqid('upload_', true) . '.' . $tiposPermitidos[$mime];
    $destino = dirname(__DIR__) . '/imagens/' . $nomeArquivo;

    if (!move_uploaded_file($arquivo['tmp_name'], $destino)) {
        throw new RuntimeException('Falha ao salvar a imagem enviada.');
    }

    return $nomeArquivo;
}

function registrar_visualizacao_noticia(PDO $pdo, int $noticiaId): void
{
    if (!isset($_SESSION['noticias_visualizadas'])) {
        $_SESSION['noticias_visualizadas'] = [];
    }

    if (!empty($_SESSION['noticias_visualizadas'][$noticiaId])) {
        return;
    }

    $stmt = $pdo->prepare('UPDATE noticias SET visualizacoes = visualizacoes + 1 WHERE id = :id');
    $stmt->execute(['id' => $noticiaId]);
    $_SESSION['noticias_visualizadas'][$noticiaId] = true;
}

function noticia_curtida_por_usuario(PDO $pdo, int $noticiaId, ?int $usuarioId): bool
{
    if (!$usuarioId) {
        return false;
    }

    $stmt = $pdo->prepare(
        'SELECT 1
         FROM curtidas_noticias
         WHERE usuario_id = :usuario_id AND noticia_id = :noticia_id
         LIMIT 1'
    );
    $stmt->execute([
        'usuario_id' => $usuarioId,
        'noticia_id' => $noticiaId,
    ]);

    return (bool) $stmt->fetchColumn();
}

function alternar_curtida_noticia(PDO $pdo, int $noticiaId, int $usuarioId): bool
{
    if (noticia_curtida_por_usuario($pdo, $noticiaId, $usuarioId)) {
        $stmt = $pdo->prepare(
            'DELETE FROM curtidas_noticias
             WHERE usuario_id = :usuario_id AND noticia_id = :noticia_id'
        );
        $stmt->execute([
            'usuario_id' => $usuarioId,
            'noticia_id' => $noticiaId,
        ]);

        return false;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO curtidas_noticias (usuario_id, noticia_id)
         VALUES (:usuario_id, :noticia_id)'
    );
    $stmt->execute([
        'usuario_id' => $usuarioId,
        'noticia_id' => $noticiaId,
    ]);

    return true;
}

function buscar_ranking_noticias(PDO $pdo, int $limite = 5): array
{
    $limite = max(1, $limite);

    $stmt = $pdo->query(
        'SELECT noticias.id, noticias.titulo, noticias.visualizacoes,
                (SELECT COUNT(*) FROM curtidas_noticias WHERE curtidas_noticias.noticia_id = noticias.id) AS total_curtidas
         FROM noticias
         ORDER BY noticias.visualizacoes DESC, total_curtidas DESC, noticias.data DESC
         LIMIT ' . $limite
    );

    return $stmt->fetchAll();
}

function encerrar_sessao(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}
