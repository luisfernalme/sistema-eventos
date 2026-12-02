<?php
require 'includes/funcoes.php';
exigir_login();
$eventos = ordenar_eventos(ler_json('eventos.json'));
cabecalho('Eventos');
?>
<h1>Eventos</h1>
<?php if (!$eventos): ?>
    <p class="vazio">Nenhum evento cadastrado. <a href="criar-evento.php">Cadastre o primeiro evento.</a></p>
<?php else: ?>
    <div class="grade"><?php foreach ($eventos as $ev) cartao_evento($ev); ?></div>
<?php endif; ?>
<?php rodape();
