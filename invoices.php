<?php
require_once 'auth.php';
require_once 'config/database.php';

<?php
$search_term = isset($_GET['search']) ? $_GET['search'] : '';

// Faturaları veritabanından çek
$sql = "SELECT i.id, i.invoice_number, c.name as customer_name, i.invoice_date, i.grand_total
        FROM invoices i
        JOIN customers c ON i.customer_id = c.id";

if (!empty($search_term)) {
    $sql .= " WHERE c.name LIKE ? OR i.invoice_number LIKE ?";
}

$sql .= " ORDER BY i.invoice_date DESC";
$stmt = $pdo->prepare($sql);

if (!empty($search_term)) {
    $stmt->execute(['%' . $search_term . '%', '%' . $search_term . '%']);
} else {
    $stmt->execute();
}
$invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Faturalar - Fatura Sistemi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .actions a { margin-right: 10px; text-decoration: none; }
        .search-form { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Fatura Yönetim Sistemi</h1>
        </header>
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
            <h2>Faturalar</h2>
            <form action="invoices.php" method="get" class="search-form">
                <input type="text" name="search" placeholder="Müşteri adı veya fatura no ile ara..." value="<?php echo htmlspecialchars($search_term); ?>" style="width: 80%; padding: 10px; box-sizing: border-box;">
                <button type="submit" style="padding: 10px;">Ara</button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Fatura No</th>
                        <th>Müşteri Adı</th>
                        <th>Tarih</th>
                        <th>Tutar</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($invoice['invoice_number']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['customer_name']); ?></td>
                        <td><?php echo date('d.m.Y', strtotime($invoice['invoice_date'])); ?></td>
                        <td>₺<?php echo number_format($invoice['grand_total'], 2, ',', '.'); ?></td>
                        <td class="actions">
                            <a href="edit_invoice.php?id=<?php echo $invoice['id']; ?>">Düzenle</a>
                            <a href="delete_invoice.php?id=<?php echo $invoice['id']; ?>" onclick="return confirm('Bu faturayı silmek istediğinizden emin misiniz?');">Sil</a>
                            <a href="generate_pdf.php?id=<?php echo $invoice['id']; ?>" target="_blank">PDF</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
        <footer>
            <p>&copy; 2025 Fatura Sistemi</p>
        </footer>
    </div>
</body>
</html>
