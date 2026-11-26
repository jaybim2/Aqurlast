<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — AQURLAST 24</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased flex flex-col justify-center items-center px-4 py-8 overflow-x-hidden">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center space-y-1.5">
            <p class="text-xs uppercase tracking-[0.2em] font-semibold text-amber-700">
                AQURLAST 24
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                Login Admin
            </h1>
            <p class="text-sm text-slate-600">
                Masuk untuk mengelola arsip yearbook AQURLAST 24.
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs space-y-5">
            @if ($errors->any())
                <div class="rounded-lg bg-rose-50 border border-rose-200 p-3.5 text-sm text-rose-800" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-medium text-slate-700">
                        Email
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@aqurlast24.test"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                    >
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-medium text-slate-700">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
                    >
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-slate-300 text-sky-600 focus:ring-sky-500"
                    >
                    <span>Ingat saya</span>
                </label>

                <button
                    type="submit"
                    class="w-full px-4 py-2.5 rounded-lg bg-[#0B1220] hover:bg-slate-800 text-white text-sm font-semibold transition-colors cursor-pointer"
                >
                    Masuk
                </button>
            </form>
        </div>

        <div class="text-center">
            <a
                href="{{ url('/') }}"
                class="text-sm font-medium text-slate-600 hover:text-slate-900"
            >
                ← Kembali ke Website
            </a>
        </div>
    </div>
</body>
</html>
