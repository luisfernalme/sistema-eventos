<?php
require 'includes/funcoes.php';
exigir_login();
$hoje = date('Y-m-d');
$proximos = array_filter(ordenar_eventos(ler_json('eventos.json')), fn($ev) => $ev['data'] >= $hoje);
$proximos = array_slice($proximos, 0, 3);
cabecalho('Início');
?>
<h1>Olá, <?= e($_SESSION['usuario']['nome']) ?>!</h1>
<p>Bem-vindo(a) ao sistema de agendamento de eventos. Veja os próximos eventos ou cadastre um novo.</p>
<h2>Próximos eventos</h2>
<?php if (!$proximos): ?>
    <p class="vazio">Nenhum evento futuro cadastrado. <a href="criar-evento.php">Cadastre o primeiro evento.</a></p>
<?php else: ?>
    <div class="grade"><?php foreach ($proximos as $ev) cartao_evento($ev); ?></div>
    <p><a href="eventos.php">Ver todos os eventos</a></p>
<?php endif; ?>
<?php rodape();
