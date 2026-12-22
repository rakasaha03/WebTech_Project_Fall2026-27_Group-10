<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

// Only logged-in customers can see the movies page.
if(empty($_SESSION["customer_loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

$db = new Database();
$NowShowing = $db->getMovies("now_showing");
$ComingSoon = $db->getMovies("coming_soon");

// Returns the poster file name if it exists in View/Images, otherwise "".
function posterFile($image)
{
    $file = basename((string)$image);
    return ($file !== "" && is_file(__DIR__ . "/../View/Images/" . $file)) ? $file : "";
}
?>
