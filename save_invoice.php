<?php
require_once 'auth.php';
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Müşteri bilgileri
    $customer_name = $_POST['customer_name'];
    $tax_office = $_POST['tax_office'];
    $customer_address = $_POST['customer_address'];
    $tax_number = $_POST['tax_number'];

    // Fatura kalemleri
    $item_names = $_POST['item_name'];
    $quantities = $_POST['quantity'];
    $unit_prices = $_POST['unit_price'];

    try {
        $pdo->beginTransaction();

        // Ayarlardan başlangıç numarasını ve en son faturayı çek
        $stmt = $pdo->prepare("SELECT invoice_start_number FROM settings LIMIT 1");
        $stmt->execute();
        $settings = $stmt->fetch();
        $start_number = $settings && $settings['invoice_start_number'] ? $settings['invoice_start_number'] : 1;

        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM invoices");
        $stmt->execute();
        $invoice_count = $stmt->fetch()['count'];

        $next_invoice_number = $start_number + $invoice_count;

        // Fatura numarasını formatla (ör: EVO202500000128)
        $invoice_prefix = 'EVO' . date('Y');
        $invoice_number = $invoice_prefix . str_pad($next_invoice_number, 8, '0', STR_PAD_LEFT);

        $invoice_date = date('Y-m-d');
        $invoice_time = date('H:i:s');

        // Toplamları hesapla
        $total_amount = 0;
        for ($i = 0; $i < count($item_names); $i++) {
            $total_amount += $quantities[$i] * $unit_prices[$i];
        }
        $tax_amount = $total_amount * 0.20; // %20 KDV
        $grand_total = $total_amount + $tax_amount;

        // Müşteriyi bul veya oluştur
        $stmt = $pdo->prepare("SELECT id FROM customers WHERE tax_number = ? AND tax_number != ''");
        $stmt->execute([$tax_number]);
        $customer = $stmt->fetch();

        if ($customer) {
            $customer_id = $customer['id'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO customers (name, address, tax_office, tax_number) VALUES (?, ?, ?, ?)");
            $stmt->execute([$customer_name, $customer_address, $tax_office, $tax_number]);
            $customer_id = $pdo->lastInsertId();
        }

        // Faturayı kaydet
        $stmt = $pdo->prepare("INSERT INTO invoices (customer_id, invoice_number, invoice_date, invoice_time, total_amount, tax_amount, grand_total) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$customer_id, $invoice_number, $invoice_date, $invoice_time, $total_amount, $tax_amount, $grand_total]);
        $invoice_id = $pdo->lastInsertId();

        // Fatura kalemlerini kaydet
        $stmt = $pdo->prepare("INSERT INTO invoice_items (invoice_id, item_name, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)");
        for ($i = 0; $i < count($item_names); $i++) {
            $item_total = $quantities[$i] * $unit_prices[$i];
            $stmt->execute([$invoice_id, $item_names[$i], $quantities[$i], $unit_prices[$i], $item_total]);
        }

        $pdo->commit();

        header("Location: invoices.php?success=1");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Fatura kaydedilirken bir hata oluştu: " . $e->getMessage());
    }
}
?>
