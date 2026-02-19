<?php
require_once 'auth_check.php';
requireRole(['barista']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Barista - Ajukan Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Barista - Ajukan Permintaan Barang</h2>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?> | 
           <a href="logout.php">Logout</a></p>

        <!-- Form Pengajuan -->
        <form id="formPengajuan" enctype="multipart/form-data">
            <input type="hidden" id="pengajuan-id">
            
            <div id="items-container">
                <div class="item-row">
                    <select class="barang" required></select>
                    <input type="number" class="jumlah" min="1" value="1" required>
                    <button type="button" class="remove-item">🗑️</button>
                </div>
            </div>
            <button type="button" id="add-item">+ Tambah Barang</button><br><br>

            <label>Foto Bukti (Opsional):</label>
            <input type="file" id="foto" accept="image/*"><br><br>

            <button type="submit" id="btn-ajukan">Ajukan</button>
            <button type="button" id="btn-batal" style="display:none; background:#6c757d;">Batal Edit</button>
        </form>

        <h3>Riwayat Pengajuan</h3>
        <table border="1" id="tabelPengajuan">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <script>
        let barangList = [];
        let isEditing = false;

        async function loadBarang() {
            try {
                const res = await fetch('api/get_barang.php');
                barangList = await res.json();
                updateAllSelects();
            } catch (err) {
                console.error('Error loadBarang:', err);
            }
        }

        function updateAllSelects() {
            document.querySelectorAll('.barang').forEach(select => {
                const selected = select.value;
                select.innerHTML = '<option value="">-- Pilih Barang --</option>';
                barangList.forEach(b => {
                    const opt = document.createElement('option');
                    opt.value = b.id;
                    opt.textContent = `${b.nama} (${b.stok} ${b.satuan})`;
                    if (b.id == selected) opt.selected = true;
                    select.appendChild(opt);
                });
            });
        }

        document.getElementById('add-item').addEventListener('click', () => {
            const container = document.getElementById('items-container');
            const newRow = document.createElement('div');
            newRow.className = 'item-row';
            newRow.innerHTML = `
                <select class="barang" required>
                    <option value="">-- Pilih Barang --</option>
                </select>
                <input type="number" class="jumlah" min="1" value="1" required>
                <button type="button" class="remove-item">🗑️</button>
            `;
            container.appendChild(newRow);
            updateAllSelects();
        });

        document.addEventListener('click', e => {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.item-row').remove();
            }
        });

        document.getElementById('formPengajuan').addEventListener('submit', async (e) => {
            e.preventDefault();

            const items = [];
            let hasEmpty = false;

            document.querySelectorAll('.item-row').forEach(row => {
                const select = row.querySelector('.barang');
                const jumlahInput = row.querySelector('.jumlah');
                const barang_id = select.value;
                const jumlah = parseInt(jumlahInput.value) || 0;

                if (!barang_id) hasEmpty = true;
                if (barang_id && jumlah > 0) {
                    items.push({ barang_id, jumlah });
                }
            });

            if (hasEmpty) {
                alert('Harap pilih barang untuk semua baris.');
                return;
            }

            if (items.length === 0) {
                alert('Harap tambahkan minimal 1 barang.');
                return;
            }

            const formData = new FormData();
            formData.append('items', JSON.stringify(items));
            formData.append('foto', document.getElementById('foto').files[0] || '');

            const url = isEditing 
                ? `api/update_pengajuan.php?id=${document.getElementById('pengajuan-id').value}`
                : 'api/tambah_pengajuan.php';

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    body: formData
                });

                const result = await res.json();
                if (result.success) {
                    alert(isEditing ? 'Pengajuan berhasil diperbarui!' : 'Pengajuan berhasil diajukan!');
                    loadPengajuan();
                    resetForm();
                } else {
                    const errorMsg = result.error || 'Gagal mengirim pengajuan.';
                    alert(`❌ Error: ${errorMsg}`);
                    console.error('Error detail:', result);
                }
            } catch (err) {
                console.error('Error submit:', err);
                alert('Gagal mengirim pengajuan.');
            }
        });

        document.getElementById('btn-batal').addEventListener('click', () => {
            resetForm();
        });

        function resetForm() {
            isEditing = false;
            document.getElementById('pengajuan-id').value = '';
            document.getElementById('items-container').innerHTML = `
                <div class="item-row">
                    <select class="barang" required>
                        <option value="">-- Pilih Barang --</option>
                    </select>
                    <input type="number" class="jumlah" min="1" value="1" required>
                    <button type="button" class="remove-item">🗑️</button>
                </div>
            `;
            document.getElementById('foto').value = '';
            document.getElementById('btn-ajukan').textContent = 'Ajukan';
            document.getElementById('btn-batal').style.display = 'none';
            updateAllSelects();
        }

        async function loadPengajuan() {
            try {
                const res = await fetch('api/get_pengajuan.php');
                const pengajuan = await res.json();
                const tbody = document.querySelector('#tabelPengajuan tbody');
                tbody.innerHTML = '';

                pengajuan
                    .filter(p => p.diajukan_oleh === '<?= $_SESSION['username'] ?>' && p.status !== 'diterima')
                    .forEach(p => {
                        p.items.forEach(item => {
                            const row = tbody.insertRow();
                            const date = new Date(p.created_at);
                            
                            let fotoHtml = '-';
                            if (p.foto) {
                                fotoHtml = `<a href="uploads/${p.foto}" target="_blank">Lihat</a>`;
                            }

                            let aksiHtml = '';
                            if (p.status === 'terkirim') {
                                aksiHtml = `<button onclick="konfirmasiTerima(${p.id})">✅ Terima</button>`;
                            } else if (p.status === 'diajukan') {
                                aksiHtml = `
                                    <button onclick="editPengajuan(${p.id})">✏️ Edit</button>
                                    <button onclick="hapusPengajuan(${p.id})">🗑️ Hapus</button>
                                `;
                            } else {
                                aksiHtml = '<em>-</em>';
                            }

                            row.innerHTML = `
                                <td>${date.toLocaleString('id-ID')}</td>
                                <td>${item.nama_barang}</td>
                                <td>${item.jumlah}</td>
                                <td>${p.status}</td>
                                <td>${fotoHtml}</td>
                                <td>${aksiHtml}</td>
                            `;
                        });
                    });
            } catch (err) {
                console.error('Error loadPengajuan:', err);
            }
        }

        window.editPengajuan = async (id) => {
            const res = await fetch(`api/get_pengajuan_by_id.php?id=${id}`);
            const data = await res.json();
            
            if (!data || !data.items) return;

            isEditing = true;
            document.getElementById('pengajuan-id').value = id;
            document.getElementById('btn-ajukan').textContent = 'Simpan Perubahan';
            document.getElementById('btn-batal').style.display = 'inline-block';

            const container = document.getElementById('items-container');
            container.innerHTML = '';
            data.items.forEach((item, index) => {
                const newRow = document.createElement('div');
                newRow.className = 'item-row';
                newRow.innerHTML = `
                    <select class="barang" required>
                        <option value="">-- Pilih Barang --</option>
                    </select>
                    <input type="number" class="jumlah" min="1" value="${item.jumlah}" required>
                    <button type="button" class="remove-item">🗑️</button>
                `;
                container.appendChild(newRow);
            });
            updateAllSelects();
            
            setTimeout(() => {
                document.querySelectorAll('.barang').forEach((select, i) => {
                    if (data.items[i]) {
                        select.value = data.items[i].barang_id;
                    }
                });
            }, 100);
        };

        window.hapusPengajuan = async (id) => {
            if (!confirm('Hapus pengajuan ini?')) return;
            await fetch(`api/hapus_pengajuan.php?id=${id}`);
            loadPengajuan();
        };

        window.konfirmasiTerima = async (id) => {
            if (!confirm('Konfirmasi barang telah diterima?')) return;
            
            try {
                const res = await fetch('api/update_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, status: 'diterima' })
                });
                const result = await res.json();
                if (result.success) {
                    alert('Barang berhasil dikonfirmasi diterima!');
                    loadPengajuan();
                } else {
                    alert('Error: ' + (result.error || 'Gagal'));
                }
            } catch (err) {
                console.error('Error:', err);
                alert('Gagal konfirmasi.');
            }
        };

        loadBarang();
        loadPengajuan();
    </script>
</body>
</html>