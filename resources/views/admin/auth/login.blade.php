<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – Ciptaloka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: { extend: { colors: { primary: '#F26B45', sidebar: '#191C1D' } } }
    }
    </script>
</head>
<body class="h-full bg-gray-100 flex items-center justify-center p-4">
<div class="w-full max-w-sm">
    <!-- Card -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Header bar -->
        <div class="bg-sidebar px-8 py-7 text-center">
            <div class="inline-flex items-center gap-2 mb-1">
                <div class="w-9 h-9 bg-primary rounded-xl flex items-center justify-center">
                    <span class="text-white font-black text-lg">C</span>
                </div>
                <span class="text-white font-bold text-xl">Ciptaloka</span>
            </div>
            <p class="text-gray-400 text-xs mt-1">Back-Office Admin Panel</p>
        </div>

        <!-- Form -->
        <div class="px-8 py-7">
            <h1 class="text-gray-800 font-semibold text-lg mb-5">Masuk ke Dashboard</h1>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-600 rounded-lg px-4 py-3 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent"
                           placeholder="admin@ciptaloka.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent"
                           placeholder="••••••••">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                    <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
                </div>
                <button type="submit"
                        class="w-full bg-primary hover:bg-orange-600 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-gray-100 text-center">
                <a href="{{ route('home') }}" class="text-xs text-gray-400 hover:text-gray-600">
                    ← Kembali ke Website
                </a>
            </div>
        </div>
    </div>
    <p class="text-center text-xs text-gray-400 mt-4">&copy; {{ date('Y') }} Ciptaloka. All rights reserved.</p>
</div>
</body>
</html>
