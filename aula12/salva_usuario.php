<?php
require('conexao.php');

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$tipo = $_POST['tipo'] ?? '';

$sucesso = false;

if ($nome == '' || $email == '' || $senha == '' || $tipo == '') {
  $mensagem = "Preencha todos os campos.";
} elseif ($tipo != 'consumidor' && $tipo != 'entregador') {
  $mensagem = "Perfil inválido.";
} else {
  $stm = $conexao->prepare("SELECT `id` FROM `usuarios` WHERE `email` = ?");
  $stm->execute([$email]);

  if ($stm->fetch(PDO::FETCH_ASSOC)) {
    $mensagem = "Este e-mail já está cadastrado.";
  } else {
    $senha_hash = hash("sha256", $senha);

    $comando = "INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`) VALUES (NULL, ?, ?, ?, ?)";

    $stm = $conexao->prepare($comando);
    $stm->execute([$nome, $email, $senha_hash, $tipo]);

    if ($stm->rowCount() > 0) {
      $sucesso = true;
      $mensagem = "Usuário cadastrado com sucesso!";
    } else {
      $mensagem = "Erro no cadastro.";
    }
  }
}

$titulo = "Cadastro de usuário";
require('topo.php');
?>
<p><b><?= $mensagem ?></b></p>

<?php if ($sucesso): ?>
  <p><a href="login.php">Fazer login</a></p>
<?php else: ?>
  <p><a href="cadastro.php">Voltar ao cadastro</a></p>
<?php endif; ?>

<?php require('rodape.php'); ?>
