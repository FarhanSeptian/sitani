<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-[#1a1c1e] text-gray-300 flex flex-col justify-between transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out border-r border-gray-800">
    <div>
        <div class="p-6 flex items-center justify-between border-b border-gray-800">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center font-bold text-xl shadow-lg">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <div>
                    <h1 class="font-bold text-white tracking-wide">SITANI.ID</h1>
                    <span class="text-xs text-emerald-400 font-medium">
                        {{ auth()->user()->role === 'admin' ? 'Panel Admin' : 'Panel Petani' }}
                    </span>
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

            @if(auth()->user()->role === 'admin')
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
            @endif
        </nav>
    </div>
    <div class="p-4 border-t border-gray-800">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="flex items-center space-x-3 px-4 py-3 w-full hover:bg-red-500/10 hover:text-red-400 rounded-xl transition text-gray-400 text-left">
                <i class="fa-solid fa-right-from-bracket w-5"></i>
                <span>Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>
