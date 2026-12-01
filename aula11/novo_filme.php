<?php
$titulo = "Novo filme";
require('topo.php');
?>
<?php if (!isset($_SESSION['id_usuario'])): ?>
  <p><b>Você precisa estar logado para cadastrar um filme.</b></p>
  <p><a href="login.php">Fazer login</a></p>
<?php else: ?>
  <?php $maximo = min(18, $_SESSION['idade']); ?>

  <h1>Novo filme</h1>

  <form action="salva_filme.php" method="post" enctype="multipart/form-data">
    <fieldset>
      <legend>Dados do filme</legend>

      <p>
        <label for="nome">Nome do filme:</label><br>
        <input type="text" name="nome" id="nome" maxlength="200" required>
      </p>

      <p>
        <label for="desc">Descrição:</label><br>
        <input type="text" name="desc" id="desc" maxlength="300" required>
      </p>

      <p>
        <label for="foto">Foto:</label><br>
        <input type="file" name="foto" id="foto" accept="image/*" required>
      </p>

      <p>
        <label for="link">Link:</label><br>
        <input type="text" name="link" id="link" maxlength="200" placeholder="https://..." required>
      </p>

      <p>
        <label for="classificacao">Classificação indicativa (em anos):</label><br>
        <input type="number" name="classificacao" id="classificacao" min="0" max="<?= $maximo ?>" required><br>
        <small>
          Para classificação L (livre) digite 0.
          Você tem <?= $_SESSION['idade'] ?> anos, então pode cadastrar filmes de até <?= $maximo ?> anos.
        </small>
      </p>

      <p>
        <label for="nota">Sua nota (0 a 10):</label><br>
        <input type="number" name="nota" id="nota" min="0" max="10" required>
      </p>

      <input type="submit" value="Cadastrar filme">
    </fieldset>
  </form>
<?php endif; ?>
