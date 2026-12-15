<?php
session_name("CINEBOOK_CUSTOMER");
session_start();

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}
session_destroy();

// "remember_customer" cookie is kept on purpose (Remember Me)
header("Location: ../View/Pages/Login.php");
exit();
?>
