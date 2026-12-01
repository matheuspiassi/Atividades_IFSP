<?php
require('conexao.php');

$titulo = "Detalhe do filme";
require('topo.php');

$i = (int) ($_GET['id'] ?? 0);

$comando = "SELECT `filmes`.*, `usuarios`.`nome` AS `nome_usuario`
              FROM `filmes`
              LEFT JOIN `usuarios` ON `usuarios`.`id` = `filmes`.`id_usuario`
             WHERE `filmes`.`id` = ?";

$stm = $conexao->prepare($comando);
$stm->execute([$i]);

$filme = $stm->fetch(PDO::FETCH_ASSOC);

if (!$filme) {
  echo "<p><b>Filme não encontrado.</b></p>";
  echo "<p><a href='filmes.php'>Voltar para os filmes</a></p>";
  require('rodape.php');
  exit;
}

$logado = $_SESSION['id_usuario'] ?? 0;

$dono = ($logado == $filme['id_usuario']);

$stm = $conexao->prepare("SELECT `id` FROM `amigos` WHERE `id_usuario` = ? AND `id_amigo` = ?");
$stm->execute([$logado, $filme['id_usuario']]);
$amigo = (bool) $stm->fetch(PDO::FETCH_ASSOC);

$stm = $conexao->prepare("SELECT COUNT(*) FROM `curtidas` WHERE `id_filme` = ?");
$stm->execute([$i]);
$curtidas = $stm->fetchColumn();

$stm = $conexao->prepare("SELECT `id` FROM `curtidas` WHERE `id_filme` = ? AND `id_usuario` = ?");
$stm->execute([$i, $logado]);
$curti = (bool) $stm->fetch(PDO::FETCH_ASSOC);

if ($filme['classificacao'] == 0) {
  $classificacao = "L (livre)";
} else {
  $classificacao = $filme['classificacao'] . " anos";
}

$nome_usuario = htmlspecialchars($filme['nome_usuario'] ?? 'usuário removido');
?>
<h1><?= htmlspecialchars($filme['nome']) ?></h1>

<table border="1" cellpadding="6">
  <tr>
    <td rowspan="5" valign="top">
      <img src="<?= htmlspecialchars($filme['foto']) ?>" alt="Foto do filme" width="200">
    </td>
    <th align="left">Descrição</th>
    <td><?= htmlspecialchars($filme['descricao']) ?></td>
  </tr>
  <tr>
    <th align="left">Classificação indicativa</th>
    <td><?= $classificacao ?></td>
  </tr>
  <tr>
    <th align="left">Nota de <?= $nome_usuario ?></th>
    <td><?= $filme['nota_usuario'] ?>/10</td>
  </tr>
  <tr>
    <th align="left">Sugerido por</th>
    <td><?= $nome_usuario ?></td>
  </tr>
  <tr>
    <th align="left">Curtidas</th>
    <td><?= $curtidas ?></td>
  </tr>
</table>

<p><a href="<?= htmlspecialchars($filme['link']) ?>" target="_blank">Ver o filme</a></p>

<?php if ($logado): ?>
  <form action="curtir.php" method="post">
    <input type="hidden" name="id_filme" value="<?= $filme['id'] ?>">
    <button type="submit"><?= $curti ? "Descurtir" : "Curtir" ?></button>
  </form>
<?php else: ?>
  <p><a href="login.php">Faça login</a> para curtir.</p>
<?php endif; ?>

<hr>

<h2>Comentários</h2>

<?php if (!$logado): ?>
  <p><a href="login.php">Faça login</a> para ver e escrever comentários.</p>

<?php elseif (!$amigo && !$dono): ?>
  <p>
    <b>Só amigos de <?= $nome_usuario ?> podem ver e escrever comentários neste filme.</b>
    <a href="amigos.php">Solicitar amizade</a>
  </p>

<?php else: ?>

  <?php if ($amigo): ?>
    <form action="salva_comentario.php" method="post">
      <input type="hidden" name="id_filme" value="<?= $filme['id'] ?>">
      <p>
        <label for="comentario">Seu comentário:</label><br>
        <textarea name="comentario" id="comentario" rows="3" cols="50" maxlength="300" required></textarea>
      </p>
      <input type="submit" value="Comentar">
    </form>
  <?php else: ?>
    <p><i>Este filme é seu. Veja abaixo o que seus amigos comentaram.</i></p>
  <?php endif; ?>

  <?php
  $comando = "SELECT `comentarios`.*, `usuarios`.`nome` AS `nome_usuario`
                FROM `comentarios`
                LEFT JOIN `usuarios` ON `usuarios`.`id` = `comentarios`.`id_usuario`
               WHERE `comentarios`.`id_filme` = ?
               ORDER BY `comentarios`.`id` DESC";

  $stm = $conexao->prepare($comando);
  $stm->execute([$i]);

  $comentarios = $stm->fetchAll(PDO::FETCH_ASSOC);
  ?>

  <?php if (count($comentarios) == 0): ?>
    <p>Nenhum comentário ainda.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($comentarios as $c): ?>
        <li>
          <b><?= htmlspecialchars($c['nome_usuario'] ?? 'usuário removido') ?></b> disse:<br>
          <?= nl2br(htmlspecialchars($c['comentario'])) ?>
          <br><br>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

<?php endif; ?>
