<?php
session_start();

// 1. DATA SOURCE: Initializing the handcrafted list
$users = [];
include 'users_data.php';

// 2. HELPER: Function to save the handcrafted list back to the file
function saveToFile($dataList) {
    $content = "<?php\n\$users = " . var_export($dataList, true) . ";\n?>";
    file_put_contents('users_data.php', $content);
}

// 3. HANDLE FORM SUBMISSIONS (Login/Signup)
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Check if the user is signing up
    if (isset($_POST['signup_action']) || strpos($_SERVER['HTTP_REFERER'], 'signup') !== false) {
        $users[$user] = [
            'password' => password_hash($pass, PASSWORD_DEFAULT),
            'tasks' => []
        ];
        saveToFile($users);
        echo "Account created! <a href='index.html'>Click here to login</a>";
    } 
    // Otherwise, handle Login
    else {
        if (isset($users[$user]) && password_verify($pass, $users[$user]['password'])) {
            $_SESSION['username'] = $user;
            header("Location: index.html?status=loggedin");
            exit();
        } else {
            echo "Invalid username or password. <a href='index.html'>Try again</a>";
        }
    }
}

// 4. HANDLE JAVASCRIPT FETCH (Syncing the UL list)
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if ($data && isset($data['tasks']) && isset($_SESSION['username'])) {
    $user = $_SESSION['username'];
    $users[$user]['tasks'] = $data['tasks'];
    saveToFile($users);
    echo "Tasks successfully saved to the PHP list.";
}
?>