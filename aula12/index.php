<?php
session_start();

$tipo = $_SESSION['tipo'] ?? '';

if ($tipo == 'consumidor') {
  header('Location: nova_entrega.php');
} elseif ($tipo == 'entregador') {
  header('Location: disponiveis.php');
} elseif ($tipo == 'gerente') {
  header('Location: painel.php');
} else {
  header('Location: login.php');
}
exit;
