<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SITANI.ID - Panel Admin Irigasi Tetes Kopi Air Naningan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sitani.png') }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Chart.js untuk Grafik Riwayat -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800 antialiased">

    <!-- ========================================================================= -->
    <!-- DASHBOARD UTAMA & ADMIN (DIPANGGIL ROUTES/WEB)                            -->
    <!-- ========================================================================= -->
    <div id="dashboardSection" class="min-h-screen flex bg-gray-100 text-gray-800 relative">

        <!-- SIDEBAR (RESPONSIF MOBILE & DESKTOP) -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-[#1a1c1e] text-gray-300 flex flex-col justify-between transform -translate-x-full md:translate-x-0 transition-transform duration-300 shadow-xl">
            <div>
                <!-- Brand Logo & Header Sidebar -->
                <div class="p-6 flex items-center justify-between border-b border-gray-800">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center font-bold text-xl shadow-lg">
                            <i class="fa-solid fa-seedling"></i>
                        </div>
                        <div>
                            <h1 class="font-bold text-white tracking-wide text-base">SITANI.ID</h1>
                            <span class="text-xs text-emerald-400 font-semibold">Panel Admin</span>
                        </div>
                    </div>
                    <button onclick="toggleSidebar()"
                        class="md:hidden text-gray-400 hover:text-white focus:outline-none">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <!-- Navigasi Menu Sidebar -->
                <nav class="p-4 space-y-1.5">
                    <button onclick="switchTab('dashboard')" id="nav-dashboard"
                        class="sidebar-btn w-full flex items-center space-x-3 px-4 py-3 bg-emerald-600 text-white rounded-xl font-semibold shadow-md transition text-sm">
                        <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                        <span>Dashboard Utama</span>
                    </button>
                    <button onclick="switchTab('jadwal')" id="nav-jadwal"
                        class="sidebar-btn w-full flex items-center space-x-3 px-4 py-3 hover:bg-gray-800/80 rounded-xl transition text-gray-400 text-sm font-medium">
                        <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>
                        <span>Jadwal Otomatis</span>
                    </button>
                    <button onclick="switchTab('cuaca')" id="nav-cuaca"
                        class="sidebar-btn w-full flex items-center space-x-3 px-4 py-3 hover:bg-gray-800/80 rounded-xl transition text-gray-400 text-sm font-medium">
                        <i class="fa-solid fa-cloud-sun w-5 text-center"></i>
                        <span>Cuaca & Lingkungan</span>
                    </button>
                    <button onclick="switchTab('pengaturan')" id="nav-pengaturan"
                        class="sidebar-btn w-full flex items-center space-x-3 px-4 py-3 hover:bg-gray-800/80 rounded-xl transition text-gray-400 text-sm font-medium">
                        <i class="fa-solid fa-gear w-5 text-center"></i>
                        <span>Pengaturan Alat</span>
                    </button>
                </nav>
            </div>

            <!-- Tombol Keluar Sistem -->
            <div class="p-4 border-t border-gray-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center space-x-3 px-4 py-3 w-full hover:bg-red-500/10 hover:text-red-400 rounded-xl transition text-gray-400 text-left text-sm font-medium">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-h-screen overflow-y-auto md:ml-64">

            <!-- HEADER NAVBAR ATAS -->
            <header
                class="bg-white border-b border-gray-200 px-4 md:px-8 py-3.5 flex items-center justify-between sticky top-0 z-30 shadow-sm">
                <div class="flex items-center space-x-3">
                    <button onclick="toggleSidebar()"
                        class="md:hidden text-gray-700 hover:text-emerald-600 text-xl focus:outline-none">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h2 id="pageTitle" class="text-base md:text-lg font-extrabold text-gray-800">Kebun Kopi Head Unit Irigasi</h2>
                            <span class="hidden sm:inline-block px-2 py-0.5 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-md border border-gray-200">
                                <i class="fa-solid fa-solar-panel mr-1"></i>PLTS: data belum tersedia
                            </span>
                        </div>
                        <div class="text-[11px] text-gray-500 flex flex-wrap items-center gap-1.5 mt-0.5">
                            <span>Sinkron: <strong id="text-last-seen" class="text-gray-700">Memuat...</strong></span>
                            <span>•</span>
                            <!-- INDIKATOR ESP32 REALTIME (HIJAU / MERAH) -->
                            <span id="badge-esp-status" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400 mr-1.5"></span> ESP32 Memeriksa...
                            </span>
                            <!-- INDIKATOR WIFI REALTIME -->
                            <span id="badge-wifi-status" class="hidden md:inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                <i class="fa-solid fa-wifi mr-1 text-[9px]"></i> WiFi Memeriksa...
                            </span>
                            <!-- INDIKATOR POMPA HEADER -->
                            <span id="badge-pump-header" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200">
                                <i class="fa-solid fa-faucet-drip mr-1 text-[9px]"></i> Pompa OFF
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center space-x-2 md:space-x-3">
                    <div class="hidden sm:flex items-center space-x-1.5 bg-gray-50 text-gray-700 px-3 py-1.5 rounded-xl text-xs font-semibold border border-gray-200">
                        <i class="fa-regular fa-clock text-emerald-600"></i>
                        <span id="realtimeClock">00:00:00 WIB</span>
                    </div>

                    <!-- TOMBOL UNDUH CSV NYATA -->
                    <a id="btnExportCsvHeader" href="{{ route('admin.exportCsv', ['device_code' => $selectedDevice->device_code ?? 'SITANI-01']) }}"
                        class="flex items-center space-x-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-xl text-xs font-bold shadow-sm transition"
                        title="Unduh seluruh riwayat pembacaan sensor tanah 7-in-1 ke file .CSV">
                        <i class="fa-solid fa-file-csv text-sm"></i>
                        <span class="hidden sm:inline">Unduh CSV</span>
                    </a>

                    <div class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shadow">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                    </div>
                </div>
            </header>

            <!-- KONTEN ISI HALAMAN -->
            <div class="p-4 md:p-8 space-y-6">

                <!-- =============================================================== -->
                <!-- TAB 1: DASHBOARD UTAMA (SENSOR TANAH 7-IN-1 RS485 MODBUS)       -->
                <!-- =============================================================== -->
                <div id="tab-dashboard" class="tab-content space-y-6">

                    <!-- BANNER STATUS SISTEM REAL-TIME -->
                    <div id="statusBanner" class="bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-emerald-900 shadow-sm">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm shadow">
                                <i class="fa-solid fa-seedling"></i>
                            </div>
                            <div>
                                <div class="flex items-center space-x-2">
                                    <h4 class="font-bold text-gray-800 text-sm">Monitoring Lahan Kopi Air Naningan ({{ $selectedDevice->device_code ?? 'SITANI-01' }})</h4>
                                    <span class="px-2 py-0.5 bg-emerald-600 text-white text-[10px] font-bold rounded-md">Modbus RS485 7-in-1</span>
                                </div>
                                <p id="actionStatusInfo" class="text-xs text-gray-600 mt-0.5">
                                    Sensor membaca kelembapan, suhu, EC, pH, dan NPK tanah secara otomatis setiap 30 detik.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span id="bannerPumpStatus" class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-extrabold bg-rose-100 text-rose-700 border border-rose-200">
                                <span class="w-2 h-2 rounded-full bg-rose-500 mr-1.5"></span> Pompa OFF
                            </span>
                            <button onclick="fetchDashboardData(true)" class="px-3 py-1.5 bg-white hover:bg-emerald-50 text-emerald-700 font-bold rounded-xl border border-emerald-300 transition text-xs shadow-sm flex items-center space-x-1">
                                <i class="fa-solid fa-arrows-rotate text-[11px]"></i>
                                <span>Segarkan</span>
                            </button>
                        </div>
                    </div>

                    <!-- 7 PARAMETER UTAMA SENSOR SOIL 7-IN-1 RS485 MODBUS -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="font-extrabold text-gray-800 text-base">Kondisi Tanah Perkebunan Kopi (7 Parameter)</h3>
                                <p class="text-xs text-gray-500">Hasil pembacaan probe Modbus RS485 pada kedalaman perakaran kopi Robusta (±20 cm).</p>
                            </div>
                            <span id="sensorDataStateBadge" class="text-[11px] font-semibold text-gray-600 bg-gray-100 px-2.5 py-1 rounded-lg border border-gray-200">
                                Menunggu data sensor
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                            <!-- 1. KELEMBAPAN TANAH (% VWC) -->
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 relative overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Kelembapan Tanah</span>
                                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                                            <i class="fa-solid fa-droplet"></i>
                                        </div>
                                    </div>
                                    <div class="flex items-baseline space-x-2 mt-1">
                                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                                            <span id="val-moisture">{{ $latestReading ? number_format($latestReading->moisture ?? 0, 1) : '0.0' }}</span>
                                            <span class="text-sm font-normal text-gray-500">% VWC</span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100">
                                    <div class="w-full bg-gray-100 h-2.5 rounded-full relative overflow-hidden mb-1.5">
                                        <div id="bar-moisture" class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: {{ $latestReading ? min(100, max(0, $latestReading->moisture ?? 0)) : 0 }}%;"></div>
                                    </div>
                                    <div class="flex justify-between items-center text-[10px]">
                                        <span id="badge-moisture" class="font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded">Belum ada data</span>
                                        <span class="text-gray-400 font-semibold">Ambang: {{ $selectedDevice->soil_threshold ?? 45 }}%</span>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. SUHU TANAH (°C) -->
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Suhu Tanah</span>
                                        <div class="w-8 h-8 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-sm">
                                            <i class="fa-solid fa-temperature-three-quarters"></i>
                                        </div>
                                    </div>
                                    <div class="flex items-baseline space-x-2 mt-1">
                                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                                            <span id="val-temperature">{{ $latestReading ? number_format($latestReading->temperature ?? 0, 1) : '0.0' }}</span>
                                            <span class="text-sm font-normal text-gray-500">°C</span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                                    <span id="badge-temperature" class="text-[10px] font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded">Belum ada data</span>
                                    <span class="text-[10px] text-gray-400">Target: 22-28°C</span>
                                </div>
                            </div>

                            <!-- 3. DAYA HANTAR LISTRIK / EC (µS/cm) -->
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Daya Hantar (EC)</span>
                                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                                            <i class="fa-solid fa-bolt"></i>
                                        </div>
                                    </div>
                                    <div class="flex items-baseline space-x-2 mt-1">
                                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                                            <span id="val-ec">{{ $latestReading ? round($latestReading->ec ?? 0) : '0' }}</span>
                                            <span class="text-sm font-normal text-gray-500">µS/cm</span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                                    <span id="badge-ec" class="text-[10px] font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded">Belum ada data</span>
                                    <span class="text-[10px] text-gray-400">Target: 300-1200</span>
                                </div>
                            </div>

                            <!-- 4. DERAJAT KEASAMAN (pH TANAH) -->
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Derajat Keasaman (pH)</span>
                                        <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm">
                                            <i class="fa-solid fa-flask"></i>
                                        </div>
                                    </div>
                                    <div class="flex items-baseline space-x-2 mt-1">
                                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                                            <span id="val-ph">{{ $latestReading ? number_format($latestReading->ph ?? 0, 1) : '0.0' }}</span>
                                            <span class="text-sm font-normal text-gray-500">pH</span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                                    <span id="badge-ph" class="text-[10px] font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded">Belum ada data</span>
                                    <span class="text-[10px] text-gray-400">Ideal: 5.5 - 6.5</span>
                                </div>
                            </div>

                            <!-- 5. NITROGEN TANAH (N) -->
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Nitrogen Tanah (N)</span>
                                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-black">
                                            N
                                        </div>
                                    </div>
                                    <div class="flex items-baseline space-x-2 mt-1">
                                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                                            <span id="val-nitrogen">{{ $latestReading ? round($latestReading->nitrogen ?? 0) : '0' }}</span>
                                            <span class="text-sm font-normal text-gray-500">mg/kg</span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                                    <span id="badge-nitrogen" class="text-[10px] font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded">Belum ada data</span>
                                    <span class="text-[10px] text-gray-400">Optimal: &gt;{{ $selectedDevice->nitrogen_target ?? 40 }}</span>
                                </div>
                            </div>

                            <!-- 6. FOSFOR TANAH (P) -->
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Fosfor Tanah (P)</span>
                                        <div class="w-8 h-8 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center text-sm font-black">
                                            P
                                        </div>
                                    </div>
                                    <div class="flex items-baseline space-x-2 mt-1">
                                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                                            <span id="val-phosphorus">{{ $latestReading ? round($latestReading->phosphorus ?? 0) : '0' }}</span>
                                            <span class="text-sm font-normal text-gray-500">mg/kg</span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                                    <span id="badge-phosphorus" class="text-[10px] font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded">Belum ada data</span>
                                    <span class="text-[10px] text-gray-400">Optimal: &gt;{{ $selectedDevice->phosphorus_target ?? 30 }}</span>
                                </div>
                            </div>

                            <!-- 7. KALIUM TANAH (K) -->
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Kalium Tanah (K)</span>
                                        <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-sm font-black">
                                            K
                                        </div>
                                    </div>
                                    <div class="flex items-baseline space-x-2 mt-1">
                                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                                            <span id="val-potassium">{{ $latestReading ? round($latestReading->potassium ?? 0) : '0' }}</span>
                                            <span class="text-sm font-normal text-gray-500">mg/kg</span>
                                        </h3>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                                    <span id="badge-potassium" class="text-[10px] font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded">Belum ada data</span>
                                    <span class="text-[10px] text-gray-400">Optimal: &gt;{{ $selectedDevice->potassium_target ?? 50 }}</span>
                                </div>
                            </div>

                            <!-- 8. STATUS KESUBURAN KESELURUHAN (INSIGHT PETANI) -->
                            <div class="bg-gradient-to-br from-emerald-600 to-teal-700 text-white p-5 rounded-2xl shadow-sm flex flex-col justify-between">
                                <div>
                                    <span class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider">Kesimpulan Nutrisi Tanah</span>
                                    <h4 id="soilInsightTitle" class="text-lg font-black mt-1 leading-snug">Data belum tersedia</h4>
                                    <p id="soilInsightDescription" class="text-xs text-emerald-100 mt-1">Menunggu pembacaan sensor untuk menampilkan kondisi tanah.</p>
                                </div>
                                <div class="mt-3 pt-3 border-t border-emerald-500/40 flex items-center justify-between text-xs">
                                    <span class="font-bold text-emerald-100 text-[11px]">Rekomendasi Petani:</span>
                                    <span id="soilInsightRecommendation" class="px-2 py-0.5 bg-white/20 rounded-lg text-[10px] font-bold">Belum tersedia</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- BAGIAN TENGAH: GRAFIK & KENDALI POMPA REALTIME -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                        <!-- GRAFIK RIWAYAT SENSOR 7-IN-1 (CHART.JS) DENGAN FILTER 1 HARI, 7 HARI, 1 BULAN -->
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 lg:col-span-2 flex flex-col justify-between">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <h3 class="text-base font-extrabold text-gray-800">Grafik Telemetri Sensor Modbus</h3>
                                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-bold animate-pulse">● LIVE</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-0.5">Pantau tren kelembapan, suhu, dan nutrisi secara akurat sesuai waktu sekarang.</p>
                                </div>

                                <!-- FILTER PARAMETER & WAKTU -->
                                <div class="flex flex-wrap items-center gap-2">
                                    <!-- Parameter Metric Selector -->
                                    <select id="chartMetricSelector" onchange="changeChartMetric(this.value)" class="text-xs font-bold text-gray-700 bg-gray-50 border border-gray-300 rounded-xl px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                        <option value="moisture">Kelembapan Tanah (% VWC)</option>
                                        <option value="temperature">Suhu Tanah (°C)</option>
                                        <option value="ec">Daya Hantar EC (µS/cm)</option>
                                        <option value="ph">Derajat Keasaman (pH)</option>
                                        <option value="npk">Hara NPK (N, P, K)</option>
                                    </select>

                                    <!-- Filter Rentang Waktu: 1 Hari, 7 Hari, 1 Bulan -->
                                    <div class="inline-flex p-1 bg-gray-100 rounded-xl border border-gray-200">
                                        <button type="button" id="btnFilter1d" onclick="setChartRange('1d')" class="px-3 py-1 rounded-lg text-xs font-bold transition bg-emerald-600 text-white shadow-sm">
                                            1 Hari
                                        </button>
                                        <button type="button" id="btnFilter7d" onclick="setChartRange('7d')" class="px-3 py-1 rounded-lg text-xs font-bold transition text-gray-600 hover:text-gray-900">
                                            7 Hari
                                        </button>
                                        <button type="button" id="btnFilter30d" onclick="setChartRange('30d')" class="px-3 py-1 rounded-lg text-xs font-bold transition text-gray-600 hover:text-gray-900">
                                            1 Bulan
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="relative h-72 w-full">
                                <canvas id="moistureChart"></canvas>
                            </div>
                        </div>

                        <!-- KENDALI POMPA BOOSTER (WARNA DINAMIS: HIJAU ON, MERAH OFF) -->
                        <div id="pumpControlCard" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-rose-300 flex flex-col justify-between transition-all duration-300">
                            <div>
                                <div class="flex justify-between items-center mb-3">
                                    <div class="flex items-center space-x-2">
                                        <div id="pumpIconBox" class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm">
                                            <i class="fa-solid fa-faucet-drip"></i>
                                        </div>
                                        <h3 class="font-extrabold text-base text-gray-800">Kendali Pompa Booster</h3>
                                    </div>
                                    <!-- BADGE STATUS POMPA (HIJAU JIKA ON, MERAH JIKA OFF) -->
                                    <span id="pumpStatusBadge" class="px-3 py-1 bg-rose-100 text-rose-700 text-xs font-extrabold rounded-full border border-rose-200 flex items-center">
                                        <span class="w-2 h-2 rounded-full bg-rose-500 inline-block mr-1.5"></span>
                                        Pompa MATI (OFF)
                                    </span>
                                </div>

                                <p id="pumpStatusSubtitle" class="text-xs text-gray-500 mb-4">
                                    Sistem irigasi tetes saat ini dalam keadaan tidak menyiram. Nyalakan pompa manual atau pilih durasi di bawah.
                                </p>

                                <!-- PRESET TOMBOL DURASI CEPAT -->
                                <div class="grid grid-cols-3 gap-2 mb-4">
                                    <button onclick="triggerPump(1, 15)" class="py-2.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 border border-gray-200 hover:border-emerald-300 rounded-xl text-xs font-bold text-gray-700 transition flex items-center justify-center space-x-1">
                                        <i class="fa-regular fa-clock text-[10px]"></i>
                                        <span>15 mnt</span>
                                    </button>
                                    <button onclick="triggerPump(1, 30)" class="py-2.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 border border-gray-200 hover:border-emerald-300 rounded-xl text-xs font-bold text-gray-700 transition flex items-center justify-center space-x-1">
                                        <i class="fa-regular fa-clock text-[10px]"></i>
                                        <span>30 mnt</span>
                                    </button>
                                    <button onclick="triggerPump(1, 60)" class="py-2.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 border border-gray-200 hover:border-emerald-300 rounded-xl text-xs font-bold text-gray-700 transition flex items-center justify-center space-x-1">
                                        <i class="fa-regular fa-clock text-[10px]"></i>
                                        <span>60 mnt</span>
                                    </button>
                                </div>

                                <!-- TOMBOL UTAMA KENDALI POMPA (HIJAU = ON, MERAH = STOP/OFF) -->
                                <button id="mainPumpButton" onclick="toggleMainPump()" class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-black rounded-xl text-sm transition shadow-lg shadow-emerald-600/30 flex items-center justify-center space-x-2">
                                    <i id="mainPumpIcon" class="fa-solid fa-play"></i>
                                    <span id="mainPumpButtonText">NYALAKAN POMPA SEKARANG</span>
                                </button>
                            </div>

                            <!-- DURASI KUSTOM & HITUNG MUNDUR -->
                            <div class="mt-4 p-3.5 bg-gray-50 rounded-xl border border-gray-200">
                                <label class="block text-xs font-bold text-gray-700 mb-2">Durasi Kustom (Menit):</label>
                                <div class="flex items-center gap-2">
                                    <input type="number" id="customDuration" min="1" max="300" placeholder="Cth: 25" value="20" class="w-full bg-white border border-gray-300 rounded-xl px-3 py-2 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
                                    <button onclick="startCustomDuration()" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-sm whitespace-nowrap">
                                        Mulai Siram
                                    </button>
                                </div>
                                <div id="pumpCountdownBox" class="hidden mt-2 pt-2 border-t border-gray-200 flex items-center justify-between text-[11px] text-emerald-700 font-bold">
                                    <span><i class="fa-solid fa-stopwatch mr-1"></i> Sisa Waktu Siram:</span>
                                    <span id="pumpCountdownText">--:--</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- TABEL RIWAYAT PENYIRAMAN REALTIME SESUAI DATABASE (VALVE LOGS) -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                            <div>
                                <h3 class="font-extrabold text-gray-800 text-base">Riwayat Aktivitas Penyiraman Lahan Kopi</h3>
                                <p class="text-xs text-gray-500">
                                    Log perangkat terpilih. <span id="valveLogsLastUpdated">Menunggu pembaruan pertama...</span>
                                    <span class="text-gray-400">Auto-refresh setiap 5 detik.</span>
                                </p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button onclick="fetchValveLogsRealtime()" class="px-3 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-xl border border-gray-200 text-xs font-semibold transition flex items-center space-x-1">
                                    <i class="fa-solid fa-rotate text-emerald-600"></i>
                                    <span>Refresh Log</span>
                                </button>
                                <a href="{{ route('admin.exportCsv', ['device_code' => $selectedDevice->device_code ?? 'SITANI-01']) }}" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl border border-emerald-200 text-xs font-bold transition flex items-center space-x-1">
                                    <i class="fa-solid fa-download"></i>
                                    <span>Export CSV</span>
                                </a>
                            </div>
                        </div>

                        <div class="overflow-x-auto border border-gray-200 rounded-2xl">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-gray-50 text-gray-500 uppercase font-bold border-b border-gray-200">
                                    <tr>
                                        <th class="py-3 px-4">Waktu Mulai</th>
                                        <th class="py-3 px-4">Durasi</th>
                                        <th class="py-3 px-4">Sumber Pemicu</th>
                                        <th class="py-3 px-4 text-center">Status Katup</th>
                                        <th class="py-3 px-4 text-right">Operator / Sistem</th>
                                    </tr>
                                </thead>
                                <tbody id="valveLogsTableBody" class="divide-y divide-gray-100 text-gray-700 font-medium">
                                    @forelse($valveLogs as $log)
                                    <tr class="hover:bg-gray-50/80 transition">
                                        <td class="py-3.5 px-4 font-bold text-gray-900">
                                            {{ $log->started_at ? $log->started_at->format('d M, H:i') . ' WIB' : $log->created_at->format('d M, H:i') . ' WIB' }}
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-600">{{ $log->duration ?? '15 menit' }}</td>
                                        <td class="py-3.5 px-4">
                                            <span class="px-2.5 py-1 bg-gray-100 text-gray-700 font-bold rounded-lg border border-gray-200">
                                                {{ $log->source ?? 'IoT Otomatis' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if(($log->status ?? '') === 'ON')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span> Buka (ON)
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">
                                                    Tutup (OFF)
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-semibold text-gray-600">
                                            {{ $log->triggered_by ?? ($log->source ?? 'Sistem Otomatis') }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-gray-400">
                                            Belum ada catatan aktivitas penyiraman pada perangkat ini.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <!-- =============================================================== -->
                <!-- TAB 2: JADWAL OTOMATIS (TERHUBUNG KE DATABASE & BERFUNGSI)      -->
                <!-- =============================================================== -->
                <div id="tab-jadwal" class="tab-content hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4 border-b border-gray-100 pb-4">
                            <div>
                                <h3 class="font-extrabold text-gray-800 text-lg">Pengaturan Jadwal Penyiraman Otomatis</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Sistem akan menyalakan pompa secara otomatis sesuai jam yang ditetapkan (WIB).</p>
                            </div>

                            <!-- FORM TAMBAH JADWAL NYATA KE DATABASE -->
                            <form action="{{ route('admin.schedules.store') }}" method="POST" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                                @csrf
                                <div class="flex items-center space-x-2">
                                    <input type="time" name="time" required value="06:30" class="px-3 py-2 border border-gray-300 rounded-xl text-sm bg-gray-50 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-bold">
                                    <div class="flex items-center bg-gray-50 border border-gray-300 rounded-xl px-2.5 py-2">
                                        <input type="number" name="duration_minutes" value="15" min="1" max="180" class="w-12 bg-transparent text-sm font-bold focus:outline-none text-center">
                                        <span class="text-xs text-gray-500 ml-1">mnt</span>
                                    </div>
                                </div>
                                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition shadow-sm whitespace-nowrap flex items-center space-x-1.5">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Tambah Jadwal</span>
                                </button>
                            </form>
                        </div>

                        <!-- LIST JADWAL AKTIF DARI DATABASE -->
                        <div id="scheduleList" class="space-y-3">
                            @forelse($schedules as $sch)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-200 hover:border-emerald-300 transition">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-xl {{ $sch->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center text-sm font-bold">
                                        <i class="fa-regular fa-clock"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-extrabold text-gray-800 text-sm">
                                            Pukul {{ $sch->time }} WIB
                                        </h4>
                                        <p class="text-xs text-gray-500">
                                            Durasi: <strong class="text-gray-700">{{ $sch->duration_minutes }} Menit</strong> • Pemicu: Otomatisasi Jadwal Timer
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-3">
                                    <form action="{{ route('admin.schedules.toggle', $sch->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-full text-xs font-bold transition {{ $sch->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}">
                                            {{ $sch->is_active ? '● Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.schedules.destroy', $sch->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal pukul {{ $sch->time }} WIB?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Hapus jadwal">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @empty
                            <div class="p-8 text-center bg-gray-50 rounded-2xl border border-gray-200">
                                <p class="text-xs text-gray-400">Belum ada jadwal penyiraman otomatis yang tersimpan. Gunakan form di atas untuk membuat jadwal.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- =============================================================== -->
                <!-- TAB 3: CUACA & LINGKUNGAN                                       -->
                <!-- =============================================================== -->
                <div id="tab-cuaca" class="tab-content hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg">Prakiraan Cuaca & Lingkungan</h3>
                                <p class="text-xs text-gray-500">Titik Pantau: Kecamatan Air Naningan, Kabupaten
                                    Tanggamus, Lampung</p>
                            </div>
                            <span id="weatherStatusBadge"
                                class="text-xs bg-gray-100 text-gray-600 px-3 py-1 rounded-full font-semibold border border-gray-200">
                                <i class="fa-solid fa-satellite-dish mr-1"></i> Memeriksa sumber cuaca
                            </span>
                        </div>

                        <div id="liveWeatherContainer" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                            <div
                                class="p-5 bg-gray-50 rounded-2xl border border-gray-200 flex items-center justify-between animate-pulse">
                                <div>
                                    <span class="text-xs text-gray-400">Memuat data cuaca...</span>
                                    <h4 class="text-xl font-bold text-gray-700 mt-1">-- °C</h4>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-gray-100">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                                    <i class="bi bi-calendar-week text-emerald-600 text-base"></i> Prakiraan Cuaca 5
                                    Hari ke Depan
                                </h4>
                                <span
                                    class="text-[11px] text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg border border-gray-200">Sumber:
                                    Open-Meteo Daily</span>
                            </div>
                            <div id="dailyForecastContainer"
                                class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                                <div
                                    class="p-4 bg-gray-50 rounded-2xl border border-gray-200 text-center animate-pulse col-span-full">
                                    <span class="text-xs text-gray-400">Memuat prakiraan cuaca harian...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================================================== -->
                <!-- TAB 4: PENGATURAN ALAT & FIRMWARE (ESP32-S3)                    -->
                <!-- =============================================================== -->
                <div id="tab-pengaturan" class="tab-content hidden space-y-6">

                    <!-- FLASH MESSAGE NOTIFIKASI -->
                    @if(session('success'))
                    <div id="alertSuccess" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center justify-between shadow-sm animate-fade-in">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-sm shadow">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-xs uppercase tracking-wide text-emerald-900">Operasi Berhasil</h4>
                                <p class="text-xs text-emerald-700 mt-0.5">{{ session('success') }}</p>
                            </div>
                        </div>
                        <button onclick="document.getElementById('alertSuccess').remove()" class="text-emerald-500 hover:text-emerald-700 p-1">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div id="alertError" class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl flex items-center justify-between shadow-sm">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center font-bold text-sm shadow">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-xs uppercase tracking-wide text-rose-900">Terjadi Kesalahan</h4>
                                <p class="text-xs text-rose-700 mt-0.5">{{ session('error') }}</p>
                            </div>
                        </div>
                        <button onclick="document.getElementById('alertError').remove()" class="text-rose-500 hover:text-rose-700 p-1">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5 text-rose-900 mb-1">
                            <i class="fa-solid fa-circle-exclamation text-rose-600"></i> Periksa kembali isian form berikut:
                        </div>
                        <ul class="list-disc list-inside text-rose-700 pl-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- BANNER PERINTAH TERTUNDA JIKA ADA -->
                    @if(!empty($selectedDevice->pending_command))
                    <div class="p-4 bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl flex items-center justify-between shadow-sm">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-sm animate-pulse shadow">
                                <i class="fa-solid fa-hourglass-half"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-xs uppercase tracking-wide text-amber-900">Perintah Antrean Aktif</h4>
                                <p class="text-xs text-amber-700 mt-0.5">
                                    Instruksi <span class="font-mono font-bold bg-amber-100 px-2 py-0.5 rounded text-amber-800">{{ strtoupper($selectedDevice->pending_command) }}</span> sedang menunggu dieksekusi saat ESP32 melakukan siklus polling berikutnya.
                                </p>
                            </div>
                        </div>
                        <span class="text-[11px] font-semibold bg-amber-200/80 text-amber-900 px-3 py-1 rounded-full">Sinkronisasi Otomatis</span>
                    </div>
                    @endif

                    <!-- HEADER HALAMAN & PILIH PERANGKAT -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <h3 class="font-extrabold text-gray-800 text-lg md:text-xl">Pengaturan Alat & Firmware IoT</h3>
                                    <span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-lg border border-emerald-200">ESP32-S3</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    Atur konfigurasi jaringan WiFi, broker MQTT, ambang batas irigasi cerdas, perintah jarak jauh, dan pembaruan firmware (OTA).
                                </p>
                            </div>

                            <!-- DEVICE SELECTOR & ACTION BUTTONS -->
                            <div class="flex flex-wrap items-center gap-2">
                                <div class="flex items-center space-x-2 bg-gray-50 p-1.5 rounded-xl border border-gray-200">
                                    <label class="text-[11px] font-bold text-gray-500 uppercase px-2">Perangkat:</label>
                                    <select onchange="changeActiveDevice(this.value)" class="text-xs font-bold text-gray-800 bg-white border border-gray-300 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                        @foreach($devices as $dev)
                                        <option value="{{ $dev->device_code }}" {{ ($selectedDevice->device_code ?? '') === $dev->device_code ? 'selected' : '' }}>
                                            {{ $dev->device_code }} - {{ $dev->name ?? 'Node Kebun' }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="button" onclick="openAddDeviceModal()" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-sm flex items-center space-x-1.5">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Tambah Alat</span>
                                </button>

                                @if(count($devices) > 1)
                                <form action="{{ route('admin.devices.destroy', $selectedDevice->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus perangkat {{ $selectedDevice->device_code }} dari sistem? Data yang terhubung akan dilepas.')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-xs font-bold transition border border-rose-200" title="Hapus Perangkat Ini">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>

                        <!-- 4 KARTU TELEMETRI & KONEKTIVITAS REAL-TIME -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6 pt-6 border-t border-gray-100">
                            <!-- KARTU 1: STATUS PERANGKAT -->
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Status Node</span>
                                    <span id="deviceSettingsStatusBadge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-200 text-gray-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400 mr-1.5"></span> Memeriksa...
                                    </span>
                                </div>
                                <h4 class="text-sm font-extrabold text-gray-800 truncate">{{ $selectedDevice->device_code ?? 'SITANI-01' }}</h4>
                                <p class="text-[11px] text-gray-500 mt-1">
                                    Aktif: <strong id="deviceSettingsLastSeen" class="text-gray-700">Memeriksa...</strong>
                                </p>
                            </div>

                            <!-- KARTU 2: KONEKSI WIFI & SINYAL -->
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">WiFi / SSID konfigurasi</span>
                                    <span id="deviceWifiStatusBadge" class="text-[10px] font-bold text-gray-600 bg-gray-200 px-1.5 py-0.5 rounded">Memeriksa...</span>
                                </div>
                                <h4 id="deviceWifiSsid" class="text-sm font-extrabold text-gray-800 truncate">{{ $selectedDevice->wifi_ssid ?? '0' }}</h4>
                                <div class="mt-1 flex items-center justify-between">
                                    <span class="text-[11px] text-gray-500">RSSI: <strong id="deviceWifiRssi" class="text-gray-700">0 dBm</strong></span>
                                    <span id="deviceWifiStrength" class="text-[10px] font-bold text-gray-600 bg-gray-200 px-1.5 py-0.5 rounded">Belum ada data</span>
                                </div>
                            </div>

                            <!-- KARTU 3: IP & MAC ADDRESS -->
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Identitas Jaringan</span>
                                    <i class="fa-solid fa-network-wired text-blue-600 text-xs"></i>
                                </div>
                                <h4 id="deviceIpAddress" class="text-xs font-mono font-bold text-gray-800">0.0.0.0</h4>
                                <p class="text-[10px] font-mono text-gray-500 mt-1 truncate">
                                    MAC: <span id="deviceMacAddress">00:00:00:00:00:00</span>
                                </p>
                            </div>

                            <!-- KARTU 4: VERSI FIRMWARE & STATUS OTA -->
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Firmware Node</span>
                                    <i class="fa-solid fa-code-commit text-purple-600 text-xs"></i>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <h4 id="deviceFirmwareVersion" class="text-sm font-mono font-bold text-gray-800">0</h4>
                                    @if(isset($activeFirmware) && $selectedDevice->firmware_version !== $activeFirmware->version)
                                        <span class="text-[9px] font-bold bg-amber-100 text-amber-800 px-1.5 py-0.5 rounded">Ada Update</span>
                                    @else
                                        <span class="text-[9px] font-bold bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded">Mutakhir</span>
                                    @endif
                                </div>
                                <p class="text-[10px] text-gray-500 mt-1">
                                    OTA Server: <strong class="text-purple-700">{{ $activeFirmware->version ?? 'Belum ada' }}</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- FORM PENGATURAN PARAMETER PERANGKAT LENGKAP -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="border-b border-gray-200 pb-4 mb-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-extrabold text-gray-800 text-base">Konfigurasi Pengaturan Perangkat ({{ $selectedDevice->device_code }})</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">Perubahan akan langsung disimpan ke database dan diambil oleh ESP32 pada siklus polling berikutnya.</p>
                                </div>
                                <span id="cloudConnectionBadge" class="hidden sm:inline-flex items-center text-xs text-gray-600 bg-gray-100 px-3 py-1 rounded-full font-semibold border border-gray-200">
                                    <i class="fa-solid fa-circle-question mr-1.5"></i> Memeriksa koneksi perangkat
                                </span>
                            </div>
                        </div>

                        <form id="formDeviceConfig" action="{{ route('admin.devices.config', $selectedDevice->id) }}" method="POST" class="space-y-6">
                            @csrf

                            <!-- SEKSI 1: IDENTITAS & LOKASI -->
                            <div class="bg-gray-50/70 p-4 md:p-5 rounded-2xl border border-gray-200">
                                <div class="flex items-center space-x-2 mb-3">
                                    <i class="fa-solid fa-location-dot text-emerald-600 text-sm"></i>
                                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-700">1. Identitas & Penempatan Blok Perangkat</h4>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Nama Perangkat / Node</label>
                                        <input type="text" name="name" value="{{ old('name', $selectedDevice->name ?? 'ESP32-S3 Node Kebun Kopi') }}" placeholder="Cth: Node Utama Irigasi Blok A" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Lokasi Blok / Kebun Kopi</label>
                                        <input type="text" name="location" value="{{ old('location', $selectedDevice->location ?? 'Blok A - Kebun Robusta Naningan') }}" placeholder="Cth: Blok A - Lereng Barat" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none" required>
                                    </div>
                                </div>
                            </div>

                            <!-- SEKSI 2: PENGATURAN KONEKSI WIFI -->
                            <div class="bg-gray-50/70 p-4 md:p-5 rounded-2xl border border-gray-200">
                                <div class="flex items-center space-x-2 mb-3">
                                    <i class="fa-solid fa-wifi text-emerald-600 text-sm"></i>
                                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-700">2. Pengaturan Jaringan WiFi (Primary & Backup)</h4>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">SSID WiFi Utama (Router Kebun / Modem 4G) <span class="text-rose-500">*</span></label>
                                        <input type="text" name="wifi_ssid" value="{{ old('wifi_ssid', $selectedDevice->wifi_ssid ?? 'SITANI_Coffee_Router') }}" placeholder="Nama WiFi Utama" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Password WiFi Utama</label>
                                        <div class="relative">
                                            <input type="password" id="inputWifiPass" name="wifi_password" value="{{ old('wifi_password', $selectedDevice->wifi_password ?? 'airnaningan2026') }}" placeholder="Kata sandi WiFi" class="w-full px-4 py-2.5 pr-10 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                            <button type="button" onclick="togglePasswordVisibility('inputWifiPass', 'eyeIconWifi')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                                <i id="eyeIconWifi" class="fa-solid fa-eye text-xs"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">SSID WiFi Cadangan (Hotspot HP Mandor/Petani)</label>
                                        <input type="text" name="wifi_backup_ssid" value="{{ old('wifi_backup_ssid', $selectedDevice->wifi_backup_ssid ?? '') }}" placeholder="Cth: Hotspot_Mandor (Opsional)" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Password WiFi Cadangan</label>
                                        <div class="relative">
                                            <input type="password" id="inputBackupWifiPass" name="wifi_backup_password" value="{{ old('wifi_backup_password', $selectedDevice->wifi_backup_password ?? '') }}" placeholder="Kata sandi WiFi cadangan" class="w-full px-4 py-2.5 pr-10 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                            <button type="button" onclick="togglePasswordVisibility('inputBackupWifiPass', 'eyeIconBackupWifi')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                                <i id="eyeIconBackupWifi" class="fa-solid fa-eye text-xs"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Mode Operasi WiFi ESP32</label>
                                        <select name="wifi_mode" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                            <option value="sta" {{ ($selectedDevice->wifi_mode ?? 'sta') === 'sta' ? 'selected' : '' }}>Station Mode (STA) - Hanya menghubungkan ke Router / Hotspot</option>
                                            <option value="both" {{ ($selectedDevice->wifi_mode ?? '') === 'both' ? 'selected' : '' }}>Dual Mode (STA + AP Fallback) - Nyalakan Hotspot lokal ESP32 jika koneksi internet terputus</option>
                                            <option value="ap" {{ ($selectedDevice->wifi_mode ?? '') === 'ap' ? 'selected' : '' }}>Access Point Only (AP) - Mode konfigurasi mandiri offline di lapangan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- SEKSI 3: MQTT BROKER & KOMUNIKASI CLOUD -->
                            <div class="bg-gray-50/70 p-4 md:p-5 rounded-2xl border border-gray-200">
                                <div class="flex items-center space-x-2 mb-3">
                                    <i class="fa-solid fa-server text-emerald-600 text-sm"></i>
                                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-700">3. Konfigurasi Broker MQTT & Cloud Server</h4>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Host Broker MQTT (Cloud VPS / Server IP) <span class="text-rose-500">*</span></label>
                                        <input type="text" name="mqtt_server" value="{{ old('mqtt_server', $selectedDevice->mqtt_server ?? 'mqtt.sitani.id') }}" placeholder="Cth: mqtt.sitani.id atau 103.x.x.x" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Port MQTT <span class="text-rose-500">*</span></label>
                                        <input type="number" name="mqtt_port" value="{{ old('mqtt_port', $selectedDevice->mqtt_port ?? 1883) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none" required>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Username MQTT (Opsional)</label>
                                        <input type="text" name="mqtt_user" value="{{ old('mqtt_user', $selectedDevice->mqtt_user ?? '') }}" placeholder="Username auth MQTT" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Password MQTT (Opsional)</label>
                                        <input type="password" name="mqtt_pass" value="{{ old('mqtt_pass', $selectedDevice->mqtt_pass ?? '') }}" placeholder="Password auth MQTT" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Topik MQTT Telemetri</label>
                                        <input type="text" readonly value="sitani/{{ $selectedDevice->device_code }}/telemetry" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs bg-gray-100 font-mono text-gray-600 cursor-not-allowed">
                                    </div>
                                </div>
                            </div>

                            <!-- SEKSI 4: AMBANG BATAS SENSOR & IRIGASI OTOMATIS -->
                            <div class="bg-gray-50/70 p-4 md:p-5 rounded-2xl border border-gray-200">
                                <div class="flex items-center space-x-2 mb-3">
                                    <i class="fa-solid fa-faucet-drip text-emerald-600 text-sm"></i>
                                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-700">4. Parameter Sensor & Otomatisasi Irigasi Tetes</h4>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Interval Kirim Telemetri</label>
                                        <select name="interval_sec" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                            <option value="10" {{ ($selectedDevice->interval_sec ?? 30) == 10 ? 'selected' : '' }}>10 Detik (Sangat Cepat)</option>
                                            <option value="15" {{ ($selectedDevice->interval_sec ?? 30) == 15 ? 'selected' : '' }}>15 Detik</option>
                                            <option value="30" {{ ($selectedDevice->interval_sec ?? 30) == 30 ? 'selected' : '' }}>30 Detik (Direkomendasikan)</option>
                                            <option value="60" {{ ($selectedDevice->interval_sec ?? 30) == 60 ? 'selected' : '' }}>1 Menit (Hemat Baterai PLTS)</option>
                                            <option value="300" {{ ($selectedDevice->interval_sec ?? 30) == 300 ? 'selected' : '' }}>5 Menit</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Ambang Kelembapan Min (%) <span class="text-rose-500">*</span></label>
                                        <input type="number" name="soil_threshold" value="{{ old('soil_threshold', $selectedDevice->soil_threshold ?? 45) }}" min="10" max="90" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none" required>
                                        <p class="text-[10px] text-gray-400 mt-1">Pompa nyala otomatis jika kelembapan &lt; nilai ini</p>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Ambang Kelembapan Sasaran (%) <span class="text-rose-500">*</span></label>
                                        <input type="number" name="soil_target" value="{{ old('soil_target', $selectedDevice->soil_target ?? 75) }}" min="20" max="100" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none" required>
                                        <p class="text-[10px] text-gray-400 mt-1">Pompa berhenti jika kelembapan &gt;= nilai ini</p>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Durasi Maksimum Irigasi Otomatis per Sesi (Menit)</label>
                                        <input type="number" name="irrigation_duration" value="{{ old('irrigation_duration', $selectedDevice->irrigation_duration ?? 15) }}" min="1" max="120" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none" required>
                                        <p class="text-[10px] text-gray-400 mt-1">Batas waktu proteksi mati otomatis untuk mencegah luapan air</p>
                                    </div>

                                    <div class="flex items-center pt-2 md:pt-4">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="auto_irrigation" value="1" {{ ($selectedDevice->auto_irrigation ?? true) ? 'checked' : '' }} class="sr-only peer">
                                            <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                                            <span class="ml-3 text-xs font-bold text-gray-700">Aktifkan Irigasi Otomatis (Smart Drip)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- TOMBOL SIMPAN PENGATURAN -->
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-gray-200">
                                <span class="text-xs text-gray-500">
                                    <i class="fa-solid fa-shield-halved text-emerald-600 mr-1"></i> Data disimpan aman di server SITANI.ID.
                                </span>
                                <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition shadow-md shadow-emerald-600/20 flex items-center justify-center space-x-2">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    <span>Simpan & Sinkronkan ke Alat</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- KONTROL & AKSI JARAK JAUH KE ESP32 (REMOTE ACTIONS) -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="mb-4">
                            <h3 class="font-extrabold text-gray-800 text-base">Aksi & Perintah Jarak Jauh (Remote Action)</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Kirimkan instruksi nirkabel langsung ke unit mikrokontroler di perkebunan kopi Air Naningan.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- 1. REBOOT ESP32 -->
                            <form action="{{ route('admin.devices.command', $selectedDevice->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengirim perintah REBOOT ke unit ESP32 {{ $selectedDevice->device_code }}?')" class="w-full">
                                @csrf
                                <input type="hidden" name="command" value="reboot">
                                <button type="submit" class="w-full p-4 bg-gray-50 hover:bg-amber-50 rounded-2xl border border-gray-200 hover:border-amber-300 text-left transition group">
                                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center text-sm shadow mb-3 group-hover:scale-105 transition-transform">
                                        <i class="fa-solid fa-power-off"></i>
                                    </div>
                                    <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide">Restart ESP32</h4>
                                    <p class="text-[11px] text-gray-500 mt-1">Reboot sistem mikrokontroler secara nirkabel.</p>
                                </button>
                            </form>

                            <!-- 2. PAKSA UPDATE FIRMWARE (OTA) -->
                            <form action="{{ route('admin.devices.command', $selectedDevice->id) }}" method="POST" onsubmit="return confirm('Paksa unit ESP32 untuk mengunduh dan memasang firmware OTA terbaru saat ini?')" class="w-full">
                                @csrf
                                <input type="hidden" name="command" value="ota">
                                <button type="submit" class="w-full p-4 bg-gray-50 hover:bg-purple-50 rounded-2xl border border-gray-200 hover:border-purple-300 text-left transition group">
                                    <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center text-sm shadow mb-3 group-hover:scale-105 transition-transform">
                                        <i class="fa-solid fa-cloud-arrow-down"></i>
                                    </div>
                                    <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide">Trigger OTA Update</h4>
                                    <p class="text-[11px] text-gray-500 mt-1">Instruksikan ESP32 unduh firmware terbaru sekarang.</p>
                                </button>
                            </form>

                            <!-- 3. PAKSA SINKRONISASI DATA -->
                            <form action="{{ route('admin.devices.command', $selectedDevice->id) }}" method="POST" class="w-full">
                                @csrf
                                <input type="hidden" name="command" value="sync">
                                <button type="submit" class="w-full p-4 bg-gray-50 hover:bg-emerald-50 rounded-2xl border border-gray-200 hover:border-emerald-300 text-left transition group">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm shadow mb-3 group-hover:scale-105 transition-transform">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </div>
                                    <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide">Paksa Sinkron</h4>
                                    <p class="text-[11px] text-gray-500 mt-1">Perbarui telemetri dan waktu internal sensor.</p>
                                </button>
                            </form>

                            <!-- 4. RESET KE PENGATURAN DEFAULT -->
                            <form action="{{ route('admin.devices.command', $selectedDevice->id) }}" method="POST" onsubmit="return confirm('PERINGATAN: Konfigurasi WiFi dan ambang batas akan dikembalikan ke setelan bawaan pabrik SITANI. Lanjutkan?')" class="w-full">
                                @csrf
                                <input type="hidden" name="command" value="reset_defaults">
                                <button type="submit" class="w-full p-4 bg-gray-50 hover:bg-rose-50 rounded-2xl border border-gray-200 hover:border-rose-300 text-left transition group">
                                    <div class="w-10 h-10 rounded-xl bg-rose-500 text-white flex items-center justify-center text-sm shadow mb-3 group-hover:scale-105 transition-transform">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </div>
                                    <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide">Setelan Pabrik</h4>
                                    <p class="text-[11px] text-gray-500 mt-1">Reset konfigurasi WiFi & parameter ke default.</p>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- SEKSI MANAJEMEN FIRMWARE (OTA - OVER THE AIR) -->
                    <div id="firmware-section" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 space-y-6">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-200 pb-4">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <h3 class="font-extrabold text-gray-800 text-lg">Pusat Pembaruan Firmware OTA (ESP32-S3)</h3>
                                    <span class="text-xs font-bold bg-purple-50 text-purple-700 px-2.5 py-0.5 rounded-lg border border-purple-200">OTA Active</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Unggah file biner (.bin) hasil build PlatformIO / Arduino IDE untuk pembaruan sistem perangkat di lapangan tanpa kabel.</p>
                            </div>

                            @if(isset($activeFirmware))
                            <div class="flex items-center space-x-3 bg-purple-50/70 p-3 rounded-2xl border border-purple-200">
                                <div class="w-9 h-9 rounded-xl bg-purple-600 text-white flex items-center justify-center text-sm shadow">
                                    <i class="fa-solid fa-microchip"></i>
                                </div>
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-purple-600">Firmware Aktif Server</span>
                                    <div class="text-xs font-mono font-black text-purple-900">{{ $activeFirmware->version }} ({{ $activeFirmware->file_size ?? 'N/A' }})</div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- FORM UPLOAD FIRMWARE BARU -->
                        <div class="bg-gray-50 p-5 rounded-2xl border border-gray-200">
                            <h4 class="font-bold text-xs uppercase tracking-wider text-gray-700 mb-3 flex items-center space-x-2">
                                <i class="fa-solid fa-upload text-emerald-600"></i>
                                <span>Unggah File Firmware Baru (.bin)</span>
                            </h4>

                            <form action="{{ route('firmware.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-1 text-xs uppercase">Versi Firmware (Cth: v1.1.0) <span class="text-rose-500">*</span></label>
                                        <input type="text" name="version" required placeholder="Masukkan versi firmware (cth: v1.1.0)" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono">
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-1 text-xs uppercase">File Biner Firmware (.bin) <span class="text-rose-500">*</span></label>
                                        <input type="file" name="file" accept=".bin" required class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                                        <p class="text-[10px] text-gray-400 mt-1">Maksimal ukuran file: 10 MB (Format: file .bin hasil kompilasi ESP32)</p>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-semibold mb-1 text-xs uppercase">Catatan Perubahan (Changelog / Release Notes)</label>
                                    <textarea name="description" rows="2" placeholder="Jelaskan fitur baru, perbaikan bug sensor, atau peningkatan stabilitas WiFi..." class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                                </div>

                                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                                    <label class="inline-flex items-center cursor-pointer text-xs font-semibold text-gray-700">
                                        <input type="checkbox" name="set_active" value="1" checked class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 mr-2">
                                        Jadikan versi ini aktif untuk update OTA secara otomatis
                                    </label>

                                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition shadow-md shadow-emerald-600/20 flex items-center justify-center space-x-1.5">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <span>Simpan & Unggah Firmware</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- TABEL RIWAYAT FIRMWARE -->
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-bold text-xs uppercase tracking-wider text-gray-700">Riwayat Versi Firmware Tersimpan</h4>
                                <span class="text-xs text-gray-500">Total: <strong class="text-gray-800">{{ count($firmwares) }}</strong> file</span>
                            </div>

                            @if($firmwares->isEmpty())
                            <div class="p-8 text-center bg-gray-50 rounded-2xl border border-gray-200">
                                <div class="w-12 h-12 rounded-2xl bg-gray-200 text-gray-400 flex items-center justify-center mx-auto mb-3 text-lg">
                                    <i class="fa-solid fa-code-commit"></i>
                                </div>
                                <h5 class="text-xs font-bold text-gray-700">Belum ada firmware yang diunggah</h5>
                                <p class="text-[11px] text-gray-400 mt-0.5">Unggah file biner firmware (.bin) pertama Anda melalui form di atas.</p>
                            </div>
                            @else
                            <div class="overflow-x-auto border border-gray-200 rounded-2xl">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-gray-50 text-gray-500 uppercase font-semibold border-b border-gray-200">
                                        <tr>
                                            <th class="px-4 py-3">Versi</th>
                                            <th class="px-4 py-3">Ukuran</th>
                                            <th class="px-4 py-3">Tanggal Unggah</th>
                                            <th class="px-4 py-3">Catatan Rilis</th>
                                            <th class="px-4 py-3 text-center">Status OTA</th>
                                            <th class="px-4 py-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 font-medium">
                                        @foreach($firmwares as $fw)
                                        <tr class="hover:bg-gray-50/80 transition">
                                            <td class="px-4 py-3 font-mono font-bold text-gray-900">
                                                {{ $fw->version }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $fw->file_size ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-500">
                                                {{ $fw->created_at->format('d M Y, H:i') }} WIB
                                            </td>
                                            <td class="px-4 py-3 text-gray-600 max-w-xs truncate" title="{{ $fw->description }}">
                                                {{ $fw->description ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                @if($fw->is_active)
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                        <i class="fa-solid fa-circle-check mr-1 text-emerald-600"></i> Aktif OTA
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500">
                                                        Arsip
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                                                @if(!$fw->is_active)
                                                <form action="{{ route('firmware.setActive', $fw->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold transition" title="Jadikan versi aktif OTA">
                                                        <i class="fa-solid fa-check mr-1"></i> Aktifkan
                                                    </button>
                                                </form>
                                                @endif

                                                <a href="{{ route('firmware.download', $fw->id) }}" class="inline-flex items-center px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-semibold transition" title="Unduh file .bin">
                                                    <i class="fa-solid fa-download"></i>
                                                </a>

                                                <form action="{{ route('firmware.destroy', $fw->id) }}" method="POST" onsubmit="return confirm('Hapus file firmware versi {{ $fw->version }}?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-semibold transition" title="Hapus firmware">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- DOKUMENTASI API & INTEGRASI HARDWARE ESP32 -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="font-extrabold text-gray-800 text-base">Panduan Integrasi Hardware ESP32 & REST API</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Endpoint API yang dipanggil oleh firmware mikrokontroler untuk sinkronisasi konfigurasi dan update firmware.</p>
                            </div>
                            <span class="text-xs bg-blue-50 text-blue-700 px-3 py-1 rounded-full font-semibold border border-blue-200">
                                <i class="fa-solid fa-book-open mr-1"></i> REST API v1
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center space-x-2 mb-2">
                                        <span class="px-2 py-0.5 bg-blue-600 text-white rounded font-mono text-[10px] font-bold">GET</span>
                                        <span class="text-xs font-bold text-gray-800">Baca Konfigurasi Alat</span>
                                    </div>
                                    <p class="text-[11px] text-gray-500">Membaca setelan WiFi, MQTT, ambang batas, dan perintah pending dari server.</p>
                                </div>
                                <code class="mt-3 block p-2 bg-gray-800 text-emerald-400 rounded-lg text-[10px] font-mono select-all">
                                    /api/device/{{ $selectedDevice->device_code }}/config
                                </code>
                            </div>

                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center space-x-2 mb-2">
                                        <span class="px-2 py-0.5 bg-emerald-600 text-white rounded font-mono text-[10px] font-bold">POST</span>
                                        <span class="text-xs font-bold text-gray-800">Heartbeat Status Node</span>
                                    </div>
                                    <p class="text-[11px] text-gray-500">ESP32 mengirim IP lokal, MAC, RSSI sinyal WiFi, dan status aktif ke server.</p>
                                </div>
                                <code class="mt-3 block p-2 bg-gray-800 text-emerald-400 rounded-lg text-[10px] font-mono select-all">
                                    /api/device/{{ $selectedDevice->device_code }}/status
                                </code>
                            </div>

                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center space-x-2 mb-2">
                                        <span class="px-2 py-0.5 bg-purple-600 text-white rounded font-mono text-[10px] font-bold">GET</span>
                                        <span class="text-xs font-bold text-gray-800">Pengecekan OTA Firmware</span>
                                    </div>
                                    <p class="text-[11px] text-gray-500">ESP32 mengecek ketersediaan file .bin firmware versi terbaru di server.</p>
                                </div>
                                <code class="mt-3 block p-2 bg-gray-800 text-emerald-400 rounded-lg text-[10px] font-mono select-all">
                                    /api/firmware/check?version=v1.0.0
                                </code>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- MODAL TAMBAH PERANGKAT BARU -->
                <div id="modalAddDevice" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden flex items-center justify-center p-4">
                    <div class="bg-white w-full max-w-md rounded-2xl p-6 shadow-2xl border border-gray-100 transform transition-all">
                        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm">
                                    <i class="fa-solid fa-microchip"></i>
                                </div>
                                <h3 class="font-extrabold text-gray-800 text-base">Daftarkan Perangkat Baru</h3>
                            </div>
                            <button type="button" onclick="closeAddDeviceModal()" class="text-gray-400 hover:text-gray-600 text-lg">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <form action="{{ route('admin.devices.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Kode Perangkat (Cth: SITANI-02) <span class="text-rose-500">*</span></label>
                                <input type="text" name="device_code" required placeholder="SITANI-02" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none uppercase font-mono font-bold">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Nama Perangkat</label>
                                <input type="text" name="name" placeholder="ESP32-S3 Node Blok B" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Lokasi Kebun Kopi <span class="text-rose-500">*</span></label>
                                <input type="text" name="location" required placeholder="Blok B - Lereng Atas Air Naningan" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <div class="pt-3 flex justify-end space-x-2 border-t border-gray-100">
                                <button type="button" onclick="closeAddDeviceModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition">
                                    Batal
                                </button>
                                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-md shadow-emerald-600/20">
                                    Simpan Perangkat
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- ========================================================================= -->
    <!-- JAVASCRIPT & AJAX POLLING                                                 -->
    <!-- ========================================================================= -->
    <script>
        // Jam Real-time WIB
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
            const sidebar = document.getElementById('sidebar');
            if (sidebar) sidebar.classList.toggle('-translate-x-full');
        }

        // Tab Switcher
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
            const targetTab = document.getElementById('tab-' + tabName);
            if (targetTab) targetTab.classList.remove('hidden');

            document.querySelectorAll('.sidebar-btn').forEach(btn => {
                btn.className = "sidebar-btn w-full flex items-center space-x-3 px-4 py-3 hover:bg-gray-800/80 rounded-xl transition text-gray-400 text-sm font-medium";
            });
            const targetNav = document.getElementById('nav-' + tabName);
            if (targetNav) {
                targetNav.className = "sidebar-btn w-full flex items-center space-x-3 px-4 py-3 bg-emerald-600 text-white rounded-xl font-semibold shadow-md transition text-sm";
            }

            if (window.innerWidth < 768) toggleSidebar();
        }

        const chartMetrics = {
            moisture: { labels: ['Kelembapan Tanah'], keys: ['moisture'], colors: ['#10b981'], unit: '%' },
            temperature: { labels: ['Suhu Tanah'], keys: ['temperature'], colors: ['#ea580c'], unit: '°C' },
            ec: { labels: ['Daya Hantar EC'], keys: ['ec'], colors: ['#2563eb'], unit: 'µS/cm' },
            ph: { labels: ['Derajat Keasaman'], keys: ['ph'], colors: ['#7c3aed'], unit: 'pH' },
            npk: { labels: ['Nitrogen', 'Fosfor', 'Kalium'], keys: ['nitrogen', 'phosphorus', 'potassium'], colors: ['#059669', '#0d9488', '#d97706'], unit: 'mg/kg' }
        };
        let chartRange = '1d';
        let chartMetric = 'moisture';
        let moistureChartInstance = null;

        function initChart() {
            const canvasEl = document.getElementById('moistureChart');
            if (!canvasEl) return;

            moistureChartInstance = new Chart(canvasEl, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: []
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F3F4F6' } },
                        x: { grid: { display: false } }
                    },
                    plugins: { legend: { display: true, position: 'bottom' } }
                }
            });
        }

        function updateChartControls() {
            ['1d', '7d', '30d'].forEach(range => {
                const button = document.getElementById(`btnFilter${range}`);
                if (!button) return;

                button.className = `px-3 py-1 rounded-lg text-xs font-bold transition ${chartRange === range ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900'}`;
            });
        }

        async function updateChartRealtime() {
            if (!moistureChartInstance) return;

            try {
                const params = new URLSearchParams({ device_code: deviceCode, range: chartRange });
                const response = await fetch(`/api/sensor/history?${params}`, { cache: 'no-store' });
                const result = await response.json();
                if (!response.ok || result.status !== 'success') {
                    throw new Error(result.message || 'Gagal memuat grafik sensor.');
                }

                const metric = chartMetrics[chartMetric];
                moistureChartInstance.data.labels = result.labels || [];
                moistureChartInstance.data.datasets = metric.keys.map((key, index) => ({
                    label: metric.labels[index],
                    data: result.data[key] || [],
                    borderColor: metric.colors[index],
                    backgroundColor: `${metric.colors[index]}22`,
                    borderWidth: 2,
                    fill: chartMetric !== 'npk',
                    tension: 0.3,
                    pointRadius: 2
                }));
                moistureChartInstance.options.scales.y.title = { display: true, text: metric.unit };
                moistureChartInstance.update('none');
            } catch (error) {
                console.error('Gagal memperbarui grafik sensor:', error);
            }
        }

        function setChartRange(range) {
            if (!['1d', '7d', '30d'].includes(range)) return;

            chartRange = range;
            updateChartControls();
            updateChartRealtime();
        }

        function changeChartMetric(metric) {
            if (!chartMetrics[metric]) return;

            chartMetric = metric;
            updateChartRealtime();
        }

        const deviceCode = @json($selectedDevice->device_code);
        let currentPumpStatus = {{ (int) ($selectedDevice->pump_status ?? 0) }};
        const soilThreshold = Number(@json($selectedDevice->soil_threshold ?? 45));
        const soilTarget = Number(@json($selectedDevice->soil_target ?? 75));
        const nutrientTargets = {
            nitrogen: Number(@json($selectedDevice->nitrogen_target ?? 40)),
            phosphorus: Number(@json($selectedDevice->phosphorus_target ?? 30)),
            potassium: Number(@json($selectedDevice->potassium_target ?? 50))
        };
        let dashboardRequestInProgress = false;
        let valveLogsRequestInProgress = false;

        function setMetricBadge(id, isAvailable, value, minimum, maximum = null) {
            const badge = document.getElementById(id);
            if (!badge) return;

            if (!isAvailable) {
                badge.textContent = 'Belum ada data';
                badge.className = 'text-[10px] font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded';
                return;
            }

            const inRange = value >= minimum && (maximum === null || value <= maximum);
            badge.textContent = inRange ? 'Dalam rentang' : 'Di luar rentang';
            badge.className = `text-[10px] font-bold px-2 py-0.5 rounded ${inRange ? 'text-emerald-800 bg-emerald-100' : 'text-amber-800 bg-amber-100'}`;
        }

        function updateSensorDashboard(data) {
            const values = {
                moisture: Number(data.moisture) || 0,
                temperature: Number(data.temperature) || 0,
                ec: Number(data.ec) || 0,
                ph: Number(data.ph) || 0,
                nitrogen: Number(data.nitrogen) || 0,
                phosphorus: Number(data.phosphorus) || 0,
                potassium: Number(data.potassium) || 0
            };
            const available = data.data_available ? (data.available_parameters || {}) : {};

            document.getElementById('val-moisture').textContent = values.moisture.toFixed(1);
            document.getElementById('val-temperature').textContent = values.temperature.toFixed(1);
            document.getElementById('val-ec').textContent = Math.round(values.ec);
            document.getElementById('val-ph').textContent = values.ph.toFixed(1);
            document.getElementById('val-nitrogen').textContent = Math.round(values.nitrogen);
            document.getElementById('val-phosphorus').textContent = Math.round(values.phosphorus);
            document.getElementById('val-potassium').textContent = Math.round(values.potassium);

            const moistureBar = document.getElementById('bar-moisture');
            if (moistureBar) moistureBar.style.width = `${available.moisture ? Math.min(100, Math.max(0, values.moisture)) : 0}%`;

            setMetricBadge('badge-moisture', available.moisture === true, values.moisture, soilThreshold, soilTarget);
            setMetricBadge('badge-temperature', available.temperature === true, values.temperature, 22, 28);
            setMetricBadge('badge-ec', available.ec === true, values.ec, 300, 1200);
            setMetricBadge('badge-ph', available.ph === true, values.ph, 5.5, 6.5);
            setMetricBadge('badge-nitrogen', available.nitrogen === true, values.nitrogen, nutrientTargets.nitrogen);
            setMetricBadge('badge-phosphorus', available.phosphorus === true, values.phosphorus, nutrientTargets.phosphorus);
            setMetricBadge('badge-potassium', available.potassium === true, values.potassium, nutrientTargets.potassium);

            const sensorState = document.getElementById('sensorDataStateBadge');
            if (sensorState) {
                if (!data.data_available) {
                    sensorState.textContent = 'Belum ada data sensor';
                    sensorState.className = 'text-[11px] font-semibold text-gray-600 bg-gray-100 px-2.5 py-1 rounded-lg border border-gray-200';
                } else {
                    sensorState.textContent = data.data_is_fresh
                        ? `Data terbaru ${data.data_updated_diff || ''}`.trim()
                        : `Data lama ${data.data_updated_diff || ''}`.trim();
                    sensorState.className = `text-[11px] font-semibold px-2.5 py-1 rounded-lg border ${data.data_is_fresh ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-amber-700 bg-amber-50 border-amber-200'}`;
                }
            }

            const parameterNames = Object.keys(available);
            const allParametersAvailable = data.data_available && parameterNames.length > 0
                && parameterNames.every(name => available[name] === true);
            const allParametersInRange = values.moisture >= soilThreshold && values.moisture <= soilTarget
                && values.temperature >= 22 && values.temperature <= 28
                && values.ec >= 300 && values.ec <= 1200
                && values.ph >= 5.5 && values.ph <= 6.5
                && values.nitrogen >= nutrientTargets.nitrogen
                && values.phosphorus >= nutrientTargets.phosphorus
                && values.potassium >= nutrientTargets.potassium;
            const insightTitle = document.getElementById('soilInsightTitle');
            const insightDescription = document.getElementById('soilInsightDescription');
            const insightRecommendation = document.getElementById('soilInsightRecommendation');

            if (insightTitle && insightDescription && insightRecommendation) {
                if (!data.data_available) {
                    insightTitle.textContent = 'Data belum tersedia';
                    insightDescription.textContent = 'Menunggu pembacaan sensor untuk menampilkan kondisi tanah.';
                    insightRecommendation.textContent = 'Belum tersedia';
                } else if (!allParametersAvailable) {
                    insightTitle.textContent = 'Data sensor belum lengkap';
                    insightDescription.textContent = 'Sebagian parameter belum dikirim oleh perangkat.';
                    insightRecommendation.textContent = 'Periksa sensor';
                } else {
                    insightTitle.textContent = allParametersInRange ? 'Parameter dalam rentang target' : 'Perlu perhatian';
                    insightDescription.textContent = allParametersInRange
                        ? 'Semua parameter yang diterima berada dalam rentang target perangkat.'
                        : 'Satu atau lebih parameter berada di luar rentang target perangkat.';
                    insightRecommendation.textContent = allParametersInRange ? 'Pantau berkala' : 'Periksa lahan';
                }
            }
        }

        function updateStatusBadge(element, status, label) {
            if (!element) return;
            const colors = {
                online: 'bg-emerald-100 text-emerald-800 border-emerald-200',
                offline: 'bg-rose-100 text-rose-700 border-rose-200',
                unknown: 'bg-gray-100 text-gray-600 border-gray-200'
            };
            const dots = {
                online: 'bg-emerald-500 animate-pulse',
                offline: 'bg-rose-500',
                unknown: 'bg-gray-400'
            };
            element.className = `inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border ${colors[status]}`;
            element.innerHTML = `<span class="w-1.5 h-1.5 rounded-full ${dots[status]} mr-1.5"></span>${label}`;
        }

        function updateDeviceIndicators(data, apiAvailable = true) {
            const status = !apiAvailable ? 'unknown' : (data.is_online ? 'online' : 'offline');
            const statusLabel = status === 'online' ? 'ESP32 online' : status === 'offline' ? 'ESP32 offline' : 'Status tidak diketahui';
            const espBadge = document.getElementById('badge-esp-status');
            const settingsBadge = document.getElementById('deviceSettingsStatusBadge');
            const settingsLastSeen = document.getElementById('deviceSettingsLastSeen');

            updateStatusBadge(espBadge, status, statusLabel);
            updateStatusBadge(settingsBadge, status, status === 'online' ? 'Online' : status === 'offline' ? 'Offline' : 'Tidak diketahui');
            if (settingsLastSeen) {
                settingsLastSeen.textContent = apiAvailable
                    ? (data.last_seen_diff || 'Belum pernah aktif')
                    : 'Tidak diketahui';
            }

            const cloudBadge = document.getElementById('cloudConnectionBadge');
            if (cloudBadge) {
                cloudBadge.className = `hidden sm:inline-flex items-center text-xs px-3 py-1 rounded-full font-semibold border ${apiAvailable ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-rose-700 bg-rose-50 border-rose-200'}`;
                cloudBadge.innerHTML = `<i class="fa-solid ${apiAvailable ? 'fa-circle-check' : 'fa-circle-xmark'} mr-1.5"></i>${apiAvailable ? 'Server dapat dijangkau' : 'Server tidak dapat dijangkau'}`;
            }

            const networkAvailable = apiAvailable && data.wifi && data.wifi.available === true;
            const wifiStatus = networkAvailable ? 'online' : 'unknown';
            const wifiLabel = networkAvailable ? 'WiFi terhubung' : 'WiFi belum diketahui';
            const headerWifiBadge = document.getElementById('badge-wifi-status');
            const settingsWifiBadge = document.getElementById('deviceWifiStatusBadge');
            updateStatusBadge(headerWifiBadge, wifiStatus, `<i class="fa-solid fa-wifi mr-1 text-[9px]"></i>${wifiLabel}`);
            if (settingsWifiBadge) {
                settingsWifiBadge.className = `text-[10px] font-bold px-1.5 py-0.5 rounded ${wifiStatus === 'online' ? 'text-emerald-700 bg-emerald-50' : 'text-gray-600 bg-gray-200'}`;
                settingsWifiBadge.textContent = wifiStatus === 'online' ? 'Terhubung' : 'Belum ada data';
            }

            const lastSeen = document.getElementById('text-last-seen');
            if (lastSeen) lastSeen.textContent = apiAvailable ? (data.last_seen || 'Belum pernah aktif') : 'Tidak diketahui';

            const ssid = document.getElementById('deviceWifiSsid');
            const rssi = document.getElementById('deviceWifiRssi');
            const strength = document.getElementById('deviceWifiStrength');
            const ipAddress = document.getElementById('deviceIpAddress');
            const macAddress = document.getElementById('deviceMacAddress');
            const firmwareVersion = document.getElementById('deviceFirmwareVersion');
            if (ssid) ssid.textContent = data.wifi && data.wifi.ssid_configured ? data.wifi.ssid_configured : '0';
            if (rssi) rssi.textContent = networkAvailable && data.wifi.rssi !== null ? `${data.wifi.rssi} dBm` : '0 dBm';
            if (strength) {
                strength.textContent = networkAvailable ? data.wifi.strength : 'Belum ada data';
                strength.className = `text-[10px] font-bold px-1.5 py-0.5 rounded ${networkAvailable ? 'text-emerald-700 bg-emerald-50' : 'text-gray-600 bg-gray-200'}`;
            }
            if (ipAddress) ipAddress.textContent = networkAvailable && data.ip_address ? data.ip_address : '0.0.0.0';
            if (macAddress) macAddress.textContent = networkAvailable && data.mac_address ? data.mac_address : '00:00:00:00:00:00';
            if (firmwareVersion) firmwareVersion.textContent = networkAvailable && data.firmware_version ? data.firmware_version : '0';
        }

        function updateValveLogsTable(logs) {
            const tableBody = document.getElementById('valveLogsTableBody');
            if (!tableBody) return;
            tableBody.replaceChildren();

            if (!logs.length) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.className = 'py-8 text-center text-gray-400';
                cell.textContent = 'Belum ada catatan aktivitas penyiraman pada perangkat ini.';
                row.appendChild(cell);
                tableBody.appendChild(row);
                return;
            }

            logs.forEach(log => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50/80 transition';

                const time = document.createElement('td');
                time.className = 'py-3.5 px-4 font-bold text-gray-900';
                time.textContent = log.time || '0';

                const duration = document.createElement('td');
                duration.className = 'py-3.5 px-4 text-gray-600';
                duration.textContent = log.duration || '0';

                const sourceCell = document.createElement('td');
                sourceCell.className = 'py-3.5 px-4';
                const source = document.createElement('span');
                source.className = 'px-2.5 py-1 bg-gray-100 text-gray-700 font-bold rounded-lg border border-gray-200';
                source.textContent = log.source || 'Tidak diketahui';
                sourceCell.appendChild(source);

                const statusCell = document.createElement('td');
                statusCell.className = 'py-3.5 px-4 text-center';
                const status = document.createElement('span');
                const isOn = log.status === 'ON';
                status.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold ${isOn ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700'}`;
                status.textContent = isOn ? 'Buka (ON)' : 'Tutup (OFF)';
                statusCell.appendChild(status);

                const operator = document.createElement('td');
                operator.className = 'py-3.5 px-4 text-right font-semibold text-gray-600';
                operator.textContent = log.triggered_by || log.source || 'Tidak diketahui';

                row.append(time, duration, sourceCell, statusCell, operator);
                tableBody.appendChild(row);
            });
        }

        async function fetchValveLogsRealtime() {
            if (valveLogsRequestInProgress) return;
            valveLogsRequestInProgress = true;

            try {
                const response = await fetch(`/api/device/${encodeURIComponent(deviceCode)}/valve-logs`, { cache: 'no-store' });
                const data = await response.json();
                if (!response.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Gagal memuat riwayat penyiraman.');
                }

                updateValveLogsTable(Array.isArray(data.logs) ? data.logs : []);
                const updatedAt = document.getElementById('valveLogsLastUpdated');
                if (updatedAt) {
                    updatedAt.textContent = `Diperbarui ${new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    }).format(new Date())} WIB`;
                }
            } catch (error) {
                console.error('Gagal memperbarui riwayat penyiraman:', error);
                const updatedAt = document.getElementById('valveLogsLastUpdated');
                if (updatedAt) updatedAt.textContent = 'Gagal memperbarui riwayat';
            } finally {
                valveLogsRequestInProgress = false;
            }
        }

        function updatePumpControls(status) {
            currentPumpStatus = Number(status) === 1 ? 1 : 0;
            const isOn = currentPumpStatus === 1;
            const card = document.getElementById('pumpControlCard');
            const iconBox = document.getElementById('pumpIconBox');
            const badge = document.getElementById('pumpStatusBadge');
            const subtitle = document.getElementById('pumpStatusSubtitle');
            const button = document.getElementById('mainPumpButton');
            const buttonIcon = document.getElementById('mainPumpIcon');
            const buttonText = document.getElementById('mainPumpButtonText');
            const headerBadge = document.getElementById('badge-pump-header');
            const bannerBadge = document.getElementById('bannerPumpStatus');

            if (card) card.classList.toggle('border-emerald-300', isOn);
            if (card) card.classList.toggle('border-rose-300', !isOn);
            if (iconBox) {
                iconBox.className = `w-8 h-8 rounded-xl flex items-center justify-center text-sm ${isOn ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600'}`;
            }
            if (badge) {
                badge.className = `px-3 py-1 text-xs font-extrabold rounded-full border flex items-center ${isOn ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-rose-100 text-rose-700 border-rose-200'}`;
                badge.innerHTML = `<span class="w-2 h-2 rounded-full ${isOn ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'} inline-block mr-1.5"></span> Pompa ${isOn ? 'NYALA (ON)' : 'MATI (OFF)'}`;
            }
            if (subtitle) {
                subtitle.textContent = isOn
                    ? 'Pompa sedang menyiram. Matikan secara manual atau tunggu durasi penyiraman selesai.'
                    : 'Sistem irigasi tetes saat ini tidak menyiram. Nyalakan pompa manual atau pilih durasi di bawah.';
            }
            if (button) {
                button.className = `w-full py-3.5 text-white font-black rounded-xl text-sm transition shadow-lg flex items-center justify-center space-x-2 ${isOn ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/30' : 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/30'}`;
            }
            if (buttonIcon) buttonIcon.className = `fa-solid ${isOn ? 'fa-stop' : 'fa-play'}`;
            if (buttonText) buttonText.textContent = isOn ? 'MATIKAN POMPA SEKARANG' : 'NYALAKAN POMPA SEKARANG';
            if (headerBadge) {
                headerBadge.className = `inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border ${isOn ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-rose-100 text-rose-700 border-rose-200'}`;
                headerBadge.innerHTML = `<i class="fa-solid fa-faucet-drip mr-1 text-[9px]"></i> Pompa ${isOn ? 'ON' : 'OFF'}`;
            }
            if (bannerBadge) {
                bannerBadge.className = `inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-extrabold border ${isOn ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-rose-100 text-rose-700 border-rose-200'}`;
                bannerBadge.innerHTML = `<span class="w-2 h-2 rounded-full ${isOn ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'} mr-1.5"></span> Pompa ${isOn ? 'ON' : 'OFF'}`;
            }
        }

        // Kontrol Pompa
        async function triggerPump(status, duration = null) {
            const payload = { device_code: deviceCode, pump_status: status };
            if (duration !== null) payload.duration = duration;
            const button = document.getElementById('mainPumpButton');
            if (button) button.disabled = true;

            try {
                const response = await fetch('/api/device/pump-control', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                });
                const data = await response.json();
                if (!response.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Gagal mengirim perintah ke server.');
                }
                updatePumpControls(data.pump_status);
                alert(data.message);
            } catch (error) {
                console.error('Gagal mengirim perintah pompa:', error);
                alert(error.message || 'Gagal mengirim perintah ke server.');
            } finally {
                if (button) button.disabled = false;
            }
        }

        function toggleMainPump() {
            triggerPump(currentPumpStatus === 1 ? 0 : 1);
        }

        function startCustomDuration() {
            let customInput = document.getElementById('customDuration');
            let minutes = parseInt(customInput.value);
            if (isNaN(minutes) || minutes <= 0) {
                alert('Masukkan durasi menit yang valid!');
                return;
            }
            triggerPump(1, minutes);
        }

        function checkPumpStatusRealtime() {
            fetch(`/api/device/${encodeURIComponent(deviceCode)}/pump-status`, { cache: 'no-store' })
                .then(response => response.json())
                .then(data => {
                    if (data.device_code === deviceCode) updatePumpControls(data.pump_status);
                })
                .catch(err => console.error('Gagal memuat status pompa:', err));
        }

        function togglePasswordVisibility(inputId = 'inputWifiPass', iconId = 'eyeIconWifi') {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) icon.className = "fa-solid fa-eye-slash text-emerald-600 text-xs";
            } else {
                input.type = 'password';
                if (icon) icon.className = "fa-solid fa-eye text-gray-400 text-xs";
            }
        }

        function changeActiveDevice(deviceCode) {
            window.location.href = `{{ route('admin.dashboard') }}?tab=pengaturan&device_code=${deviceCode}`;
        }

        function openAddDeviceModal() {
            const modal = document.getElementById('modalAddDevice');
            if (modal) modal.classList.remove('hidden');
        }

        function closeAddDeviceModal() {
            const modal = document.getElementById('modalAddDevice');
            if (modal) modal.classList.add('hidden');
        }

        function addSchedule() {
            const time = document.getElementById('newScheduleTime').value;
            if (!time) return alert('Pilih jam terlebih dahulu!');
            const list = document.getElementById('scheduleList');
            if (list) {
                list.innerHTML += `
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <div>
                            <h4 class="font-bold text-gray-800 text-sm">Jadwal Tetes (Pukul ${time} WIB)</h4>
                            <p class="text-xs text-gray-500">Durasi: 15 Menit / Trigger: Kelembapan &lt; 50%</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Aktif</span>
                            <button onclick="removeSchedule(this)" class="text-gray-400 hover:text-rose-600 transition"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>
                `;
            }
            document.getElementById('newScheduleTime').value = '';
        }

        function removeSchedule(btn) {
            btn.closest('.flex.items-center').remove();
        }

        // Live Open-Meteo Weather for Air Naningan, Tanggamus
        async function fetchLiveWeather() {
            const latitude = -5.35;
            const longitude = 104.65;
            const url = `https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current=temperature_2m,relative_humidity_2m&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max&timezone=Asia%2FJakarta`;
            try {
                const response = await fetch(url, { cache: 'no-store' });
                if (!response.ok) throw new Error('Open-Meteo tidak dapat dijangkau.');
                const data = await response.json();
                if (!data.current || !data.daily || !Array.isArray(data.daily.time)) {
                    throw new Error('Respons Open-Meteo tidak berisi data cuaca yang lengkap.');
                }
                let temp = data.current.temperature_2m;
                let humidity = data.current.relative_humidity_2m;
                const weatherStatus = document.getElementById('weatherStatusBadge');
                if (weatherStatus) {
                    weatherStatus.className = 'text-xs bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full font-semibold border border-emerald-200';
                    weatherStatus.innerHTML = '<i class="fa-solid fa-satellite-dish mr-1"></i> Open-Meteo terhubung';
                }

                let container = document.getElementById('liveWeatherContainer');
                if (container) {
                    container.innerHTML = `
                        <div class="p-5 bg-emerald-50/60 rounded-2xl border border-emerald-100 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-emerald-600 uppercase">Suhu Udara</span>
                                <h4 class="text-2xl font-extrabold text-emerald-900 mt-1">${temp}°C</h4>
                                <p class="text-[11px] text-gray-500 mt-0.5">Air Naningan, Lampung</p>
                            </div>
                            <div class="w-12 h-12 bg-emerald-600 text-white rounded-xl flex items-center justify-center shadow-md">
                                <i class="fa-solid fa-temperature-high text-lg"></i>
                            </div>
                        </div>
                        <div class="p-5 bg-blue-50/60 rounded-2xl border border-blue-100 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-blue-600 uppercase">Kelembapan Udara</span>
                                <h4 class="text-2xl font-extrabold text-blue-900 mt-1">${humidity}%</h4>
                                <p class="text-[11px] text-gray-500 mt-0.5">RH Lingkungan</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-600 text-white rounded-xl flex items-center justify-center shadow-md">
                                <i class="fa-solid fa-droplet text-lg"></i>
                            </div>
                        </div>
                        <div class="p-5 bg-purple-50/60 rounded-2xl border border-purple-100 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-purple-600 uppercase">Zona Waktu</span>
                                <h4 class="text-lg font-extrabold text-purple-900 mt-1">WIB (GMT+7)</h4>
                                <p class="text-[11px] text-gray-500 mt-0.5">Sumber data: Open-Meteo</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-600 text-white rounded-xl flex items-center justify-center shadow-md">
                                <i class="fa-solid fa-globe text-lg"></i>
                            </div>
                        </div>
                    `;
                }

                let dailyContainer = document.getElementById('dailyForecastContainer');
                if (dailyContainer) {
                    dailyContainer.innerHTML = '';
                    for (let i = 0; i < 5; i++) {
                        let dateStr = data.daily.time[i];
                        let maxTemp = data.daily.temperature_2m_max[i];
                        let minTemp = data.daily.temperature_2m_min[i];
                        let rainProb = data.daily.precipitation_probability_max[i];
                        let options = { weekday: 'long', day: 'numeric', month: 'short' };
                        let formattedDate = new Date(dateStr).toLocaleDateString('id-ID', options);
                        if (i === 0) formattedDate = "Hari Ini";

                        dailyContainer.innerHTML += `
                            <div class="bg-white hover:bg-emerald-50/20 p-4 rounded-2xl border border-gray-200/80 hover:border-emerald-500/50 text-center transition">
                                <div class="text-xs font-bold text-gray-800 mb-2 pb-2 border-b border-gray-100">${formattedDate}</div>
                                <div class="my-3">
                                    <div class="text-base font-black text-emerald-800">${maxTemp}°C</div>
                                    <div class="text-[11px] font-medium text-gray-400">Min: ${minTemp}°C</div>
                                </div>
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 text-blue-700 text-[10px] font-extrabold rounded-lg border border-blue-100">
                                    <i class="bi bi-cloud-rain-fill text-xs text-blue-500"></i>
                                    <span>${rainProb}%</span>
                                </div>
                            </div>
                        `;
                    }
                }
            } catch (error) {
                console.error("Gagal memuat data cuaca:", error);
                const weatherStatus = document.getElementById('weatherStatusBadge');
                if (weatherStatus) {
                    weatherStatus.className = 'text-xs bg-rose-50 text-rose-700 px-3 py-1 rounded-full font-semibold border border-rose-200';
                    weatherStatus.innerHTML = '<i class="fa-solid fa-circle-xmark mr-1"></i> Cuaca tidak tersedia';
                }
            }
        }

        function resetTelemetryIndicators() {
            const emptyData = {
                is_online: false,
                last_seen: 'Tidak diketahui',
                last_seen_diff: 'Tidak diketahui',
                data_available: false,
                data_is_fresh: false,
                available_parameters: {},
                moisture: 0,
                temperature: 0,
                ec: 0,
                ph: 0,
                nitrogen: 0,
                phosphorus: 0,
                potassium: 0
            };
            updateDeviceIndicators(emptyData, false);
            updateSensorDashboard(emptyData);
        }

        async function fetchDashboardData() {
            if (dashboardRequestInProgress) return;
            dashboardRequestInProgress = true;

            try {
                const response = await fetch(`/api/sensor/latest?device_code=${encodeURIComponent(deviceCode)}`, { cache: 'no-store' });
                const data = await response.json();
                if (!response.ok || data.status !== 'success' || data.device_code !== deviceCode) {
                    throw new Error(data.message || 'Gagal memuat status perangkat.');
                }

                updateDeviceIndicators(data);
                updateSensorDashboard(data);
            } catch (error) {
                console.error('Gagal mengambil status perangkat dan data sensor:', error);
                resetTelemetryIndicators();
            } finally {
                dashboardRequestInProgress = false;
            }
        }

        function exportCSV() {
            alert('Mengunduh data log sensor dan riwayat penyiraman dalam format .CSV ...');
        }

        // Jalankan Saat Halaman Dimuat
        document.addEventListener("DOMContentLoaded", function () {
            initChart();
            fetchDashboardData();
            updateChartRealtime();
            updatePumpControls(currentPumpStatus);
            checkPumpStatusRealtime();
            fetchValveLogsRealtime();
            fetchLiveWeather();

            // Cek parameter tab di URL (misal: ?tab=pengaturan)
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab');
            if (activeTab) {
                switchTab(activeTab);
            }

            // Scroll ke seksi hash jika ada (misal: #firmware-section)
            if (window.location.hash) {
                const targetEl = document.querySelector(window.location.hash);
                if (targetEl) {
                    setTimeout(() => targetEl.scrollIntoView({ behavior: 'smooth' }), 300);
                }
            }

            setInterval(fetchDashboardData, 5000);
            setInterval(updateChartRealtime, 5000);
            setInterval(fetchValveLogsRealtime, 5000);
            setInterval(checkPumpStatusRealtime, 3000);
        });
    </script>
</body>

</html>
