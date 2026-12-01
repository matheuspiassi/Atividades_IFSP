<?php
require('conexao.php');

$nome_original = $_FILES['foto']['name'];
$nome_tmp = $_FILES['foto']['tmp_name'];
$destino = "imagens/$nome_original";

$logado = isset($_SESSION['id']);

if ($logado) {
  move_uploaded_file($nome_tmp, $destino);

  $id = $_SESSION['id'];
  $n = $_POST['nome'];
  $d = $_POST['desc'];
  $f = "$destino";
  $l = $_POST['link'];
  $v = $_POST['valor'];

  $comando = "INSERT INTO `ofertas` (`id`, `id_usuario`, `nome`, `descricao`, `foto`, `link`, `preco`) VALUES (NULL, '$id', '$n', '$d', '$f', '$l', '$v')";

  $linhas = $conexao->exec($comando);
}
?>
<?php if (!$logado): ?>
  <p><a href="login.php">Fazer login</a></p>
<?php elseif ($linhas > 0): ?>
  <p>Oferta foi cadastrada com sucesso!</p>
  <p><a href="ofertas.php">Ver ofertas</a></p>
<?php else: ?>
  <p>Erro no cadastro da oferta.</p>
  <p><a href="nova_oferta.php">Tentar de novo</a></p>
<?php endif; ?>
