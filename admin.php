<?php
require_once 'auth_check.php';
requireRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Master System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Admin - Master System</h2>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?> | 
           <a href="logout.php">Logout</a></p>

        <!-- Navigasi Tab -->
        <div style="margin: 20px 0;">
            <button onclick="showTab('pengajuan')">📊 Pengajuan</button>
            <button onclick="showTab('barang')">📦 Kelola Barang</button>
            <button onclick="showTab('user')">👥 Kelola User</button>
        </div>

        <!-- Tab Pengajuan -->
        <div id="tab-pengajuan">
            <h3>Semua Pengajuan</h3>
            <table border="1" id="tabelPengajuan">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Pengaju</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <!-- Tab Barang -->
        <div id="tab-barang" style="display:none;">
            <h3>Kelola Master Barang</h3>
            <form id="formTambah">
                <input type="text" id="namaBaru" placeholder="Nama barang" required><br><br>
                <input type="number" id="stokBaru" placeholder="Stok awal" min="0" value="0" required><br><br>
                <input type="text" id="satuanBaru" placeholder="Satuan (kg, liter, pcs)" required><br><br>
                <button type="submit">Tambah Barang</button>
            </form>

            <table border="1" id="tabelBarang" style="margin-top:20px;">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <!-- Tab User -->
        <div id="tab-user" style="display:none;">
            <h3>Kelola User</h3>
            <form id="formUser">
                <input type="text" id="usernameBaru" placeholder="Username" required><br><br>
                <select id="roleBaru" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="barista">Barista</option>
                    <option value="am">AM</option>
                </select><br><br>
                <input type="text" id="lokasiBaru" placeholder="Lokasi (untuk Barista)"><br><br>
                <button type="submit">Tambah User</button>
            </form>

            <table border="1" id="tabelUser" style="margin-top:20px;">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <script>
        // === TAB SWITCHING ===
        function showTab(tab) {
            document.getElementById('tab-pengajuan').style.display = 'none';
            document.getElementById('tab-barang').style.display = 'none';
            document.getElementById('tab-user').style.display = 'none';
            document.getElementById('tab-' + tab).style.display = 'block';
        }

        // === LOAD DATA ===
        async function loadAll() {
            loadPengajuan();
            loadBarang();
            loadUsers();
        }

        // --- Pengajuan ---
        async function loadPengajuan() {
            try {
                const res = await fetch('api/get_pengajuan.php');
                const pengajuan = await res.json();
                const tbody = document.querySelector('#tabelPengajuan tbody');
                tbody.innerHTML = '';

                pengajuan.forEach(p => {
                    if (p.items && p.items.length > 0) {
                        p.items.forEach(item => {
                            const row = tbody.insertRow();
                            const date = new Date(p.created_at);
                            row.innerHTML = `
                                <td>${date.toLocaleString('id-ID')}</td>
                                <td>${item.nama_barang || '-'}</td>
                                <td>${item.jumlah || '-'}</td>
                                <td>${p.diajukan_oleh || '-'}</td>
                                <td>${p.lokasi || '-'}</td>
                                <td>${p.status || '-'}</td>
                            `;
                        });
                    } else {
                        const row = tbody.insertRow();
                        const date = new Date(p.created_at);
                        row.innerHTML = `
                            <td>${date.toLocaleString('id-ID')}</td>
                            <td>-</td>
                            <td>-</td>
                            <td>${p.diajukan_oleh || '-'}</td>
                            <td>${p.lokasi || '-'}</td>
                            <td>${p.status || '-'}</td>
                        `;
                    }
                });
            } catch (err) {
                console.error('Error loadPengajuan:', err);
            }
        }

        // --- Barang ---
        async function loadBarang() {
            try {
                const res = await fetch('api/get_barang.php');
                const data = await res.json();
                const tbody = document.querySelector('#tabelBarang tbody');
                tbody.innerHTML = '';
                data.forEach(b => {
                    const row = tbody.insertRow();
                    row.innerHTML = `
                        <td>${b.nama}</td>
                        <td>${b.stok}</td>
                        <td>${b.satuan}</td>
                        <td><button onclick="hapusBarang(${b.id})">🗑️</button></td>
                    `;
                });
            } catch (err) {
                console.error('Error loadBarang:', err);
            }
        }

        async function hapusBarang(id) {
            if (!confirm('Hapus barang?')) return;
            await fetch(`api/hapus_barang.php?id=${id}`);
            loadBarang();
        }

        document.getElementById('formTambah').addEventListener('submit', async (e) => {
            e.preventDefault();
            const params = new URLSearchParams();
            params.append('nama', document.getElementById('namaBaru').value);
            params.append('stok', document.getElementById('stokBaru').value);
            params.append('satuan', document.getElementById('satuanBaru').value);
            await fetch('api/tambah_barang.php', { method: 'POST', body: params });
            loadBarang();
            e.target.reset();
        });

        // --- User ---
        async function loadUsers() {
            try {
                const res = await fetch('api/get_users.php');
                const data = await res.json();
                const tbody = document.querySelector('#tabelUser tbody');
                tbody.innerHTML = '';
                data.forEach(u => {
                    if (u.role === 'admin') return; // jangan tampilkan admin
                    const row = tbody.insertRow();
                    row.innerHTML = `
                        <td>${u.username}</td>
                        <td>${u.role}</td>
                        <td>${u.lokasi || '-'}</td>
                        <td><button onclick="hapusUser(${u.id})">🗑️</button></td>
                    `;
                });
            } catch (err) {
                console.error('Error loadUsers:', err);
            }
        }

        async function hapusUser(id) {
            if (!confirm('Hapus user?')) return;
            await fetch(`api/hapus_user.php?id=${id}`);
            loadUsers();
        }

        document.getElementById('formUser').addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('usernameBaru').value;
            const role = document.getElementById('roleBaru').value;
            const lokasi = document.getElementById('lokasiBaru').value;

            const params = new URLSearchParams();
            params.append('username', username);
            params.append('role', role);
            if (role === 'barista') params.append('lokasi', lokasi);

            const res = await fetch('api/tambah_user.php', {
                method: 'POST',
                body: params
            });

            if (res.ok) {
                alert('User berhasil ditambahkan!');
                loadUsers();
                e.target.reset();
            } else {
                alert('Gagal menambah user');
            }
        });

        // Jalankan saat halaman siap
        loadAll();
    </script>
</body>
</html>