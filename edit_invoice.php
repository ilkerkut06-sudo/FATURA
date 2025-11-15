<?php
require_once 'auth.php';
require_once 'config/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: invoices.php");
    exit();
}

$invoice_id = $_GET['id'];

try {
    // Fatura ve Müşteri Bilgilerini Çek
    $stmt = $pdo->prepare("SELECT i.*, c.name as customer_name, c.address as customer_address, c.tax_office, c.tax_number FROM invoices i JOIN customers c ON i.customer_id = c.id WHERE i.id = ?");
    $stmt->execute([$invoice_id]);
    $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$invoice) {
        die("Fatura bulunamadı.");
    }

    // Fatura Kalemlerini Çek
    $stmt = $pdo->prepare("SELECT * FROM invoice_items WHERE invoice_id = ?");
    $stmt->execute([$invoice_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Veri çekilirken bir hata oluştu: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Faturayı Düzenle - Fatura Sistemi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* create_invoice.php ile aynı stiller kullanılabilir */
        .form-section { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; } .form-section h3 { margin-top: 0; } .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; } .form-group { margin-bottom: 15px; } label { display: block; margin-bottom: 5px; } input[type="text"], input[type="date"], input[type="time"], input[type="number"], textarea { width: 100%; padding: 8px; box-sizing: border-box; } table { width: 100%; border-collapse: collapse; margin-top: 20px; } th, td { border: 1px solid #ddd; padding: 8px; text-align: left; } th { background-color: #f2f2f2; } .totals { float: right; width: 300px; margin-top: 20px; } .totals table { width: 100%; } .totals td { text-align: right; } .totals td:first-child { text-align: left; } .btn { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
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
            <h2>Faturayı Düzenle - <?php echo htmlspecialchars($invoice['invoice_number']); ?></h2>
            <form action="update_invoice.php" method="post">
                <input type="hidden" name="invoice_id" value="<?php echo $invoice_id; ?>">

                <div class="form-section">
                    <h3>Müşteri Bilgileri</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="customer_name">Müşteri Adı / Unvanı</label>
                            <input type="text" id="customer_name" name="customer_name" value="<?php echo htmlspecialchars($invoice['customer_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="tax_office">Vergi Dairesi</label>
                            <input type="text" id="tax_office" name="tax_office" value="<?php echo htmlspecialchars($invoice['tax_office']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="customer_address">Adres</label>
                            <textarea id="customer_address" name="customer_address" rows="3"><?php echo htmlspecialchars($invoice['customer_address']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="tax_number">VKN / TCKN</label>
                            <input type="text" id="tax_number" name="tax_number" value="<?php echo htmlspecialchars($invoice['tax_number']); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Fatura Kalemleri</h3>
                    <table id="invoice_items">
                        <thead>
                            <tr><th>Malzeme / Tanım</th><th>Miktar</th><th>Birim</th><th>Birim Fiyat</th><th>Toplam</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><input type="text" name="item_name[]" value="<?php echo htmlspecialchars($item['item_name']); ?>" required></td>
                                <td><input type="number" name="quantity[]" value="<?php echo htmlspecialchars($item['quantity']); ?>" step="any" required></td>
                                <td><input type="text" name="unit[]" value="Adet"></td>
                                <td><input type="number" name="unit_price[]" value="<?php echo htmlspecialchars($item['unit_price']); ?>" step="0.01" required></td>
                                <td class="item_total"><?php echo number_format($item['total_price'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <button type="button" id="add_row" class="btn" style="margin-top: 10px;">Yeni Satır Ekle</button>
                </div>

                <div class="totals">
                    <table>
                        <tr>
                            <td>Net Toplam Tutar</td>
                            <td id="net_total">₺0.00</td>
                        </tr>
                        <tr>
                            <td>KDV Matrahı</td>
                            <td id="tax_base">₺0.00</td>
                        </tr>
                        <tr>
                            <td>Katma Değer Vergisi (%20)</td>
                            <td id="tax_amount">₺0.00</td>
                        </tr>
                        <tr>
                            <td><strong>Genel Toplam</strong></td>
                            <td id="grand_total"><strong>₺0.00</strong></td>
                        </tr>
                    </table>
                </div>
                <div style="clear: both;"></div>
                <br>
                <button type="submit" class="btn">Faturayı Güncelle</button>
            </form>
        </main>
        <footer><p>&copy; 2025 Fatura Sistemi</p></footer>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>
