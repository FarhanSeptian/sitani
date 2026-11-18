<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SITANI.ID</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-900 text-gray-800 antialiased flex items-center justify-center min-h-screen px-4">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl border border-gray-200 overflow-hidden p-8">
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl text-2xl mb-3 shadow-sm">
                <i class="fa-solid fa-seedling"></i>
            </div>
            <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight">SITANI.ID</h3>
            <p class="text-xs text-gray-500 mt-1">Sistem Irigasi Tetes Petani Kopi Air Naningan</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs rounded-xl font-medium shadow-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Email Petugas /
                    Admin</label>
                <input type="email" name="email" required value="admin@sitani.id"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-gray-900 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                <input type="password" name="password" required value="12345"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-gray-900 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none transition">
            </div>
            <button type="submit"
                class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl transition shadow-lg shadow-emerald-600/25 text-sm">
                Masuk ke Sistem SITANI
            </button>
        </form>

        <div class="mt-8 text-center text-xs text-gray-400 border-t border-gray-100 pt-4">
            <span>Proyek IoT Rekayasa Instrumentasi & Automasi ITERA</span>
        </div>
    </div>

</body>

</html>
