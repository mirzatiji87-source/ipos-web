@extends('layouts.app')

@section('title', 'Master Data Barang | iPos Web')
@section('breadcrumb', 'Master Data / Barang')
@section('page_heading', 'Master Data Barang')

@section('content')

<style>
    .inventory-page {
        color: #334155;
    }

    .inventory-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .inventory-heading p {
        color: #8291a3;
        font-size: 13px;
        margin-top: 6px;
    }

    .primary-btn {
        border: 0;
        background: #2563eb;
        color: white;
        padding: 11px 17px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }

    .primary-btn:hover {
        background: #1d4ed8;
    }

    .inventory-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }

    .inventory-stat {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 17px;
    }

    .inventory-stat small {
        color: #8998a9;
        font-size: 11px;
    }

    .inventory-stat h2 {
        margin-top: 9px;
        font-size: 22px;
    }

    .inventory-panel {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
    }

    .inventory-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 17px;
        gap: 12px;
        flex-wrap: wrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .inventory-toolbar input,
    .inventory-toolbar select {
        border: 1px solid #dce3ec;
        padding: 10px 12px;
        border-radius: 6px;
        font-size: 12px;
        outline: none;
        background: white;
    }

    .inventory-toolbar input {
        width: 260px;
        max-width: 100%;
    }

    .inventory-toolbar input:focus,
    .inventory-toolbar select:focus {
        border-color: #3b82f6;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .inventory-table {
        border-collapse: collapse;
        width: 100%;
        min-width: 850px;
        text-align: left;
    }

    .inventory-table th {
        background: #f8fafc;
        color: #718096;
        font-size: 11px;
        padding: 14px;
        white-space: nowrap;
    }

    .inventory-table td {
        border-top: 1px solid #edf0f4;
        padding: 15px 14px;
        font-size: 12px;
        white-space: nowrap;
    }

    .inventory-table tbody tr:hover {
        background: #f8fbff;
    }

    .item-name {
        font-weight: 600;
        color: #334155;
    }

    .item-code {
        color: #94a3b8;
        font-size: 10px;
        margin-top: 5px;
    }

    .stock-badge {
        background: #dcfce7;
        color: #15803d;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
    }

    .delete-btn {
        background: #fff1f2;
        color: #e11d48;
        border: 0;
        border-radius: 5px;
        padding: 7px 10px;
        cursor: pointer;
        font-size: 11px;
    }

    .delete-btn:hover {
        background: #ffe4e6;
    }

    .table-footer {
        border-top: 1px solid #e2e8f0;
        padding: 15px;
        font-size: 11px;
        color: #94a3b8;
    }

    .modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 100;
        background: rgba(15, 23, 42, .55);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }

    .modal-overlay[hidden] {
        display: none;
    }

    .modal-box {
        background: white;
        width: 100%;
        max-width: 560px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 0, 0, .15);
    }

    .modal-header {
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h2 {
        font-size: 16px;
    }

    .close-btn {
        border: 0;
        background: transparent;
        font-size: 23px;
        cursor: pointer;
        color: #64748b;
    }

    .item-form {
        padding: 20px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
    }

    .form-group input,
    .form-group select {
        border: 1px solid #dce3ec;
        padding: 11px;
        border-radius: 6px;
        font-size: 12px;
        min-width: 0;
    }

    .modal-footer {
        grid-column: 1 / -1;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 12px;
        border-top: 1px solid #e2e8f0;
    }

    .cancel-btn {
        background: #f1f5f9;
        border: 0;
        border-radius: 6px;
        padding: 10px 15px;
        cursor: pointer;
    }

    @media(max-width: 600px) {
        .inventory-stats {
            grid-template-columns: 1fr;
        }

        .item-form {
            grid-template-columns: 1fr;
        }

        .form-group.full,
        .modal-footer {
            grid-column: 1;
        }
    }
</style>

<div class="inventory-page">

    <div class="inventory-heading">
        <div>
            <p>Pengelolaan informasi produk dan persediaan toko.</p>
        </div>

        <button class="primary-btn" type="button" onclick="openModal()">
            + Tambah Barang
        </button>
    </div>

    <div class="inventory-stats">

        <div class="inventory-stat">
            <small>Total Barang (Demo)</small>
            <h2 id="totalItems">3</h2>
        </div>

        <div class="inventory-stat">
            <small>Kategori (Demo)</small>
            <h2 id="totalCategories">2</h2>
        </div>

        <div class="inventory-stat">
            <small>Barang Ditampilkan</small>
            <h2 id="visibleItems">3</h2>
        </div>

    </div>

    <div class="inventory-panel">

        <div class="inventory-toolbar">

            <input type="search" id="searchItem" placeholder="Cari kode atau nama barang...">

            <select id="categoryFilter">
                <option value="">Semua Kategori</option>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
            </select>

        </div>

        <div class="table-wrapper">

            <table class="inventory-table">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>KODE / NAMA BARANG</th>
                        <th>BARCODE</th>
                        <th>SATUAN</th>
                        <th>HARGA BELI</th>
                        <th>HARGA JUAL</th>
                        <th>STOK</th>
                        <th>KATEGORI</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody id="itemTable">

                    <tr data-category="Makanan">
                        <td>1</td>
                        <td>
                            <div class="item-name">Kopi Bubuk 200gr</div>
                            <div class="item-code">BRG-001</div>
                        </td>
                        <td>899000001</td>
                        <td>PCS</td>
                        <td>18000</td>
                        <td>24000</td>
                        <td><span class="stock-badge">25</span></td>
                        <td>Makanan</td>
                        <td>
                            <button class="delete-btn" onclick="deleteItem(this)">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr data-category="Makanan">
                        <td>2</td>
                        <td>
                            <div class="item-name">Gula Pasir 1kg</div>
                            <div class="item-code">BRG-002</div>
                        </td>
                        <td>899000002</td>
                        <td>PCS</td>
                        <td>14000</td>
                        <td>17000</td>
                        <td><span class="stock-badge">40</span></td>
                        <td>Makanan</td>
                        <td>
                            <button class="delete-btn" onclick="deleteItem(this)">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr data-category="Minuman">
                        <td>3</td>
                        <td>
                            <div class="item-name">Teh Celup</div>
                            <div class="item-code">BRG-003</div>
                        </td>
                        <td>899000003</td>
                        <td>BOX</td>
                        <td>8000</td>
                        <td>11000</td>
                        <td><span class="stock-badge">12</span></td>
                        <td>Minuman</td>
                        <td>
                            <button class="delete-btn" onclick="deleteItem(this)">
                                Hapus
                            </button>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="table-footer">
            Data di atas merupakan data contoh, bukan data asli iPos.
            <span id="resultInfo"></span>
        </div>

    </div>

</div>

<!-- MODAL TAMBAH BARANG -->

<div class="modal-overlay" id="itemModal" hidden>

    <div class="modal-box">

        <div class="modal-header">
            <h2>Tambah Barang</h2>

            <button type="button" class="close-btn" onclick="closeModal()">
                &times;
            </button>
        </div>

        <form class="item-form" id="itemForm">

            <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" id="itemCode" placeholder="BRG-004" required>
            </div>

            <div class="form-group">
                <label>Barcode</label>
                <input type="text" id="itemBarcode" placeholder="Nomor barcode">
            </div>

            <div class="form-group full">
                <label>Nama Barang</label>
                <input type="text" id="itemName" placeholder="Masukkan nama barang" required>
            </div>

            <div class="form-group">
                <label>Satuan</label>
                <input type="text" id="itemUnit" placeholder="PCS" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select id="itemCategory" required>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>

            <div class="form-group">
                <label>Harga Beli</label>
                <input type="number" id="purchasePrice" min="0" required>
            </div>

            <div class="form-group">
                <label>Harga Jual</label>
                <input type="number" id="sellingPrice" min="0" required>
            </div>

            <div class="form-group full">
                <label>Stok Awal (Demo)</label>
                <input type="number" id="itemStock" min="0" required>
            </div>

            <div class="modal-footer">

                <button type="button" class="cancel-btn" onclick="closeModal()">
                    Batal
                </button>

                <button type="submit" class="primary-btn">
                    Simpan Demo
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    const modal = document.getElementById('itemModal');
    const form = document.getElementById('itemForm');
    const table = document.getElementById('itemTable');

    function openModal() {
        form.reset();
        modal.hidden = false;
    }

    function closeModal() {
        modal.hidden = true;
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            }[char];
        });
    }

    function refreshTable() {
        const rows = [...table.querySelectorAll('tr')];

        const search = document
            .getElementById('searchItem')
            .value.toLowerCase();

        const category = document
            .getElementById('categoryFilter')
            .value;

        let visible = 0;

        rows.forEach((row, index) => {
            const matchesSearch =
                row.innerText.toLowerCase().includes(search);

            const matchesCategory =
                !category || row.dataset.category === category;

            const show = matchesSearch && matchesCategory;

            row.style.display = show ? '' : 'none';

            if (show) {
                visible++;
            }

            row.cells[0].textContent = index + 1;
        });

        document.getElementById('totalItems').textContent = rows.length;
        document.getElementById('visibleItems').textContent = visible;

        const categories = new Set(
            rows.map(row => row.dataset.category)
        );

        document.getElementById('totalCategories').textContent =
            categories.size;

        document.getElementById('resultInfo').textContent =
            ` | Menampilkan ${visible} dari ${rows.length} barang.`;
    }

    document.getElementById('searchItem')
        .addEventListener('input', refreshTable);

    document.getElementById('categoryFilter')
        .addEventListener('change', refreshTable);

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const code = document.getElementById('itemCode').value.trim();
        const barcode = document.getElementById('itemBarcode').value.trim();
        const name = document.getElementById('itemName').value.trim();
        const unit = document.getElementById('itemUnit').value.trim();
        const category = document.getElementById('itemCategory').value;

        const purchase = document.getElementById('purchasePrice').value;
        const selling = document.getElementById('sellingPrice').value;
        const stock = document.getElementById('itemStock').value;

        const duplicateCode = [...table.querySelectorAll('tr')]
            .some(row => row.querySelector('.item-code')
                .textContent.trim().toLowerCase() === code.toLowerCase());

        if (duplicateCode) {
            alert('Kode barang sudah digunakan.');
            return;
        }

        const values = [
            code, barcode, name, unit,
            purchase, selling, stock
        ];

        if (values.some(value => value === '') ||
            Number(purchase) < 0 ||
            Number(selling) < 0 ||
            Number(stock) < 0) {
            alert('Periksa kembali data barang.');
            return;
        }

        const row = document.createElement('tr');
        row.dataset.category = category;

        row.innerHTML = `
            <td></td>
            <td>
                <div class="item-name">${escapeHtml(name)}</div>
                <div class="item-code">${escapeHtml(code)}</div>
            </td>
            <td>${escapeHtml(barcode || '-')}</td>
            <td>${escapeHtml(unit)}</td>
            <td>${Number(purchase)}</td>
            <td>${Number(selling)}</td>
            <td><span class="stock-badge">${Number(stock)}</span></td>
            <td>${escapeHtml(category)}</td>
            <td>
                <button class="delete-btn" onclick="deleteItem(this)">
                    Hapus
                </button>
            </td>
        `;

        table.appendChild(row);

        closeModal();
        refreshTable();

        alert('Barang berhasil ditambahkan ke daftar demo.');
    });

    function deleteItem(button) {
        if (!confirm('Hapus barang dari daftar demo?')) {
            return;
        }

        button.closest('tr').remove();
        refreshTable();
    }

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    refreshTable();
</script>

@endsection