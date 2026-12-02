<?php
require 'includes/funcoes.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $data = $_POST['data'] ?? '';
    $horario = $_POST['horario'] ?? '';
    $local = trim($_POST['local'] ?? '');
    $erro = '';

    $d = DateTime::createFromFormat('Y-m-d', $data);
    $h = DateTime::createFromFormat('H:i', $horario);
    if ($nome === '' || $descricao === '' || $data === '' || $horario === '' || $local === '') $erro = 'Preencha todos os campos.';
    elseif (!$d || $d->format('Y-m-d') !== $data) $erro = 'Data inválida.';
    elseif (!$h || $h->format('H:i') !== $horario) $erro = 'Horário inválido.';

    if ($erro !== '') { mensagem('erro', $erro); redirecionar('criar-evento.php'); }

    $eventos = ler_json('eventos.json');
    $novoId = proximo_id($eventos);
    $eventos[] = ['id' => $novoId, 'nome' => $nome, 'descricao' => $descricao, 'data' => $data,
                  'horario' => $horario, 'local' => $local, 'criado_por' => $_SESSION['usuario']['id']];
    salvar_json('eventos.json', $eventos);
    mensagem('sucesso', 'Evento cadastrado com sucesso!');
    redirecionar('detalhes.php?id=' . $novoId);
}
cabecalho('Novo evento');
?>
<h1>Cadastrar evento</h1>
<form method="post" action="criar-evento.php" class="caixa" data-validar="evento" novalidate>
    <div class="erros-js" hidden></div>
    <label for="nome">Nome do evento</label>
    <input type="text" id="nome" name="nome">
    <label for="descricao">Descrição</label>
    <textarea id="descricao" name="descricao" rows="5"></textarea>
    <label for="data">Data</label>
    <input type="date" id="data" name="data">
    <label for="horario">Horário</label>
    <input type="time" id="horario" name="horario">
    <label for="local">Local</label>
    <input type="text" id="local" name="local">
    <button type="submit" class="botao">Cadastrar evento</button>
</form>
<?php rodape();
