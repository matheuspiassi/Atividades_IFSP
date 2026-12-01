<?php
require('conexao.php');

$id = (int) ($_GET['id'] ?? 0);
$logado = $_SESSION['id'] ?? 0;

$stm = $conexao->prepare("SELECT ofertas.*, usuarios.nome AS nome_usuario FROM ofertas LEFT JOIN usuarios ON usuarios.id = ofertas.id_usuario WHERE ofertas.id = ?");
$stm->execute([$id]);
$oferta = $stm->fetch(PDO::FETCH_ASSOC);

if (!$oferta) {
  echo "<p><b>Oferta não encontrada.</b></p>";
  echo "<p><a href='ofertas.php'>Voltar para as ofertas</a></p>";
  require('rodape.php');
  exit;
}
?>
<p><a href="ofertas.php">&lt;&lt; Voltar</a></p>

<h1><?= htmlspecialchars($oferta['nome']) ?></h1>
<hr>

<img src="<?= htmlspecialchars($oferta['foto']) ?>" alt="Foto da oferta" width="300">

<p><?= htmlspecialchars($oferta['descricao']) ?></p>

<p><b>Preço:</b> <?= htmlspecialchars($oferta['preco']) ?></p>
<p><b>Enviada por:</b> <?= htmlspecialchars($oferta['nome_usuario'] ?? 'Usuário removido') ?></p>

<p><a href="<?= htmlspecialchars($oferta['link']) ?>" target="_blank" rel="noopener noreferrer">Comprar</a></p>

<?php if ($logado && $logado == $oferta['id_usuario']): ?>
  <form action="apaga_oferta.php" method="post" onsubmit="return confirm('Apagar esta oferta e todos os comentários dela?')">
    <input type="hidden" name="id" value="<?= $oferta['id'] ?>">
    <button type="submit">Apagar oferta</button>
  </form>
<?php endif; ?>

<hr>

<h2>Comentários</h2>

<?php if ($logado): ?>
  <form action="salva_comentario.php" method="post">
    <input type="hidden" name="id_oferta" value="<?= $oferta['id'] ?>">
    <p>
      <label for="comentario">Seu comentário:</label><br>
      <textarea name="comentario" id="comentario" rows="4" cols="50" maxlength="300" required></textarea>
    </p>
    <input type="submit" value="Comentar">
  </form>
<?php else: ?>
  <p><a href="login.php">Faça login</a> para comentar.</p>
<?php endif; ?>

<?php
$stm = $conexao->prepare("SELECT comentarios.*, usuarios.nome AS nome_usuario FROM comentarios LEFT JOIN usuarios ON usuarios.id = comentarios.id_usuario WHERE comentarios.id_oferta = ? ORDER BY comentarios.id DESC");
$stm->execute([$id]);

$comentarios = $stm->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if (count($comentarios) == 0): ?>
  <p>Nenhum comentário ainda.</p>
<?php else: ?>
  <ul>
    <?php foreach ($comentarios as $c): ?>
      <li>
        <b><?= htmlspecialchars($c['nome_usuario'] ?? 'Usuário removido') ?></b> disse:<br>
        <?= nl2br(htmlspecialchars($c['comentario'])) ?>

        <?php if ($logado && $logado == $c['id_usuario']): ?>
          <form action="apaga_comentario.php" method="post" onsubmit="return confirm('Apagar este comentário?')">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <button type="submit">Apagar</button>
          </form>
        <?php endif; ?>
        <br>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
