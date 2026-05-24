<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register NOVORA</title>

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

<body class="min-h-screen bg-gradient-to-br from-blue-100 via-white to-cyan-100 relative overflow-x-hidden">

    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-300/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[30rem] h-[30rem] bg-cyan-300/30 rounded-full blur-3xl"></div>

    <div class="relative z-10 min-h-screen flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-7xl bg-white/70 backdrop-blur-xl rounded-[40px] shadow-2xl border border-white/40 overflow-hidden">

            <div class="grid lg:grid-cols-2">

                <div class="hidden lg:flex flex-col justify-center bg-gradient-to-br from-blue-600 to-cyan-500 p-16 text-white relative overflow-hidden">

                    <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/10 rounded-full"></div>

                    <div class="relative z-10">

                        <h1 class="text-6xl font-black mb-6">
                            Join NOVORA
                        </h1>

                        <p class="text-xl text-blue-100 leading-relaxed mb-10">
                            Buat akunmu dan nikmati pengalaman membaca modern.
                        </p>

                        <div class="grid grid-cols-2 gap-5">

                            <div class="bg-white/10 rounded-3xl p-6 backdrop-blur-lg">
                                <h3 class="text-3xl font-black mb-2">10K+</h3>
                                <p class="text-blue-100 text-sm">Koleksi Buku</p>
                            </div>

                            <div class="bg-white/10 rounded-3xl p-6 backdrop-blur-lg">
                                <h3 class="text-3xl font-black mb-2">24/7</h3>
                                <p class="text-blue-100 text-sm">Akses Digital</p>
                            </div>

                            <div class="bg-white/10 rounded-3xl p-6 backdrop-blur-lg">
                                <h3 class="text-3xl font-black mb-2">Cepat</h3>
                                <p class="text-blue-100 text-sm">Pengiriman Buku</p>
                            </div>

                            <div class="bg-white/10 rounded-3xl p-6 backdrop-blur-lg">
                                <h3 class="text-3xl font-black mb-2">Aman</h3>
                                <p class="text-blue-100 text-sm">Pembayaran Aman</p>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="p-8 md:p-14 bg-white/50">

                    <div class="mb-10 text-center lg:text-left">

                        <h2 class="text-5xl font-black text-slate-800 mb-3">
                            Buat Akun
                        </h2>

                        <p class="text-slate-500 text-lg">
                            Mulai perjalanan membacamu sekarang.
                        </p>

                    </div>

                    @if($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-200 text-red-600 p-4 rounded-2xl">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="/register" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-6">
                        @csrf

                        <div class="md:col-span-2">

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="full_name"
                                placeholder="Masukkan nama lengkap"
                                class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-white/80 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all"
                                required
                            >

                        </div>

                        <div>

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                placeholder="Masukkan username"
                                class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-white/80 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all"
                                required
                            >

                        </div>

                        <div>

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                placeholder="Masukkan email"
                                class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-white/80 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all"
                                required
                            >

                        </div>

                        <div>

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Nomor Telepon
                            </label>

                            <input
                                type="text"
                                name="phone"
                                placeholder="Masukkan nomor telepon"
                                class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-white/80 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all"
                                required
                            >

                        </div>

                        <div>

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Jenis Kelamin
                            </label>

                            <select
                                name="gender"
                                class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-white/80 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all"
                                required
                            >
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>

                        </div>

                        <div class="md:col-span-2">

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Alamat
                            </label>

                            <textarea
                                rows="4"
                                name="address"
                                placeholder="Masukkan alamat lengkap"
                                class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-white/80 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all resize-none"
                                required
                            ></textarea>

                        </div>

                        <div class="md:col-span-2">

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Foto Profile
                            </label>

                            <input
                                type="file"
                                name="profile_photo"
                                class="w-full px-5 py-[14px] rounded-2xl border border-slate-200 bg-white/80 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all"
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
        id="registerPassword"
        class="w-full h-14 rounded-2xl border border-slate-200 px-5 pr-14 outline-none"
    >

    <button
        type="button"
        onclick="togglePassword('registerPassword', 'registerEye')"
        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500"
    >
        <span id="registerEye">👁️</span>
    </button>
</div>

                        </div>

                        <div>

                            <label class="block mb-2 text-slate-700 font-semibold">
                                Konfirmasi Password
                            </label>

                            <div class="relative">
    <input
        type="password"
        name="password_confirmation"
        id="confirmPassword"
        class="w-full h-14 rounded-2xl border border-slate-200 px-5 pr-14 outline-none"
    >

    <button
        type="button"
        onclick="togglePassword('confirmPassword', 'confirmEye')"
        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500"
    >
        <span id="confirmEye">👁️</span>
    </button>
</div>

                        </div>

                        <div class="md:col-span-2 pt-2">

                            <button
                                type="submit"
                                class="w-full py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold text-lg shadow-lg hover:scale-[1.01] hover:shadow-2xl transition-all duration-300"
                            >
                                Daftar Sekarang
                            </button>

                        </div>

                    </form>

                    <div class="mt-8 text-center text-slate-600">

                        Sudah punya akun?

                        <a href="/login" class="text-blue-600 font-bold hover:text-blue-700">
                            Login Disini
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>