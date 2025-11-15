<?php
// init.php dosyası zaten session_start() çağrısını yapıyor.
require_once __DIR__ . '/config/init.php';

// Eğer kullanıcı giriş yapmamışsa, login sayfasına yönlendir
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
