<?php
require_once 'auth_check.php';
requireRole(['am']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AM - Approval Pengajuan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 20px;
            width: 400px;
            border-radius: 8px;
        }
        .item-list {
            margin: 10px 0;
            padding: 10px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .foto-preview {
            max-width: 100px;
            max-height: 100px;
            margin-top: 8px;
            border: 1px solid #e0d6c9;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>AM - Approval Pengajuan</h2>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?> | 
           <a href="logout.php">Logout</a></p>

        <table border="1" id="tabelPengajuan">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pengaju</th>
                    <th>Lokasi</th>
                    <th>Items</th>
                    <th>Foto</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <!-- Modal Tolak -->
    <div id="modalTolak" class="modal">
        <div class="modal-content">
            <h3>Tolak Pengajuan</h3>
            <input type="hidden" id="pengajuanId">
            <label>Alasan Penolakan:</label><br>
            <textarea id="alasanTolak" rows="3" cols="40" required></textarea><br><br>
            <button onclick="tolakPengajuan()">Kirim</button>
            <button onclick="document.getElementById('modalTolak').style.display='none'">Batal</button>
        </div>
    </div>

    <script>
        async function loadPengajuan() {
            try {
                const res = await fetch('api/get_pengajuan.php');
                const pengajuan = await res.json();
                const tbody = document.querySelector('#tabelPengajuan tbody');
                tbody.innerHTML = '';

                // Tampilkan semua kecuali yang sudah diterima
                pengajuan
                    .filter(p => p.status !== 'diterima')
                    .forEach(p => {
                        const row = tbody.insertRow();
                        
                        let itemsHtml = '';
                        p.items.forEach(item => {
                            itemsHtml += `${item.nama_barang} (${item.jumlah})<br>`;
                        });

                        let fotoHtml = '-';
                        if (p.foto) {
                            fotoHtml = `
                                <img src="uploads/${p.foto}" alt="Foto" class="foto-preview" 
                                     onclick="window.open('uploads/${p.foto}', '_blank')">
                                <br><small><a href="uploads/${p.foto}" target="_blank">Lihat Foto</a></small>
                            `;
                        }

                        let aksiHtml = '';
                        if (p.status === 'diajukan') {
                            aksiHtml = `
                                <button onclick="setujui(${p.id})">✅ Setujui</button>
                                <button onclick="bukaModalTolak(${p.id})">❌ Tolak</button>
                            `;
                        } else {
                            aksiHtml = '<em>-</em>';
                        }

                        row.innerHTML = `
                            <td>${new Date(p.created_at).toLocaleString('id-ID')}</td>
                            <td>${p.diajukan_oleh}</td>
                            <td>${p.lokasi || '-'}</td>
                            <td>
                                <div class="item-list">
                                    ${itemsHtml}
                                </div>
                            </td>
                            <td>${fotoHtml}</td>
                            <td>${p.status}</td>
                            <td>${aksiHtml}</td>
                        `;
                    });

                if (pengajuan.filter(p => p.status !== 'diterima').length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;">Tidak ada pengajuan aktif</td></tr>';
                }

            } catch (err) {
                console.error('Error loadPengajuan:', err);
                alert('Gagal memuat daftar pengajuan.');
            }
        }

        async function setujui(id) {
            try {
                const res = await fetch('api/update_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, status: 'disetujui' })
                });
                const result = await res.json();
                if (result.success) {
                    alert('Disetujui!');
                    loadPengajuan();
                } else {
                    alert('Error: ' + (result.error || 'Gagal'));
                }
            } catch (err) {
                console.error('Error setujui:', err);
                alert('Gagal menyetujui.');
            }
        }

        function bukaModalTolak(id) {
            document.getElementById('pengajuanId').value = id;
            document.getElementById('alasanTolak').value = '';
            document.getElementById('modalTolak').style.display = 'block';
        }

        async function tolakPengajuan() {
            const id = document.getElementById('pengajuanId').value;
            const alasan = document.getElementById('alasanTolak').value.trim();

            if (!alasan) {
                alert('Alasan wajib diisi!');
                return;
            }

            try {
                const res = await fetch('api/update_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, status: 'ditolak', alasan })
                });
                const result = await res.json();
                if (result.success) {
                    alert('Ditolak dengan alasan!');
                    document.getElementById('modalTolak').style.display = 'none';
                    loadPengajuan();
                } else {
                    alert('Error: ' + (result.error || 'Gagal'));
                }
            } catch (err) {
                console.error('Error tolakPengajuan:', err);
                alert('Gagal menolak.');
            }
        }

        loadPengajuan();
    </script>
</body>
</html>