<?php
require('conexao.php');

session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'consumidor') {
  $mensagem = "Você precisa estar logado como consumidor para solicitar uma entrega.";
} else {
  $id = $_SESSION['id_usuario'];

  $largura = $_POST['largura'] ?? '';
  $altura = $_POST['altura'] ?? '';
  $profundidade = $_POST['profundidade'] ?? '';
  $peso = $_POST['peso'] ?? '';
  $sensivel = $_POST['sensivel'] ?? '';

  if ($largura == '' || $altura == '' || $profundidade == '' || $peso == '' || $sensivel == '') {
    $mensagem = "Preencha todos os campos.";
  } elseif (!is_numeric($largura) || !is_numeric($altura) || !is_numeric($profundidade) || !is_numeric($peso)) {
    $mensagem = "As medidas e o peso precisam ser números.";
  } elseif ($largura <= 0 || $altura <= 0 || $profundidade <= 0 || $peso <= 0) {
    $mensagem = "As medidas e o peso precisam ser maiores que zero.";
  } elseif ($sensivel != '0' && $sensivel != '1') {
    $mensagem = "Informe se o conteúdo é sensível ou não.";
  } else {
    $comando = "INSERT INTO `entregas` (`id`, `id_consumidor`, `id_entregador`, `largura`, `altura`, `profundidade`, `peso`, `sensivel`, `status`) VALUES (NULL, ?, NULL, ?, ?, ?, ?, ?, 'disponivel')";

    $stm = $conexao->prepare($comando);
    $stm->execute([$id, $largura, $altura, $profundidade, $peso, $sensivel]);

    if ($stm->rowCount() > 0) {
      header('Location: minhas_solicitacoes.php');
      exit;
    } else {
      $mensagem = "Erro ao salvar a entrega.";
    }
  }
}

$titulo = "Nova entrega";
require('topo.php');
?>
<p><b><?= $mensagem ?></b></p>

<?php if (isset($_SESSION['id_usuario'])): ?>
  <p><a href="nova_entrega.php">Voltar</a></p>
<?php else: ?>
  <p><a href="login.php">Fazer login</a></p>
<?php endif; ?>

<?php require('rodape.php'); ?>
