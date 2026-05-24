<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login NOVORA</title>

    @vite('resources/css/app.css')

</head>
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === "password") {
            input.type = "text";
            icon.innerHTML = "🙈";
        } else {
            input.type = "password";
            icon.innerHTML = "👁️";
        }
    }
</script>

<body class="min-h-screen bg-gradient-to-br from-blue-100 via-white to-cyan-100 overflow-hidden relative">

    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-300/30 rounded-full blur-3xl"></div>

    <div class="absolute bottom-0 right-0 w-[30rem] h-[30rem] bg-cyan-300/30 rounded-full blur-3xl"></div>

    <div class="relative z-10 min-h-screen flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-6xl grid lg:grid-cols-2 bg-white/70 backdrop-blur-xl rounded-[40px] shadow-2xl overflow-hidden border border-white/40">

            <div class="hidden lg:flex flex-col justify-center bg-gradient-to-br from-blue-600 to-cyan-500 text-white p-16 relative overflow-hidden">

                <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/10 rounded-full"></div>

                <div class="absolute bottom-0 left-0 w-56 h-56 bg-white/10 rounded-full"></div>

                <div class="relative z-10">

                    <h1 class="text-6xl font-black leading-tight mb-6">
                        NOVORA
                    </h1>

                    <p class="text-xl text-blue-100 leading-relaxed mb-10">
                        Temukan pengalaman membaca modern dengan ribuan koleksi buku digital dan fisik.
                    </p>

                    <div class="space-y-5">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center text-2xl">
                                📚
                            </div>

                            <div>

                                <h3 class="font-bold text-lg">
                                    Ribuan Koleksi Buku
                                </h3>

                                <p class="text-blue-100 text-sm">
                                    Jelajahi buku fisik dan digital terbaik.
                                </p>

                            </div>

                        </div>

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center text-2xl">
                                ⚡
                            </div>

                            <div>

                                <h3 class="font-bold text-lg">
                                    Akses Instan
                                </h3>

                                <p class="text-blue-100 text-sm">
                                    Baca ebook kapan saja dan dimana saja.
                                </p>

                            </div>

                        </div>

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center text-2xl">
                                🚚
                            </div>

                            <div>

                                <h3 class="font-bold text-lg">
                                    Pengiriman Cepat
                                </h3>

                                <p class="text-blue-100 text-sm">
                                    Buku fisik dikirim dengan aman ke rumahmu.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="p-8 md:p-14 flex items-center justify-center bg-white/50">

                <div class="w-full max-w-md">

                    <div class="mb-10 text-center lg:text-left">

                        <h2 class="text-5xl font-black text-slate-800 mb-3">
                            Selamat Datang
                        </h2>

                        <p class="text-slate-500 text-lg">
                            Login untuk melanjutkan perjalanan membacamu.
                        </p>

                    </div>

                    @if(session('error'))

                    <div class="mb-5 bg-red-100 border border-red-200 text-red-600 p-4 rounded-2xl">
                        {{ session('error') }}
                    </div>

                    @endif

                    @if(session('success'))

                    <div class="mb-5 bg-green-100 border border-green-200 text-green-600 p-4 rounded-2xl">
                        {{ session('success') }}
                    </div>

                    @endif

                    @if($errors->any())

                    <div class="mb-5 bg-red-100 border border-red-200 text-red-600 p-4 rounded-2xl">

                        {{ $errors->first() }}

                    </div>

                    @endif

                    <form
                        action="/login"
                        method="POST"
                        class="space-y-6"
                    >

                        @csrf

                        <div>

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Username / Email
                            </label>

                            <input
                                type="text"
                                name="login"
                                placeholder="Masukkan username atau email"
                                class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-white/80 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all"
                                required
                            >

                        </div>

                        <div>

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Password
                            </label>

                            <div class="relative">
                            <input
                        type="password"
                       name="password"
                           id="password"
                              placeholder="Masukkan password"
                                 class="w-full h-14 rounded-2xl border border-slate-200 px-5 pr-14 outline-none focus:border-blue-500 transition"
                             required                                >

                                                <button
                                        type="button"
                                            onclick="togglePassword('password', 'eyeIcon')"
                                 class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500"
                                         >
                                            <span id="eyeIcon">👁️</span>
                                        </button>
                                    </div>

                        </div>

                        <div class="flex items-center justify-between text-sm">

                            <label class="flex items-center gap-2 text-slate-600">

                                <input type="checkbox">

                                Ingat Saya

                            </label>

                            <a
                                href="#"
                                class="text-blue-600 font-semibold hover:text-blue-700"
                            >
                                Lupa Password?
                            </a>

                        </div>

                        <button
                            type="submit"
                            class="w-full py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold text-lg shadow-lg hover:scale-[1.02] hover:shadow-2xl transition-all duration-300"
                        >
                            Masuk
                        </button>

                    </form>

                    <div class="mt-8 text-center text-slate-600">

                        Belum punya akun?

                        <a
                            href="/register"
                            class="text-blue-600 font-bold hover:text-blue-700"
                        >
                            Daftar Sekarang
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>