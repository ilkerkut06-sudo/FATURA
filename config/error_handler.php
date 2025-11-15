<?php
// Hata raporlamayı en üst seviyeye ayarla
ini_set('display_errors', 0); // Hataları ekranda gösterme
ini_set('log_errors', 1); // Hataları kaydet
error_reporting(E_ALL);

// Hata kayıt dosyasının yolu
define('LOG_FILE', __DIR__ . '/../logs/app.log');

// Özel Exception Handler
function custom_exception_handler($exception) {
    $error_message = "Uncaught Exception: " . $exception->getMessage() . "\n";
    $error_message .= "File: " . $exception->getFile() . " on line " . $exception->getLine() . "\n";
    $error_message .= "Stack Trace:\n" . $exception->getTraceAsString() . "\n";
    log_error($error_message);
    // Kullanıcıya genel bir hata mesajı göster
    http_response_code(500);
    echo "Beklenmedik bir sunucu hatası oluştu. Lütfen daha sonra tekrar deneyin.";
}

// Özel Error Handler
function custom_error_handler($errno, $errstr, $errfile, $errline) {
    // @ operatörü ile bastırılan hataları yoksay
    if (!(error_reporting() & $errno)) {
        return false;
    }

    $error_message = "Error [$errno]: $errstr\n";
    $error_message .= "File: $errfile on line $errline\n";

    // Geri izlemeyi (backtrace) yakala
    ob_start();
    debug_print_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
    $error_message .= "Backtrace:\n" . ob_get_clean() . "\n";

    log_error($error_message);

    // PHP'nin dahili hata yöneticisinin de çalışmasına izin ver (loglama için)
    // ancak ekrana bir şey basmasını engelle
    return true;
}

// Hataları dosyaya yazan fonksiyon
function log_error($message) {
    $timestamp = date("Y-m-d H:i:s");
    $log_entry = "[$timestamp] " . $message . "--------------------------------------------------\n";

    // Dosyaya ekleme modunda yaz
    file_put_contents(LOG_FILE, $log_entry, FILE_APPEND);
}

// Handler'ları ayarla
set_exception_handler('custom_exception_handler');
set_error_handler('custom_error_handler');

?>
