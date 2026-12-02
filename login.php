<?php
require 'includes/funcoes.php';
if (usuario_logado()) redirecionar('inicio.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $senha = $_POST['senha'] ?? '';
    foreach (ler_json('usuarios.json') as $u) {
        if ($u['email'] === $email && password_verify($senha, $u['senha'])) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = ['id' => $u['id'], 'nome' => $u['nome'], 'email' => $u['email']];
            redirecionar('inicio.php');
        }
    }
    mensagem('erro', 'E-mail ou senha incorretos.');
    redirecionar('login.php');
}
cabecalho('Entrar', false);
?>
<section class="caixa">
    <h1>Entrar</h1>
    <form method="post" action="login.php" data-validar="login" novalidate>
        <div class="erros-js" hidden></div>
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" autocomplete="email">
        <label for="senha">Senha</label>
        <div class="campo-senha">
            <input type="password" id="senha" name="senha" autocomplete="current-password">
            <button type="button" class="toggle-senha" data-alvo="senha">Mostrar</button>
        </div>
        <button type="submit" class="botao">Entrar</button>
    </form>
    <p class="aux">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
</section>
<?php rodape();
