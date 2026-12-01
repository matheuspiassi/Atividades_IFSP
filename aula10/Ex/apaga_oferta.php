<?php
// Aula 10 - apaga uma oferta (só quem cadastrou pode apagar)
require('conexao.php');

$id = (int) ($_POST['id'] ?? 0);

if (!isset($_SESSION['id'])) {
  $mensagem = "Você precisa estar logado para apagar uma oferta.";
} else {
  // pega o dono da oferta
  $stm = $conexao->prepare("SELECT `id_usuario` FROM `ofertas` WHERE `id` = ?");
  $stm->execute([$id]);

  $oferta = $stm->fetch(PDO::FETCH_ASSOC);

  if (!$oferta) {
    $mensagem = "Oferta não encontrada.";
  } elseif ($oferta['id_usuario'] != $_SESSION['id']) {
    $mensagem = "Você só pode apagar as suas próprias ofertas.";
  } else {
    // tira os comentários antes, senão a oferta fica com comentário órfão
    $stm = $conexao->prepare("DELETE FROM `comentarios` WHERE `id_oferta` = ?");
    $stm->execute([$id]);

    $stm = $conexao->prepare("DELETE FROM `ofertas` WHERE `id` = ?");
    $stm->execute([$id]);

    // apagou: volta pra lista
    header('Location: ofertas.php');
    exit;
  }
}

$titulo = "Apagar oferta";
?>
<h2><?= $titulo ?></h2>
<hr>
<p><b><?= $mensagem ?></b></p>
<p><a href="ofertas.php">Voltar para as ofertas</a></p>
