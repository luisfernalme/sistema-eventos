<?php
require 'includes/funcoes.php';
exigir_login();
$ev = buscar_por_id(ler_json('eventos.json'), (int)($_GET['id'] ?? 0));
if (!$ev) { mensagem('erro', 'Evento não encontrado.'); redirecionar('eventos.php'); }
$agendado = ja_agendado($_SESSION['usuario']['id'], $ev['id']);
cabecalho($ev['nome']);
?>
<article class="detalhe">
    <h1><?= e($ev['nome']) ?></h1>
    <p class="info"><strong>Data:</strong> <?= e(data_br($ev['data'])) ?></p>
    <p class="info"><strong>Horário:</strong> <?= e($ev['horario']) ?></p>
    <p class="info"><strong>Local:</strong> <?= e($ev['local']) ?></p>
    <h2>Descrição</h2>
    <p><?= nl2br(e($ev['descricao'])) ?></p>
    <?php if ($agendado): ?>
        <p class="msg sucesso">Você já está agendado neste evento.</p>
    <?php else: ?>
        <form method="post" action="agendar.php">
            <input type="hidden" name="evento_id" value="<?= (int)$ev['id'] ?>">
            <button type="submit" class="botao">Agendar</button>
        </form>
    <?php endif; ?>
    <p><a href="eventos.php">Voltar para eventos</a></p>
</article>
<?php rodape();
