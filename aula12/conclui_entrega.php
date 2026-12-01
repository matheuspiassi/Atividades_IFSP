<?php
require('conexao.php');

session_start();

$id_entrega = (int) ($_POST['id'] ?? 0);

if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'entregador') {
  $mensagem = "Você precisa estar logado como entregador para concluir uma entrega.";
} else {
  $id = $_SESSION['id_usuario'];

  $comando = "UPDATE `entregas` SET `status` = 'entregue' WHERE `id` = ? AND `id_entregador` = ? AND `status` = 'em_rota'";

  $stm = $conexao->prepare($comando);
  $stm->execute([$id_entrega, $id]);

  if ($stm->rowCount() > 0) {
    header('Location: minhas_entregas.php');
    exit;
  } else {
    $mensagem = "Não foi possível marcar essa entrega como entregue.";
  }
}

$titulo = "Concluir entrega";
require('topo.php');
?>
<p><b><?= $mensagem ?></b></p>

<?php if (isset($_SESSION['id_usuario'])): ?>
  <p><a href="minhas_entregas.php">Voltar para minhas entregas</a></p>
<?php else: ?>
  <p><a href="login.php">Fazer login</a></p>
<?php endif; ?>

<?php require('rodape.php'); ?>
