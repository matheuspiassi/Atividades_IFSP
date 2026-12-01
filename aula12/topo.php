<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

$tipo_logado = $_SESSION['tipo'] ?? '';

$nomes_status = [
  'disponivel' => 'Disponível',
  'em_rota' => 'Em rota',
  'entregue' => 'Entregue',
  'cancelado' => 'Cancelado',
];

function numero($valor) {
  return str_replace('.', ',', (float) $valor);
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
<?php if ($tipo_logado == 'consumidor'): ?>
  [ <a href="nova_entrega.php">Nova entrega</a> ]
  [ <a href="minhas_solicitacoes.php">Minhas solicitações</a> ]
<?php elseif ($tipo_logado == 'entregador'): ?>
  [ <a href="disponiveis.php">Entregas disponíveis</a> ]
  [ <a href="minhas_entregas.php">Minhas entregas</a> ]
<?php elseif ($tipo_logado == 'gerente'): ?>
  [ <a href="painel.php">Painel</a> ]
<?php endif; ?>

<?php if (isset($_SESSION['id_usuario'])): ?>
  [ <a href="sair.php">Sair</a> ]
  &nbsp;&nbsp; Olá, <b><?= htmlspecialchars($_SESSION['nome']) ?></b> (<?= $tipo_logado ?>)
<?php else: ?>
  [ <a href="login.php">Login</a> ]
  [ <a href="cadastro.php">Cadastro</a> ]
<?php endif; ?>
</p>
<hr>
