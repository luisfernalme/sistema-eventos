<?php
require 'includes/funcoes.php';
$_SESSION = [];
session_destroy();
session_start();
mensagem('sucesso', 'Você saiu do sistema.');
redirecionar('login.php');
