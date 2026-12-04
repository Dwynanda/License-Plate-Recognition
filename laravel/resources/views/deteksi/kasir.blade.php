
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasir - ANPR Parking</title>
    <link rel="icon" type="image/png" href="{{ asset('icons/parking.svg') }}">


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: #0f172a;
            color: white;
            padding: 25px 18px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 17px;
            font-weight: bold;
            padding: 5px 10px 35px;
            line-height: 1.4;
        }

        .brand-icon {
            background: #2563eb;
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .menu-title {
            color: #64748b;
            font-size: 11px;
            font-weight: bold;
            margin: 10px 10px 15px;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #cbd5e1;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #2563eb;
            color: white;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            background: #1e293b;
            border-radius: 10px;
            padding: 15px;
            font-size: 12px;
        }

        .online {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .online-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #22c55e;
        }

        .sidebar-bottom p {
            color: #94a3b8;
        }

        /* MAIN */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-icon {
            font-size: 32px;
            color: #2563eb;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 6px;
        }

        .header p {
            font-size: 13px;
            color: #64748b;
        }

        .breadcrumb {
            font-size: 12px;
            color: #64748b;
        }

        .breadcrumb a {
            color: #1e293b;
            text-decoration: none;
        }

        /* CONTENT */
        .kasir-container {
            display: grid;
            grid-template-columns: 350px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .card-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-header h3 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .card-header p {
            font-size: 12px;
            color: #64748b;
        }

        /* TAMBAH KENDARAAN MANUAL */
        .tambah-kendaraan {
            padding: 20px;
            margin-bottom: 20px;
        }

        .tambah-kendaraan h3 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .tambah-kendaraan p {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 15px;
        }

        .input-transaksi {
            display: flex;
            gap: 10px;
        }

        .input-transaksi input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .input-transaksi input:focus {
            border-color: #2563eb;
        }

        .btn-tambah {
            padding: 0 22px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
        }

        .btn-tambah:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .pesan-manual {
            font-size: 12px;
            margin-top: 10px;
        }

        /* DAFTAR PEMBAYARAN */
        .bayar-list {
            padding: 12px;
            max-height: 650px;
            overflow-y: auto;
        }

        .bayar-item {
            display: block;
            width: 100%;
            text-align: left;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .bayar-item:hover {
            border-color: #93c5fd;
            background: #f8fafc;
        }

        .bayar-item.active {
            border: 2px solid #2563eb;
            background: #eff6ff;
        }

        .bayar-top {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .bayar-item strong {
            font-size: 14px;
        }

        .bayar-item small {
            display: block;
            color: #64748b;
            font-size: 11px;
            margin-top: 5px;
        }

        .bayar-plat {
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .badge-menunggu {
            background: #fef3c7;
            color: #b45309;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .bayar-biaya {
            font-weight: bold;
            color: #2563eb;
            font-size: 14px;
        }

        .bayar-kosong {
            padding: 35px 15px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }

        /* DETAIL */
        .detail-content {
            padding: 20px;
        }

        .detail-title {
            font-size: 15px;
            margin-bottom: 15px;
        }

        .gambar-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 22px;
        }

        .gambar-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 10px;
        }

        .gambar-box p {
            font-size: 11px;
            color: #64748b;
            margin-bottom: 9px;
        }

        .gambar-box img {
            width: 100%;
            height: 145px;
            object-fit: contain;
            border-radius: 6px;
        }

        .informasi {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 22px;
        }

        .info-item span {
            display: block;
            color: #64748b;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .info-item strong {
            font-size: 13px;
        }

        .biaya-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .biaya-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .biaya-row:last-child {
            margin-bottom: 0;
        }

        .biaya-row span {
            color: #64748b;
        }

        .biaya-total {
            border-top: 1px solid #cbd5e1;
            padding-top: 14px;
            margin-top: 14px;
            font-size: 16px;
            font-weight: bold;
        }

        .biaya-total strong {
            color: #2563eb;
        }

        /* PEMBAYARAN */
        .pembayaran-title {
            font-size: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #2563eb;
        }

        .kembalian-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 18px;
        }

        .kembalian-box span {
            font-size: 13px;
            color: #475569;
        }

        .kembalian-box strong {
            color: #2563eb;
            font-size: 18px;
        }

        .btn-konfirmasi {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-konfirmasi:hover {
            background: #1d4ed8;
        }

        .btn-konfirmasi:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .detail-kosong {
            padding: 80px 20px;
            text-align: center;
            color: #94a3b8;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .kasir-container {
                grid-template-columns: 300px minmax(0, 1fr);
            }
        }

        @media (max-width: 750px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .brand {
                padding-bottom: 15px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
            }

            .menu-title,
            .sidebar-bottom {
                display: none;
            }

            .main-content {
                padding: 20px;
            }

            .kasir-container {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 500px) {
            .gambar-container,
            .informasi {
                grid-template-columns: 1fr;
            }
        }

        /* POPUP PEMBAYARAN */
        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .popup-box {
            background: white;
            width: 400px;
            max-width: 90%;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
        }

        .popup-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            background: #dcfce7;
            color: #16a34a;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 35px;
            font-weight: bold;
        }

        .popup-box h2 {
            color: #16a34a;
            margin-bottom: 10px;
        }

        .popup-detail {
            background: #f8fafc;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: left;
        }

        .popup-detail p {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 10px 0;
        }

        .popup-box button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #16a34a;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>

<body>

<!-- POPUP PEMBAYARAN BERHASIL -->
<div class="popup-overlay" id="popup-pembayaran">
    <div class="popup-box">

        <div class="popup-icon">✓</div>

        <h2>Pembayaran Berhasil</h2>
        <p>Pembayaran parkir telah berhasil dikonfirmasi.</p>

        <div class="popup-detail">
            <p>Nomor Transaksi:
                <strong id="popup-nomor"></strong>
            </p>

            <p>Plat Nomor:
                <strong id="popup-plat"></strong>
            </p>

            <p>Metode Pembayaran:
                <strong id="popup-metode"></strong>
            </p>

            <p>Total Biaya:
                <strong id="popup-total"></strong>
            </p>

            <p>Uang Diterima:
                <strong id="popup-uang"></strong>
            </p>

            <p>Kembalian:
                <strong id="popup-kembalian"></strong>
            </p>
        </div>

        <button type="button" onclick="tutupPopup()">
            Selesai
        </button>

    </div>
</div>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">P</div>
            <div>
                CCTV<br>Parking System
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">
            <a href="/">
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>

            <a href="/parkir-in">
                <span class="menu-icon">⇥</span>
                Parkir IN
            </a>

            <a href="/parkir-out">
                <span class="menu-icon">⇤</span>
                Parkir OUT
            </a>

            <a href="/kasir" class="active">
                <span class="menu-icon">...</span>
                Kasir
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="online">
                <span class="online-dot"></span>
                Sistem Online
            </div>
            <p id="waktu-sidebar"></p>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="header">
            <div class="header-left">
                <div class="header-icon">▣</div>

                <div>
                    <h1>Kasir</h1>
                    <p>Konfirmasi pembayaran kendaraan yang telah keluar</p>
                </div>
            </div>

            <div class="breadcrumb">
                <a href="/">⌂ Dashboard</a>
                &nbsp;›&nbsp; Kasir
            </div>
        </div>

        <div class="kasir-container">

            <!-- DAFTAR PEMBAYARAN -->
            <section class="card">

                <div class="card-header">
                    <h3>Daftar Pembayaran</h3>
                    <p id="jumlah-kendaraan">
                        {{ $bayar->count() }} kendaraan menunggu pembayaran
                    </p>
                </div>

                <div class="bayar-list">

                    @forelse ($bayar as $index => $data)

                        <button
                            type="button"
                            class="bayar-item {{ $index === 0 ? 'active' : '' }}"
                            onclick="pilihTransaksi(this)"
                            data-id="{{ $data->id }}"
                            data-nomor="{{ $data->nomor_transaksi }}"
                            data-plat="{{ $data->platnomor }}"
                            data-jenis="{{ $data->jenis_kendaraan }}"
                            data-masuk="{{ $data->waktu_masuk }}"
                            data-keluar="{{ $data->waktu_keluar }}"
                            data-durasi="{{ floor($data->durasi_parkir / 60) }} jam {{ $data->durasi_parkir % 60 }} menit"
                            data-biaya="{{ $data->total_biaya }}"
                            data-kendaraan="{{ asset($data->gambar_kendaraan) }}"
                            data-gambar-plat="{{ asset($data->gambar_plat) }}"
                        >

                            <div class="bayar-top">
                                <div>
                                    <strong>{{ $data->nomor_transaksi }}</strong>
                                    <small>{{ $data->jenis_kendaraan }}</small>
                                </div>

                                <span class="badge-menunggu">Menunggu</span>
                            </div>

                            <div class="bayar-top">
                                <span class="bayar-plat">
                                    {{ $data->platnomor }}
                                </span>

                                <span class="bayar-biaya">
                                    Rp {{ number_format($data->total_biaya, 0, ',', '.') }}
                                </span>
                            </div>

                            <small>
                                Keluar:
                                {{ \Carbon\Carbon::parse($data->waktu_keluar)->format('d/m/Y H:i') }}
                            </small>

                        </button>

                    @empty

                        <div class="bayar-kosong">
                            <p>Belum ada kendaraan yang menunggu pembayaran.</p>
                        </div>

                    @endforelse

                </div>
            </section>

            <!-- KOLOM KANAN -->
            <div>

                <!-- TAMBAH KENDARAAN MANUAL -->
                <section class="card tambah-kendaraan">

                    <h3>Tambah Kendaraan</h3>
                    <p>Masukkan nomor transaksi untuk menambahkan kendaraan ke daftar pembayaran.</p>

                    <div class="input-transaksi">
                        <input
                            type="text"
                            id="nomor_transaksi_manual"
                            placeholder="Masukkan nomor transaksi"
                        >

                        <button
                            type="button"
                            class="btn-tambah"
                            id="btn-tambah"
                            onclick="tambahTransaksiManual()"
                        >
                            OK
                        </button>
                    </div>

                    <p class="pesan-manual" id="pesan-manual"></p>
                </section>

                <!-- DETAIL TRANSAKSI -->
                <section class="card">

                    <div class="card-header">
                        <h3>Detail Transaksi</h3>
                        <p>Periksa informasi kendaraan sebelum menerima pembayaran</p>
                    </div>

                    <!-- Tampilan ketika belum ada transaksi dipilih -->
                    <div class="detail-kosong" id="detail-kosong"
                        style="{{ $bayar->isEmpty() ? '' : 'display: none;' }}">

                        <h3>Belum Ada Transaksi</h3>
                        <p>Detail transaksi akan muncul ketika kendaraan dipilih.</p>
                    </div>

                    <!-- Detail selalu tersedia agar transaksi manual bisa ditampilkan -->
                    <div class="detail-content" id="detail-content"
                        style="{{ $bayar->isEmpty() ? 'display: none;' : '' }}">

                        <h4 class="detail-title">Dokumentasi Kendaraan</h4>

                        <div class="gambar-container">
                            <div class="gambar-box">
                                <p>Gambar Kendaraan</p>
                                <img id="gambar-kendaraan" src="" alt="Gambar kendaraan">
                            </div>

                            <div class="gambar-box">
                                <p>Gambar Plat Nomor</p>
                                <img id="gambar-plat" src="" alt="Gambar plat nomor">
                            </div>
                        </div>

                        <h4 class="detail-title">Informasi Transaksi</h4>

                        <div class="informasi">
                            <div class="info-item">
                                <span>Nomor Transaksi</span>
                                <strong id="detail-nomor"></strong>
                            </div>

                            <div class="info-item">
                                <span>Plat Nomor</span>
                                <strong id="detail-plat"></strong>
                            </div>

                            <div class="info-item">
                                <span>Jenis Kendaraan</span>
                                <strong id="detail-jenis"></strong>
                            </div>

                            <div class="info-item">
                                <span>Waktu Masuk</span>
                                <strong id="detail-masuk"></strong>
                            </div>

                            <div class="info-item">
                                <span>Waktu Keluar</span>
                                <strong id="detail-keluar"></strong>
                            </div>

                            <div class="info-item">
                                <span>Durasi Parkir</span>
                                <strong id="detail-durasi"></strong>
                            </div>
                        </div>

                        <h4 class="detail-title">Rincian Pembayaran</h4>

                        <div class="biaya-box">
                            <div class="biaya-row">
                                <span>Biaya Parkir</span>
                                <strong id="detail-biaya"></strong>
                            </div>

                            <div class="biaya-row biaya-total">
                                <span>Total Pembayaran</span>
                                <strong id="detail-total"></strong>
                            </div>
                        </div>

                        <h4 class="pembayaran-title">Metode Pembayaran</h4>

                        <form action="{{ url('/kasir/bayar') }}" method="POST" id="form-pembayaran">
                            @csrf

                            <input type="hidden" name="id_transaksi" id="id-transaksi">
                            <input type="hidden" name="metode_pembayaran" id="metode-pembayaran" value="tunai">

                            <div class="form-group">
                                <label for="pilih-metode">Pilih Metode Pembayaran</label>
                                <select id="pilih-metode" onchange="ubahMetodePembayaran()">
                                    <option value="tunai">Tunai</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="qris">QRIS</option>
                                </select>
                            </div>

                            <!-- PEMBAYARAN TUNAI -->
                            <div id="pembayaran-tunai">
                                <div class="form-group">
                                    <label for="uang-diterima">Uang Diterima</label>
                                    <input
                                        type="number"
                                        name="uang_diterima"
                                        id="uang-diterima"
                                        min="0"
                                        placeholder="Masukkan jumlah uang"
                                    >
                                </div>

                                <div class="kembalian-box">
                                    <span>Kembalian</span>
                                    <strong id="detail-kembalian">Rp 0</strong>
                                </div>
                            </div>

                            <!-- PEMBAYARAN TRANSFER -->
                            <div id="pembayaran-transfer" style="display: none;">
                                <div class="biaya-box">
                                    <p>Silakan lakukan transfer ke rekening berikut.</p>
                                    <br>
                                    <div class="biaya-row">
                                        <span>Bank</span>
                                        <strong>Bank XXX</strong>
                                    </div>
                                    <div class="biaya-row">
                                        <span>Nomor Rekening</span>
                                        <strong>1234567890</strong>
                                    </div>
                                    <div class="biaya-row">
                                        <span>Atas Nama</span>
                                        <strong>Sistem Parkir</strong>
                                    </div>
                                    <div class="biaya-row biaya-total">
                                        <span>Total Transfer</span>
                                        <strong id="total-transfer">Rp 0</strong>
                                    </div>
                                </div>

                                <small>Pastikan pembayaran telah diterima sebelum melakukan konfirmasi.</small>
                            </div>

                            <!-- PEMBAYARAN QRIS -->
                            <div id="pembayaran-qris" style="display: none;">
                                <div class="biaya-box" style="text-align: center;">
                                    <p>Scan QR Code berikut untuk pembayaran.</p>
                                    <div id="qrcode" style="display: flex; justify-content: center; margin: 20px 0;"></div>
                                    <strong id="total-qris">Rp 0</strong>
                                </div>
                            </div>

                            <button type="submit" class="btn-konfirmasi" id="btn-konfirmasi" disabled>
                                Konfirmasi Pembayaran
                            </button>
                        </form>

                    </div>
                </section>

            </div>
        </div>

    </main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    // Waktu sidebar
    function updateWaktu() {
        const sekarang = new Date();

        document.getElementById('waktu-sidebar').textContent =
            sekarang.toLocaleTimeString('id-ID', {
                hour12: false
            }) + ' • ' +
            sekarang.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'numeric',
                year: 'numeric'
            });
    }

    updateWaktu();
    setInterval(updateWaktu, 1000);

    // Format rupiah
    function rupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    // Format waktu
    function formatWaktu(waktu) {
        if (!waktu) return '-';

        const tanggal = new Date(waktu.replace(' ', 'T'));

        if (isNaN(tanggal.getTime())) return waktu;

        return tanggal.toLocaleString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        });
    }

    // Pilih transaksi dari daftar pembayaran
    function pilihTransaksi(element) {

        document.querySelectorAll('.bayar-item').forEach(item => {
            item.classList.remove('active');
        });

        element.classList.add('active');

        const data = element.dataset;

        document.getElementById('detail-kosong').style.display = 'none';
        document.getElementById('detail-content').style.display = 'block';

        document.getElementById('id-transaksi').value = data.id;
        document.getElementById('detail-nomor').textContent = data.nomor;
        document.getElementById('detail-plat').textContent = data.plat;
        document.getElementById('detail-jenis').textContent = data.jenis;

        document.getElementById('detail-masuk').textContent =
            formatWaktu(data.masuk);

        document.getElementById('detail-keluar').textContent =
            formatWaktu(data.keluar);

        const durasi = Number(data.durasi) || 0;

        document.getElementById('detail-durasi').textContent = data.durasi;
        document.getElementById('detail-biaya').textContent = rupiah(data.biaya);
        document.getElementById('detail-total').textContent = rupiah(data.biaya);

        document.getElementById('gambar-kendaraan').src = data.kendaraan;
        document.getElementById('gambar-plat').src = data.gambarPlat;

        document.getElementById('uang-diterima').value = '';
        document.getElementById('detail-kembalian').textContent = rupiah(0);
        document.getElementById('btn-konfirmasi').disabled = true;

        ubahMetodePembayaran();
    }

    // Hitung kembalian
    function hitungKembalian() {

        const itemAktif = document.querySelector('.bayar-item.active');

        if (!itemAktif) return;

        const total = Number(itemAktif.dataset.biaya);
        const uang = Number(document.getElementById('uang-diterima').value) || 0;

        const kembalian = uang - total;

        document.getElementById('detail-kembalian').textContent =
            rupiah(kembalian > 0 ? kembalian : 0);

        document.getElementById('btn-konfirmasi').disabled =
            uang < total;
    }

    const inputUang = document.getElementById('uang-diterima');

    if (inputUang) {
        inputUang.addEventListener('input', hitungKembalian);
    }

    // Tampilkan transaksi pertama secara otomatis
    const transaksiPertama = document.querySelector('.bayar-item');

    if (transaksiPertama) {
        pilihTransaksi(transaksiPertama);
    }

    // Menampilkan popup pembayaran berhasil
    const pembayaran = @json(session('pembayaran_berhasil'));

    if (pembayaran) {

        document.getElementById('popup-nomor').textContent =
            pembayaran.nomor_transaksi;

        document.getElementById('popup-plat').textContent =
            pembayaran.platnomor;

        document.getElementById('popup-total').textContent =
            rupiah(pembayaran.total_biaya);

        document.getElementById('popup-metode').textContent =
            pembayaran.metode_pembayaran.toUpperCase();

        document.getElementById('popup-uang').textContent =
            rupiah(pembayaran.uang_diterima);

        document.getElementById('popup-kembalian').textContent =
            rupiah(pembayaran.kembalian);

        document.getElementById('popup-pembayaran').style.display = 'flex';
    }

    // Menutup popup
    function tutupPopup() {
        document.getElementById('popup-pembayaran').style.display = 'none';
    }

    // Tambah transaksi secara manual
    function tambahTransaksiManual() {

        const input = document.getElementById('nomor_transaksi_manual');
        const pesan = document.getElementById('pesan-manual');
        const tombol = document.getElementById('btn-tambah');

        const nomor = input.value.trim();

        if (!nomor) {
            pesan.textContent = 'Masukkan nomor transaksi terlebih dahulu.';
            pesan.style.color = '#dc2626';
            return;
        }

        tombol.disabled = true;
        tombol.textContent = '...';

        pesan.textContent = 'Mencari transaksi...';
        pesan.style.color = '#64748b';

        fetch('/kasir/manual', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                nomor_transaksi: nomor
            })
        })
        .then(async response => {
            const hasil = await response.json();

            if (!response.ok) {
                throw new Error(
                    hasil.pesan ||
                    hasil.message ||
                    'Transaksi tidak ditemukan.'
                );
            }

            return hasil;
        })
        .then(hasil => {

            if (!hasil.berhasil) {
                throw new Error(hasil.pesan || 'Transaksi gagal ditemukan.');
            }

            const data = hasil.data;

            // Cek apakah transaksi sudah ada di daftar
            const transaksiLama = document.querySelector(
                `.bayar-item[data-id="${data.id}"]`
            );

            if (transaksiLama) {
                pilihTransaksi(transaksiLama);

                pesan.textContent = 'Transaksi sudah ada di daftar pembayaran.';
                pesan.style.color = '#2563eb';

                return;
            }

            // Membuat elemen transaksi baru
            const item = document.createElement('button');

            item.type = 'button';
            item.className = 'bayar-item';

            item.dataset.id = data.id;
            item.dataset.nomor = data.nomor;
            item.dataset.plat = data.plat;
            item.dataset.jenis = data.jenis;
            item.dataset.masuk = data.masuk;
            item.dataset.keluar = data.keluar;
            item.dataset.durasi = data.durasi;
            item.dataset.biaya = data.biaya;
            item.dataset.kendaraan = data.kendaraan;
            item.dataset.gambarPlat = data.gambarPlat;

            // Struktur item disamakan dengan item dari Blade
            const bagianAtas = document.createElement('div');
            bagianAtas.className = 'bayar-top';

            const informasi = document.createElement('div');

            const nomorTransaksi = document.createElement('strong');
            nomorTransaksi.textContent = data.nomor;

            const jenisKendaraan = document.createElement('small');
            jenisKendaraan.textContent = data.jenis;

            informasi.appendChild(nomorTransaksi);
            informasi.appendChild(jenisKendaraan);

            const badge = document.createElement('span');
            badge.className = 'badge-menunggu';
            badge.textContent = 'Menunggu';

            bagianAtas.appendChild(informasi);
            bagianAtas.appendChild(badge);

            const bagianBawah = document.createElement('div');
            bagianBawah.className = 'bayar-top';

            const plat = document.createElement('span');
            plat.className = 'bayar-plat';
            plat.textContent = data.plat;

            const biaya = document.createElement('span');
            biaya.className = 'bayar-biaya';
            biaya.textContent = rupiah(data.biaya);

            bagianBawah.appendChild(plat);
            bagianBawah.appendChild(biaya);

            const waktuKeluar = document.createElement('small');
            waktuKeluar.textContent = 'Keluar: ' + formatWaktu(data.keluar);

            item.appendChild(bagianAtas);
            item.appendChild(bagianBawah);
            item.appendChild(waktuKeluar);

            item.addEventListener('click', function () {
                pilihTransaksi(this);
            });

            // Menambahkan ke daftar pembayaran
            const daftar = document.querySelector('.bayar-list');

            daftar.querySelector('.bayar-kosong')?.remove();

            daftar.prepend(item);

            // Memperbarui jumlah kendaraan
            const jumlahItem = daftar.querySelectorAll('.bayar-item').length;

            document.getElementById('jumlah-kendaraan').textContent =
                jumlahItem + ' kendaraan menunggu pembayaran';

            // Langsung memilih transaksi yang baru ditambahkan
            pilihTransaksi(item);

            input.value = '';

            pesan.textContent = 'Transaksi berhasil ditambahkan.';
            pesan.style.color = '#16a34a';

        })
        .catch(error => {

            console.error(error);

            pesan.textContent = error.message;
            pesan.style.color = '#dc2626';

        })
        .finally(() => {

            tombol.disabled = false;
            tombol.textContent = 'OK';

        });
    }

    // Menekan Enter pada input juga menjalankan pencarian
    document.getElementById('nomor_transaksi_manual')
        .addEventListener('keydown', function (event) {

            if (event.key === 'Enter') {
                event.preventDefault();
                tambahTransaksiManual();
            }

        });

    // Mengubah metode pembayaran
    function ubahMetodePembayaran() {

        const metode = document.getElementById('pilih-metode').value;
        const itemAktif = document.querySelector('.bayar-item.active');

        document.getElementById('metode-pembayaran').value = metode;

        document.getElementById('pembayaran-tunai').style.display =
            metode === 'tunai' ? 'block' : 'none';

        document.getElementById('pembayaran-transfer').style.display =
            metode === 'transfer' ? 'block' : 'none';

        document.getElementById('pembayaran-qris').style.display =
            metode === 'qris' ? 'block' : 'none';

        document.getElementById('uang-diterima').required =
            metode === 'tunai';

        if (itemAktif) {
            const total = Number(itemAktif.dataset.biaya);

            document.getElementById('total-transfer').textContent = rupiah(total);
            document.getElementById('total-qris').textContent = rupiah(total);

            if (metode === 'qris') {
                buatQRCode(itemAktif.dataset.id, total);
            }
        }

        validasiPembayaran();
    }

    // Membuat QR Code demonstrasi
    function buatQRCode(id, total) {

        const container = document.getElementById('qrcode');

        container.innerHTML = '';

        new QRCode(container, {
            text: `DEMO-PARKIR-${id}-${total}`,
            width: 180,
            height: 180
        });
    }

    // Validasi tombol konfirmasi
    function validasiPembayaran() {

        const metode = document.getElementById('pilih-metode').value;
        const itemAktif = document.querySelector('.bayar-item.active');

        if (!itemAktif) {
            document.getElementById('btn-konfirmasi').disabled = true;
            return;
        }

        if (metode === 'tunai') {
            hitungKembalian();
        } else {
            document.getElementById('btn-konfirmasi').disabled = false;
        }
    }
</script>

</body>
</html>
