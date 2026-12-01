<?php
require('conexao.php');

$titulo = "Painel do gerente";
require('topo.php');

if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'gerente') {
  echo "<p><b>Só o gerente pode ver o painel.</b></p>";
  echo "<p><a href='login.php'>Fazer login</a></p>";
  require('rodape.php');
  exit;
}

$filtro = $_GET['status'] ?? '';

if (!in_array($filtro, array_keys($nomes_status), true)) {
  $filtro = '';
}

$comando = "SELECT `entregas`.*,
                   `consumidor`.`nome` AS `nome_consumidor`,
                   `entregador`.`nome` AS `nome_entregador`
              FROM `entregas`
              LEFT JOIN `usuarios` AS `consumidor` ON `consumidor`.`id` = `entregas`.`id_consumidor`
              LEFT JOIN `usuarios` AS `entregador` ON `entregador`.`id` = `entregas`.`id_entregador`";

if ($filtro == '') {
  $comando .= " ORDER BY `entregas`.`id` DESC";

  $stm = $conexao->prepare($comando);
  $stm->execute();
} else {
  $comando .= " WHERE `entregas`.`status` = ? ORDER BY `entregas`.`id` DESC";

  $stm = $conexao->prepare($comando);
  $stm->execute([$filtro]);
}

$entregas = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Painel do gerente</h1>

<p>
  Filtrar por status:
  <?php if ($filtro == ''): ?>
    [ <b>Todas</b> ]
  <?php else: ?>
    [ <a href="painel.php">Todas</a> ]
  <?php endif; ?>

  <?php foreach ($nomes_status as $valor => $nome): ?>
    <?php if ($filtro == $valor): ?>
      [ <b><?= $nome ?></b> ]
    <?php else: ?>
      [ <a href="painel.php?status=<?= $valor ?>"><?= $nome ?></a> ]
    <?php endif; ?>
  <?php endforeach; ?>
</p>

<p><?= count($entregas) ?> entrega(s) encontrada(s).</p>

<?php if (count($entregas) > 0): ?>
  <table border="1" cellpadding="5">
    <tr>
      <th>#</th>
      <th>Consumidor</th>
      <th>Entregador</th>
      <th>Dimensões (L x A x P)</th>
      <th>Peso</th>
      <th>Sensível</th>
      <th>Status</th>
      <th>Ações</th>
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
        <td><?= htmlspecialchars($e['nome_consumidor'] ?? 'usuário removido') ?></td>
        <td><?= $entregador ?></td>
        <td><?= $dimensoes ?> cm</td>
        <td><?= numero($e['peso']) ?> kg</td>
        <td><?= $e['sensivel'] ? "<mark>Sim</mark>" : "Não" ?></td>
        <td><?= $nomes_status[$e['status']] ?></td>
        <td>
          <?php if ($e['status'] == 'disponivel' || $e['status'] == 'em_rota'): ?>
            <form action="gerencia_entrega.php" method="post" onsubmit="return confirm('Cancelar a entrega #<?= $e['id'] ?>?')">
              <input type="hidden" name="id" value="<?= $e['id'] ?>">
              <input type="hidden" name="filtro" value="<?= $filtro ?>">
              <button type="submit" name="acao" value="cancelar">Cancelar</button>
            </form>
          <?php endif; ?>

          <form action="gerencia_entrega.php" method="post" onsubmit="return confirm('Excluir a entrega #<?= $e['id'] ?> de vez?')">
            <input type="hidden" name="id" value="<?= $e['id'] ?>">
            <input type="hidden" name="filtro" value="<?= $filtro ?>">
            <button type="submit" name="acao" value="excluir">Excluir</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<?php require('rodape.php'); ?>
