<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendataan Siswa - LKPD</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #f2709c;
            --primary-hover: #ff9472;
            --secondary: #4299e1;
            --bg-gradient: linear-gradient(135deg, #ffd3a5 0%, #fd6585 100%);
            --bg-gradient-alt: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
            --bg-pastel: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            --card-bg: rgba(255, 255, 255, 0.95);
            --text-main: #2d3748;
            --text-muted: #718096;
            --border-color: #e2e8f0;
            --success: #48bb78;
            --danger: #f56565;
            --warning: #ed8936;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Quicksand', sans-serif;
        }

        body {
            background: var(--bg-pastel);
            color: var(--text-main);
            padding: 3rem 1rem;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
            color: #2c1e4a;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .header p {
            color: #4a3b69;
            font-size: 1rem;
            font-weight: 500;
        }

        .card {
            background: var(--card-bg);
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 10px;
        }

        .card-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2c1e4a;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
        }

        .badge.post { background-color: var(--success); }
        .badge.get { background-color: var(--secondary); }
        .badge.try { background-color: #9f7aea; }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-main);
        }

        input, select {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #edf2f7;
            border-radius: 12px;
            font-size: 0.95rem;
            background-color: #f7fafc;
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #fbc2eb;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(251, 194, 235, 0.2);
        }

        .btn {
            background: var(--bg-gradient);
            color: white;
            border: none;
            padding: 0.875rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(242, 112, 156, 0.4);
        }

        .btn-outline {
            background: transparent;
            color: var(--secondary);
            border: 2px solid var(--secondary);
        }

        .btn-outline:hover {
            background: var(--secondary);
            color: white;
            box-shadow: 0 4px 12px rgba(66, 153, 225, 0.4);
        }
        
        .btn-warning { background: var(--warning); color: white; border: none; }
        .btn-warning:hover { background: #dd6b20; box-shadow: 0 4px 12px rgba(237, 137, 54, 0.4); }

        .btn-danger { background: var(--danger); color: white; border: none; }
        .btn-danger:hover { background: #e53e3e; box-shadow: 0 4px 12px rgba(245, 101, 101, 0.4); }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
            border-radius: 8px;
        }

        /* Console Log Box */
        .console-container {
            margin-top: 1.5rem;
        }
        
        .console-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .console-box {
            background-color: #1a202c;
            color: #a0aec0;
            font-family: 'Courier New', Courier, monospace;
            padding: 1.25rem;
            border-radius: 12px;
            font-size: 0.85rem;
            min-height: 60px;
            overflow-x: auto;
            border-left: 4px solid var(--primary);
        }

        .console-box.error {
            border-left-color: var(--danger);
            color: #fc8181;
        }

        .console-box.success {
            border-left-color: var(--success);
            color: #68d391;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
            margin-top: 1rem;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background-color: rgba(251, 194, 235, 0.2);
            color: #4a5568;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid #fbc2eb;
        }

        th:first-child { border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
        th:last-child { border-top-right-radius: 12px; border-bottom-right-radius: 12px; }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            color: #4a5568;
            font-size: 0.95rem;
            font-weight: 500;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #f7fafc; }

        .action-cell {
            display: flex;
            gap: 8px;
        }

        .loading-state {
            text-align: center;
            padding: 2rem;
            color: var(--text-muted);
            font-style: italic;
        }

        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .error-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Sistem Pendataan Siswa</h1>
            <p>Implementasi Fetch API • Async/Await • CRUD • Error Handling</p>
        </div>

        <!-- FORM TAMBAH/EDIT SISWA -->
        <div class="card">
            <div class="card-header">
                <h2 id="formTitle">Tambah Siswa Baru</h2>
                <span class="badge post" id="formBadge">POST</span>
            </div>
            
            <form id="siswaForm">
                <input type="hidden" id="siswaId" value="">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nis">NIS</label>
                        <input type="text" id="nis" placeholder="Contoh: 2024001" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <!-- Kita gunakan text input bebas karena ini tabel independen -->
                        <input type="text" id="kelas" placeholder="Contoh: XI RPL 1" required>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn" id="btnSubmit">💾 Simpan Data</button>
                    <button type="button" class="btn btn-outline" id="btnCancel" style="display:none;" onclick="resetForm()">Batal Edit</button>
                </div>
            </form>

            <div class="console-container">
                <div class="console-label">Console Log (Soal 2 & 4)</div>
                <div class="console-box" id="mainConsole">
                    // Console log akan muncul di sini setelah aksi...
                </div>
            </div>
        </div>

        <!-- TABEL DATA SISWA -->
        <div class="card">
            <div class="flex-between" style="margin-bottom: 1.5rem;">
                <div class="card-header" style="margin-bottom: 0;">
                    <h2>Daftar Siswa</h2>
                    <span class="badge get">GET</span>
                </div>
                <button class="btn btn-outline btn-sm" onclick="fetchSiswa()">🔄 Muat Ulang</button>
            </div>

            <div class="table-responsive">
                <table id="siswaTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <!-- Data rows here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ERROR HANDLING TESTING -->
        <div class="card">
            <div class="card-header">
                <h2>Uji Error Handling</h2>
                <span class="badge try">TRY...CATCH</span>
            </div>
            <p style="margin-bottom: 1rem; color: var(--text-muted); font-size: 0.9rem;">Klik tombol di bawah untuk mensimulasikan kondisi error dari API:</p>
            
            <div class="error-buttons">
                <button class="btn btn-warning" onclick="testError404()">⚠️ Error 404 (Not Found)</button>
                <button class="btn btn-warning" onclick="testError500()">⚠️ Error 500 (Server Error)</button>
                <button class="btn btn-warning" onclick="testNetworkError()">⚠️ Network Error</button>
                <button class="btn btn-outline" onclick="resetConsole('errorConsole')">↩ Reset Console</button>
            </div>

            <div class="console-container">
                <div class="console-box error" id="errorConsole">
                    // Klik tombol di atas untuk melihat error handling...
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '/api/siswa';
        
        // Elemen DOM
        const form = document.getElementById('siswaForm');
        const tableBody = document.getElementById('tableBody');
        const mainConsole = document.getElementById('mainConsole');
        const errorConsole = document.getElementById('errorConsole');
        const formTitle = document.getElementById('formTitle');
        const formBadge = document.getElementById('formBadge');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnCancel = document.getElementById('btnCancel');

        // Fungsi mencetak ke custom console UI
        function printLog(element, message, type = 'normal') {
            element.className = 'console-box'; // reset class
            if(type === 'error') element.classList.add('error');
            if(type === 'success') element.classList.add('success');
            
            const time = new Date().toLocaleTimeString();
            element.innerHTML = `[${time}] ${message}`;
        }

        function resetConsole(id) {
            const el = document.getElementById(id);
            el.className = 'console-box';
            el.innerHTML = "// Console bersih...";
        }

        // ==========================================
        // 1. FETCH API (GET) - Membaca Data
        // ==========================================
        async function fetchSiswa() {
            tableBody.innerHTML = `<tr><td colspan="5" class="loading-state">Memuat data...</td></tr>`;
            
            try {
                const response = await fetch(API_URL);

                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

                const result = await response.json();
                
                // Menampilkan log sukses di UI buatan kita
                printLog(mainConsole, `GET Berhasil: Memuat ${result.data.length} data siswa.`, 'success');
                
                // Menampilkan hasil console.log persis seperti format teman Anda untuk Screenshot (F12)
                console.log("--- Menjalankan GET Data ---");
                console.log("Status GET:", response.status);
                console.log("Data JSON Diterima:", result.data);

                renderTable(result.data);
            } catch (error) {
                printLog(mainConsole, `GET Gagal: ${error.message}`, 'error');
                tableBody.innerHTML = `<tr><td colspan="5" class="loading-state" style="color:red;">Gagal memuat data.</td></tr>`;
            }
        }

        // ==========================================
        // 2. RENDER TABEL (Membangun DOM)
        // ==========================================
        function renderTable(dataSiswa) {
            tableBody.innerHTML = '';

            if (dataSiswa.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" class="loading-state">Belum ada data siswa.</td></tr>';
                return;
            }

            dataSiswa.forEach((siswa, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td><strong>${siswa.nis}</strong></td>
                    <td>${siswa.nama_lengkap}</td>
                    <td>${siswa.kelas}</td>
                    <td class="action-cell">
                        <button class="btn btn-sm btn-outline" onclick="editSiswa(${siswa.id}, '${siswa.nis}', '${siswa.nama_lengkap}', '${siswa.kelas}')">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteSiswa(${siswa.id})">Hapus</button>
                    </td>
                `;
                tableBody.appendChild(tr);
            });
        }

        // ==========================================
        // 3. TAMBAH (POST) & UPDATE (PUT) DATA
        // ==========================================
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const id = document.getElementById('siswaId').value;
            const payload = {
                nis: document.getElementById('nis').value,
                nama_lengkap: document.getElementById('nama_lengkap').value,
                kelas: document.getElementById('kelas').value
            };

            const isEdit = id !== "";
            const method = isEdit ? 'PUT' : 'POST';
            const url = isEdit ? `${API_URL}/${id}` : API_URL;

            try {
                printLog(mainConsole, `Mengirim Request ${method}...`);
                
                const response = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (!response.ok) throw new Error(result.message || `Error ${response.status}`);

                printLog(mainConsole, `Response: ${result.message}`, 'success');
                console.log(`Berhasil (${method}):`, result.data);
                
                resetForm();
                fetchSiswa(); // Refresh tabel

            } catch (error) {
                printLog(mainConsole, `Gagal Menyimpan: ${error.message}`, 'error');
                console.error("Save Error:", error);
            }
        });

        // ==========================================
        // 4. PREPARE EDIT (Memindahkan isi tabel ke form)
        // ==========================================
        function editSiswa(id, nis, nama, kelas) {
            document.getElementById('siswaId').value = id;
            document.getElementById('nis').value = nis;
            document.getElementById('nama_lengkap').value = nama;
            document.getElementById('kelas').value = kelas;

            formTitle.textContent = "Edit Data Siswa";
            formBadge.textContent = "PUT";
            formBadge.className = "badge warning";
            btnSubmit.innerHTML = "📝 Update Data";
            btnCancel.style.display = "inline-flex";
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetForm() {
            form.reset();
            document.getElementById('siswaId').value = "";
            formTitle.textContent = "Tambah Siswa Baru";
            formBadge.textContent = "POST";
            formBadge.className = "badge post";
            btnSubmit.innerHTML = "💾 Simpan Data";
            btnCancel.style.display = "none";
        }

        // ==========================================
        // 5. DELETE (Hapus Data)
        // ==========================================
        async function deleteSiswa(id) {
            if (!confirm("Hapus data siswa ini secara permanen?")) return;

            try {
                printLog(mainConsole, `Mengirim DELETE Request untuk ID ${id}...`);
                
                const response = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' }
                });

                const result = await response.json();

                if (!response.ok) throw new Error(result.message || "Gagal menghapus.");

                printLog(mainConsole, `Terhapus: ${result.message}`, 'success');
                fetchSiswa();

            } catch (error) {
                printLog(mainConsole, `Gagal Menghapus: ${error.message}`, 'error');
            }
        }

        // ==========================================
        // 6. SIMULASI ERROR HANDLING (Soal 6)
        // ==========================================
        async function testError404() {
            try {
                printLog(errorConsole, `Mengakses Endpoint Tidak Valid: /api/siswa-ngawur ...`);
                const response = await fetch('/api/siswa-ngawur');
                if (!response.ok) throw new Error(`Status ${response.status}: Route API Tidak Ditemukan!`);
            } catch (error) {
                printLog(errorConsole, `Tertangkap di blok catch: ${error.message}`, 'error');
            }
        }

        async function testError500() {
            try {
                printLog(errorConsole, `Memicu Internal Server Error...`);
                // Route ini kita siapkan di routes/api.php
                const response = await fetch(`${API_URL}/error-500`);
                if (!response.ok) throw new Error(`Status ${response.status}: Server Mengalami Masalah (500)`);
            } catch (error) {
                printLog(errorConsole, `Tertangkap di blok catch: ${error.message}`, 'error');
            }
        }

        async function testNetworkError() {
            try {
                printLog(errorConsole, `Memutus koneksi secara paksa (Simulasi)...`);
                // Memaksa error dengan mengambil host yang tidak ada
                await fetch('http://localhost:99999/api'); 
            } catch (error) {
                printLog(errorConsole, `Tertangkap di blok catch: Koneksi Terputus / Network Error (CORS/Failed to fetch). Detail: ${error.message}`, 'error');
            }
        }

        // Load data on start
        document.addEventListener('DOMContentLoaded', fetchSiswa);
    </script>
</body>
</html>
