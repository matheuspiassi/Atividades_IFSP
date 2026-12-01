<?php
require('conexao.php');

session_start();

$id_entrega = (int) ($_POST['id'] ?? 0);
$acao = $_POST['acao'] ?? '';
$filtro = $_POST['filtro'] ?? '';

if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'gerente') {
  $mensagem = "Só o gerente pode gerenciar entregas.";
} elseif ($acao != 'cancelar' && $acao != 'excluir') {
  $mensagem = "Ação inválida.";
} else {
  $stm = $conexao->prepare("SELECT `status` FROM `entregas` WHERE `id` = ?");
  $stm->execute([$id_entrega]);

  $entrega = $stm->fetch(PDO::FETCH_ASSOC);

  if (!$entrega) {
    $mensagem = "Entrega não encontrada.";
  } elseif ($acao == 'cancelar' && $entrega['status'] != 'disponivel' && $entrega['status'] != 'em_rota') {
    $mensagem = "Essa entrega já foi finalizada e não pode mais ser cancelada.";
  } else {
    if ($acao == 'cancelar') {
      $stm = $conexao->prepare("UPDATE `entregas` SET `status` = 'cancelado' WHERE `id` = ?");
    } else {
      $stm = $conexao->prepare("DELETE FROM `entregas` WHERE `id` = ?");
    }
    $stm->execute([$id_entrega]);

    if ($filtro == '') {
      header('Location: painel.php');
    } else {
      header('Location: painel.php?status=' . urlencode($filtro));
    }
    exit;
  }
}

$titulo = "Gerenciar entrega";
require('topo.php');
?>
<p><b><?= $mensagem ?></b></p>

<?php if (isset($_SESSION['id_usuario'])): ?>
  <p><a href="painel.php">Voltar para o painel</a></p>
<?php else: ?>
  <p><a href="login.php">Fazer login</a></p>
<?php endif; ?>

<?php require('rodape.php'); ?>
