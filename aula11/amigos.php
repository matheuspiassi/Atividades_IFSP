<?php
require('conexao.php');

$titulo = "Amigos";
require('topo.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['id_usuario']) || empty($_SESSION['id_usuario'])) {
  echo "<p><b>Você precisa estar logado para ver seus amigos.</b></p>";
  echo "<p><a href='login.php'>Fazer login</a></p>";
  exit;
}

$id = $_SESSION['id_usuario'];

// SOLICITAÇÕES RECEBIDAS
$comando = "SELECT pendente.id, usuarios.nome
              FROM pendente
              JOIN usuarios ON usuarios.id = pendente.id_usuario
             WHERE pendente.id_amigo = ?
             ORDER BY pendente.id DESC";

$stm = $conexao->prepare($comando);
$stm->execute([$id]);
$recebidas = $stm->fetchAll(PDO::FETCH_ASSOC);

// MEUS AMIGOS
$comando = "SELECT usuarios.id, usuarios.nome
              FROM amigos
              JOIN usuarios ON usuarios.id = amigos.id_amigo
             WHERE amigos.id_usuario = ?
             ORDER BY usuarios.nome";

$stm = $conexao->prepare($comando);
$stm->execute([$id]);
$amigos = $stm->fetchAll(PDO::FETCH_ASSOC);

// SOLICITAÇÕES ENVIADAS
$comando = "SELECT usuarios.nome
              FROM pendente
              JOIN usuarios ON usuarios.id = pendente.id_amigo
             WHERE pendente.id_usuario = ?
             ORDER BY pendente.id DESC";

$stm = $conexao->prepare($comando);
$stm->execute([$id]);
$enviadas = $stm->fetchAll(PDO::FETCH_ASSOC);

// OUTRAS PESSOAS
$comando = "SELECT id, nome FROM usuarios
             WHERE id <> ?
               AND id NOT IN (SELECT id_amigo FROM amigos WHERE id_usuario = ?)
               AND id NOT IN (SELECT id_amigo FROM pendente WHERE id_usuario = ?)
               AND id NOT IN (SELECT id_usuario FROM pendente WHERE id_amigo = ?)
             ORDER BY nome";

$stm = $conexao->prepare($comando);
$stm->execute([$id, $id, $id, $id]);
$outros = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Amigos</h1>

<h2>Solicitações recebidas</h2>
<?php if (count($recebidas) == 0): ?>
  <p>Nenhuma solicitação para aprovar.</p>
<?php else: ?>
  <table border="1" cellpadding="5">
    <?php foreach ($recebidas as $p): ?>
      <tr>
        <td><?= htmlspecialchars($p['nome']) ?> quer ser seu amigo(a)</td>
        <td>
          <form action="responde_amizade.php" method="post">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <button type="submit" name="acao" value="aprovar">Aprovar</button>
            <button type="submit" name="acao" value="recusar">Recusar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<hr>

<h2>Meus amigos</h2>
<?php if (count($amigos) == 0): ?>
  <p>Você ainda não tem amigos.</p>
<?php else: ?>
  <ul>
    <?php foreach ($amigos as $a): ?>
      <li><?= htmlspecialchars($a['nome']) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<hr>

<h2>Solicitações enviadas</h2>
<?php if (count($enviadas) == 0): ?>
  <p>Nenhuma solicitação aguardando aprovação.</p>
<?php else: ?>
  <ul>
    <?php foreach ($enviadas as $p): ?>
      <li><?= htmlspecialchars($p['nome']) ?> <i>(aguardando aprovação)</i></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<hr>

<h2>Outras pessoas</h2>
<?php if (count($outros) == 0): ?>
  <p>Não há mais ninguém para adicionar.</p>
<?php else: ?>
  <table border="1" cellpadding="5">
    <?php foreach ($outros as $u): ?>
      <tr>
        <td><?= htmlspecialchars($u['nome']) ?></td>
        <td>
          <form action="solicita_amizade.php" method="post">
            <input type="hidden" name="id_amigo" value="<?= $u['id'] ?>">
            <button type="submit">Solicitar amizade</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
