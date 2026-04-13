# Fofoca.com

Projeto final em PHP para um portal de fofocas com autenticacao de usuarios, CRUD de noticias, curtidas, contador de visualizacoes e ranking de noticias.

## Tema

- assunto: `Fofocas`
- funcionalidade exclusiva: `curtidas, visualizacoes e ranking de noticias`

## Funcionalidades

- cadastro de usuarios
- login e logout
- edicao e exclusao da propria conta
- criacao, listagem, edicao e exclusao de fofocas
- pagina individual da fofoca
- curtidas por usuario
- contador de visualizacoes por noticia
- ranking das noticias mais acessadas

## Estrutura

- `public/`: paginas publicas do portal
- `private/`: paginas privadas do autor
- `backend/`: conexao, configuracao, funcoes e verificacao de login
- `backend/includes/`: cabecalho e rodape compartilhados
- `editorial.css`: estilos do projeto
- `dump.sql`: estrutura do banco
- `imagens/`: uploads das publicacoes

## Banco de dados

O projeto usa as tabelas:

- `usuarios`
- `noticias`
- `curtidas_noticias`

Importe o arquivo `dump.sql` no MySQL antes de executar o sistema.

Configuracao padrao em `backend/config.php`:

- host: `localhost`
- banco: `portal_fofocas`
- usuario: `root`
- senha: vazia

## Fluxo de uso

1. Criar conta em `public/cadastro.php`
2. Fazer login em `public/login.php`
3. Publicar fofocas em `private/nova_noticia.php`
4. Visualizar e curtir fofocas em `public/index.php`
5. Ler a fofoca completa em `public/noticia.php`
6. Acompanhar ranking e visualizacoes na capa do portal

## Publicacao

1. Crie o banco importando `dump.sql`
2. Ajuste `backend/config.php` se necessario
3. Coloque o projeto em um servidor com PHP e MySQL, como XAMPP ou InfinityFree
4. Garanta permissao de escrita na pasta `imagens/`
