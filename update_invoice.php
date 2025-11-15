<?php
require_once 'auth.php';
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Form verileri
    $invoice_id = $_POST['invoice_id'];
    $customer_name = $_POST['customer_name'];
    $tax_office = $_POST['tax_office'];
    $customer_address = $_POST['customer_address'];
    $tax_number = $_POST['tax_number'];

    $item_names = $_POST['item_name'];
    $quantities = $_POST['quantity'];
    $unit_prices = $_POST['unit_price'];

    // Toplamları yeniden hesapla
    $total_amount = 0;
    for ($i = 0; $i < count($item_names); $i++) {
        $total_amount += $quantities[$i] * $unit_prices[$i];
    }
    $tax_amount = $total_amount * 0.20; // %20 KDV
    $grand_total = $total_amount + $tax_amount;

    try {
        $pdo->beginTransaction();

        // Müşteri bilgilerini al (faturanın customer_id'sini bulmak için)
        $stmt = $pdo->prepare("SELECT customer_id FROM invoices WHERE id = ?");
        $stmt->execute([$invoice_id]);
        $invoice = $stmt->fetch();
        $customer_id = $invoice['customer_id'];

        // Müşteri bilgilerini güncelle
        $stmt = $pdo->prepare("UPDATE customers SET name=?, address=?, tax_office=?, tax_number=? WHERE id=?");
        $stmt->execute([$customer_name, $customer_address, $tax_office, $tax_number, $customer_id]);

        // Fatura ana tablosunu güncelle
        $stmt = $pdo->prepare("UPDATE invoices SET total_amount=?, tax_amount=?, grand_total=? WHERE id=?");
        $stmt->execute([$total_amount, $tax_amount, $grand_total, $invoice_id]);

        // Eski fatura kalemlerini sil
        $stmt = $pdo->prepare("DELETE FROM invoice_items WHERE invoice_id = ?");
        $stmt->execute([$invoice_id]);

        // Yeni fatura kalemlerini ekle
        $stmt = $pdo->prepare("INSERT INTO invoice_items (invoice_id, item_name, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)");
        for ($i = 0; $i < count($item_names); $i++) {
            $item_total = $quantities[$i] * $unit_prices[$i];
            $stmt->execute([$invoice_id, $item_names[$i], $quantities[$i], $unit_prices[$i], $item_total]);
        }

        $pdo->commit();

        header("Location: invoices.php?updated=1");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Fatura güncellenirken bir hata oluştu: " . $e->getMessage());
    }
}
?>
