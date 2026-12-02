<?php
// Funções compartilhadas por todas as páginas.
session_start();
date_default_timezone_set('America/Sao_Paulo');
define('DADOS', __DIR__ . '/../dados/');

function ler_json($arquivo) {
    $caminho = DADOS . $arquivo;
    if (!file_exists($caminho)) return [];
    $dados = json_decode(file_get_contents($caminho), true);
    return is_array($dados) ? $dados : [];
}

function salvar_json($arquivo, $dados) {
    $json = json_encode(array_values($dados), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(DADOS . $arquivo, $json, LOCK_EX) !== false;
}

function e($texto) { return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8'); }

function redirecionar($url) { header('Location: ' . $url); exit; }

function mensagem($tipo, $texto) { $_SESSION['msg'] = ['tipo' => $tipo, 'texto' => $texto]; }

function exibir_mensagem() {
    if (!empty($_SESSION['msg'])) {
        $m = $_SESSION['msg'];
        unset($_SESSION['msg']);
        echo '<div class="msg ' . e($m['tipo']) . '" role="alert">' . e($m['texto']) . '</div>';
    }
}

function usuario_logado() { return isset($_SESSION['usuario']); }

function exigir_login() {
    if (!usuario_logado()) {
        mensagem('erro', 'Faça login para acessar esta página.');
        redirecionar('login.php');
    }
}

function proximo_id($lista) {
    $max = 0;
    foreach ($lista as $item) if ($item['id'] > $max) $max = $item['id'];
    return $max + 1;
}

function buscar_por_id($lista, $id) {
    foreach ($lista as $item) if ($item['id'] == $id) return $item;
    return null;
}

function ja_agendado($usuario_id, $evento_id) {
    foreach (ler_json('agendamentos.json') as $a)
        if ($a['usuario_id'] == $usuario_id && $a['evento_id'] == $evento_id) return true;
    return false;
}

function ordenar_eventos($eventos) {
    usort($eventos, fn($a, $b) => strcmp($a['data'] . $a['horario'], $b['data'] . $b['horario']));
    return $eventos;
}

function data_br($data) { $d = DateTime::createFromFormat('Y-m-d', $data); return $d ? $d->format('d/m/Y') : $data; }

function cabecalho($titulo, $interno = true) {
    ?><!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> – Agenda de Eventos</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<header class="topo">
    <a class="marca" href="<?= $interno ? 'inicio.php' : 'login.php' ?>">Agenda de Eventos</a>
    <?php if ($interno): ?>
    <nav class="menu" aria-label="Menu principal">
        <a href="inicio.php">Início</a>
        <a href="eventos.php">Eventos</a>
        <a href="criar-evento.php">Novo evento</a>
        <a href="meus-agendamentos.php">Meus agendamentos</a>
        <a class="sair" href="logout.php">Sair</a>
    </nav>
    <?php endif; ?>
</header>
<main class="<?= $interno ? 'conteudo' : 'conteudo estreito' ?>">
<?php exibir_mensagem();
}

function rodape() {
    ?></main>
<footer class="rodape">SIN 493 – Introdução à Programação Web · UFV Campus Rio Paranaíba</footer>
<script src="js/scripts.js"></script>
</body>
</html>
<?php
}

function cartao_evento($ev) {
    ?>
    <article class="cartao">
        <h3><?= e($ev['nome']) ?></h3>
        <p class="info"><strong>Data:</strong> <?= e(data_br($ev['data'])) ?> às <?= e($ev['horario']) ?></p>
        <p class="info"><strong>Local:</strong> <?= e($ev['local']) ?></p>
        <a class="botao secundario" href="detalhes.php?id=<?= (int)$ev['id'] ?>">Ver detalhes</a>
    </article>
    <?php
}
