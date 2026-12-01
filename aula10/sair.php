<?php
// Encerra a sessão do usuário (logout)
session_start();

// esvazia tudo que estava guardado na sessão
$_SESSION = array();

// apaga também o cookie da sessão, se o PHP estiver usando cookie
if (ini_get("session.use_cookies")) {
  $params = session_get_cookie_params();

  setcookie(
    session_name(),
    '',
    time() - 42000,
    $params["path"],
    $params["domain"],
    $params["secure"],
    $params["httponly"]
  );
}

// e por fim destrói a sessão
session_destroy();
?>
<p>Fim da sessão!</p>
<p><a href="login.php">Entrar de novo</a></p>
