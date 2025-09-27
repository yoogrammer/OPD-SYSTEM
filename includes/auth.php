<?php
// includes/auth.php
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: ../login.php");
        exit();
    }
}

function loginUser($username, $password, $pdo) {
    $sql = "SELECT * FROM Hospital WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['hos_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['hospital_name'] = $user['hos_name'];
        return true;
    }
    return false;
}
?>