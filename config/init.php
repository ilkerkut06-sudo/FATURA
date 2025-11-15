<?php
// Uygulamanın merkezi başlatma dosyası

// 1. Oturum Yönetimini Başlat
// Oturum zaten başlatılmamışsa başlat
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Hata Kayıt Sistemini Aktif Hale Getir
require_once __DIR__ . '/error_handler.php';

// 3. Veritabanı Bağlantısını Kur
// Bu dosya, bağlantı başarılı olursa bir $pdo değişkeni tanımlar
require_once __DIR__ . '/database.php';

// (İsteğe bağlı) Gelecekte eklenebilecek diğer genel ayarlar veya fonksiyonlar
// Örneğin:
// define('APP_NAME', 'Fatura Sistemi');

?>
