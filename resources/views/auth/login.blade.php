<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SITANI.ID</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-900 text-slate-800 antialiased flex items-center justify-center min-h-screen px-4 py-8">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden p-6 sm:p-8">
        <!-- HEADER LOGO & JUDUL -->
        <div class="text-center mb-6">
            <div
                class="inline-flex items-center justify-center w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl text-2xl mb-3 shadow-sm">
                <i class="fa-solid fa-seedling"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-900 tracking-tight">SITANI.ID</h3>
            <p class="text-xs text-slate-500 mt-1 font-medium">Sistem Monitoring &amp; Irigasi Pintar Kopi Air Naningan</p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-3.5 bg-rose-50 border-l-4 border-rose-500 text-rose-700 text-xs rounded-xl font-medium shadow-sm flex items-start gap-2.5">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm shrink-0 mt-0.5"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        @if(session('status'))
            <div class="mb-5 p-3.5 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-xs rounded-xl font-medium shadow-sm">
                {{ session('status') }}
            </div>
        @endif

        <!-- PILIHAN ROLE CEPAT -->
        <div class="mb-5">
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2 text-center">Pilih Peran Akun</label>
            <div class="grid grid-cols-3 gap-2">
                <!-- Tombol Petani -->
                <button type="button" onclick="setRole('petani')" id="btnRolePetani"
                    class="role-tab-btn py-2.5 px-2 rounded-2xl border-2 border-emerald-600 bg-emerald-50 text-emerald-800 text-xs font-black transition flex flex-col items-center gap-1 shadow-sm active:scale-95">
                    <i class="fa-solid fa-tractor text-base text-emerald-600"></i>
                    <span>Petani</span>
                </button>
                <!-- Tombol Mitra -->
                <button type="button" onclick="setRole('mitra')" id="btnRoleMitra"
                    class="role-tab-btn py-2.5 px-2 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold transition flex flex-col items-center gap-1 active:scale-95">
                    <i class="fa-solid fa-handshake text-base text-slate-500"></i>
                    <span>Mitra</span>
                </button>
                <!-- Tombol Admin -->
                <button type="button" onclick="setRole('admin')" id="btnRoleAdmin"
                    class="role-tab-btn py-2.5 px-2 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold transition flex flex-col items-center gap-1 active:scale-95">
                    <i class="fa-solid fa-user-shield text-base text-slate-500"></i>
                    <span>Admin</span>
                </button>
            </div>
        </div>

        <form action="{{ url('/login') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Hidden Input untuk mengingat mode role saat submit -->
            <input type="hidden" id="selectedRole" name="role_mode" value="petani">

            <!-- BADGE INFORMASI AKUN (UNTUK PETANI & MITRA: EMAIL OTOMATIS) -->
            <div id="quickAccountBadge" class="p-3 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-sm font-bold shrink-0">
                    <i id="quickBadgeIcon" class="fa-solid fa-tractor"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <p id="quickBadgeTitle" class="text-xs font-extrabold text-emerald-950">Akun Petani Kopi</p>
                    <p id="quickBadgeEmail" class="text-[11px] font-medium text-emerald-700 truncate">petani@sitani.id</p>
                </div>
                <span class="text-[10px] font-bold bg-white text-emerald-700 px-2.5 py-1 rounded-lg border border-emerald-300">
                    Email Siap
                </span>
            </div>

            <!-- EMAIL INPUT FIELD (HANYA MUNCUL DI ROLE ADMIN) -->
            <div id="emailFieldGroup" class="hidden">
                <label for="emailInput" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Email Admin <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-regular fa-envelope text-sm"></i>
                    </div>
                    <input type="email" id="emailInput" name="email" value="petani@sitani.id"
                        placeholder="contoh: admin@sitani.id" autocomplete="email"
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 text-sm focus:ring-2 focus:ring-emerald-500 focus:bg-white focus:outline-none transition font-medium">
                </div>
            </div>

            <!-- KATA SANDI (WAJIB DIKETIK MANUAL OLEH SEMUA USER, TIDAK OTOMATIS) -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="passwordInput" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <span id="passwordHint" class="text-[11px] font-medium text-slate-400">Masukkan kata sandi</span>
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </div>
                    <input type="password" id="passwordInput" name="password" required value=""
                        placeholder="Ketik kata sandi di sini" autocomplete="current-password" autofocus
                        class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 text-sm focus:ring-2 focus:ring-emerald-500 focus:bg-white focus:outline-none transition">
                    <button type="button" onclick="togglePasswordVisibility()" aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition">
                        <i id="passwordEyeIcon" class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-slate-600 select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" checked>
                    <span class="font-medium">Ingat saya di perangkat ini</span>
                </label>
            </div>

            <button type="submit" id="submitLoginBtn"
                class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-black rounded-xl transition shadow-lg shadow-emerald-600/25 text-sm mt-3 flex items-center justify-center gap-2 active:scale-[0.99]">
                <i class="fa-solid fa-right-to-bracket text-xs"></i>
                <span id="submitBtnText">Masuk sebagai Petani</span>
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-400 border-t border-slate-100 pt-4 space-y-1">
            <p class="font-semibold text-slate-500">SITANI.ID &copy; 2026</p>
            <p class="text-[11px]">Proyek IoT Rekayasa Instrumentasi &amp; Otomasi ITERA</p>
        </div>
    </div>

    <script>
        let currentRole = 'petani';

        const rolesConfig = {
            petani: {
                email: 'petani@sitani.id',
                title: 'Akun Petani Kopi',
                btnText: 'Masuk sebagai Petani',
                icon: 'fa-solid fa-tractor',
                showEmailInput: false
            },
            mitra: {
                email: 'mitra@sitani.id',
                title: 'Akun Mitra / Riset ITERA',
                btnText: 'Masuk sebagai Mitra',
                icon: 'fa-solid fa-handshake',
                showEmailInput: false
            },
            admin: {
                email: '',
                title: 'Akun Administrator',
                btnText: 'Masuk sebagai Admin',
                icon: 'fa-solid fa-user-shield',
                showEmailInput: true
            }
        };

        function setRole(role) {
            currentRole = role;
            const cfg = rolesConfig[role];
            const emailInput = document.getElementById('emailInput');
            const passwordInput = document.getElementById('passwordInput');
            const roleHidden = document.getElementById('selectedRole');
            const quickBadge = document.getElementById('quickAccountBadge');
            const emailFieldGroup = document.getElementById('emailFieldGroup');
            const badgeIcon = document.getElementById('quickBadgeIcon');
            const badgeTitle = document.getElementById('quickBadgeTitle');
            const badgeEmail = document.getElementById('quickBadgeEmail');
            const submitBtn = document.getElementById('submitLoginBtn');
            const submitBtnText = document.getElementById('submitBtnText');

            roleHidden.value = role;

            // Update Tab Buttons Styling
            ['petani', 'mitra', 'admin'].forEach(r => {
                const btn = document.getElementById('btnRole' + r.charAt(0).toUpperCase() + r.slice(1));
                if (!btn) return;
                const icon = btn.querySelector('i');
                if (r === role) {
                    btn.className = 'role-tab-btn py-2.5 px-2 rounded-2xl border-2 border-emerald-600 bg-emerald-50 text-emerald-800 text-xs font-black transition flex flex-col items-center gap-1 shadow-sm active:scale-95';
                    if (icon) icon.className = rolesConfig[r].icon + ' text-base text-emerald-600';
                } else {
                    btn.className = 'role-tab-btn py-2.5 px-2 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold transition flex flex-col items-center gap-1 active:scale-95';
                    if (icon) icon.className = rolesConfig[r].icon + ' text-base text-slate-500';
                }
            });

            if (cfg.showEmailInput) {
                // Mode Admin: Munculkan input email manual
                quickBadge.classList.add('hidden');
                emailFieldGroup.classList.remove('hidden');
                emailInput.value = '{{ old("email") }}' || '';
                emailInput.placeholder = 'contoh: admin@sitani.id';
                setTimeout(() => emailInput.focus(), 50);
            } else {
                // Mode Petani & Mitra: Sembunyikan input email, otomatis gunakan email role, fokuskan ke kata sandi
                quickBadge.classList.remove('hidden');
                emailFieldGroup.classList.add('hidden');
                emailInput.value = cfg.email;
                badgeIcon.className = cfg.icon;
                badgeTitle.textContent = cfg.title;
                badgeEmail.textContent = cfg.email;
                setTimeout(() => passwordInput.focus(), 50);
            }

            // Bersihkan field password saat berganti peran demi keamanan
            passwordInput.value = '';
            submitBtnText.textContent = cfg.btnText;
        }

        function togglePasswordVisibility() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('passwordEyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fa-regular fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fa-regular fa-eye';
            }
        }

        // Inisialisasi role saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            const oldRole = '{{ old("role_mode", "petani") }}';
            setRole(oldRole);
        });
    </script>

</body>

</html>
