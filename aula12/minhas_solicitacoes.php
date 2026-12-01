<?php
require('conexao.php');

$titulo = "Minhas solicitações";
require('topo.php');

if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'consumidor') {
  echo "<p><b>Você precisa estar logado como consumidor para ver suas solicitações.</b></p>";
  echo "<p><a href='login.php'>Fazer login</a></p>";
  require('rodape.php');
  exit;
}

$comando = "SELECT `entregas`.*, `usuarios`.`nome` AS `nome_entregador`
              FROM `entregas`
              LEFT JOIN `usuarios` ON `usuarios`.`id` = `entregas`.`id_entregador`
             WHERE `entregas`.`id_consumidor` = ?
             ORDER BY `entregas`.`id` DESC";

$stm = $conexao->prepare($comando);
$stm->execute([$_SESSION['id_usuario']]);

$entregas = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Minhas solicitações</h1>

<p><a href="nova_entrega.php">+ Solicitar nova entrega</a></p>

<?php if (count($entregas) == 0): ?>
  <p>Você ainda não solicitou nenhuma entrega.</p>
<?php else: ?>
  <table border="1" cellpadding="5">
    <tr>
      <th>#</th>
      <th>Dimensões (L x A x P)</th>
      <th>Peso</th>
      <th>Sensível</th>
      <th>Status</th>
      <th>Entregador</th>
    </tr>

    <?php foreach ($entregas as $e): ?>
      <?php
      $dimensoes = numero($e['largura']) . " x " . numero($e['altura']) . " x " . numero($e['profundidade']);

      if ($e['id_entregador'] == null) {
        $entregador = "-";
      } else {
        $entregador = htmlspecialchars($e['nome_entregador'] ?? 'usuário removido');
      }
      ?>
      <tr>
        <td><?= $e['id'] ?></td>
        <td><?= $dimensoes ?> cm</td>
        <td><?= numero($e['peso']) ?> kg</td>
        <td><?= $e['sensivel'] ? "Sim" : "Não" ?></td>
        <td><?= $nomes_status[$e['status']] ?></td>
        <td><?= $entregador ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<?php require('rodape.php'); ?>
