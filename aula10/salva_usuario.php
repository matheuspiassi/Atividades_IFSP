<?php
require('conexao.php');

$email = $_POST['email'];
$senha = $_POST['senha'];

$comando = "INSERT INTO `usuarios` (`id`, `email`, `nome`, `senha`) VALUES (NULL, '$email', '{$_POST['nome']}', '$senha')";

$linhas = $conexao->exec($comando);
?>
<?php if ($linhas > 0): ?>
  <p>Usuário cadastrado com sucesso!</p>
  <p><a href="login.php">Fazer login</a></p>
<?php else: ?>
  <p>Erro no cadastro.</p>
  <p><a href="cadastro.php">Tentar de novo</a></p>
<?php endif; ?>
