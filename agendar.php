<?php
require 'includes/funcoes.php';
exigir_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('eventos.php');

$evento_id = (int)($_POST['evento_id'] ?? 0);
$uid = $_SESSION['usuario']['id'];

if (!buscar_por_id(ler_json('eventos.json'), $evento_id)) {
    mensagem('erro', 'Evento não encontrado.');
    redirecionar('eventos.php');
}
if (ja_agendado($uid, $evento_id)) {
    mensagem('erro', 'Você já agendou este evento.');
    redirecionar('detalhes.php?id=' . $evento_id);
}
$ags = ler_json('agendamentos.json');
$ags[] = ['id' => proximo_id($ags), 'usuario_id' => $uid, 'evento_id' => $evento_id, 'criado_em' => date('Y-m-d H:i:s')];
salvar_json('agendamentos.json', $ags);
mensagem('sucesso', 'Agendamento realizado com sucesso!');
redirecionar('meus-agendamentos.php');
