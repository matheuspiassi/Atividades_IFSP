<?php
require('conexao.php');

$comando = "SELECT `id`, `foto`, `preco` FROM `ofertas` ORDER BY `id` DESC";

$stm = $conexao->prepare($comando);
$stm->execute();
?>
<h1>Ofertas</h1>
<hr>

<?php while ($resultado = $stm->fetch(PDO::FETCH_ASSOC)): ?>
  <p>
    <a href="detalhe_oferta.php?id=<?= $resultado['id'] ?>">
      <img src="<?= $resultado['foto'] ?>" height="100">
    </a>
  </p>
  <h2><?= $resultado['preco'] ?></h2>
  <hr>
<?php endwhile; ?>
