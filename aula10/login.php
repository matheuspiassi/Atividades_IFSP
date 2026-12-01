<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>
<body>

  <h1>Login</h1>
  <hr>

  <form action="entrada.php" method="post">
    <table>
      <tr>
        <td><label for="email">E-mail:</label></td>
        <td><input type="email" name="email" id="email"></td>
      </tr>
      <tr>
        <td><label for="senha">Senha:</label></td>
        <td><input type="password" name="senha" id="senha"></td>
      </tr>
      <tr>
        <td></td>
        <td><input type="submit" value="Entrar"></td>
      </tr>
    </table>
  </form>

  <hr>
  <p>Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>

</body>
</html>
