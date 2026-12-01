<?php
require('conexao.php');

$titulo = "Minhas entregas";
require('topo.php');

if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'entregador') {
  echo "<p><b>Você precisa estar logado como entregador para ver suas entregas.</b></p>";
  echo "<p><a href='login.php'>Fazer login</a></p>";
  require('rodape.php');
  exit;
}

$comando = "SELECT `entregas`.*, `usuarios`.`nome` AS `nome_consumidor`
              FROM `entregas`
              LEFT JOIN `usuarios` ON `usuarios`.`id` = `entregas`.`id_consumidor`
             WHERE `entregas`.`id_entregador` = ?
             ORDER BY `entregas`.`id` DESC";

$stm = $conexao->prepare($comando);
$stm->execute([$_SESSION['id_usuario']]);

$entregas = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Minhas entregas</h1>

<?php if (count($entregas) == 0): ?>
  <p>Você ainda não aceitou nenhuma entrega. <a href="disponiveis.php">Ver entregas disponíveis</a></p>
<?php else: ?>
  <table border="1" cellpadding="5">
    <tr>
      <th>#</th>
      <th>Cliente</th>
      <th>Dimensões (L x A x P)</th>
      <th>Peso</th>
      <th>Conteúdo</th>
      <th>Status</th>
      <th></th>
    </tr>

    <?php foreach ($entregas as $e): ?>
      <?php
      $dimensoes = numero($e['largura']) . " x " . numero($e['altura']) . " x " . numero($e['profundidade']);
      ?>
      <tr>
        <td><?= $e['id'] ?></td>
        <td><?= htmlspecialchars($e['nome_consumidor'] ?? 'usuário removido') ?></td>
        <td><?= $dimensoes ?> cm</td>
        <td><?= numero($e['peso']) ?> kg</td>
        <td>
          <?php if ($e['sensivel']): ?>
            <mark><b>&#9888; SENSÍVEL</b></mark>
          <?php else: ?>
            Normal
          <?php endif; ?>
        </td>
        <td><?= $nomes_status[$e['status']] ?></td>
        <td>
          <?php if ($e['status'] == 'em_rota'): ?>
            <form action="conclui_entrega.php" method="post" onsubmit="return confirm('Confirmar que a entrega #<?= $e['id'] ?> foi feita?')">
              <input type="hidden" name="id" value="<?= $e['id'] ?>">
              <button type="submit">Marcar como entregue</button>
            </form>
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<?php require('rodape.php'); ?>
