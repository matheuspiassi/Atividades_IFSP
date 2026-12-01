<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de usuário</title>
</head>
<body>

  <h1>Cadastro de usuário</h1>
  <hr>

  <form action="salva_usuario.php" method="post">
    <table>
      <tr>
        <td><label for="email">E-mail:</label></td>
        <td><input type="email" name="email" id="email"></td>
      </tr>
      <tr>
        <td><label for="nome">Nome:</label></td>
        <td><input type="text" name="nome" id="nome"></td>
      </tr>
      <tr>
        <td><label for="senha">Senha:</label></td>
        <td><input type="password" name="senha" id="senha"></td>
      </tr>
      <tr>
        <td></td>
        <td><input type="submit" value="Cadastrar"></td>
      </tr>
    </table>
  </form>

  <hr>
  <p>Já tem conta? <a href="login.php">Entrar</a></p>

</body>
</html>
