<?php
require_once 'auth.php';
require_once 'config/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: invoices.php");
    exit();
}

$invoice_id = $_GET['id'];

try {
    $pdo->beginTransaction();

    // 1. Fatura kalemlerini sil
    $stmt = $pdo->prepare("DELETE FROM invoice_items WHERE invoice_id = ?");
    $stmt->execute([$invoice_id]);

    // 2. Faturayı sil
    $stmt = $pdo->prepare("DELETE FROM invoices WHERE id = ?");
    $stmt->execute([$invoice_id]);

    $pdo->commit();

    header("Location: invoices.php?deleted=1");
    exit();

} catch (Exception $e) {
    $pdo->rollBack();
    die("Fatura silinirken bir hata oluştu: " . $e->getMessage());
}
?>
