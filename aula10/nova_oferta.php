<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nova oferta</title>
</head>
<body>

  <h1>Nova oferta</h1>
  <hr>

  <form action="salva_oferta.php" method="post" enctype="multipart/form-data">
    <table>
      <tr>
        <td><label for="nome">Nome da oferta:</label></td>
        <td><input type="text" name="nome" id="nome"></td>
      </tr>
      <tr>
        <td><label for="desc">Descrição:</label></td>
        <td><input type="text" name="desc" id="desc"></td>
      </tr>
      <tr>
        <td><label for="foto">Foto:</label></td>
        <td><input type="file" name="foto" id="foto"></td>
      </tr>
      <tr>
        <td><label for="link">Link:</label></td>
        <td><input type="text" name="link" id="link"></td>
      </tr>
      <tr>
        <td><label for="valor">Valor:</label></td>
        <td><input type="text" name="valor" id="valor"></td>
      </tr>
      <tr>
        <td></td>
        <td><input type="submit" value="Cadastrar oferta"></td>
      </tr>
    </table>
  </form>

  <hr>
  <p><a href="ofertas.php">Ver ofertas</a></p>

</body>
</html>
