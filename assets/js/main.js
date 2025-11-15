document.addEventListener('DOMContentLoaded', function() {
    const addRowBtn = document.getElementById('add_row');
    const itemsTableBody = document.querySelector('#invoice_items tbody');

    // Yeni Satır Ekleme
    if (addRowBtn) {
        addRowBtn.addEventListener('click', function() {
            const newRow = itemsTableBody.rows[itemsTableBody.rows.length - 1].cloneNode(true);
            // Yeni satırdaki inputları temizle
            newRow.querySelectorAll('input').forEach(input => {
                if(input.type === 'number') {
                    input.value = '0';
                } else {
                    input.value = '';
                }
            });
            itemsTableBody.appendChild(newRow);
            addEventListenersToInputs();
        });
    }

    // Toplamları Güncelleme Fonksiyonu
    function updateTotals() {
        let netTotal = 0;
        const rows = itemsTableBody.querySelectorAll('tr');

        rows.forEach(row => {
            const quantity = parseFloat(row.querySelector('input[name="quantity[]"]').value) || 0;
            const unitPrice = parseFloat(row.querySelector('input[name="unit_price[]"]').value) || 0;
            const itemTotal = quantity * unitPrice;

            row.querySelector('.item_total').textContent = itemTotal.toFixed(2);
            netTotal += itemTotal;
        });

        const taxRate = 0.20; // %20 KDV
        const taxAmount = netTotal * taxRate;
        const grandTotal = netTotal + taxAmount;

        document.getElementById('net_total').textContent = '₺' + netTotal.toFixed(2);
        document.getElementById('tax_base').textContent = '₺' + netTotal.toFixed(2); // KDV Matrahı
        document.getElementById('tax_amount').textContent = '₺' + taxAmount.toFixed(2);
        document.getElementById('grand_total').textContent = '₺' + grandTotal.toFixed(2);
    }

    // Tüm ilgili inputlara event listener ekle
    function addEventListenersToInputs() {
        const inputs = itemsTableBody.querySelectorAll('input[name="quantity[]"], input[name="unit_price[]"]');
        inputs.forEach(input => {
            input.removeEventListener('input', updateTotals); // Tekrar eklemeyi önle
            input.addEventListener('input', updateTotals);
        });
    }

    // Sayfa yüklendiğinde mevcut inputları dinle ve ilk hesaplamayı yap
    if (itemsTableBody) {
        addEventListenersToInputs();
        updateTotals(); // Sayfa yüklenir yüklenmez toplamları hesapla
    }
});
