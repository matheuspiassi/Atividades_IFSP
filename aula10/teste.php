<?php
session_start();
?>
<?php if (isset($_SESSION['nome'])): ?>
  <p>Logado como: <b><?= $_SESSION['nome'] ?></b></p>
<?php else: ?>
  <p><a href="login.php">Fazer login</a></p>
<?php endif; ?>
