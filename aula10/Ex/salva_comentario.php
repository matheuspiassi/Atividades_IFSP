<?php
require('conexao.php');

$id_oferta = (int) ($_POST['id_oferta'] ?? 0);
$comentario = trim($_POST['comentario'] ?? '');

if (!isset($_SESSION['id'])) {
  $mensagem = "Você precisa estar logado para comentar.";
} elseif ($comentario == '') {
  $mensagem = "Escreva um comentário.";
} else {
  // a oferta precisa existir
  $stm = $conexao->prepare("SELECT `id` FROM `ofertas` WHERE `id` = ?");
  $stm->execute([$id_oferta]);

  if (!$stm->fetch(PDO::FETCH_ASSOC)) {
    $mensagem = "Oferta não encontrada.";
  } else {
    $comando = "INSERT INTO `comentarios` (`id`, `id_usuario`, `id_oferta`, `comentario`) VALUES (NULL, ?, ?, ?)";

    $stm = $conexao->prepare($comando);
    $stm->execute([$_SESSION['id'], $id_oferta, $comentario]);

    if ($stm->rowCount() > 0) {
      // salvou: volta pra página da oferta
      header("Location: detalhe_oferta.php?id=$id_oferta");
      exit;
    } else {
      $mensagem = "Erro ao salvar o comentário.";
    }
  }
}

$titulo = "Comentário";
?>
<h2><?= $titulo ?></h2>
<hr>
<p><b><?= $mensagem ?></b></p>

<?php if (isset($_SESSION['id'])): ?>
  <p><a href="detalhe_oferta.php?id=<?= $id_oferta ?>">Voltar para a oferta</a></p>
<?php else: ?>
  <p><a href="login.php">Fazer login</a></p>
<?php endif; ?>
