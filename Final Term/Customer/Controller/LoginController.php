<?php
require_once __DIR__ . "/../Model/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_name("CINEBOOK_CUSTOMER");
    session_start();
}

if (isset($_SESSION["customer_logged_in"]) && $_SESSION["customer_logged_in"] === true) {
    header("Location: Home.php");
    exit();
}

function validateUserName($UserName)
{
    if ($UserName == "") {
        return "Username Is Required";
    }
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName)) {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validatePassword($Password)
{
    if ($Password == "") {
        return "Password Is Required";
    }
    if (strlen($Password) < 8) {
        return "Password Must be at least 8 characters";
    }
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Please follow the rules";
    }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

// COOKIE: pre-fill username if Remember Me was used
if (isset($_COOKIE["remember_customer"])) {
    $UserName = $_COOKIE["remember_customer"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if ($UserNameError == "" && $PasswordError == "") {
        $db = new Database();
        $Customer = $db->loginCustomer($UserName, $Password);

        if ($Customer) {
            // SESSION
            session_regenerate_id(true);
            $_SESSION["customer_logged_in"] = true;
            $_SESSION["customer_id"] = $Customer["id"];
            $_SESSION["customer_name"] = $Customer["name"];
            $_SESSION["customer_username"] = $Customer["username"];

            // COOKIE
            if ($Remember) {
                setcookie("remember_customer", $UserName, time() + 86400, "/");
            } else {
                setcookie("remember_customer", "", time() - 86400, "/");
            }

            header("Location: Home.php");
            exit();
        } else {
            $Message = "Invalid Username or Password";
        }
    }
}
?>
