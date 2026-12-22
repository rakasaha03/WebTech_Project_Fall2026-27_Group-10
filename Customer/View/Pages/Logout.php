<?php
session_start();
// Only end this part's login; other CineBook parts share the same session.
unset($_SESSION["customer_loged_in"], $_SESSION["customer_username"]);
session_regenerate_id(true);
header("Location: Login.php");
exit();
