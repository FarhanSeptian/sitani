<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SITANI.ID - Panel Kontrol Irigasi Kopi</title>

    <link rel="icon" type="image/png" href="{{ asset('images/sitani.png') }}">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js untuk Grafik Riwayat -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">

    <!-- ================= HALAMAN LOGIN ================= -->
    <div id="loginSection" class="min-h-screen flex items-center justify-center bg-gray-900 px-4">
        <div
            class="max-w-md w-full bg-white rounded-3xl shadow-2xl border border-gray-200 overflow-hidden p-8 relative">
            <div class="text-center mb-6">
                <div
                    class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl text-2xl mb-3 shadow">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-gray-900">SITANI.ID</h3>
                <p class="text-xs text-gray-500 mt-1">Sistem Irigasi Tetes Petani Kopi • Air Naningan, Lampung</p>
            </div>

            <form onsubmit="handleLogin(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Email Petugas /
                        Admin</label>
                    <input type="text" id="loginEmail" required value="admin@sitani.id"
                        class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-gray-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Kata Sandi</label>
                    <input type="password" id="loginPassword" required value="12345"
                        class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-gray-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none text-sm">
                </div>
                <button type="submit"
                    class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition shadow-lg shadow-emerald-600/25">
                    Masuk ke Dashboard Petani
                </button>
            </form>
            <div class="mt-6 text-center text-xs text-gray-400">
                <span>Proyek IoT Rekayasa Instrumentasi ITERA</span>
            </div>
        </div>
    </div>

    <!-- ================= HALAMAN DASHBOARD ADMIN ================= -->
    <div id="dashboardSection" class="min-h-screen flex hidden bg-gray-100 text-gray-800 relative">

        <!-- SIDEBAR (RESPONSIF MOBILE & DESKTOP) -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-[#1a1c1e] text-gray-300 flex flex-col justify-between transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl">
            <div>
                <div class="p-6 flex items-center justify-between border-b border-gray-800">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center font-bold text-xl shadow-lg">
                            <i class="fa-solid fa-seedling"></i>
                        </div>
                        <div>
                            <h1 class="font-bold text-white tracking-wide">SITANI.ID</h1>
                            <span class="text-xs text-emerald-400 font-medium">Air Naningan, Lampung</span>
                        </div>
                    </div>
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-white">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <nav class="p-4 space-y-1">
                    <button onclick="switchTab('dashboard')" id="nav-dashboard"
                        class="sidebar-btn w-full flex items-center space-x-3 px-4 py-3 bg-emerald-500 text-white rounded-xl font-medium shadow-md transition">
                        <i class="fa-solid fa-chart-pie w-5"></i>
                        <span>Dashboard Utama</span>
                    </button>
                    {{-- <button onclick="switchTab('blok')" id="nav-blok"
                        class="sidebar-btn w-full flex items-center space-x-3 px-4 py-3 hover:bg-gray-800 rounded-xl transition text-gray-400">
                        <i class="fa-solid fa-map-location-dot w-5"></i>
                        <span>Blok Kebun</span>
                    </button> --}}
                    <button onclick="switchTab('jadwal')" id="nav-jadwal"
                        class="sidebar-btn w-full flex items-center space-x-3 px-4 py-3 hover:bg-gray-800 rounded-xl transition text-gray-400">
                        <i class="fa-solid fa-clock-rotate-left w-5"></i>
                        <span>Jadwal Otomatis</span>
                    </button>
                    <button onclick="switchTab('cuaca')" id="nav-cuaca"
                        class="sidebar-btn w-full flex items-center space-x-3 px-4 py-3 hover:bg-gray-800 rounded-xl transition text-gray-400">
                        <i class="fa-solid fa-cloud-sun w-5"></i>
                        <span>Cuaca & Lingkungan</span>
                    </button>
                    <button onclick="switchTab('pengaturan')" id="nav-pengaturan"
                        class="sidebar-btn w-full flex items-center space-x-3 px-4 py-3 hover:bg-gray-800 rounded-xl transition text-gray-400">
                        <i class="fa-solid fa-gear w-5"></i>
                        <span>Pengaturan Alat</span>
                    </button>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-800">
                <button onclick="handleLogout()"
                    class="flex items-center space-x-3 px-4 py-3 w-full hover:bg-red-500/10 hover:text-red-400 rounded-xl transition text-gray-400">
                    <i class="fa-solid fa-right-from-bracket w-5"></i>
                    <span>Keluar Sistem</span>
                </button>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-h-screen overflow-y-auto md:ml-64">

            <!-- HEADER -->
            <header
                class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex items-center justify-between sticky top-0 z-30 shadow-sm">
                <div class="flex items-center space-x-3">
                    <button onclick="toggleSidebar()"
                        class="md:hidden text-gray-700 hover:text-emerald-600 text-xl focus:outline-none">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h2 id="pageTitle" class="text-base md:text-lg font-extrabold text-gray-800">Kebun Kopi •
                                Head Unit Irigasi</h2>
                            <span
                                class="hidden sm:inline-block px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded-md border border-emerald-200">PLTS
                                Active</span>
                        </div>
                        <p class="text-[11px] text-gray-500">Data terakhir: <span id="lastUpdateData">12 Nov 2026, 17.00
                                WIB</span> • <span class="text-emerald-600 font-semibold">ESP32 online</span></p>
                    </div>
                </div>

                <div class="flex items-center space-x-2 md:space-x-4">
                    <div
                        class="hidden sm:flex items-center space-x-1.5 bg-gray-50 text-gray-700 px-3 py-1.5 rounded-full text-xs font-semibold border border-gray-200">
                        <i class="fa-regular fa-clock text-emerald-600"></i>
                        <span id="realtimeClock">00:00:00 WIB</span>
                    </div>
                    <button onclick="exportCSV()"
                        class="flex items-center space-x-1.5 bg-white text-gray-700 hover:bg-gray-50 px-3 py-1.5 rounded-xl text-xs font-semibold border border-gray-300 shadow-sm transition">
                        <i class="fa-solid fa-download text-emerald-600"></i>
                        <span class="hidden sm:inline">Unduh CSV</span>
                    </button>
                    <div
                        class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shadow">
                        FS
                    </div>
                </div>
            </header>

            <div class="p-4 md:p-8 space-y-6">

                <!-- TAB 1: DASHBOARD UTAMA -->
                <div id="tab-dashboard" class="tab-content space-y-6">

                    <!-- NOTIFIKASI STATUS AKTUATOR -->
                    <div
                        class="bg-emerald-50 border-l-4 border-emerald-600 p-3.5 rounded-xl flex items-center justify-between text-xs text-emerald-800 shadow-sm">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-info text-emerald-600"></i>
                            <span id="actionStatusInfo">Perintah dikirim ke ESP32-S3. Pompa merespons stabil dalam ±10
                                detik. (simulasi)</span>
                        </div>
                        <span class="font-bold underline cursor-pointer"
                            onclick="alert('Sinkronisasi terjadwal aktif.')">Detail</span>
                    </div>

                    <!-- 3 KARTU PARAMETER UTAMA (MIRIP REFERENSI DOSEN) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">

                        <!-- 1. KELEMBAPAN TANAH -->
                        <div
                            class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-200 relative overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kelembapan Tanah
                                    </p>
                                    <span
                                        class="px-2.5 py-1 bg-emerald-100 text-emerald-800 text-[11px] font-extrabold rounded-lg">Cukup</span>
                                </div>
                                <div class="flex items-baseline space-x-2 mt-2">
                                    <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900">32,6</h3>
                                    <span class="text-sm font-bold text-gray-500">% VWC</span>
                                </div>
                            </div>
                            <!-- Bar Indikator Range -->
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="w-full bg-gray-200 h-2.5 rounded-full relative overflow-hidden">
                                    <div class="absolute top-0 left-0 bg-emerald-500 h-full rounded-full"
                                        style="width: 55%;"></div>
                                </div>
                                <div class="flex justify-between text-[10px] text-gray-400 mt-1 font-semibold">
                                    <span>0</span>
                                    <span>kering &lt;24%</span>
                                    <span>cukup 24-45%</span>
                                    <span>basah</span>
                                    <span>60%</span>
                                </div>
                            </div>
                        </div>

                        <!-- 2. SUHU TANAH -->
                        <div
                            class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Suhu Tanah</p>
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                </div>
                                <div class="flex items-baseline space-x-2 mt-2">
                                    <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900">26,6</h3>
                                    <span class="text-sm font-bold text-gray-500">°C</span>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <p class="text-xs text-gray-500 font-medium"><i
                                        class="fa-solid fa-location-crosshairs mr-1 text-emerald-600"></i> kedalaman
                                    sensor ±20 cm</p>
                            </div>
                        </div>

                        <!-- 3. DAYA HANTAR (EC - UNSUR HARA) -->
                        <div
                            class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Daya Hantar (EC)
                                    </p>
                                    <i class="fa-solid fa-bolt text-amber-500"></i>
                                </div>
                                <div class="flex items-baseline space-x-2 mt-2">
                                    <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900">406</h3>
                                    <span class="text-sm font-bold text-gray-500">µS/cm</span>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <p class="text-xs text-emerald-600 font-bold">Naik setelah fertigasi pupuk</p>
                            </div>
                        </div>

                    </div>

                    <!-- BAGIAN TENGAH: GRAFIK RIWAYAT & KENDALI POMPA -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                        <!-- GRAFIK RIWAYAT KELEMBAPAN (CHART.JS) -->
                        <div
                            class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between">
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <h3 class="font-bold text-gray-800 text-base">Riwayat Kelembapan Tanah</h3>
                                    <p class="text-xs text-gray-400">Monitoring fluktuasi harian sensor NPK</p>
                                </div>
                                <div class="flex space-x-1 bg-gray-100 p-1 rounded-xl">
                                    <button onclick="switchChartFilter('24h')" id="btn-24h"
                                        class="px-3 py-1 bg-white text-gray-800 rounded-lg text-xs font-bold shadow-sm transition">24
                                        jam</button>
                                    <button onclick="switchChartFilter('7d')" id="btn-7d"
                                        class="px-3 py-1 text-gray-500 hover:text-gray-800 rounded-lg text-xs font-semibold transition">7
                                        hari</button>
                                </div>
                            </div>
                            <div class="h-64 w-full relative">
                                <canvas id="moistureChart"></canvas>
                            </div>
                        </div>

                        <!-- KENDALI POMPA BOOSTER & PRESET DURASI -->
                        <div id="pumpControlCard"
                            class="bg-emerald-600 text-white p-6 rounded-2xl shadow-md border-2 border-emerald-700 flex flex-col justify-between transition-all duration-300">
                            <div>
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="font-bold text-base">Kendali Pompa Booster</h3>
                                    <span id="pumpStatusBadge"
                                        class="px-3 py-1 bg-white/20 text-white text-xs font-bold rounded-full">
                                        <span
                                            class="w-2 h-2 rounded-full bg-emerald-300 inline-block mr-1 animate-pulse"></span>
                                        Buka (ON)
                                    </span>
                                </div>

                                <p class="text-xs text-emerald-100 mb-4">Pilih durasi penyiraman instan atau matikan
                                    pompa secara manual.</p>

                                <!-- Preset Tombol Durasi -->
                                <div class="grid grid-cols-3 gap-2 mb-4">
                                    <button onclick="setDuration(15)"
                                        class="py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl text-xs font-bold transition">15
                                        menit</button>
                                    <button onclick="setDuration(30)"
                                        class="py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl text-xs font-bold transition">30
                                        menit</button>
                                    <button onclick="setDuration(60)"
                                        class="py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl text-xs font-bold transition">60
                                        menit</button>
                                </div>



                                <!-- Tombol Utama Aksi Pompa -->
                                <button id="mainPumpButton" onclick="togglePump()"
                                    class="w-full py-3.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold rounded-xl text-sm transition shadow-md flex items-center justify-center space-x-2">
                                    <i class="fa-solid fa-stop"></i>
                                    <span id="mainPumpButtonText">STOP Sekarang</span>
                                </button>
                            </div>
                            <div class="mt-4 p-3 bg-emerald-900/40 rounded-xl border border-emerald-600/30">
                                <label class="block text-xs font-medium text-emerald-200 mb-2">Atur Durasi Kustom
                                    (Menit):</label>
                                <div class="flex items-center gap-2">
                                    <input type="number" id="customDuration" min="1" max="300" placeholder="Contoh: 45"
                                        class="w-full bg-emerald-950/80 border border-emerald-600/50 rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-emerald-400 placeholder-emerald-500">
                                    <button onclick="triggerCustomWatering()"
                                        class="bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-all shadow-md whitespace-nowrap">
                                        Mulai Kustom
                                    </button>
                                </div>
                            </div>
                            <div
                                class="mt-4 pt-4 border-t border-emerald-500/40 text-[11px] text-emerald-100 leading-relaxed">
                                <i class="fa-solid fa-circle-info mr-1"></i> Siram jarak jauh tersedia pukul
                                06.00–18.00. Pompa mati otomatis sesuai durasi.
                            </div>
                        </div>

                    </div>

                    <!-- TABEL RIWAYAT PENYIRAMAN -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-gray-800 text-base">Riwayat Penyiraman (Log Aktivitas)</h3>
                            <span class="text-xs text-gray-400">Pencatatan otomatis MQTT Broker</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-gray-50 text-gray-500 uppercase font-semibold">
                                    <tr>
                                        <th class="py-3 px-4 rounded-l-xl">Waktu Mulai</th>
                                        <th class="py-3 px-4">Durasi</th>
                                        <th class="py-3 px-4">Sumber</th>
                                        <th class="py-3 px-4 rounded-r-xl">Oleh</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-gray-700">
                                    <tr>
                                        <td class="py-3.5 px-4 font-medium">12 Nov, 17.00</td>
                                        <td class="py-3.5 px-4">60 mnt</td>
                                        <td class="py-3.5 px-4"><span
                                                class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-bold rounded-md">Timer</span>
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-400">—</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3.5 px-4 font-medium">12 Nov, 06.05</td>
                                        <td class="py-3.5 px-4">55 mnt</td>
                                        <td class="py-3.5 px-4"><span
                                                class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-bold rounded-md">Timer</span>
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-400">—</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3.5 px-4 font-medium">11 Nov, 13.10</td>
                                        <td class="py-3.5 px-4">30 mnt</td>
                                        <td class="py-3.5 px-4"><span
                                                class="px-2.5 py-1 bg-blue-50 text-blue-700 font-bold rounded-md">IoT
                                                Manual</span></td>
                                        <td class="py-3.5 px-4 font-semibold text-gray-800">Admin Irigasi</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>



                <!-- TAB 2: BLOK KEBUN -->
                {{-- <div id="tab-blok" class="tab-content hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <h3 class="font-bold text-gray-800 text-lg mb-4">Manajemen Blok Perkebunan Kopi</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="p-4 border border-emerald-200 bg-emerald-50/50 rounded-xl">
                                <h4 class="font-bold text-emerald-800">Blok A (Utama)</h4>
                                <p class="text-xs text-gray-600 mt-1">Sensor NPK: Terhubung (ESP32-S3)</p>
                                <p class="text-xs text-emerald-600 font-semibold mt-2">Status: Irigasi Normal</p>
                            </div>
                            <div class="p-4 border border-gray-200 bg-gray-50 rounded-xl">
                                <h4 class="font-bold text-gray-800">Blok B (Timur)</h4>
                                <p class="text-xs text-gray-600 mt-1">Sensor NPK: Standby</p>
                                <p class="text-xs text-blue-600 font-semibold mt-2">Status: Terjadwal</p>
                            </div>
                            <div class="p-4 border border-gray-200 bg-gray-50 rounded-xl">
                                <h4 class="font-bold text-gray-800">Blok C (Bukit)</h4>
                                <p class="text-xs text-gray-600 mt-1">Sensor NPK: Standby</p>
                                <p class="text-xs text-amber-600 font-semibold mt-2">Status: Siaga</p>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!-- TAB 3: JADWAL OTOMATIS -->
                <div id="tab-jadwal" class="tab-content hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg">Pengaturan Jadwal Penyiraman Otomatis</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Waktu sistem mengikuti zona waktu lokal (WIB).
                                </p>
                            </div>
                            <div class="flex items-center space-x-2 w-full sm:w-auto">
                                <input type="time" id="newScheduleTime"
                                    class="px-3 py-2 border border-gray-300 rounded-xl text-sm bg-gray-50 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <button onclick="addSchedule()"
                                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition shadow-sm whitespace-nowrap">
                                    <i class="fa-solid fa-plus mr-1"></i> Tambah Jadwal
                                </button>
                            </div>
                        </div>

                        <div id="scheduleList" class="space-y-3">
                            <div
                                class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200">
                                <div>
                                    <h4 class="font-bold text-gray-800">Sesi Pagi (Pukul 06:30 WIB)</h4>
                                    <p class="text-xs text-gray-500">Durasi: 15 Menit / Trigger: Kelembapan &lt; 50%</p>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span
                                        class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Aktif</span>
                                    <button onclick="removeSchedule(this)" class="text-gray-400 hover:text-rose-600"><i
                                            class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                            <div
                                class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200">
                                <div>
                                    <h4 class="font-bold text-gray-800">Sesi Sore (Pukul 16:00 WIB)</h4>
                                    <p class="text-xs text-gray-500">Durasi: 20 Menit / Trigger: Kelembapan &lt; 50%</p>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span
                                        class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Aktif</span>
                                    <button onclick="removeSchedule(this)" class="text-gray-400 hover:text-rose-600"><i
                                            class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: CUACA & LINGKUNGAN (REALTIME OPEN-METEO) -->
                <div id="tab-cuaca" class="tab-content hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <!-- Header Utama Cuaca & Lingkungan -->
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg">Prakiraan Cuaca & Lingkungan</h3>
                                <p class="text-xs text-gray-500">Titik Pantau: Kecamatan Air Naningan, Kabupaten
                                    Tanggamus, Lampung</p>
                            </div>
                            <span
                                class="text-xs bg-blue-50 text-blue-700 px-3 py-1 rounded-full font-semibold border border-blue-200">
                                <i class="fa-solid fa-satellite-dish mr-1"></i> Live Open-Meteo
                            </span>
                        </div>

                        <!-- Container Kartu Data Cuaca Real-Time -->
                        <div id="liveWeatherContainer" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                            <div
                                class="p-5 bg-gray-50 rounded-2xl border border-gray-200 flex items-center justify-between animate-pulse">
                                <div>
                                    <span class="text-xs text-gray-400">Memuat data cuaca...</span>
                                    <h4 class="text-xl font-bold text-gray-700 mt-1">-- °C</h4>
                                </div>
                                <div class="w-12 h-12 bg-gray-200 rounded-xl"></div>
                            </div>
                        </div>

                        <!-- Bagian Prakiraan Cuaca 5 Hari ke Depan (Desain Baru Lebih Clean & Premium) -->
                        <div class="pt-6 border-t border-gray-100">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                                    <i class="bi bi-calendar-week text-emerald-600 text-base"></i>
                                    Prakiraan Cuaca 5 Hari ke Depan
                                </h4>
                                <span
                                    class="text-[11px] text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg border border-gray-200">
                                    Sumber: Open-Meteo Daily
                                </span>
                            </div>

                            <!-- Grid Card Harian -->
                            <div id="dailyForecastContainer"
                                class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                                <!-- State Loading -->
                                <div
                                    class="p-4 bg-gray-50 rounded-2xl border border-gray-200 text-center animate-pulse col-span-full">
                                    <span class="text-xs text-gray-400">Memuat prakiraan cuaca harian...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 5: PENGATURAN ALAT -->
                <div id="tab-pengaturan" class="tab-content hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg">Konfigurasi Perangkat ESP32-S3</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Atur parameter komunikasi dan batas aktuator
                                    secara jarak jauh.</p>
                            </div>
                            <span
                                class="text-xs bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full font-semibold border border-emerald-200">
                                <i class="fa-solid fa-wifi mr-1"></i> Router 4G Connected
                            </span>
                        </div>

                        <form onsubmit="saveDeviceConfig(event)" class="space-y-4 max-w-xl">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">SSID WiFi
                                        Router Lapangan</label>
                                    <input type="text" id="configWifiSsid" value="SITANI_Coffee_Router"
                                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                                        required>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Password
                                        WiFi Router</label>
                                    <div class="relative">
                                        <input type="password" id="configWifiPass" value="airnaningan2026"
                                            class="w-full px-4 py-2.5 pr-10 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                                            required>
                                        <button type="button" onclick="togglePasswordVisibility()"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                            <i id="eyeIcon" class="fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">MQTT Broker
                                    Server (Cloud VPS)</label>
                                <input type="text" id="configMqtt" value="mqtt.sitani.id (Port 1883)"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                                    required>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Interval
                                        Kirim Data Sensor</label>
                                    <select id="configInterval"
                                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                        <option value="15">15 Detik</option>
                                        <option value="30" selected>30 Detik</option>
                                        <option value="60">1 Menit</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Ambang Batas
                                        Kelembapan Min (%)</label>
                                    <input type="number" id="configThreshold" value="45"
                                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-gray-50 focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                                        required>
                                </div>
                            </div>

                            <div class="pt-4 flex items-center justify-between border-t border-gray-100">
                                <span id="configStatusMsg" class="text-xs text-emerald-600 font-semibold hidden"><i
                                        class="fa-solid fa-check-circle mr-1"></i> Berhasil disinkronkan!</span>
                                <button type="submit"
                                    class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition shadow-md shadow-emerald-600/20 ml-auto">
                                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan & Kirim ke Alat
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- SCRIPTS -->
    <script>
        // Realtime Clock WIB
        function updateClock() {
            const now = new Date();
            const options = { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            const timeString = new Intl.DateTimeFormat('id-ID', options).format(now);
            const clockEl = document.getElementById('realtimeClock');
            if (clockEl) clockEl.innerText = timeString + ' WIB';
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Toggle Sidebar Mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }

        function handleLogin(event) {
            event.preventDefault();
            if (document.getElementById('loginEmail').value === 'admin@sitani.id' && document.getElementById('loginPassword').value === '12345') {
                document.getElementById('loginSection').classList.add('hidden');
                document.getElementById('dashboardSection').classList.remove('hidden');
                initChart(); // Inisialisasi Chart.js saat login sukses
            } else {
                alert('Email atau Password salah! (admin@sitani.id / 12345)');
            }
        }

        function handleLogout() {
            document.getElementById('dashboardSection').classList.add('hidden');
            document.getElementById('loginSection').classList.remove('hidden');
        }

        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
            document.getElementById('tab-' + tabName).classList.remove('hidden');

            document.querySelectorAll('.sidebar-btn').forEach(btn => {
                btn.className = "sidebar-btn w-full flex items-center space-x-3 px-4 py-3 hover:bg-gray-800 rounded-xl transition text-gray-400";
            });
            document.getElementById('nav-' + tabName).className = "sidebar-btn w-full flex items-center space-x-3 px-4 py-3 bg-emerald-500 text-white rounded-xl font-medium shadow-md transition";

            if (window.innerWidth < 768) toggleSidebar();
        }

        // Inisialisasi Chart.js Grafik Kelembapan
        let moistureChartInstance = null;
        function initChart() {
            const ctx = document.getElementById('moistureChart').getContext('2d');
            if (moistureChartInstance) moistureChartInstance.destroy();

            moistureChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['17:00', '20:30', '00:00', '03:30', '07:00', '10:30', '14:00'],
                    datasets: [{
                        label: 'Kelembapan VWC (%)',
                        data: [35, 42, 44, 38, 30, 28, 32.6],
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { min: 10, max: 60, grid: { color: '#f3f4f6' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        function switchChartFilter(type) {
            const btn24h = document.getElementById('btn-24h');
            const btn7d = document.getElementById('btn-7d');
            if (type === '24h') {
                btn24h.className = "px-3 py-1 bg-white text-gray-800 rounded-lg text-xs font-bold shadow-sm transition";
                btn7d.className = "px-3 py-1 text-gray-500 hover:text-gray-800 rounded-lg text-xs font-semibold transition";
            } else {
                btn7d.className = "px-3 py-1 bg-white text-gray-800 rounded-lg text-xs font-bold shadow-sm transition";
                btn24h.className = "px-3 py-1 text-gray-500 hover:text-gray-800 rounded-lg text-xs font-semibold transition";
            }
        }

        // Kendali Pompa Booster State
        let isPumpOn = true;
        function togglePump() {
            const card = document.getElementById('pumpControlCard');
            const badge = document.getElementById('pumpStatusBadge');
            const btn = document.getElementById('mainPumpButton');
            const btnText = document.getElementById('mainPumpButtonText');
            const info = document.getElementById('actionStatusInfo');

            if (isPumpOn) {
                isPumpOn = false;
                card.className = "bg-rose-600 text-white p-6 rounded-2xl shadow-md border-2 border-rose-700 flex flex-col justify-between transition-all duration-300";
                badge.innerHTML = '<span class="w-2 h-2 rounded-full bg-white inline-block mr-1"></span> Mati (OFF)';
                btn.className = "w-full py-3.5 bg-rose-800 hover:bg-rose-900 text-white font-extrabold rounded-xl text-sm transition shadow-md flex items-center justify-center space-x-2";
                btnText.innerText = "Nyalakan Pompa";
                info.innerText = "Perintah STOP berhasil dikirim. Pompa berhenti dalam ±10 detik.";
            } else {
                isPumpOn = true;
                card.className = "bg-emerald-600 text-white p-6 rounded-2xl shadow-md border-2 border-emerald-700 flex flex-col justify-between transition-all duration-300";
                badge.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-300 inline-block mr-1 animate-pulse"></span> Buka (ON)';
                btn.className = "w-full py-3.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold rounded-xl text-sm transition shadow-md flex items-center justify-center space-x-2";
                btnText.innerText = "STOP Sekarang";
                info.innerText = "Perintah AKTIF dikirim ke ESP32-S3. Pompa merespons stabil dalam ±10 detik.";
            }
        }

        function setDuration(mins) {
            alert('Durasi penyiraman diatur ke ' + mins + ' menit. Disinkronkan ke timer ESP32.');
        }

        function exportCSV() {
            alert('Mengunduh data log sensor dan riwayat penyiraman dalam format .CSV ...');
        }

        function togglePasswordVisibility() {
            const input = document.getElementById('configWifiPass');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = "fa-solid fa-eye-slash text-emerald-600";
            } else {
                input.type = 'password';
                icon.className = "fa-solid fa-eye";
            }
        }

        function saveDeviceConfig(event) {
            event.preventDefault();
            const msg = document.getElementById('configStatusMsg');
            msg.classList.remove('hidden');
            setTimeout(() => msg.classList.add('hidden'), 4000);
        }

        function addSchedule() {
            const time = document.getElementById('newScheduleTime').value;
            if (!time) return alert('Pilih jam terlebih dahulu!');
            const list = document.getElementById('scheduleList');
            list.innerHTML += `
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <div>
                        <h4 class="font-bold text-gray-800">Jadwal Tetes (Pukul ${time} WIB)</h4>
                        <p class="text-xs text-gray-500">Durasi: 15 Menit / Trigger: Kelembapan &lt; 50%</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Aktif</span>
                        <button onclick="this.closest('.flex.items-center').remove()" class="text-gray-400 hover:text-rose-600"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
            `;
            document.getElementById('newScheduleTime').value = '';
        }

        async function fetchLiveWeather() {
            const latitude = -5.35;
            const longitude = 104.65;

            // Endpoint ditambah parameter 'daily' untuk cuaca beberapa hari ke depan
            const url = `https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current=temperature_2m,relative_humidity_2m&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max&timezone=Asia%2FJakarta`;

            try {
                let response = await fetch(url);
                let data = await response.json();

                // 1. Render Cuaca Saat Ini (Current)
                let temp = data.current.temperature_2m;
                let humidity = data.current.relative_humidity_2m;

                let container = document.getElementById('liveWeatherContainer');
                container.innerHTML = `
                <div class="p-5 bg-emerald-50/60 rounded-2xl border border-emerald-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-emerald-600">SUHU UDARA</span>
                        <h4 class="text-2xl font-extrabold text-emerald-900 mt-1">${temp}°C</h4>
                        <p class="text-[11px] text-gray-500 mt-0.5">Air Naningan, Lampung</p>
                    </div>
                    <div class="w-12 h-12 bg-emerald-600 text-white rounded-xl flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-temperature-high text-lg"></i>
                    </div>
                </div>

                <div class="p-5 bg-blue-50/60 rounded-2xl border border-blue-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-blue-600">KELEMBAPAN UDARA</span>
                        <h4 class="text-2xl font-extrabold text-blue-900 mt-1">${humidity}%</h4>
                        <p class="text-[11px] text-gray-500 mt-0.5">RH Lingkungan</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-xl flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-droplet text-lg"></i>
                    </div>
                </div>

                <div class="p-5 bg-purple-50/60 rounded-2xl border border-purple-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-purple-600">ZONA WAKTU</span>
                        <h4 class="text-lg font-extrabold text-purple-900 mt-1">WIB (GMT+7)</h4>
                        <p class="text-[11px] text-gray-500 mt-0.5">Satelit Open-Meteo Aktif</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-600 text-white rounded-xl flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-globe text-lg"></i>
                    </div>
                </div>
            `;

                // 2. Render Prakiraan Harian (Besok, Lusa, dst)
                let dailyContainer = document.getElementById('dailyForecastContainer');
                dailyContainer.innerHTML = '';

                // Looping data harian (misal 5 hari ke depan)
                for (let i = 0; i < 5; i++) {
                    let dateStr = data.daily.time[i];
                    let maxTemp = data.daily.temperature_2m_max[i];
                    let minTemp = data.daily.temperature_2m_min[i];
                    let rainProb = data.daily.precipitation_probability_max[i];

                    // Format tanggal jadi nama hari (Contoh: Senin, Selasa, dll)
                    let options = { weekday: 'long', day: 'numeric', month: 'short' };
                    let formattedDate = new Date(dateStr).toLocaleDateString('id-ID', options);

                    // Ubah hari pertama jadi "Hari Ini" biar lebih interaktif
                    if (i === 0) formattedDate = "Hari Ini";

                    // Di dalam fungsi JavaScript bagian perulangan for (render harian):
                    let cardHTML = `
    <div class="relative bg-white hover:bg-emerald-50/20 p-4 rounded-2xl border border-gray-200/80 hover:border-emerald-500/50 text-center transition-all duration-300 shadow-xs hover:shadow-md group">
        <!-- Badge Hari -->
        <div class="text-xs font-bold text-gray-800 mb-2 pb-2 border-b border-gray-100 group-hover:text-emerald-700 transition">
            ${formattedDate}
        </div>

        <!-- Info Suhu (Max / Min) -->
        <div class="my-3">
            <div class="text-base font-black text-emerald-800">${maxTemp}°C</div>
            <div class="text-[11px] font-medium text-gray-400">Min: ${minTemp}°C</div>
        </div>

        <!-- Badge Potensi Hujan dengan Ikon -->
        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 text-blue-700 text-[10px] font-extrabold rounded-lg border border-blue-100/60 shadow-2xs">
            <i class="bi bi-cloud-rain-fill text-xs text-blue-500"></i>
            <span>${rainProb}%</span>
        </div>
    </div>
`;
                    dailyContainer.innerHTML += cardHTML;
                }

            } catch (error) {
                console.error("Gagal memuat cuaca:", error);
            }
        }

        document.addEventListener("DOMContentLoaded", fetchLiveWeather);
    </script>
</body>

</html>
