<?php
require('conexao.php');

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$senha_hash = hash("sha256", $senha);

$comando = "SELECT `id`, `nome`, `tipo` FROM `usuarios` WHERE `email` = ? AND `senha` = ?";

$stm = $conexao->prepare($comando);
$stm->execute([$email, $senha_hash]);

$resultado = $stm->fetch(PDO::FETCH_ASSOC);

if (isset($resultado['id'])) {
  session_start();
  $_SESSION['id_usuario'] = $resultado['id'];
  $_SESSION['nome'] = $resultado['nome'];
  $_SESSION['tipo'] = $resultado['tipo'];

  if ($resultado['tipo'] == 'entregador') {
    header('Location: disponiveis.php');
  } elseif ($resultado['tipo'] == 'gerente') {
    header('Location: painel.php');
  } else {
    header('Location: nova_entrega.php');
  }
  exit;
}

$titulo = "Login";
require('topo.php');
?>
<p><b>E-mail ou senha incorretos!</b></p>
<p><a href="login.php">Tentar de novo</a></p>

<?php require('rodape.php'); ?>
