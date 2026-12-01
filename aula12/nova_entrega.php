<?php
$titulo = "Nova entrega";
require('topo.php');

if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'consumidor') {
  echo "<p><b>Você precisa estar logado como consumidor para solicitar uma entrega.</b></p>";
  echo "<p><a href='login.php'>Fazer login</a></p>";
  require('rodape.php');
  exit;
}
?>
<h1>Solicitar entrega</h1>

<form action="salva_entrega.php" method="post">
  <fieldset>
    <legend>Dados do pacote</legend>

    <p>
      <label for="largura">Largura (cm):</label><br>
      <input type="number" name="largura" id="largura" min="0.01" step="0.01" required>
    </p>

    <p>
      <label for="altura">Altura (cm):</label><br>
      <input type="number" name="altura" id="altura" min="0.01" step="0.01" required>
    </p>

    <p>
      <label for="profundidade">Profundidade (cm):</label><br>
      <input type="number" name="profundidade" id="profundidade" min="0.01" step="0.01" required>
    </p>

    <p>
      <label for="peso">Peso (kg):</label><br>
      <input type="number" name="peso" id="peso" min="0.01" step="0.01" required>
    </p>

    <p>
      Conteúdo sensível?<br>
      <input type="radio" name="sensivel" id="sensivel_sim" value="1" required>
      <label for="sensivel_sim">Sim</label>
      <input type="radio" name="sensivel" id="sensivel_nao" value="0">
      <label for="sensivel_nao">Não</label>
    </p>

    <input type="submit" value="Solicitar entrega">
  </fieldset>
</form>

<p><a href="minhas_solicitacoes.php">Ver minhas solicitações</a></p>

<?php require('rodape.php'); ?>
