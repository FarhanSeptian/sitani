<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SITANI.ID - Dashboard Petani</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sitani.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }

        @media (max-width: 639px) {
            #valveLogsTableBody {
                display: block;
                width: 100%;
            }

            #valveLogsTableBody tr {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                box-sizing: border-box;
                width: 100%;
                gap: 0.75rem;
                padding: 1rem;
            }

            #valveLogsTableBody td {
                display: flex;
                min-width: 0;
                flex-direction: column;
                gap: 0.25rem;
                overflow-wrap: anywhere;
                border-radius: 0.75rem;
                background: #f8fafc;
                padding: 0.625rem !important;
            }

            #valveLogsTableBody td::before {
                color: #64748b;
                content: attr(data-label);
                font-size: 0.65rem;
                font-weight: 700;
                text-transform: uppercase;
            }

            #valveLogsTableBody td[colspan] {
                display: block;
                grid-column: 1 / -1;
                background: transparent;
                text-align: center;
            }

            #valveLogsTableBody td[colspan]::before {
                content: none;
            }

            #valveLogsTableBody td:last-child {
                grid-column: 1 / -1;
            }
        }
    </style>
</head>
<body class="bg-stone-50 text-slate-800 antialiased">
    <div class="min-h-screen md:flex">
        <div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 z-30 hidden bg-slate-950/40 md:hidden"></div>
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col justify-between bg-emerald-950 text-emerald-50 shadow-xl transition-transform duration-300 md:translate-x-0">
            <div>
                <div class="flex items-center gap-3 border-b border-emerald-900 px-6 py-5">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500 text-xl text-white">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-extrabold tracking-wide">SITANI.ID</h1>
                        <p class="text-sm text-emerald-300">Dashboard Petani</p>
                    </div>
                    <button onclick="toggleSidebar()" class="ml-auto text-emerald-200 md:hidden" aria-label="Tutup menu">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <nav class="space-y-2 p-4" aria-label="Menu dashboard">
                    <button id="nav-dashboard" onclick="switchTab('dashboard')" class="sidebar-btn flex w-full items-center gap-3 rounded-xl bg-emerald-700 px-4 py-3 text-left font-semibold text-white">
                        <i class="fa-solid fa-house w-5 text-center"></i>
                        <span>Ringkasan kebun</span>
                    </button>
                    <button id="nav-jadwal" onclick="switchTab('jadwal')" class="sidebar-btn flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left font-medium text-emerald-100 hover:bg-emerald-900">
                        <i class="fa-regular fa-clock w-5 text-center"></i>
                        <span>Jadwal penyiraman</span>
                    </button>
                    <button id="nav-cuaca" onclick="switchTab('cuaca')" class="sidebar-btn flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left font-medium text-emerald-100 hover:bg-emerald-900">
                        <i class="fa-solid fa-cloud-sun w-5 text-center"></i>
                        <span>Cuaca</span>
                    </button>
                </nav>
            </div>

            <div class="border-t border-emerald-900 p-4">
                <div class="mb-3 rounded-xl bg-emerald-900/70 p-3 text-sm text-emerald-100">
                    <p class="font-semibold">Perangkat kebun</p>
                    <p class="mt-1 text-emerald-300">{{ $deviceCode }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left font-medium text-emerald-100 hover:bg-rose-900/60 hover:text-white">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="min-h-screen min-w-0 flex-1 md:ml-72">
            <header class="sticky top-0 z-20 flex items-center justify-between gap-3 border-b border-stone-200 bg-white/95 px-4 py-3 shadow-sm backdrop-blur md:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button onclick="toggleSidebar()" class="rounded-lg p-2 text-slate-700 hover:bg-stone-100 md:hidden" aria-label="Buka menu">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <div class="min-w-0">
                        <h2 class="truncate text-base font-extrabold md:text-lg">Kebun Kopi Air Naningan</h2>
                        <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-500">
                            <span id="badge-esp-status" class="font-semibold">Memeriksa perangkat...</span>
                            <span aria-hidden="true">·</span>
                            <span>Data: <strong id="text-last-seen" class="font-semibold text-slate-700">Memuat...</strong></span>
                        </div>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <span class="hidden rounded-xl bg-stone-100 px-3 py-2 text-sm font-semibold text-slate-600 sm:inline-flex">
                        <i class="fa-regular fa-clock mr-2 text-emerald-700"></i><span id="realtimeClock">00:00 WIB</span>
                    </span>
                    <a href="{{ route('petani.exportCsv', ['device_code' => $deviceCode]) }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-3 py-2 text-sm font-bold text-white hover:bg-emerald-800" title="Unduh data sensor">
                        <i class="fa-solid fa-download"></i>
                        <span class="hidden sm:inline">Unduh data</span>
                    </a>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 font-bold text-emerald-800">
                        {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                    </div>
                </div>
            </header>

            <div class="mx-auto max-w-7xl space-y-6 p-4 pb-24 md:p-8">
                @if (session('success'))
                    <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900" role="status">
                        <i class="fa-solid fa-circle-check mt-0.5 text-emerald-700"></i>
                        <p class="font-medium">{{ session('success') }}</p>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800" role="alert">
                        <p class="font-bold">Jadwal belum tersimpan.</p>
                        <ul class="mt-2 list-inside list-disc text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section id="tab-dashboard" class="tab-content space-y-6">
                    <div class="flex flex-col gap-3 rounded-3xl bg-gradient-to-r from-emerald-800 to-emerald-700 p-5 text-white shadow-sm sm:flex-row sm:items-center sm:justify-between md:p-7">
                        <div>
                            <p class="text-sm font-semibold text-emerald-100">Selamat datang, {{ auth()->user()->name ?? 'Petani' }}</p>
                            <h3 class="mt-1 text-2xl font-extrabold md:text-3xl">Pantau kebun dengan mudah</h3>
                            <p id="actionStatusInfo" class="mt-2 max-w-2xl text-sm text-emerald-100">Kondisi tanah dan status penyiraman akan diperbarui otomatis.</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3 rounded-2xl bg-white/10 px-4 py-3">
                            <span id="bannerPumpDot" class="h-3 w-3 rounded-full bg-rose-300"></span>
                            <div>
                                <p class="text-xs text-emerald-100">Status pompa</p>
                                <p id="bannerPumpStatus" class="font-extrabold">Mati</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4">
                        <article class="min-h-36 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition duration-200 active:scale-[0.98] md:p-5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[15px] font-semibold text-slate-600">Kelembapan tanah</p>
                                <i class="fa-solid fa-droplet text-lg text-emerald-600"></i>
                            </div>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900"><span id="val-moisture">{{ $latestReading ? number_format($latestReading->moisture ?? 0, 1) : '0.0' }}</span><span class="ml-1 text-base font-semibold text-slate-500">%</span></p>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-stone-100">
                                <div id="bar-moisture" class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $latestReading ? min(100, max(0, $latestReading->moisture ?? 0)) : 0 }}%"></div>
                            </div>
                            <p id="badge-moisture" class="mt-2 text-xs font-semibold text-slate-500">Menunggu data sensor</p>
                        </article>
                        <article class="min-h-36 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition duration-200 active:scale-[0.98] md:p-5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[15px] font-semibold text-slate-600">Suhu tanah</p>
                                <i class="fa-solid fa-temperature-half text-lg text-orange-500"></i>
                            </div>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900"><span id="val-temperature">{{ $latestReading ? number_format($latestReading->temperature ?? 0, 1) : '0.0' }}</span><span class="ml-1 text-base font-semibold text-slate-500">°C</span></p>
                            <p id="badge-temperature" class="mt-3 text-xs font-semibold text-slate-500">Menunggu data sensor</p>
                        </article>
                        <article class="min-h-36 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition duration-200 active:scale-[0.98] md:p-5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[15px] font-semibold text-slate-600">pH tanah</p>
                                <i class="fa-solid fa-flask text-lg text-violet-600"></i>
                            </div>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900"><span id="val-ph">{{ $latestReading ? number_format($latestReading->ph ?? 0, 1) : '0.0' }}</span><span class="ml-1 text-base font-semibold text-slate-500">pH</span></p>
                            <p id="badge-ph" class="mt-3 text-xs font-semibold text-slate-500">Menunggu data sensor</p>
                        </article>
                        <article class="min-h-36 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition duration-200 active:scale-[0.98] md:p-5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[15px] font-semibold text-slate-600">Daya hantar (EC)</p>
                                <i class="fa-solid fa-bolt text-lg text-blue-600"></i>
                            </div>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900"><span id="val-ec">{{ $latestReading ? round($latestReading->ec ?? 0) : '0' }}</span></p>
                            <p class="mt-1 text-xs text-slate-500">µS/cm</p>
                            <p id="badge-ec" class="mt-2 text-xs font-semibold text-slate-500">Menunggu data sensor</p>
                        </article>
                        <article class="min-h-36 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition duration-200 active:scale-[0.98] md:p-5">
                            <p class="text-[15px] font-semibold text-slate-600">Nitrogen (N)</p>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900"><span id="val-nitrogen">{{ $latestReading ? round($latestReading->nitrogen ?? 0) : '0' }}</span></p>
                            <p class="mt-1 text-xs text-slate-500">mg/kg</p>
                            <p id="badge-nitrogen" class="mt-2 text-xs font-semibold text-slate-500">Menunggu data sensor</p>
                        </article>
                        <article class="min-h-36 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition duration-200 active:scale-[0.98] md:p-5">
                            <p class="text-[15px] font-semibold text-slate-600">Fosfor (P)</p>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900"><span id="val-phosphorus">{{ $latestReading ? round($latestReading->phosphorus ?? 0) : '0' }}</span></p>
                            <p class="mt-1 text-xs text-slate-500">mg/kg</p>
                            <p id="badge-phosphorus" class="mt-2 text-xs font-semibold text-slate-500">Menunggu data sensor</p>
                        </article>
                        <article class="min-h-36 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition duration-200 active:scale-[0.98] md:p-5">
                            <p class="text-[15px] font-semibold text-slate-600">Kalium (K)</p>
                            <p class="mt-3 text-3xl font-extrabold text-slate-900"><span id="val-potassium">{{ $latestReading ? round($latestReading->potassium ?? 0) : '0' }}</span></p>
                            <p class="mt-1 text-xs text-slate-500">mg/kg</p>
                            <p id="badge-potassium" class="mt-2 text-xs font-semibold text-slate-500">Menunggu data sensor</p>
                        </article>
                        <article class="flex min-h-36 flex-col justify-between rounded-2xl bg-emerald-50 p-4 transition duration-200 active:scale-[0.98] md:p-5">
                            <div>
                                <p class="text-sm font-bold text-emerald-800">Kondisi kelembapan</p>
                                <p id="soilInsightTitle" class="mt-2 text-xl font-extrabold text-emerald-950">Menunggu data</p>
                            </div>
                            <p id="soilInsightRecommendation" class="mt-3 text-sm text-emerald-800">Data sensor akan muncul di sini.</p>
                        </article>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-3">
                        <section class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm md:p-5 lg:col-span-2">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="text-lg font-extrabold">Perubahan kondisi tanah</h3>
                                    <p class="mt-1 text-sm text-slate-500">Pilih data dan rentang waktu yang ingin dilihat.</p>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <select id="chartMetricSelector" onchange="changeChartMetric(this.value)" class="rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm font-semibold">
                                        <option value="moisture">Kelembapan</option>
                                        <option value="temperature">Suhu</option>
                                        <option value="ec">EC</option>
                                        <option value="ph">pH</option>
                                        <option value="npk">NPK</option>
                                    </select>
                                    <div class="flex rounded-xl bg-stone-100 p-1">
                                        <button id="btnFilter1d" onclick="setChartRange('1d')" class="rounded-lg bg-emerald-700 px-3 py-2 text-xs font-bold text-white">1 hari</button>
                                        <button id="btnFilter7d" onclick="setChartRange('7d')" class="rounded-lg px-3 py-2 text-xs font-bold text-slate-600">7 hari</button>
                                        <button id="btnFilter30d" onclick="setChartRange('30d')" class="rounded-lg px-3 py-2 text-xs font-bold text-slate-600">1 bulan</button>
                                    </div>
                                </div>
                            </div>
                            <div class="relative mt-5 h-64 w-full md:h-72">
                                <canvas id="moistureChart" aria-label="Grafik data sensor tanah"></canvas>
                                <div id="chartEmptyState" class="pointer-events-none absolute inset-0 hidden items-center justify-center" role="status">
                                    <div class="rounded-2xl bg-stone-50/95 px-5 py-4 text-center">
                                        <i class="fa-solid fa-chart-line text-2xl text-emerald-700"></i>
                                        <p class="mt-2 text-sm font-bold text-slate-700">Belum ada riwayat sensor</p>
                                        <p class="mt-1 text-xs text-slate-500">Grafik akan terisi setelah perangkat mengirim data.</p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section id="pumpControlCard" class="rounded-2xl border-2 border-rose-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-500">Penyiraman manual</p>
                                    <h3 class="mt-1 text-xl font-extrabold">Pompa air</h3>
                                </div>
                                <span id="pumpStatusBadge" class="rounded-full bg-rose-100 px-3 py-2 text-sm font-bold text-rose-800">Mati</span>
                            </div>
                            <p id="pumpStatusSubtitle" class="mt-3 text-sm leading-6 text-slate-600">Pompa sedang mati.</p>
                            <p class="mt-5 text-sm font-bold text-slate-700">Siram cepat</p>
                            <div class="mt-2 grid grid-cols-3 gap-2">
                                <button onclick="triggerPump(1, 15)" class="rounded-xl bg-emerald-50 px-2 py-3 text-sm font-bold text-emerald-800 hover:bg-emerald-100">15 menit</button>
                                <button onclick="triggerPump(1, 30)" class="rounded-xl bg-emerald-50 px-2 py-3 text-sm font-bold text-emerald-800 hover:bg-emerald-100">30 menit</button>
                                <button onclick="triggerPump(1, 60)" class="rounded-xl bg-emerald-50 px-2 py-3 text-sm font-bold text-emerald-800 hover:bg-emerald-100">60 menit</button>
                            </div>
                            <button id="mainPumpButton" onclick="toggleMainPump()" class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-3.5 font-extrabold text-white hover:bg-emerald-800">
                                <i id="mainPumpIcon" class="fa-solid fa-play"></i>
                                <span id="mainPumpButtonText">Nyalakan pompa</span>
                            </button>
                            <div class="mt-4 rounded-xl bg-stone-50 p-3">
                                <label for="customDuration" class="text-sm font-semibold text-slate-700">Durasi lain (menit)</label>
                                <div class="mt-2 flex gap-2">
                                    <input id="customDuration" type="number" min="1" max="180" inputmode="numeric" placeholder="Contoh: 45" class="min-w-0 flex-1 rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-sm">
                                    <button onclick="startCustomDuration()" class="rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-900">Mulai</button>
                                </div>
                            </div>
                        </section>
                    </div>

                    <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-4 md:px-5">
                            <div>
                                <h3 class="text-lg font-extrabold">Riwayat penyiraman</h3>
                                <p class="mt-1 text-sm text-slate-500">Catatan penyiraman otomatis dan manual.</p>
                            </div>
                            <span id="valveLogsLastUpdated" class="text-xs text-slate-500">Memuat riwayat...</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="hidden bg-stone-50 text-xs font-bold uppercase text-slate-500 sm:table-header-group">
                                    <tr>
                                        <th class="px-4 py-3">Waktu</th>
                                        <th class="px-4 py-3">Durasi</th>
                                        <th class="px-4 py-3">Sumber</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3">Oleh</th>
                                    </tr>
                                </thead>
                                <tbody id="valveLogsTableBody" class="divide-y divide-stone-100">
                                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Memuat riwayat penyiraman...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </section>

                <section id="tab-jadwal" class="tab-content hidden space-y-5">
                    <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm md:p-6">
                        <div class="flex flex-col gap-4 border-b border-stone-100 pb-5 md:flex-row md:items-center md:justify-between">
                            <div>
                                <h3 class="text-xl font-extrabold">Jadwal penyiraman otomatis</h3>
                                <p class="mt-1 text-sm text-slate-500">Atur waktu dan lama penyiraman kebun. Waktu mengikuti WIB.</p>
                            </div>
                            @if ($device)
                                <form action="{{ route('petani.schedules.store') }}" method="POST" class="grid w-full grid-cols-2 items-end gap-2 sm:flex sm:w-auto sm:flex-wrap">
                                    @csrf
                                    <div>
                                        <label for="scheduleTime" class="mb-1 block text-xs font-bold text-slate-600">Jam</label>
                                        <input id="scheduleTime" type="time" name="time" value="{{ old('time', '06:30') }}" required class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-sm sm:w-auto">
                                    </div>
                                    <div>
                                        <label for="scheduleDuration" class="mb-1 block text-xs font-bold text-slate-600">Durasi (menit)</label>
                                        <input id="scheduleDuration" type="number" name="duration_minutes" value="{{ old('duration_minutes', 15) }}" min="1" max="180" required class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-sm sm:w-32">
                                    </div>
                                    <button type="submit" class="col-span-2 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 font-bold text-white hover:bg-emerald-800 sm:col-span-1">
                                        <i class="fa-solid fa-plus"></i><span>Tambah</span>
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="mt-5 space-y-3">
                            @forelse ($schedules as $schedule)
                                <article class="flex flex-col gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $schedule->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-slate-500' }}">
                                            <i class="fa-regular fa-clock text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-lg font-extrabold">Pukul {{ $schedule->time }} WIB</h4>
                                            <p class="text-sm text-slate-600">Pompa menyala {{ $schedule->duration_minutes }} menit</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('petani.schedules.toggle', $schedule->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="rounded-full px-4 py-2 text-sm font-bold {{ $schedule->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-stone-200 text-slate-700 hover:bg-stone-300' }}">
                                                {{ $schedule->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('petani.schedules.destroy', $schedule->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal pukul {{ $schedule->time }} WIB?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus jadwal pukul {{ $schedule->time }}" class="flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 hover:bg-rose-50 hover:text-rose-700">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </article>
                            @empty
                                <div class="rounded-2xl bg-stone-50 px-4 py-10 text-center">
                                    <i class="fa-regular fa-calendar-plus text-3xl text-emerald-700"></i>
                                    <p class="mt-3 font-bold">Belum ada jadwal penyiraman</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $device ? 'Tambahkan jadwal pertama untuk kebun.' : 'Perangkat kebun belum tersedia.' }}</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </section>

                <section id="tab-cuaca" class="tab-content hidden space-y-5">
                    <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm md:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-xl font-extrabold">Cuaca di sekitar kebun</h3>
                                <p class="mt-1 text-sm text-slate-500">Air Naningan, Tanggamus, Lampung</p>
                            </div>
                            <span id="weatherStatusBadge" class="rounded-full bg-stone-100 px-3 py-2 text-xs font-bold text-slate-600">Memuat cuaca...</span>
                        </div>
                        <div id="liveWeatherContainer" class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <div class="animate-pulse rounded-2xl bg-stone-100 p-5 text-sm text-slate-500">Memuat cuaca saat ini...</div>
                        </div>
                        <div class="mt-7 border-t border-stone-100 pt-5">
                            <h4 class="text-lg font-extrabold">Prakiraan 5 hari</h4>
                            <div id="dailyForecastContainer" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                                <div class="col-span-full rounded-2xl bg-stone-100 p-5 text-sm text-slate-500">Memuat prakiraan...</div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-3 border-t border-stone-200 bg-white/95 px-2 pt-1 shadow-[0_-8px_24px_rgba(15,23,42,0.08)] backdrop-blur md:hidden" style="padding-bottom: max(0.35rem, env(safe-area-inset-bottom));" aria-label="Navigasi cepat">
        <button id="mobile-nav-dashboard" data-tab="dashboard" onclick="switchTab('dashboard')" class="mobile-nav-btn flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-sm font-semibold text-emerald-800" aria-label="Ringkasan kebun" aria-current="page">
            <i class="fa-solid fa-house text-lg"></i>
            <span>Beranda</span>
        </button>
        <button id="mobile-nav-jadwal" data-tab="jadwal" onclick="switchTab('jadwal')" class="mobile-nav-btn flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-sm font-semibold text-slate-500" aria-label="Jadwal penyiraman">
            <i class="fa-regular fa-clock text-lg"></i>
            <span>Jadwal</span>
        </button>
        <button id="mobile-nav-cuaca" data-tab="cuaca" onclick="switchTab('cuaca')" class="mobile-nav-btn flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-sm font-semibold text-slate-500" aria-label="Cuaca kebun">
            <i class="fa-solid fa-cloud-sun text-lg"></i>
            <span>Cuaca</span>
        </button>
    </nav>

    <script>
        const deviceCode = @json($deviceCode);
        const soilThreshold = Number(@json($device?->soil_threshold ?? 45));
        const soilTarget = Number(@json($device?->soil_target ?? 75));
        const nutrientTargets = {
            nitrogen: Number(@json($device?->nitrogen_target ?? 40)),
            phosphorus: Number(@json($device?->phosphorus_target ?? 30)),
            potassium: Number(@json($device?->potassium_target ?? 50))
        };
        const chartMetrics = {
            moisture: { labels: ['Kelembapan'], keys: ['moisture'], colors: ['#059669'], unit: '%' },
            temperature: { labels: ['Suhu'], keys: ['temperature'], colors: ['#ea580c'], unit: '°C' },
            ec: { labels: ['EC'], keys: ['ec'], colors: ['#2563eb'], unit: 'µS/cm' },
            ph: { labels: ['pH'], keys: ['ph'], colors: ['#7c3aed'], unit: 'pH' },
            npk: { labels: ['Nitrogen', 'Fosfor', 'Kalium'], keys: ['nitrogen', 'phosphorus', 'potassium'], colors: ['#059669', '#0d9488', '#d97706'], unit: 'mg/kg' }
        };
        let currentPumpStatus = {{ (int) ($device->pump_status ?? 0) }};
        let chartRange = '1d';
        let chartMetric = 'moisture';
        let moistureChartInstance = null;
        let dashboardRequestInProgress = false;
        let valveLogsRequestInProgress = false;

        function updateClock() {
            const time = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).format(new Date());
            const clock = document.getElementById('realtimeClock');
            if (clock) clock.textContent = `${time} WIB`;
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function switchTab(tabName, updateUrl = true) {
            const target = document.getElementById(`tab-${tabName}`);
            if (!target) return;
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
            target.classList.remove('hidden');

            document.querySelectorAll('.sidebar-btn').forEach(button => {
                const isActive = button.id === `nav-${tabName}`;
                button.className = `sidebar-btn flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left ${isActive ? 'bg-emerald-700 font-semibold text-white' : 'font-medium text-emerald-100 hover:bg-emerald-900'}`;
                if (isActive) button.setAttribute('aria-current', 'page');
                else button.removeAttribute('aria-current');
            });
            document.querySelectorAll('.mobile-nav-btn').forEach(button => {
                const isActive = button.dataset.tab === tabName;
                button.className = `mobile-nav-btn flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-sm font-semibold ${isActive ? 'bg-emerald-50 text-emerald-800' : 'text-slate-500'}`;
                if (isActive) button.setAttribute('aria-current', 'page');
                else button.removeAttribute('aria-current');
            });

            if (updateUrl) {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tabName);
                window.history.replaceState({}, '', url);
            }

            if (window.innerWidth < 768 && !document.getElementById('sidebar').classList.contains('-translate-x-full')) {
                toggleSidebar();
            }
        }

        function initChart() {
            const canvas = document.getElementById('moistureChart');
            if (!canvas) return;
            moistureChartInstance = new Chart(canvas, {
                type: 'line',
                data: { labels: [], datasets: [] },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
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
                button.className = `rounded-lg px-3 py-2 text-xs font-bold ${chartRange === range ? 'bg-emerald-700 text-white' : 'text-slate-600'}`;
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
                const hasHistory = Array.isArray(result.labels) && result.labels.length > 0;
                const emptyState = document.getElementById('chartEmptyState');
                if (emptyState) {
                    emptyState.classList.toggle('hidden', hasHistory);
                    emptyState.classList.toggle('flex', !hasHistory);
                }
                moistureChartInstance.data.labels = hasHistory ? result.labels : [];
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
            chartRange = range;
            updateChartControls();
            updateChartRealtime();
        }

        function changeChartMetric(metric) {
            if (!chartMetrics[metric]) return;
            chartMetric = metric;
            updateChartRealtime();
        }

        function setMetricBadge(id, available, value, minimum, maximum = null) {
            const badge = document.getElementById(id);
            if (!badge) return;
            if (!available) {
                badge.textContent = 'Belum ada data';
                badge.className = 'mt-2 text-xs font-semibold text-slate-500';
                return;
            }

            const inRange = value >= minimum && (maximum === null || value <= maximum);
            badge.textContent = inRange ? 'Kondisi cukup' : 'Perlu diperhatikan';
            badge.className = `mt-2 text-xs font-semibold ${inRange ? 'text-emerald-700' : 'text-amber-700'}`;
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
            document.getElementById('val-ph').textContent = values.ph.toFixed(1);
            document.getElementById('val-ec').textContent = Math.round(values.ec);
            document.getElementById('val-nitrogen').textContent = Math.round(values.nitrogen);
            document.getElementById('val-phosphorus').textContent = Math.round(values.phosphorus);
            document.getElementById('val-potassium').textContent = Math.round(values.potassium);

            const moistureBar = document.getElementById('bar-moisture');
            if (moistureBar) moistureBar.style.width = `${available.moisture ? Math.min(100, Math.max(0, values.moisture)) : 0}%`;
            setMetricBadge('badge-moisture', available.moisture, values.moisture, soilThreshold, soilTarget);
            setMetricBadge('badge-temperature', available.temperature, values.temperature, 18, 35);
            setMetricBadge('badge-ph', available.ph, values.ph, 5.5, 6.5);
            setMetricBadge('badge-ec', available.ec, values.ec, 300, 1200);
            setMetricBadge('badge-nitrogen', available.nitrogen, values.nitrogen, nutrientTargets.nitrogen);
            setMetricBadge('badge-phosphorus', available.phosphorus, values.phosphorus, nutrientTargets.phosphorus);
            setMetricBadge('badge-potassium', available.potassium, values.potassium, nutrientTargets.potassium);

            const insightTitle = document.getElementById('soilInsightTitle');
            const recommendation = document.getElementById('soilInsightRecommendation');
            if (!available.moisture) {
                insightTitle.textContent = 'Menunggu data';
                recommendation.textContent = 'Data sensor kelembapan belum tersedia.';
            } else if (values.moisture < soilThreshold) {
                insightTitle.textContent = 'Tanah mulai kering';
                recommendation.textContent = 'Periksa kondisi lahan dan pertimbangkan penyiraman.';
            } else if (values.moisture >= soilTarget) {
                insightTitle.textContent = 'Tanah cukup basah';
                recommendation.textContent = 'Pantau kondisi tanah sebelum menyiram kembali.';
            } else {
                insightTitle.textContent = 'Kelembapan cukup';
                recommendation.textContent = 'Lanjutkan pemantauan secara berkala.';
            }

            const lastSeen = document.getElementById('text-last-seen');
            if (lastSeen) lastSeen.textContent = data.data_updated_diff || data.last_seen_diff || 'Belum ada data';
            const deviceBadge = document.getElementById('badge-esp-status');
            if (deviceBadge) {
                deviceBadge.textContent = data.is_online ? '● Perangkat online' : '● Perangkat offline';
                deviceBadge.className = `font-semibold ${data.is_online ? 'text-emerald-700' : 'text-rose-700'}`;
            }
            const info = document.getElementById('actionStatusInfo');
            if (info) {
                info.textContent = data.data_available
                    ? (data.data_is_fresh ? 'Data sensor kebun diperbarui secara langsung.' : 'Data sensor terakhir sudah cukup lama; periksa koneksi perangkat.')
                    : 'Belum ada pembacaan sensor dari perangkat kebun.';
            }
            if (data.pump_status !== undefined) updatePumpControls(data.pump_status);
        }

        function updatePumpControls(status) {
            currentPumpStatus = Number(status) === 1 ? 1 : 0;
            const isOn = currentPumpStatus === 1;
            const badge = document.getElementById('pumpStatusBadge');
            const button = document.getElementById('mainPumpButton');
            const icon = document.getElementById('mainPumpIcon');
            const buttonText = document.getElementById('mainPumpButtonText');
            const subtitle = document.getElementById('pumpStatusSubtitle');
            const banner = document.getElementById('bannerPumpStatus');
            const dot = document.getElementById('bannerPumpDot');
            const card = document.getElementById('pumpControlCard');

            if (badge) {
                badge.textContent = isOn ? 'Menyala' : 'Mati';
                badge.className = `rounded-full px-3 py-2 text-sm font-bold ${isOn ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'}`;
            }
            if (button) button.className = `mt-3 flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3.5 font-extrabold text-white ${isOn ? 'bg-rose-700 hover:bg-rose-800' : 'bg-emerald-700 hover:bg-emerald-800'}`;
            if (icon) icon.className = `fa-solid ${isOn ? 'fa-stop' : 'fa-play'}`;
            if (buttonText) buttonText.textContent = isOn ? 'Matikan pompa' : 'Nyalakan pompa';
            if (subtitle) subtitle.textContent = isOn ? 'Pompa sedang menyiram. Matikan bila penyiraman perlu dihentikan.' : 'Pompa sedang mati. Pilih durasi atau nyalakan secara manual.';
            if (banner) banner.textContent = isOn ? 'Menyala' : 'Mati';
            if (dot) dot.className = `h-3 w-3 rounded-full ${isOn ? 'bg-emerald-300' : 'bg-rose-300'}`;
            if (card) card.className = `rounded-2xl border-2 bg-white p-5 shadow-sm ${isOn ? 'border-emerald-200' : 'border-rose-200'}`;
        }

        async function triggerPump(status, duration = null) {
            const button = document.getElementById('mainPumpButton');
            if (button) button.disabled = true;
            const payload = { device_code: deviceCode, pump_status: status };
            if (duration !== null) payload.duration = duration;

            try {
                const response = await fetch('/api/device/pump-control', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });
                const result = await response.json();
                if (!response.ok || result.status !== 'success') {
                    throw new Error(result.message || 'Perintah pompa belum berhasil dikirim.');
                }
                updatePumpControls(result.pump_status);
                alert(result.message);
                fetchValveLogsRealtime();
            } catch (error) {
                console.error('Gagal mengirim perintah pompa:', error);
                alert(error.message || 'Tidak dapat menghubungi perangkat. Coba lagi.');
            } finally {
                if (button) button.disabled = false;
            }
        }

        function toggleMainPump() {
            triggerPump(currentPumpStatus === 1 ? 0 : 1);
        }

        function startCustomDuration() {
            const input = document.getElementById('customDuration');
            const minutes = Number.parseInt(input.value, 10);
            if (!Number.isInteger(minutes) || minutes < 1 || minutes > 180) {
                alert('Masukkan durasi antara 1 sampai 180 menit.');
                return;
            }
            triggerPump(1, minutes);
        }

        async function checkPumpStatusRealtime() {
            try {
                const response = await fetch(`/api/device/${encodeURIComponent(deviceCode)}/pump-status`, { cache: 'no-store' });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Gagal memeriksa pompa.');
                updatePumpControls(data.pump_status);
            } catch (error) {
                console.error('Gagal memuat status pompa:', error);
            }
        }

        function updateValveLogsTable(logs) {
            const tableBody = document.getElementById('valveLogsTableBody');
            if (!tableBody) return;
            tableBody.replaceChildren();
            if (!logs.length) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.className = 'px-4 py-8 text-center text-slate-500';
                cell.textContent = 'Belum ada riwayat penyiraman.';
                row.appendChild(cell);
                tableBody.appendChild(row);
                return;
            }

            logs.forEach(log => {
                const row = document.createElement('tr');
                const values = [
                    { label: 'Waktu', value: log.time || '-' },
                    { label: 'Durasi', value: log.duration || '-' },
                    { label: 'Sumber', value: log.source || 'Otomatis' },
                    { label: 'Status', value: log.status === 'ON' ? 'Pompa menyala' : 'Pompa mati' },
                    { label: 'Oleh', value: log.triggered_by || '-' }
                ];
                values.forEach(({ label, value }, index) => {
                    const cell = document.createElement('td');
                    cell.className = 'px-4 py-3.5';
                    cell.dataset.label = label;
                    cell.textContent = value;
                    if (index === 3) {
                        cell.classList.add(log.status === 'ON' ? 'font-bold' : 'font-medium');
                        cell.classList.add(log.status === 'ON' ? 'text-emerald-700' : 'text-slate-600');
                    }
                    row.appendChild(cell);
                });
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
                document.getElementById('valveLogsLastUpdated').textContent = `Diperbarui ${new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }).format(new Date())} WIB`;
            } catch (error) {
                console.error('Gagal memuat riwayat penyiraman:', error);
                document.getElementById('valveLogsLastUpdated').textContent = 'Riwayat tidak dapat dimuat';
            } finally {
                valveLogsRequestInProgress = false;
            }
        }

        async function fetchDashboardData() {
            if (dashboardRequestInProgress) return;
            dashboardRequestInProgress = true;
            try {
                const response = await fetch(`/api/sensor/latest?device_code=${encodeURIComponent(deviceCode)}`, { cache: 'no-store' });
                const data = await response.json();
                if (!response.ok || data.status !== 'success' || data.device_code !== deviceCode) {
                    throw new Error(data.message || 'Gagal memuat data perangkat.');
                }
                updateSensorDashboard(data);
            } catch (error) {
                console.error('Gagal mengambil data sensor:', error);
                const status = document.getElementById('badge-esp-status');
                if (status) {
                    status.textContent = 'Status perangkat tidak tersedia';
                    status.className = 'font-semibold text-rose-700';
                }
            } finally {
                dashboardRequestInProgress = false;
            }
        }

        function makeWeatherCard(title, value, detail, icon, colorClass) {
            const card = document.createElement('article');
            card.className = 'flex items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4';
            const text = document.createElement('div');
            const label = document.createElement('p');
            label.className = 'text-sm font-semibold text-slate-500';
            label.textContent = title;
            const main = document.createElement('p');
            main.className = 'mt-1 text-2xl font-extrabold text-slate-900';
            main.textContent = value;
            const caption = document.createElement('p');
            caption.className = 'mt-1 text-xs text-slate-500';
            caption.textContent = detail;
            text.append(label, main, caption);
            const iconBox = document.createElement('div');
            iconBox.className = `flex h-12 w-12 shrink-0 items-center justify-center rounded-xl ${colorClass}`;
            const iconElement = document.createElement('i');
            iconElement.className = `fa-solid ${icon} text-lg`;
            iconBox.appendChild(iconElement);
            card.append(text, iconBox);
            return card;
        }

        async function fetchLiveWeather() {
            const latitude = -5.35;
            const longitude = 104.65;
            const url = `https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current=temperature_2m,relative_humidity_2m&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max&timezone=Asia%2FJakarta`;
            const status = document.getElementById('weatherStatusBadge');
            try {
                const response = await fetch(url, { cache: 'no-store' });
                const data = await response.json();
                if (!response.ok || !data.current || !data.daily) {
                    throw new Error('Data cuaca belum tersedia.');
                }

                const liveContainer = document.getElementById('liveWeatherContainer');
                liveContainer.replaceChildren(
                    makeWeatherCard('Suhu udara', `${data.current.temperature_2m}°C`, 'Air Naningan', 'fa-temperature-half', 'bg-orange-100 text-orange-700'),
                    makeWeatherCard('Kelembapan udara', `${data.current.relative_humidity_2m}%`, 'Kondisi sekitar kebun', 'fa-droplet', 'bg-blue-100 text-blue-700'),
                    makeWeatherCard('Zona waktu', 'WIB', 'Waktu setempat', 'fa-clock', 'bg-emerald-100 text-emerald-700')
                );

                const forecast = document.getElementById('dailyForecastContainer');
                forecast.replaceChildren();
                for (let index = 0; index < Math.min(5, data.daily.time.length); index++) {
                    const card = document.createElement('article');
                    card.className = 'rounded-2xl border border-stone-200 bg-stone-50 p-4 text-center';
                    const date = document.createElement('p');
                    date.className = 'text-sm font-bold text-slate-700';
                    date.textContent = index === 0
                        ? 'Hari ini'
                        : new Date(`${data.daily.time[index]}T00:00:00`).toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' });
                    const temperature = document.createElement('p');
                    temperature.className = 'mt-3 text-xl font-extrabold text-emerald-800';
                    temperature.textContent = `${data.daily.temperature_2m_max[index]}°`;
                    const minTemperature = document.createElement('p');
                    minTemperature.className = 'mt-1 text-sm text-slate-500';
                    minTemperature.textContent = `Terendah ${data.daily.temperature_2m_min[index]}°`;
                    const rain = document.createElement('p');
                    rain.className = 'mt-3 rounded-lg bg-blue-50 px-2 py-1 text-xs font-bold text-blue-800';
                    rain.textContent = `Peluang hujan ${data.daily.precipitation_probability_max[index]}%`;
                    card.append(date, temperature, minTemperature, rain);
                    forecast.appendChild(card);
                }
                status.textContent = 'Cuaca diperbarui';
                status.className = 'rounded-full bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700';
            } catch (error) {
                console.error('Gagal memuat cuaca:', error);
                status.textContent = 'Cuaca tidak tersedia';
                status.className = 'rounded-full bg-amber-50 px-3 py-2 text-xs font-bold text-amber-800';
                document.getElementById('liveWeatherContainer').textContent = 'Data cuaca belum bisa dimuat. Periksa koneksi internet.';
                document.getElementById('dailyForecastContainer').textContent = 'Prakiraan belum tersedia.';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateClock();
            setInterval(updateClock, 1000);
            initChart();
            updateChartControls();
            updatePumpControls(currentPumpStatus);
            fetchDashboardData();
            updateChartRealtime();
            fetchValveLogsRealtime();
            checkPumpStatusRealtime();
            fetchLiveWeather();

            const activeTab = new URLSearchParams(window.location.search).get('tab');
            if (activeTab && document.getElementById(`tab-${activeTab}`)) {
                switchTab(activeTab, false);
            }

            setInterval(fetchDashboardData, 5000);
            setInterval(updateChartRealtime, 15000);
            setInterval(fetchValveLogsRealtime, 10000);
            setInterval(checkPumpStatusRealtime, 5000);
        });
    </script>
</body>
</html>
