<?php
$titulo = "Cadastro de usuário";
require('topo.php');
?>
<h1>Cadastro de usuário</h1>

<form action="salva_usuario.php" method="post">
  <fieldset>
    <legend>Seus dados</legend>

    <p>
      <label for="nome">Nome:</label><br>
      <input type="text" name="nome" id="nome" maxlength="200" required>
    </p>

    <p>
      <label for="email">E-mail:</label><br>
      <input type="email" name="email" id="email" maxlength="200" required>
    </p>

    <p>
      <label for="senha">Senha:</label><br>
      <input type="password" name="senha" id="senha" required>
    </p>

    <p>
      Perfil:<br>
      <input type="radio" name="tipo" id="consumidor" value="consumidor" required>
      <label for="consumidor">Consumidor (quero enviar pacotes)</label><br>
      <input type="radio" name="tipo" id="entregador" value="entregador">
      <label for="entregador">Entregador (quero fazer entregas)</label>
    </p>

    <input type="submit" value="Cadastrar">
  </fieldset>
</form>

<p>Já tem conta? <a href="login.php">Entrar</a></p>

<?php require('rodape.php'); ?>
