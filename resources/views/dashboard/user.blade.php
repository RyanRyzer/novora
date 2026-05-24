<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Dashboard User</title>

    @vite('resources/css/app.css')

</head>

<body class="bg-slate-100 min-h-screen overflow-x-hidden">

    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-4 md:px-8">

            <div class="flex items-center justify-between h-20">

                <div class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center text-white text-2xl font-black shadow-lg">
                        N
                    </div>

                    <div>

                        <h1 class="text-2xl font-black text-slate-800">
                            NOVORA
                        </h1>

                        <p class="text-sm text-slate-500">
                            Bookstore Digital
                        </p>

                    </div>

                </div>

                <div class="flex items-center gap-4">

                    <div class="relative hidden md:block">

                        <input
                            type="text"
                            placeholder="Cari buku favoritmu..."
                            class="w-80 pl-5 pr-12 py-3 rounded-2xl border border-slate-200 bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-200"
                        >

                        <span class="absolute right-4 top-3.5 text-slate-400">
                            🔍
                        </span>

                    </div>

                    <div class="relative">

                        <button
                            onclick="toggleProfileMenu()"
                            class="w-12 h-12 rounded-2xl overflow-hidden border-2 border-blue-200 shadow hover:scale-105 transition-all"
                        >

                            @if(Auth::user()->profile_photo)

                            <img
                                src="{{ asset('profile/' . Auth::user()->profile_photo) }}"
                                class="w-full h-full object-cover"
                            >

                            @else

                            <img
                                src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->full_name) }}"
                                class="w-full h-full object-cover"
                            >

                            @endif

                        </button>

                        <div
                            id="profileMenu"
                            class="hidden absolute right-0 top-16 w-96 bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden z-50"
                        >

                            <div class="p-6 border-b border-slate-100">

                                <div class="flex items-center gap-4">

                                    <div class="w-16 h-16 rounded-2xl overflow-hidden border-2 border-blue-200">

                                        @if(Auth::user()->profile_photo)

                                        <img
                                            src="{{ asset('profile/' . Auth::user()->profile_photo) }}"
                                            class="w-full h-full object-cover"
                                        >

                                        @else

                                        <img
                                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->full_name) }}"
                                            class="w-full h-full object-cover"
                                        >

                                        @endif

                                    </div>

                                    <div>

                                        <h2 class="font-black text-slate-800 text-lg">
                                            {{ Auth::user()->full_name }}
                                        </h2>

                                        <p class="text-slate-500 text-sm leading-relaxed">
                                            {{ Auth::user()->email }}
                                        </p>

                                    </div>

                                </div>

                            </div>

                            <div class="p-3 space-y-2">

                                <button class="w-full flex items-center gap-3 px-4 py-4 rounded-2xl hover:bg-slate-100 transition-all text-left">

                                    <span class="text-2xl">
                                        👤
                                    </span>

                                    <div>

                                        <h3 class="font-bold text-slate-800">
                                            Profile
                                        </h3>

                                        <p class="text-sm text-slate-500">
                                            Lihat informasi akun
                                        </p>

                                    </div>

                                </button>

                                <button class="w-full flex items-center gap-3 px-4 py-4 rounded-2xl hover:bg-slate-100 transition-all text-left">

                                    <span class="text-2xl">
                                        💬
                                    </span>

                                    <div>

                                        <h3 class="font-bold text-slate-800">
                                            Customer Service
                                        </h3>

                                        <p class="text-sm text-slate-500">
                                            Hubungi bantuan NOVORA
                                        </p>

                                    </div>

                                </button>

                                <form action="/logout" method="POST">
                                    @csrf

                                    <button class="w-full flex items-center gap-3 px-4 py-4 rounded-2xl hover:bg-red-50 transition-all text-left">

                                        <span class="text-2xl">
                                            🚪
                                        </span>

                                        <div>

                                            <h3 class="font-bold text-red-500">
                                                Logout
                                            </h3>

                                            <p class="text-sm text-slate-500">
                                                Keluar dari akun
                                            </p>

                                        </div>

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </nav>

    <div class="max-w-7xl mx-auto px-4 md:px-8 py-8 pb-40 md:pb-8">

        <div class="space-y-8">

            <div class="bg-gradient-to-r from-blue-600 to-cyan-500 rounded-[35px] p-8 md:p-12 text-white relative overflow-hidden shadow-2xl">

                <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/10 rounded-full"></div>

                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full"></div>

                <div class="relative z-10">

                    <h1 class="text-4xl md:text-6xl font-black leading-tight mb-5">
                        Halo, {{ Auth::user()->full_name }}
                    </h1>

                    <p class="text-blue-100 text-lg md:text-xl max-w-2xl leading-relaxed mb-8">
                        Selamat datang kembali di NOVORA. Temukan ribuan buku menarik dan nikmati pengalaman membaca modern.
                    </p>

                    <a
                        href="#books"
                        class="inline-block px-8 py-4 bg-white text-blue-600 rounded-2xl font-bold shadow-lg hover:scale-105 transition-all"
                    >
                        Jelajahi Buku
                    </a>

                </div>

            </div>

            <div>

                <div class="flex items-center justify-between mb-6">

                    <h2 class="text-3xl font-black text-slate-800">
                        Kategori Buku
                    </h2>

                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

                    @foreach($categories->take(4) as $category)

                    <div class="bg-white rounded-3xl p-6 shadow hover:-translate-y-1 transition-all cursor-pointer">

                        <div class="text-5xl mb-4">

                            @if(strtolower($category->category_name) == 'novel')
                                📖
                            @elseif(strtolower($category->category_name) == 'sci-fi')
                                🚀
                            @elseif(strtolower($category->category_name) == 'teknologi')
                                💻
                            @elseif(strtolower($category->category_name) == 'motivasi')
                                🧠
                            @elseif(strtolower($category->category_name) == 'bisnis')
                                💼
                            @elseif(strtolower($category->category_name) == 'komik')
                                🎨
                            @else
                                📚
                            @endif

                        </div>

                        <h3 class="font-black text-xl text-slate-800">
                            {{ $category->category_name }}
                        </h3>

                    </div>

                    @endforeach

                </div>

            </div>

            <div id="books">

                <div class="flex items-center justify-between mb-6">

                    <h2 class="text-3xl font-black text-slate-800">
                        Buku Populer
                    </h2>

                </div>

                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">

                    @forelse($books as $book)

                    <div class="bg-white rounded-[30px] overflow-hidden shadow-lg hover:-translate-y-2 transition-all flex flex-col">

                        <div class="relative">

                            <img
                                src="{{ asset('books/' . $book->cover_image) }}"
                                class="w-full h-72 object-cover"
                            >

                            @if($book->ebook_file)

                            <div class="absolute top-4 left-4 px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-bold shadow-lg">
                                Ebook
                            </div>

                            @else

                            <div class="absolute top-4 left-4 px-4 py-2 rounded-full bg-orange-500 text-white text-sm font-bold shadow-lg">
                                Buku Fisik
                            </div>

                            @endif

                        </div>

                        <div class="p-6 flex flex-col flex-1">

                            <div class="flex-1">

                                <h3 class="text-2xl font-black text-slate-800 mb-2 leading-tight min-h-[64px]">
                                    {{ $book->title }}
                                </h3>

                                <p class="text-slate-500 mb-2">
                                    {{ $book->author }}
                                </p>

                                <p class="text-blue-600 text-sm font-bold mb-5">
                                    {{ $book->category->category_name ?? '-' }}
                                </p>

                            </div>

                            <div class="flex items-center justify-between mt-auto gap-4">

                                <span class="text-blue-600 font-black text-2xl whitespace-nowrap">

                                    @if($book->price_digital)

                                        Rp {{ number_format($book->price_digital, 0, ',', '.') }}

                                    @else

                                        Rp {{ number_format($book->price_physical, 0, ',', '.') }}

                                    @endif

                                </span>

                                <a
                                    href="{{ url('/books/' . $book->id) }}"
                                    class="px-6 py-3 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 transition-all shadow-md text-center"
                                >
                                    Detail
                                </a>

                            </div>

                        </div>

                    </div>

                    @empty

                    <div class="col-span-3 bg-white rounded-3xl p-16 text-center shadow-lg">

                        <h2 class="text-3xl font-black text-slate-400">
                            Belum Ada Buku
                        </h2>

                    </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 md:hidden z-50">

        <div class="grid grid-cols-4 py-3">

            <button class="flex flex-col items-center text-blue-600 font-bold">

                <span class="text-2xl">
                    🏠
                </span>

                <span class="text-xs">
                    Home
                </span>

            </button>

            <button class="flex flex-col items-center text-slate-400">

                <span class="text-2xl">
                    📚
                </span>

                <span class="text-xs">
                    Buku
                </span>

            </button>

            <button class="flex flex-col items-center text-slate-400">

                <span class="text-2xl">
                    ❤️
                </span>

                <span class="text-xs">
                    Favorit
                </span>

            </button>

            <button class="flex flex-col items-center text-slate-400">

                <span class="text-2xl">
                    👤
                </span>

                <span class="text-xs">
                    Profile
                </span>

            </button>

        </div>

    </div>

    <script>

        function toggleProfileMenu() {

            const menu = document.getElementById('profileMenu')

            menu.classList.toggle('hidden')

        }

        window.addEventListener('click', function(e) {

            const menu = document.getElementById('profileMenu')

            if (
                !e.target.closest('#profileMenu')
                &&
                !e.target.closest('button')
            ) {

                menu.classList.add('hidden')

            }

        })

    </script>

</body>
</html>