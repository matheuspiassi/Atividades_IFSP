<?php
// Cabeçalho de todas as páginas: abre a sessão e monta o menu lá em cima.
// Quem incluir este arquivo precisa definir $titulo antes.
// Na sessão ficam guardados: id_usuario, nome e idade.
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titulo) ?></title>
</head>
<body>

<p>
  [ <a href="filmes.php">Filmes</a> ]
<?php if (isset($_SESSION['id_usuario'])): ?>
  [ <a href="novo_filme.php">Novo filme</a> ]
  [ <a href="amigos.php">Amigos</a> ]
  [ <a href="sair.php">Sair</a> ]
  &nbsp;&nbsp; Olá, <b><?= htmlspecialchars($_SESSION['nome']) ?></b> (<?= $_SESSION['idade'] ?> anos)
<?php else: ?>
  [ <a href="login.php">Login</a> ]
  [ <a href="cadastro.php">Cadastro</a> ]
<?php endif; ?>
</p>
<hr>
