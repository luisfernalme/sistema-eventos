<?php
require 'includes/funcoes.php';
if (usuario_logado()) redirecionar('inicio.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $senha = $_POST['senha'] ?? '';
    $confirma = $_POST['confirma'] ?? '';
    $erro = '';

    if ($nome === '' || $email === '' || $senha === '' || $confirma === '') $erro = 'Preencha todos os campos.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erro = 'Informe um e-mail válido.';
    elseif (strlen($senha) < 6) $erro = 'A senha deve ter pelo menos 6 caracteres.';
    elseif ($senha !== $confirma) $erro = 'As senhas não são iguais.';

    $usuarios = ler_json('usuarios.json');
    if ($erro === '') {
        foreach ($usuarios as $u) if ($u['email'] === $email) $erro = 'Já existe um usuário com este e-mail.';
    }

    if ($erro !== '') {
        mensagem('erro', $erro);
        redirecionar('cadastro.php');
    }
    $usuarios[] = ['id' => proximo_id($usuarios), 'nome' => $nome, 'email' => $email,
                   'senha' => password_hash($senha, PASSWORD_DEFAULT)];
    salvar_json('usuarios.json', $usuarios);
    mensagem('sucesso', 'Cadastro realizado! Entre com seu e-mail e senha.');
    redirecionar('login.php');
}
cabecalho('Cadastro', false);
?>
<section class="caixa">
    <h1>Criar conta</h1>
    <form method="post" action="cadastro.php" data-validar="cadastro" novalidate>
        <div class="erros-js" hidden></div>
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" autocomplete="name">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" autocomplete="email">
        <label for="senha">Senha (mínimo 6 caracteres)</label>
        <div class="campo-senha">
            <input type="password" id="senha" name="senha" autocomplete="new-password">
            <button type="button" class="toggle-senha" data-alvo="senha">Mostrar</button>
        </div>
        <label for="confirma">Confirmar senha</label>
        <div class="campo-senha">
            <input type="password" id="confirma" name="confirma" autocomplete="new-password">
            <button type="button" class="toggle-senha" data-alvo="confirma">Mostrar</button>
        </div>
        <button type="submit" class="botao">Cadastrar</button>
    </form>
    <p class="aux">Já tem conta? <a href="login.php">Entrar</a></p>
</section>
<?php rodape();
