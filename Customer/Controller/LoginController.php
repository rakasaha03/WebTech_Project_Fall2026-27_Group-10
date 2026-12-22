<?php
require_once __DIR__ . "/../Model/db.php"; 

session_start();

function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Username Is Required";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password Is Required";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Bangladesh@123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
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

//check that rememeber selected or not
if(isset($_COOKIE["remember_customer"]))
{
    $UserName = $_COOKIE["remember_customer"];
    $Remember = true;
   
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                $db = new Database();
                $User = $db->loginUser($UserName, $Password);
            
                if($User)
                {
                session_regenerate_id(true);
                // Separate session names keep Admin, Customer and Manager logins apart.
                $_SESSION["customer_loged_in"] = true;
                $_SESSION["customer_username"] = $User["username"];
                $Message = "Loged In Succcess";

                if($Remember)
                    {
                        setcookie("remember_customer", $UserName, time() + 86400, "/");
                    }
                else{
                    setcookie("remember_customer", "", time() - 86400, "/");
                }
                // Go to the dashboard only after a successful login.
                header("Location: Dashboard.php");
                exit();
                }
                else
                {
                    $Message = "Invalid Username or Password";
                }
            }
    }
?>
