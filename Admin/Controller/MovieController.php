<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

if(empty($_SESSION["admin_loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

$db = new Database();
$Movies = $db->getMovies("now_showing");
?>
