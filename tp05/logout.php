<?php
session_start();

session_unset();                 // vide les variables
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();               // détruit la session

header('Location: login.php?logout=1');
exit;