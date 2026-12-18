<?php
// ManagerHome.html calls this to check whether a session exists (returns JSON)
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store');

if (isset($_SESSION['user_id'])) {
    echo json_encode(['loggedIn' => true, 'name' => $_SESSION['name']]);
} else {
    echo json_encode(['loggedIn' => false]);
}
