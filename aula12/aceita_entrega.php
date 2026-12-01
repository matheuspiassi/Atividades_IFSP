<?php
require('conexao.php');

session_start();

$id_entrega = (int) ($_POST['id'] ?? 0);

if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'entregador') {
  $mensagem = "Você precisa estar logado como entregador para aceitar uma entrega.";
} else {
  $id = $_SESSION['id_usuario'];

  $comando = "UPDATE `entregas` SET `id_entregador` = ?, `status` = 'em_rota' WHERE `id` = ? AND `status` = 'disponivel'";

  $stm = $conexao->prepare($comando);
  $stm->execute([$id, $id_entrega]);

  if ($stm->rowCount() > 0) {
    header('Location: minhas_entregas.php');
    exit;
  } else {
    $mensagem = "Essa entrega não está mais disponível.";
  }
}

$titulo = "Aceitar entrega";
require('topo.php');
?>
<p><b><?= $mensagem ?></b></p>

<?php if (isset($_SESSION['id_usuario'])): ?>
  <p><a href="disponiveis.php">Voltar para as entregas disponíveis</a></p>
<?php else: ?>
  <p><a href="login.php">Fazer login</a></p>
<?php endif; ?>

<?php require('rodape.php'); ?>
