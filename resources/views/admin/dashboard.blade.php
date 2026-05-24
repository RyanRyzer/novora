@extends('admin.layouts.app')

@section('content')

<div class="space-y-8">

    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-white rounded-[30px] p-8 shadow-lg">

            <div class="flex items-center justify-between mb-5">

                <div>

                    <p class="text-slate-500 font-semibold">
                        Total Buku
                    </p>

                    <h2 class="text-5xl font-black text-slate-800 mt-2">
                        {{ $totalBooks }}
                    </h2>

                </div>

                <div class="w-20 h-20 rounded-3xl bg-blue-100 flex items-center justify-center text-4xl">
                    📚
                </div>

            </div>

            <p class="text-green-500 font-bold">
                {{ $weeklyBooks }} buku minggu ini
            </p>

        </div>

        <div class="bg-white rounded-[30px] p-8 shadow-lg">

            <div class="flex items-center justify-between mb-5">

                <div>

                    <p class="text-slate-500 font-semibold">
                        Total User
                    </p>

                    <h2 class="text-5xl font-black text-slate-800 mt-2">
                        {{ $totalUsers }}
                    </h2>

                </div>

                <div class="w-20 h-20 rounded-3xl bg-cyan-100 flex items-center justify-center text-4xl">
                    👥
                </div>

            </div>

            <p class="text-green-500 font-bold">
                +{{ $newUsers }} user baru
            </p>

        </div>

        <div class="bg-white rounded-[30px] p-8 shadow-lg">

            <div class="flex items-center justify-between mb-5">

                <div>

                    <p class="text-slate-500 font-semibold">
                        Ebook
                    </p>

                    <h2 class="text-5xl font-black text-slate-800 mt-2">
                        {{ $ebookCount }}
                    </h2>

                </div>

                <div class="w-20 h-20 rounded-3xl bg-purple-100 flex items-center justify-center text-4xl">
                    💻
                </div>

            </div>

            <p class="text-green-500 font-bold">
                Buku digital tersedia
            </p>

        </div>

        <div class="bg-white rounded-[30px] p-8 shadow-lg">

            <div class="flex items-center justify-between mb-5">

                <div>

                    <p class="text-slate-500 font-semibold">
                        Pendapatan
                    </p>

                    <h2 class="text-4xl font-black text-slate-800 mt-2">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </h2>

                </div>

                <div class="w-20 h-20 rounded-3xl bg-green-100 flex items-center justify-center text-4xl">
                    💰
                </div>

            </div>

            <p class="text-green-500 font-bold">
                Total seluruh transaksi
            </p>

        </div>

    </div>

    <div class="grid xl:grid-cols-3 gap-8">

        <div class="xl:col-span-2 bg-white rounded-[35px] p-8 shadow-lg">

            <div class="flex items-center justify-between mb-8">

                <div>

                    <h2 class="text-3xl font-black text-slate-800">
                        Buku Terbaru
                    </h2>

                    <p class="text-slate-500">
                        Data buku terbaru NOVORA
                    </p>

                </div>

                <a
                    href="/admin/books/create"
                    class="px-6 py-3 rounded-2xl bg-blue-600 text-white font-bold shadow-lg hover:bg-blue-700 transition-all"
                >
                    + Tambah Buku
                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead>

                        <tr class="border-b border-slate-200">

                            <th class="text-left py-4 text-slate-500 font-bold">
                                Buku
                            </th>

                            <th class="text-left py-4 text-slate-500 font-bold">
                                Tipe
                            </th>

                            <th class="text-left py-4 text-slate-500 font-bold">
                                Harga
                            </th>

                            <th class="text-left py-4 text-slate-500 font-bold">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($books as $book)

                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-all">

                            <td class="py-5">

                                <div class="flex items-center gap-4">

                                    <img
                                        src="{{ asset('books/' . $book->cover_image) }}"
                                        alt="{{ $book->title }}"
                                        class="w-16 h-20 object-cover rounded-2xl border border-slate-200 shadow-sm"
                                    >

                                    <div>

                                        <h3 class="font-black text-slate-800">
                                            {{ $book->title }}
                                        </h3>

                                        <p class="text-slate-500 text-sm">
                                            {{ $book->author }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td class="py-5">

                                @if($book->ebook_file)

                                <span class="px-4 py-2 rounded-full text-sm font-bold bg-blue-100 text-blue-600">
                                    Ebook
                                </span>

                                @else

                                <span class="px-4 py-2 rounded-full text-sm font-bold bg-orange-100 text-orange-600">
                                    Fisik
                                </span>

                                @endif

                            </td>

                            <td class="py-5 font-black text-slate-800">

                                @if($book->price_digital)

                                    Rp {{ number_format($book->price_digital, 0, ',', '.') }}

                                @else

                                    Rp {{ number_format($book->price_physical, 0, ',', '.') }}

                                @endif

                            </td>

                            <td class="py-5">

                                @if($book->status == 'available')

                                    <span class="px-4 py-2 rounded-full bg-green-100 text-green-600 font-bold text-sm">
                                        Available
                                    </span>

                                @elseif($book->status == 'out_of_stock')

                                    <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-600 font-bold text-sm">
                                        Out Of Stock
                                    </span>

                                @else

                                    <span class="px-4 py-2 rounded-full bg-red-100 text-red-600 font-bold text-sm">
                                        Hidden
                                    </span>

                                @endif

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="4" class="py-16 text-center text-slate-400 font-semibold">

                                Belum ada data buku

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="space-y-8">

            <div class="bg-gradient-to-br from-blue-600 to-cyan-500 rounded-[35px] p-8 text-white shadow-2xl">

                <h2 class="text-4xl font-black leading-tight mb-4">
                    Admin NOVORA
                </h2>

                <p class="text-blue-100 leading-relaxed mb-8">
                    Kelola seluruh sistem toko buku digital modern dengan mudah dan cepat.
                </p>

                <a
                    href="/admin/books"
                    class="block text-center w-full py-4 rounded-2xl bg-white text-blue-600 font-black hover:scale-105 transition-all"
                >
                    Kelola Sekarang
                </a>

            </div>

            <div class="bg-white rounded-[35px] p-8 shadow-lg">

                <h2 class="text-2xl font-black text-slate-800 mb-6">
                    Aktivitas Terbaru
                </h2>

                <div class="space-y-5">

                    @forelse($books as $book)

                    <div class="flex items-start gap-4">

                        <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl">
                            📚
                        </div>

                        <div>

                            <h3 class="font-black text-slate-800">
                                Buku Baru Ditambahkan
                            </h3>

                            <p class="text-slate-500 text-sm">
                                {{ $book->title }} berhasil ditambahkan
                            </p>

                        </div>

                    </div>

                    @empty

                    <p class="text-slate-400 font-semibold">
                        Belum ada aktivitas terbaru
                    </p>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

@endsection