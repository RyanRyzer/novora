@extends('admin.layouts.app')

@section('content')

<div class="p-4 md:p-8">

    @if(session('success'))

    <div
        id="successAlert"
        class="mb-6 bg-green-100 border border-green-300 text-green-700 px-6 py-4 rounded-2xl"
    >
        {{ session('success') }}
    </div>

    @endif

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

        <div>

            <h1 class="text-3xl md:text-5xl font-black text-slate-800">
                Kelola Buku
            </h1>

            <p class="text-slate-500 mt-2 text-base md:text-lg">
                Kelola seluruh data buku NOVORA
            </p>

        </div>

        <a
            href="/admin/books/create"
            class="w-full md:w-auto text-center px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-bold shadow-lg transition-all"
        >
            + Tambah Buku
        </a>

    </div>

    <div class="bg-white rounded-[35px] shadow-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1100px]">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="text-left px-6 py-6 font-bold text-slate-700">
                            Cover
                        </th>

                        <th class="text-left px-6 py-6 font-bold text-slate-700">
                            Judul Buku
                        </th>

                        <th class="text-left px-6 py-6 font-bold text-slate-700">
                            Penulis
                        </th>

                        <th class="text-left px-6 py-6 font-bold text-slate-700">
                            Kategori
                        </th>

                        <th class="text-left px-6 py-6 font-bold text-slate-700">
                            Harga
                        </th>

                        <th class="text-left px-6 py-6 font-bold text-slate-700">
                            Stock
                        </th>

                        <th class="text-left px-6 py-6 font-bold text-slate-700">
                            Status
                        </th>

                        <th class="text-center px-6 py-6 font-bold text-slate-700">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($books as $book)

                    <tr class="border-t border-slate-100 hover:bg-slate-50 transition-all">

                        <td class="px-6 py-5">

                            <img
                                src="{{ asset('books/' . $book->cover_image) }}"
                                class="w-20 h-28 rounded-2xl object-cover shadow-md"
                            >

                        </td>

                        <td class="px-6 py-5">

                            <h2 class="font-bold text-xl text-slate-800">
                                {{ $book->title }}
                            </h2>

                            <p class="text-slate-500 mt-1">
                                ISBN: {{ $book->isbn }}
                            </p>

                        </td>

                        <td class="px-6 py-5 text-slate-700">
                            {{ $book->author }}
                        </td>

                        <td class="px-6 py-5 text-slate-700">

                            {{ $book->category->category_name ?? '-' }}

                        </td>

                        <td class="px-6 py-5 font-bold text-slate-800">

                            Rp {{ number_format($book->price_physical,0,',','.') }}

                        </td>

                        <td class="px-6 py-5 text-slate-700">
                            {{ $book->stock }}
                        </td>

                        <td class="px-6 py-5">

                            @if($book->status == 'available')

                            <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-bold">
                                Available
                            </span>

                            @elseif($book->status == 'out_of_stock')

                            <span class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded-full text-sm font-bold">
                                Out Of Stock
                            </span>

                            @else

                            <span class="px-4 py-2 bg-red-100 text-red-700 rounded-full text-sm font-bold">
                                Hidden
                            </span>

                            @endif

                        </td>

                        <td class="px-6 py-5">

                            <div class="flex items-center justify-center gap-3">

                                <a
                                    href="/admin/books/{{ $book->id }}/edit"
                                    class="px-5 py-3 bg-yellow-400 hover:bg-yellow-500 text-white rounded-2xl font-bold transition-all"
                                >
                                    Edit
                                </a>

                                <button
                                    onclick="openDeleteModal({{ $book->id }}, '{{ $book->title }}')"
                                    class="px-5 py-3 bg-red-500 hover:bg-red-600 text-white rounded-2xl font-bold transition-all"
                                >
                                    Hapus
                                </button>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="text-center py-20 text-slate-400 text-lg">
                            Belum ada data buku
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<div
    id="deleteModal"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-5"
>

    <div class="bg-white w-full max-w-[450px] rounded-[35px] p-8 shadow-2xl">

        <div class="text-center">

            <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-5">

                <span class="text-5xl">
                    ⚠️
                </span>

            </div>

            <h1 class="text-3xl font-black text-slate-800">
                Hapus Buku?
            </h1>

            <p class="text-slate-500 mt-3 leading-relaxed">
                Buku
                <span id="bookTitle" class="font-bold text-slate-700"></span>
                akan dihapus permanen dari sistem NOVORA.
            </p>

        </div>

        <div class="flex gap-4 mt-8">

            <button
                onclick="closeDeleteModal()"
                class="w-full py-4 rounded-2xl bg-slate-200 hover:bg-slate-300 font-bold transition-all"
            >
                Batal
            </button>

            <form
                id="deleteForm"
                method="POST"
                class="w-full"
            >

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="w-full py-4 rounded-2xl bg-red-500 hover:bg-red-600 text-white font-bold transition-all"
                >
                    Ya, Hapus
                </button>

            </form>

        </div>

    </div>

</div>

<script>

function openDeleteModal(id, title)
{
    document
        .getElementById('deleteModal')
        .classList
        .remove('hidden');

    document
        .getElementById('deleteModal')
        .classList
        .add('flex');

    document
        .getElementById('bookTitle')
        .innerText = title;

    document
        .getElementById('deleteForm')
        .action = `/admin/books/${id}`;
}

function closeDeleteModal()
{
    document
        .getElementById('deleteModal')
        .classList
        .add('hidden');

    document
        .getElementById('deleteModal')
        .classList
        .remove('flex');
}

setTimeout(() => {

    let alert =
    document.getElementById('successAlert');

    if(alert)
    {
        alert.style.display = 'none';
    }

}, 3000);

</script>

@endsection