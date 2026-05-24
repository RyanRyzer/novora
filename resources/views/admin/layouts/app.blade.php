<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin NOVORA</title>

    @vite('resources/css/app.css')

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-100 overflow-x-hidden">

<div class="flex min-h-screen">

    <div
        id="sidebarOverlay"
        class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden"
        onclick="toggleSidebar()"
    ></div>

    <aside
        id="sidebar"
        class="fixed lg:static top-0 left-0 h-screen w-[290px] bg-white border-r border-slate-200 z-50
        transform -translate-x-full lg:translate-x-0 transition-all duration-300
        flex flex-col"
    >

        <div class="p-8 border-b border-slate-200 flex items-center justify-between">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-3xl font-black shadow-lg">
                    N
                </div>

                <div>

                    <h1 class="text-4xl font-black text-slate-800 leading-none">
                        NOVORA
                    </h1>

                    <p class="text-slate-500 font-medium">
                        Admin Dashboard
                    </p>

                </div>

            </div>

            <button
                onclick="toggleSidebar()"
                class="lg:hidden text-3xl"
            >
                ✕
            </button>

        </div>

        <div class="flex-1 p-6 space-y-3 overflow-y-auto">

            <a
                href="/admin/dashboard"
                class="flex items-center gap-4 px-6 py-5 rounded-3xl font-bold transition-all
                {{ request()->is('admin/dashboard')
                    ? 'bg-blue-600 text-white shadow-lg'
                    : 'hover:bg-slate-100 text-slate-700' }}"
            >

                <span class="text-3xl">📊</span>
                Dashboard

            </a>

            <a
                href="/admin/books"
                class="flex items-center gap-4 px-6 py-5 rounded-3xl font-bold transition-all
                {{ request()->is('admin/books*')
                    ? 'bg-blue-600 text-white shadow-lg'
                    : 'hover:bg-slate-100 text-slate-700' }}"
            >

                <span class="text-3xl">📚</span>
                Kelola Buku

            </a>

            <a
                href="#"
                class="flex items-center gap-4 px-6 py-5 rounded-3xl hover:bg-slate-100 text-slate-700 font-bold transition-all"
            >

                <span class="text-3xl">👥</span>
                Data User

            </a>

            <a
                href="#"
                class="flex items-center gap-4 px-6 py-5 rounded-3xl hover:bg-slate-100 text-slate-700 font-bold transition-all"
            >

                <span class="text-3xl">🛒</span>
                Pesanan

            </a>

            <a
                href="#"
                class="flex items-center gap-4 px-6 py-5 rounded-3xl hover:bg-slate-100 text-slate-700 font-bold transition-all"
            >

                <span class="text-3xl">💰</span>
                Pembayaran

            </a>

            <a
                href="#"
                class="flex items-center gap-4 px-6 py-5 rounded-3xl hover:bg-slate-100 text-slate-700 font-bold transition-all"
            >

                <span class="text-3xl">📈</span>
                Statistik

            </a>

        </div>

    </aside>

    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-slate-200 px-4 md:px-6 lg:px-10 py-5 md:py-6 flex items-center justify-between gap-5">

            <div class="flex items-center gap-4 min-w-0">

                <button
                    onclick="toggleSidebar()"
                    class="lg:hidden w-12 h-12 rounded-2xl bg-blue-600 text-white text-2xl flex items-center justify-center shadow-lg"
                >
                    ☰
                </button>

                <div class="min-w-0">

                    <h1 class="text-2xl md:text-4xl lg:text-5xl font-black text-slate-800 truncate">
                        Dashboard Admin
                    </h1>

                    <p class="text-slate-500 font-medium text-sm md:text-base">
                        Kelola seluruh sistem NOVORA
                    </p>

                </div>

            </div>

            <div class="flex items-center gap-3 md:gap-5">

                <div class="hidden md:flex items-center bg-slate-100 rounded-2xl px-5 py-4 w-[280px]">

                    <input
                        type="text"
                        placeholder="Cari sesuatu..."
                        class="bg-transparent outline-none flex-1"
                    >

                    <span class="text-2xl">
                        🔍
                    </span>

                </div>

                <div class="relative">

                    <button
                        onclick="toggleAdminProfile()"
                        class="w-14 h-14 md:w-16 md:h-16 rounded-2xl overflow-hidden shadow-lg border-2 border-blue-200"
                    >

                        <img
                            src="{{ Auth::user()->profile_photo
                                ? asset('profile/' . Auth::user()->profile_photo)
                                : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->full_name) }}"
                            class="w-full h-full object-cover"
                        >

                    </button>

                    <div
                        id="adminProfilePopup"
                        class="hidden absolute right-0 top-20 w-[320px] md:w-96 bg-white rounded-[35px] shadow-2xl overflow-hidden z-50"
                    >

                        <div class="p-6 border-b border-slate-100">

                            <div class="flex items-center gap-5">

                                <img
                                    src="{{ Auth::user()->profile_photo
                                        ? asset('profile/' . Auth::user()->profile_photo)
                                        : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->full_name) }}"
                                    class="w-20 h-20 md:w-24 md:h-24 rounded-3xl object-cover"
                                >

                                <div class="flex-1 min-w-0">

                                    <h2 class="text-2xl md:text-3xl font-black text-slate-800 truncate">
                                        {{ Auth::user()->full_name }}
                                    </h2>

                                    <p class="text-slate-500 break-all text-sm">
                                        {{ Auth::user()->email }}
                                    </p>

                                </div>

                            </div>

                        </div>

                        <div class="p-4 space-y-2">

                            <a
                                href="#"
                                class="flex items-center gap-5 p-5 rounded-3xl hover:bg-slate-100 transition-all"
                            >

                                <div class="text-4xl">
                                    👤
                                </div>

                                <div>

                                    <h3 class="font-black text-slate-800 text-lg">
                                        Profile
                                    </h3>

                                    <p class="text-slate-500">
                                        Lihat informasi akun
                                    </p>

                                </div>

                            </a>

                            <form action="/logout" method="POST">
                                @csrf

                                <button
                                    class="w-full flex items-center gap-5 p-5 rounded-3xl hover:bg-red-50 transition-all text-left"
                                >

                                    <div class="text-4xl">
                                        🚪
                                    </div>

                                    <div>

                                        <h3 class="font-black text-red-500 text-lg">
                                            Logout
                                        </h3>

                                        <p class="text-slate-500">
                                            Keluar dari akun
                                        </p>

                                    </div>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </header>

        <div class="p-4 md:p-6 lg:p-10 overflow-hidden">

            @yield('content')

        </div>

    </main>

</div>

<script>

function toggleAdminProfile()
{
    document
        .getElementById('adminProfilePopup')
        .classList
        .toggle('hidden');
}

function toggleSidebar()
{
    const sidebar =
    document.getElementById('sidebar');

    const overlay =
    document.getElementById('sidebarOverlay');

    sidebar.classList.toggle('-translate-x-full');

    overlay.classList.toggle('hidden');
}

window.addEventListener('click', function(e)
{
    const popup =
    document.getElementById('adminProfilePopup');

    if (
        !e.target.closest('#adminProfilePopup')
        &&
        !e.target.closest('[onclick="toggleAdminProfile()"]')
    ) {
        popup.classList.add('hidden');
    }
});

</script>

</body>
</html>