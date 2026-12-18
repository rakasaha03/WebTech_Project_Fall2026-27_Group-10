<?php
require_once __DIR__ . '/db.php';
session_start();

// If the page is opened directly without submitting the form, redirect to the login page
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../ManagerLogin.html');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

$emailError    = '';
$passwordError = '';
$resultError   = '';

// ---------- PHP validation ----------
if ($email === '') {
    $emailError = 'Please enter the email';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $emailError = 'Please enter a valid email address';
}

if ($password === '') {
    $passwordError = 'Please enter the password';
}

// ---------- Database check ----------
if ($emailError === '' && $passwordError === '') {
    try {
        $stmt = db()->prepare('SELECT id, name, email, username, password FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // ---------- Session ----------
            session_regenerate_id(true);
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['name']     = $user['name'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['username'] = $user['username'];

            // ---------- Cookie (Remember my email) ----------
            // Only the email is stored in the cookie, never the password. It is not httponly so Login.js can read it.
            if ($remember) {
                setcookie('cinebook_email', $user['email'], time() + 60 * 60 * 24 * 30, '/');
            } else {
                setcookie('cinebook_email', '', time() - 3600, '/');
            }

            header('Location: ../Page/ManagerHome.html');
            exit;
        }
        $resultError = 'Wrong email or password.';
    } catch (PDOException $ex) {
        error_log('CineBook login DB error: ' . $ex->getMessage());
        // Code 1049 = database missing, 1045 = wrong root password, 1146 = table missing, 2002 = MySQL is off
        $resultError = 'Database error (' . $ex->getCode() . '): ' . $ex->getMessage();
    }
}

// If there is an error, redirect back to ManagerLogin.html with the error messages
$query = http_build_query([
    'email'         => $email,
    'emailError'    => $emailError,
    'passwordError' => $passwordError,
    'resultError'   => $resultError,
]);
header('Location: ../ManagerLogin.html?' . $query);
exit;
