<?php
require 'includes/funcoes.php';
exigir_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirecionar('meus-agendamentos.php');

$evento_id = (int)($_POST['evento_id'] ?? 0);
$uid = $_SESSION['usuario']['id'];
$ags = ler_json('agendamentos.json');
$restantes = array_filter($ags, fn($a) => !($a['usuario_id'] == $uid && $a['evento_id'] == $evento_id));

if (count($restantes) === count($ags)) {
    mensagem('erro', 'Agendamento não encontrado.');
} else {
    salvar_json('agendamentos.json', $restantes);
    mensagem('sucesso', 'Agendamento cancelado.');
}
redirecionar('meus-agendamentos.php');
