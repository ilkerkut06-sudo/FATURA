<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Fatura Oluştur - Fatura Sistemi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .form-section { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .form-section h3 { margin-top: 0; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="date"], input[type="time"], input[type="number"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .totals { float: right; width: 300px; margin-top: 20px; }
        .totals table { width: 100%; }
        .totals td { text-align: right; }
        .totals td:first-child { text-align: left; }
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
            <h2>Yeni Fatura Oluştur</h2>
            <form action="save_invoice.php" method="post">
                <div class="form-section">
                    <h3>Fatura Bilgileri</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Fatura Tarihi</label>
                            <input type="text" value="<?php echo date('d.m.Y'); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Fatura Saati</label>
                            <input type="text" value="<?php echo date('H:i:s'); ?>" readonly>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Müşteri Bilgileri</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="customer_name">Müşteri Adı / Unvanı</label>
                            <input type="text" id="customer_name" name="customer_name" required>
                        </div>
                        <div class="form-group">
                            <label for="tax_office">Vergi Dairesi</label>
                            <input type="text" id="tax_office" name="tax_office">
                        </div>
                        <div class="form-group">
                            <label for="customer_address">Adres</label>
                            <textarea id="customer_address" name="customer_address" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="tax_number">VKN / TCKN</label>
                            <input type="text" id="tax_number" name="tax_number">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Fatura Kalemleri</h3>
                    <table id="invoice_items">
                        <thead>
                            <tr>
                                <th>Malzeme / Tanım</th>
                                <th>Miktar</th>
                                <th>Birim</th>
                                <th>Birim Fiyat</th>
                                <th>Toplam</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="item_name[]" required></td>
                                <td><input type="number" name="quantity[]" value="1" step="any" required></td>
                                <td><input type="text" name="unit[]" value="Adet"></td>
                                <td><input type="number" name="unit_price[]" value="0.00" step="0.01" required></td>
                                <td class="item_total">0.00</td>
                            </tr>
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
                <button type="submit" class="btn">Faturayı Kaydet</button>
            </form>
        </main>
        <footer><p>&copy; 2025 Fatura Sistemi</p></footer>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>
