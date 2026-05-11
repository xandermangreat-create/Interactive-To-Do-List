<?php
session_start();

// 1. DATA STORAGE (This array is physically updated in this file)
$users = [];

// 2. SELF-UPDATE LOGIC (Writes back to this exact file)
function update($data) {
    $file = __FILE__;
    $code = file_get_contents($file);
    $export = var_export($data, true);
    $newCode = preg_replace('/\$users = \[.*?\];/s', '$users = ' . $export . ';', $code, 1);
    file_put_contents($file, $newCode);
}

// 3. SERVER ACTIONS (Login, Signup, and Sync)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // A. Handle JSON Sync (Syncing tasks from JS)
    $json = json_decode(file_get_contents('php://input'), true);
    if ($json && isset($_SESSION['username'])) {
        $users[$_SESSION['username']]['tasks'] = $json['tasks'];
        update($users);
        exit();
    }

    // B. Handle Form Submissions
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';

    if (isset($_POST['signup'])) {
        $users[$u] = ['password' => password_hash($p, PASSWORD_DEFAULT), 'tasks' => []];
        update($users);
    } elseif (isset($_POST['login'])) {
        if (password_verify($p, $users[$u]['password'] ?? '')) {
            $_SESSION['username'] = $u;
        }
    }
}
?>