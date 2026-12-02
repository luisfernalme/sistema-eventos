<?php
require 'includes/funcoes.php';
redirecionar(usuario_logado() ? 'inicio.php' : 'login.php');
