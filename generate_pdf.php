<?php
require_once 'auth.php';
require_once 'config/database.php';
require_once 'lib/fpdf.php';

if (!isset($_GET['id'])) {
    die("Fatura ID'si belirtilmedi.");
}

$invoice_id = $_GET['id'];

try {
    // Veritabanından gerekli tüm verileri çek
    $stmt = $pdo->prepare("SELECT i.*, c.name as customer_name, c.address as customer_address, c.tax_office, c.tax_number FROM invoices i JOIN customers c ON i.customer_id = c.id WHERE i.id = ?");
    $stmt->execute([$invoice_id]);
    $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT * FROM invoice_items WHERE invoice_id = ?");
    $stmt->execute([$invoice_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT * FROM settings LIMIT 1");
    $stmt->execute();
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$settings) {
        // Ayarlar boşsa, PDF'in çökmesini önlemek için varsayılan değerler kullan
        $settings = [
            'company_name' => 'Şirket Adı Girilmemiş',
            'company_address' => 'Adres Girilmemiş',
            'company_website' => '',
            'company_tax_office' => '',
            'company_tax_number' => '',
            'logo_path' => ''
        ];
    }

} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e.getMessage());
}

class PDF extends FPDF
{
    // Gerekirse özel başlık veya alt bilgi fonksiyonları buraya eklenebilir
}

// PDF oluşturma
$pdf = new PDF('P', 'mm', 'A4');

// Fontları ekle
$pdf->AddFont('DejaVu', '', 'lib/font/ttf/DejaVuSans.ttf', true);
$pdf->AddFont('DejaVu', 'B', 'lib/font/ttf/DejaVuSans-Bold.ttf', true);

$pdf->AddPage();
$pdf->SetFont('DejaVu', '', 10);

// ---- ÜST BİLGİ ----
// Logo
// Not: Logo yolu ayarlar tablosundan gelmeli. Şimdilik sabit kodlanmış.
$logoPath = !empty($settings['logo_path']) ? $settings['logo_path'] : 'uploads/LOGOM.png';
if (file_exists($logoPath)) {
    $pdf->Image($logoPath, 10, 10, 40);
}

// e-Arşiv ve İmza
$imzaPath = 'uploads/IMZAM.png'; // Bu dosya adının sabit olduğunu varsayıyoruz
if (file_exists($imzaPath)) {
    $pdf->Image($imzaPath, 85, 20, 40);
}

// Şirket Bilgileri ( Logonun altı )
$pdf->SetY(45);
$pdf->SetFont('DejaVu', 'B', 10);
$pdf->Cell(0, 5, $settings['company_name']);
$pdf->Ln();
$pdf->SetFont('DejaVu', '', 9);
$pdf->MultiCell(100, 4, $settings['company_address']);
$pdf->Ln(2);
$pdf->Cell(20, 5, 'Web Sitesi :');
$pdf->Cell(80, 5, $settings['company_website']);
$pdf->Ln();
$pdf->Cell(20, 5, 'Vergi Dairesi :');
$pdf->Cell(80, 5, $settings['company_tax_office']);
$pdf->Ln();
$pdf->Cell(20, 5, 'Vergi No :');
$pdf->Cell(80, 5, $settings['company_tax_number']);
$pdf->Ln(10);

// Fatura Detayları Kutusu (Sağ Taraf)
$pdf->SetY(20);
$pdf->SetX(135);
$pdf->SetFillColor(240, 240, 240);
$pdf->SetDrawColor(200, 200, 200);
$detailBoxWidth = 65;
$pdf->MultiCell($detailBoxWidth, 7, "Özelleştirme No: TR1.2\nUBL Versiyon No: 2.1\nFatura Tipi: SATIŞ\nFatura No: " . $invoice['invoice_number'] . "\nFatura Tarihi: " . date('d.m.Y', strtotime($invoice['invoice_date'])) . "\nFatura Saati: " . date('H:i:s', strtotime($invoice['invoice_time'])) . "\nERP Fatura No: " . ($invoice['waybill_number'] ?? '') . "\nTaşıma No:", 1, 'L', true);
$pdf->Ln(15);


// ---- MÜŞTERİ BİLGİLERİ ----
$pdf->SetFont('DejaVu', 'B', 9);
$pdf->Cell(15, 6, 'SAYIN');
$pdf->Ln();
$pdf->SetFont('DejaVu', '', 9);
$pdf->Cell(0, 6, $invoice['customer_name']);
$pdf->Ln();
$pdf->MultiCell(100, 5, $invoice['customer_address']);
$pdf->Ln(2);
$pdf->Cell(25, 6, 'Vergi Dairesi:');
$pdf->Cell(0, 6, $invoice['tax_office']);
$pdf->Ln();
$pdf->Cell(25, 6, 'VKN / TCKN:');
$pdf->Cell(0, 6, $invoice['tax_number']);
$pdf->Ln(10);

// ---- FATURA KALEMLERİ TABLOSU ----
$pdf->SetFillColor(230, 230, 230);
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(50, 8, 'Malzeme No | Tanım', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Miktar', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Birim', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Birim Fiyat', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Toplam Tutar', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'KDV (%)', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Net Tutar', 1, 0, 'C', true);
$pdf->Ln();

$pdf->SetFont('DejaVu', '', 8);
$minRowHeight = 100; // Tablonun minimum yüksekliği
$currentY = $pdf->GetY();
foreach ($items as $item) {
    $pdf->Cell(50, 6, $item['item_name'], 1);
    $pdf->Cell(20, 6, $item['quantity'], 1, 0, 'R');
    $pdf->Cell(20, 6, 'Adet', 1, 0, 'C'); // Birim sabit varsayıldı
    $pdf->Cell(30, 6, number_format($item['unit_price'], 2, ',', '.') . ' TL', 1, 0, 'R');
    $pdf->Cell(30, 6, number_format($item['total_price'], 2, ',', '.') . ' TL', 1, 0, 'R');
    $pdf->Cell(20, 6, '20%', 1, 0, 'C'); // KDV sabit varsayıldı
    $pdf->Cell(20, 6, number_format($item['total_price'] * 1.20, 2, ',', '.') . ' TL', 1, 0, 'R');
    $pdf->Ln();
}

// Tabloyu minimum yüksekliğe tamamlamak için boş satırlar
$lastY = $pdf->GetY();
$emptySpace = $minRowHeight - ($lastY - $currentY);
if ($emptySpace > 0) {
    $pdf->MultiCell(190, $emptySpace, '', 'LRB', 1);
}

// ---- TOPLAMLAR BÖLÜMÜ ----
$pdf->SetY($pdf->GetY() - 2); // Biraz yukarı al
$pdf->SetX(120);
$totalsWidth = 80;
$pdf->SetFont('DejaVu', '', 9);
$pdf->Cell($totalsWidth, 7, 'Net Toplam Tutar: ' . number_format($invoice['total_amount'], 2, ',', '.') . ' TL', 1, 1, 'R');
$pdf->SetX(120);
$pdf->Cell($totalsWidth, 7, 'KDV Matrahı: ' . number_format($invoice['total_amount'], 2, ',', '.') . ' TL', 1, 1, 'R');
$pdf->SetX(120);
$pdf->Cell($totalsWidth, 7, 'Katma Değer Vergisi (%20): ' . number_format($invoice['tax_amount'], 2, ',', '.') . ' TL', 1, 1, 'R');
$pdf->SetX(120);
$pdf->SetFont('DejaVu', 'B', 9);
$pdf->Cell($totalsWidth, 7, 'Genel Toplam: ' . number_format($invoice['grand_total'], 2, ',', '.') . ' TL', 1, 1, 'R');
$pdf->Ln(5);

// ---- ALT BİLGİ ----
// Yazıyla Tutar
// Bu fonksiyon için harici bir kütüphane gerekir, şimdilik statik metin yazıyoruz.
$pdf->SetFont('DejaVu', 'B', 9);
$pdf->Cell(30, 6, 'Yazıyla Toplam:');
$pdf->SetFont('DejaVu', '', 9);
$pdf->Cell(0, 6, 'YirmiDokuzBinDört TL.');
$pdf->Ln(10);

$pdf->SetFont('DejaVu', '', 8);
$pdf->MultiCell(0, 4, "Vade Tarihi: 08.09.2025\nGENEL TOPLAM SAYIYLA : YirmiDokuzBinDört TL dir.\nBillingReference.InvoiceDocumentReference.ID 80925122\nİrsaliye yerine geçer.");

// PDF'i Çıktıla
$pdf->Output('I', $invoice['invoice_number'] . '.pdf');
?>
