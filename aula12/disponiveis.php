<?php
require('conexao.php');

$titulo = "Entregas disponíveis";
require('topo.php');

if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'entregador') {
  echo "<p><b>Você precisa estar logado como entregador para ver as entregas disponíveis.</b></p>";
  echo "<p><a href='login.php'>Fazer login</a></p>";
  require('rodape.php');
  exit;
}

$comando = "SELECT `entregas`.*, `usuarios`.`nome` AS `nome_consumidor`
              FROM `entregas`
              LEFT JOIN `usuarios` ON `usuarios`.`id` = `entregas`.`id_consumidor`
             WHERE `entregas`.`status` = 'disponivel'
             ORDER BY `entregas`.`id`";

$stm = $conexao->prepare($comando);
$stm->execute();

$entregas = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Entregas disponíveis</h1>

<?php if (count($entregas) == 0): ?>
  <p>Nenhuma entrega disponível no momento.</p>
<?php else: ?>
  <table border="1" cellpadding="5">
    <tr>
      <th>#</th>
      <th>Cliente</th>
      <th>Dimensões (L x A x P)</th>
      <th>Peso</th>
      <th>Conteúdo</th>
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
            <mark><b>&#9888; SENSÍVEL - cuidado!</b></mark>
          <?php else: ?>
            Normal
          <?php endif; ?>
        </td>
        <td>
          <form action="aceita_entrega.php" method="post">
            <input type="hidden" name="id" value="<?= $e['id'] ?>">
            <button type="submit">Aceitar Entrega</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<?php require('rodape.php'); ?>
