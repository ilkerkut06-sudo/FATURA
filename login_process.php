<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        header("Location: login.php?error=emptyfields");
        exit();
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Şifre doğru, oturumu başlat
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            // Hatalı şifre veya kullanıcı adı
            header("Location: login.php?error=wrongcredentials");
            exit();
        }
    } catch (PDOException $e) {
        die("Giriş yapılırken bir hata oluştu: " . $e->getMessage());
    }
} else {
    // POST metodu dışında bir erişim olursa login sayfasına yönlendir
    header("Location: login.php");
    exit();
}
?>
