<?php
$titulo = "Login";
require('topo.php');
?>
<h1>Login</h1>

<form action="entrada.php" method="post">
  <fieldset>
    <legend>Entrar</legend>

    <p>
      <label for="email">E-mail:</label><br>
      <input type="email" name="email" id="email" required>
    </p>

    <p>
      <label for="senha">Senha:</label><br>
      <input type="password" name="senha" id="senha" required>
    </p>

    <input type="submit" value="Entrar">
  </fieldset>
</form>

<p>Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>

<?php require('rodape.php'); ?>
