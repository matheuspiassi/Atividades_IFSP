<?php
require('conexao.php');

$titulo = "Filmes";
require('topo.php');

$comando = "SELECT `filmes`.`id`, `filmes`.`nome`, `filmes`.`foto`, `filmes`.`classificacao`, `filmes`.`nota_usuario`,
                   `usuarios`.`nome` AS `nome_usuario`,
                   (SELECT COUNT(*) FROM `curtidas` WHERE `curtidas`.`id_filme` = `filmes`.`id`) AS `curtidas`
              FROM `filmes`
              LEFT JOIN `usuarios` ON `usuarios`.`id` = `filmes`.`id_usuario`
             ORDER BY `filmes`.`id` DESC";

$stm = $conexao->prepare($comando);
$stm->execute();

$filmes = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Filmes sugeridos</h1>

<?php if (count($filmes) == 0): ?>
  <p>Nenhum filme cadastrado ainda.</p>
<?php else: ?>
  <table border="1" cellpadding="5">
    <tr>
      <th>Foto</th>
      <th>Nome</th>
      <th>Classificação</th>
      <th>Nota</th>
      <th>Curtidas</th>
      <th>Por</th>
    </tr>

    <?php foreach ($filmes as $resultado): ?>
      <?php
      $foto = htmlspecialchars($resultado['foto']);
      $nome = htmlspecialchars($resultado['nome']);
      $nome_usuario = htmlspecialchars($resultado['nome_usuario'] ?? 'usuário removido');
      $classificacao = $resultado['classificacao'] == 0 ? "L" : $resultado['classificacao'] . " anos";
      $link = "detalhe_filme.php?id=" . $resultado['id'];
      ?>
      <tr>
        <td><a href="<?= $link ?>"><img src="<?= $foto ?>" alt="Foto do filme" width="80"></a></td>
        <td><a href="<?= $link ?>"><?= $nome ?></a></td>
        <td><?= $classificacao ?></td>
        <td><?= $resultado['nota_usuario'] ?>/10</td>
        <td><?= $resultado['curtidas'] ?></td>
        <td><?= $nome_usuario ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
