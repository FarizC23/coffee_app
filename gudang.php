<?php
session_start();

/*
 | =====================================================
 |  AUTH CHECK (ANTI REDIRECT LOOP)
 | =====================================================
*/
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$role = strtolower(trim($_SESSION['role']));

if ($role !== 'gudang') {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gudang - Kelola Pengiriman</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .item-list {
            margin: 10px 0;
            padding: 10px;
            background: #f9f9f9;
            border: 1px solid #e0d6c9;
            border-radius: 4px;
            font-size: 14px;
        }
        .foto-preview {
            max-width: 100px;
            max-height: 100px;
            margin-top: 8px;
            border: 1px solid #e0d6c9;
            border-radius: 4px;
            cursor: pointer;
        }
        .status-proses {
            background: #FFF8E1;
            color: #FF8F00;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .status-kirim {
            background: #E3F2FD;
            color: #1565C0;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .status-terkirim {
            background: #E8F5E9;
            color: #2E7D32;
            padding: 4px 8px;
            border-radius: 4px;
        }
        button {
            padding: 6px 10px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Gudang - Kelola Pengiriman</h2>
    <p>
        Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> |
        <a href="logout.php">Logout</a>
    </p>

    <table border="1" id="tabelPengajuan" width="100%">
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

<script>
async function loadPengajuan() {
    try {
        const res = await fetch('api/get_pengajuan.php');
        const pengajuan = await res.json();
        const tbody = document.querySelector('#tabelPengajuan tbody');
        tbody.innerHTML = '';

        const data = pengajuan.filter(p =>
            ['disetujui', 'sedang diproses', 'sedang dikirim'].includes(p.status)
        );

        if (data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Tidak ada pengajuan yang perlu diproses
                    </td>
                </tr>`;
            return;
        }

        data.forEach(p => {
            const row = tbody.insertRow();

            let itemsHtml = p.items.map(
                item => `${item.nama_barang} (${item.jumlah})`
            ).join('<br>');

            let fotoHtml = '-';
            if (p.foto) {
                fotoHtml = `
                    <img src="uploads/${p.foto}" class="foto-preview"
                         onclick="window.open('uploads/${p.foto}', '_blank')">
                `;
            }

            let statusClass = 'status-proses';
            if (p.status === 'sedang dikirim') statusClass = 'status-kirim';
            if (p.status === 'terkirim') statusClass = 'status-terkirim';

            let aksiHtml = '<em>-</em>';
            if (p.status === 'disetujui') {
                aksiHtml = `<button onclick="updateStatus(${p.id}, 'sedang diproses')">📦 Proses</button>`;
            } else if (p.status === 'sedang diproses') {
                aksiHtml = `<button onclick="updateStatus(${p.id}, 'sedang dikirim')">🚚 Kirim</button>`;
            } else if (p.status === 'sedang dikirim') {
                aksiHtml = `<button onclick="updateStatus(${p.id}, 'terkirim')">✅ Terkirim</button>`;
            }

            row.innerHTML = `
                <td>${new Date(p.created_at).toLocaleString('id-ID')}</td>
                <td>${p.diajukan_oleh}</td>
                <td>${p.lokasi || '-'}</td>
                <td><div class="item-list">${itemsHtml}</div></td>
                <td>${fotoHtml}</td>
                <td><span class="${statusClass}">${p.status}</span></td>
                <td>${aksiHtml}</td>
            `;
        });

    } catch (err) {
        console.error(err);
        alert('Gagal memuat data pengajuan.');
    }
}

async function updateStatus(id, status) {
    try {
        const res = await fetch('api/update_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, status })
        });
        const result = await res.json();

        if (result.success) {
            loadPengajuan();
        } else {
            alert(result.error || 'Gagal memperbarui status');
        }
    } catch (err) {
        console.error(err);
        alert('Gagal menghubungi server');
    }
}

loadPengajuan();
</script>

</body>
</html>
