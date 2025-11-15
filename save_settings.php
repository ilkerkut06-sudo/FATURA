<?php
require_once 'auth.php';
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Form verilerini al
    $company_name = $_POST['company_name'];
    $company_address = $_POST['company_address'];
    $company_tax_office = $_POST['company_tax_office'];
    $company_tax_number = $_POST['company_tax_number'];
    $company_website = $_POST['company_website'];
    $invoice_start_number = $_POST['invoice_start_number'];
    $waybill_start_number = $_POST['waybill_start_number'];

    $logo_path = $_POST['existing_logo'] ?? '';
    $signature_path = $_POST['existing_signature'] ?? '';

    // Dosya Yükleme Yardımcı Fonksiyonu
    function handle_upload($file_key, $existing_path) {
        if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] == 0) {
            $target_dir = "uploads/";
            $file_name = uniqid() . '-' . basename($_FILES[$file_key]["name"]);
            $target_file = $target_dir . $file_name;

            // Boyut Kontrolü (2MB)
            if ($_FILES[$file_key]["size"] > 2000000) {
                die("Hata: Dosya boyutu çok büyük (maks. 2MB).");
            }

            // Tip Kontrolü
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
                die("Hata: Sadece JPG, JPEG, PNG & GIF dosyalarına izin verilir.");
            }

            if (move_uploaded_file($_FILES[$file_key]["tmp_name"], $target_file)) {
                return $target_file;
            } else {
                die("Hata: Dosya yüklenemedi.");
            }
        }
        return $existing_path; // Yeni dosya yoksa mevcut yolu koru
    }

    $logo_path = handle_upload('logo', $logo_path);
    $signature_path = handle_upload('signature', $signature_path);

    try {
        // Ayarlar tablosunda kayıt olup olmadığını kontrol et
        $stmt = $pdo->prepare("SELECT id FROM settings LIMIT 1");
        $stmt->execute();
        $setting = $stmt->fetch();

        if ($setting) {
            // Kayıt varsa güncelle
            $sql = "UPDATE settings SET company_name=?, company_address=?, company_tax_office=?, company_tax_number=?, company_website=?, invoice_start_number=?, waybill_start_number=?";
            $params = [$company_name, $company_address, $company_tax_office, $company_tax_number, $company_website, $invoice_start_number, $waybill_start_number];
            if ($logo_path) { $sql .= ", logo_path=?"; $params[] = $logo_path; }
            if ($signature_path) { $sql .= ", signature_path=?"; $params[] = $signature_path; }
            $sql .= " WHERE id=?";
            $params[] = $setting['id'];

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            // Kayıt yoksa ekle
            $stmt = $pdo->prepare("INSERT INTO settings (company_name, company_address, company_tax_office, company_tax_number, company_website, logo_path, signature_path, invoice_start_number, waybill_start_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$company_name, $company_address, $company_tax_office, $company_tax_number, $company_website, $logo_path, $signature_path, $invoice_start_number, $waybill_start_number]);
        }

        header("Location: settings.php?success=1");
        exit();

    } catch (PDOException $e) {
        die("Ayarlar kaydedilirken bir hata oluştu: " . $e->getMessage());
    }
}
?>
