<?php
require_once 'auth.php';
require_once 'config/database.php';

// Mevcut ayarları çek
$stmt = $pdo->prepare("SELECT * FROM settings LIMIT 1");
$stmt->execute();
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

// Eğer ayar yoksa, tüm anahtarları içeren boş bir dizi ata
if (!$settings) {
    $settings = [
        'company_name' => '',
        'company_address' => '',
        'company_tax_office' => '',
        'company_tax_number' => '',
        'company_website' => '',
        'logo_path' => '',
        'signature_path' => '',
        'invoice_start_number' => '1',
        'waybill_start_number' => '1'
    ];
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ayarlar - Fatura Sistemi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .form-section { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .form-section h3 { margin-top: 0; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <header><h1>Fatura Yönetim Sistemi</h1></header>
        <nav>
            <ul>
                <li><a href="index.php">Ana Sayfa</a></li>
                <li><a href="invoices.php">Faturalar</a></li>
                <li><a href="create_invoice.php">Yeni Fatura Oluştur</a></li>
                <li><a href="settings.php">Ayarlar</a></li>
                <li><a href="logout.php">Çıkış Yap</a></li>
            </ul>
        </nav>
        <main>
            <h2>Ayarlar</h2>
            <form action="save_settings.php" method="post" enctype="multipart/form-data">
                <div class="form-section">
                    <h3>Şirket Bilgileri</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="company_name">Şirket Adı / Unvanı</label>
                            <input type="text" id="company_name" name="company_name" value="<?php echo htmlspecialchars($settings['company_name']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="company_tax_office">Vergi Dairesi</label>
                            <input type="text" id="company_tax_office" name="company_tax_office" value="<?php echo htmlspecialchars($settings['company_tax_office']); ?>">
                        </div>
                         <div class="form-group">
                            <label for="company_address">Adres</label>
                            <textarea id="company_address" name="company_address" rows="3"><?php echo htmlspecialchars($settings['company_address']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="company_tax_number">VKN / TCKN</label>
                            <input type="text" id="company_tax_number" name="company_tax_number" value="<?php echo htmlspecialchars($settings['company_tax_number']); ?>">
                        </div>
                         <div class="form-group">
                            <label for="company_website">Web Sitesi</label>
                            <input type="text" id="company_website" name="company_website" value="<?php echo htmlspecialchars($settings['company_website']); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Dosyalar ve Numaralandırma</h3>
                     <div class="form-grid">
                        <div class="form-group">
                            <label for="logo">Logo (Mevcut: <?php echo basename($settings['logo_path'] ?? ''); ?>)</label>
                            <input type="file" id="logo" name="logo">
                            <input type="hidden" name="existing_logo" value="<?php echo htmlspecialchars($settings['logo_path'] ?? ''); ?>">
                            <?php if (!empty($settings['logo_path']) && file_exists($settings['logo_path'])): ?>
                                <img src="<?php echo htmlspecialchars($settings['logo_path']); ?>" alt="Mevcut Logo" style="max-width: 100px; margin-top: 10px;">
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="signature">İmza (Mevcut: <?php echo basename($settings['signature_path'] ?? ''); ?>)</label>
                            <input type="file" id="signature" name="signature">
                            <input type="hidden" name="existing_signature" value="<?php echo htmlspecialchars($settings['signature_path'] ?? ''); ?>">
                            <?php if (!empty($settings['signature_path']) && file_exists($settings['signature_path'])): ?>
                                <img src="<?php echo htmlspecialchars($settings['signature_path']); ?>" alt="Mevcut İmza" style="max-width: 100px; margin-top: 10px;">
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="invoice_start_number">Fatura Başlangıç No</label>
                            <input type="number" id="invoice_start_number" name="invoice_start_number" value="<?php echo htmlspecialchars($settings['invoice_start_number']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="waybill_start_number">İrsaliye Başlangıç No</label>
                            <input type="number" id="waybill_start_number" name="waybill_start_number" value="<?php echo htmlspecialchars($settings['waybill_start_number']); ?>">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn">Ayarları Kaydet</button>
            </form>
        </main>
        <footer><p>&copy; 2025 Fatura Sistemi</p></footer>
    </div>
</body>
</html>
