<?php
require 'includes/funcoes.php';
exigir_login();
$uid = $_SESSION['usuario']['id'];
$eventos = ler_json('eventos.json');
$meus = [];
foreach (ler_json('agendamentos.json') as $a) {
    if ($a['usuario_id'] == $uid && ($ev = buscar_por_id($eventos, $a['evento_id']))) $meus[] = $ev;
}
$meus = ordenar_eventos($meus);
cabecalho('Meus agendamentos');
?>
<h1>Meus agendamentos</h1>
<?php if (!$meus): ?>
    <p class="vazio">Você ainda não agendou nenhum evento. <a href="eventos.php">Veja os eventos disponíveis.</a></p>
<?php else: ?>
    <div class="grade">
    <?php foreach ($meus as $ev): ?>
        <article class="cartao">
            <h3><?= e($ev['nome']) ?></h3>
            <p class="info"><strong>Data:</strong> <?= e(data_br($ev['data'])) ?> às <?= e($ev['horario']) ?></p>
            <p class="info"><strong>Local:</strong> <?= e($ev['local']) ?></p>
            <div class="acoes">
                <a class="botao secundario" href="detalhes.php?id=<?= (int)$ev['id'] ?>">Ver detalhes</a>
                <form method="post" action="cancelar.php" class="form-cancelar">
                    <input type="hidden" name="evento_id" value="<?= (int)$ev['id'] ?>">
                    <button type="submit" class="botao perigo">Cancelar agendamento</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php rodape();
