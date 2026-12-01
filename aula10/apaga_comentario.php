<?php
// Aula 10 - apaga um comentário (só quem escreveu pode apagar)
require('conexao.php');

$id = (int) ($_POST['id'] ?? 0);

if (!isset($_SESSION['id'])) {
  $mensagem = "Você precisa estar logado para apagar um comentário.";
} else {
  // pega o dono do comentário e a oferta em que ele está
  $stm = $conexao->prepare("SELECT `id_usuario`, `id_oferta` FROM `comentarios` WHERE `id` = ?");
  $stm->execute([$id]);

  $comentario = $stm->fetch(PDO::FETCH_ASSOC);

  if (!$comentario) {
    $mensagem = "Comentário não encontrado.";
  } elseif ($comentario['id_usuario'] != $_SESSION['id']) {
    $mensagem = "Você só pode apagar os seus próprios comentários.";
  } else {
    $stm = $conexao->prepare("DELETE FROM `comentarios` WHERE `id` = ?");
    $stm->execute([$id]);

    // apagou: volta pra página da oferta
    header("Location: detalhe_oferta.php?id={$comentario['id_oferta']}");
    exit;
  }
}

$titulo = "Apagar comentário";
?>
<h2><?= $titulo ?></h2>
<hr>
<p><b><?= $mensagem ?></b></p>
<p><a href="ofertas.php">Voltar para as ofertas</a></p>
