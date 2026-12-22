<?php
require_once __DIR__ . "/../Model/db.php"; 
function validateName($Name)
{
    if($Name == "")
        {
            return "Name Required";
        }   
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
        {
            return "Phone Number Required";
        }
    // 11 digits starting with 011 to 019, optionally prefixed with +88 or 88.
    if(!preg_match("/^(?:\+88|88)?01[1-9]\d{8}$/",$Phone))
        {
            return "Enter a valid Bangladeshi number starting with 011 to 019 (e.g. 01712345678 or +8801712345678)";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Email Is Required";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}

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
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Strong@S123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
        {
            return "Confirm Password Is Required";
        }
    if($Password !== $ConfirmPassword)
        {
            return "Passwords do not match";
        }
    return "";
}

$Name = "";
$Phone = "";
$Email = "";
$UserName = "";
$Password = "";
$ConfirmPassword = "";

$NameError = "";
$PhoneError = "";
$EmailError = "";
$UserNameError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$RegistrationError = "";

if(isset($_POST["checkUser"]))
    {
       $UserName = trim($_POST["username"] ?? "");
       $UserNameError = validateUserName($UserName);
       if($UserNameError=="")
        {
             $db = new Database();
            if($db->userExist($UserName, ""))
                {
                    $UserNameError ="UserName Exist";
                }
        }
        echo $UserNameError =="" ? "<span class='message'> User Name Available </span>" :$UserNameError;
        exit(); 

    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["Name"] ?? "");
        $Phone = trim($_POST["Phone"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $ConfirmPassword = $_POST["confirmPassword"] ?? "";

        $NameError = validateName($Name);
        $PhoneError = validatePhone($Phone);
        $EmailError = validateEmail($Email);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

        if($NameError == "" && $PhoneError == "" && $EmailError == "" && $UserNameError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
            {
                $db = new Database();
                if($db->userExist($UserName, $Email))
                    {
                        $UserNameError = "Username or Email Already Exist";
                    }
                else
                    {
                        if ($db->createuser($Name, $Phone, $Email, $UserName, $Password))
                            {
                                header("Location: Login.php");
                                exit();
                            }
                        $RegistrationError = "Registration Failed, try again";
                    }
            }
    }
?>
