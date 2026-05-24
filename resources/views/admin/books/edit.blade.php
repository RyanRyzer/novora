@extends('admin.layouts.app')

@section('content')

<div class="p-8">

    <div class="flex items-center justify-between mb-8">

        <div>

            <h1 class="text-4xl font-bold text-slate-800">
                Edit Buku
            </h1>

            <p class="text-slate-500 mt-1">
                Update data buku NOVORA
            </p>

        </div>

        <a
            href="/admin/books"
            class="px-5 py-3 bg-slate-200 hover:bg-slate-300 rounded-2xl font-semibold"
        >
            Kembali
        </a>

    </div>

    @if ($errors->any())

        <div class="mb-6 bg-red-100 border border-red-300 text-red-700 p-4 rounded-2xl">

            <ul class="list-disc pl-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="bg-white rounded-3xl shadow-lg p-8">

        <form
            action="/admin/books/{{ $book->id }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-6">

                <div>

                    <label class="font-semibold">
                        Judul Buku
                    </label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $book->title) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        Penulis
                    </label>

                    <input
                        type="text"
                        name="author"
                        value="{{ old('author', $book->author) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        Publisher
                    </label>

                    <input
                        type="text"
                        name="publisher"
                        value="{{ old('publisher', $book->publisher) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        Tahun Terbit
                    </label>

                    <input
                        type="number"
                        name="publication_year"
                        min="1901"
                        max="{{ date('Y') }}"
                        value="{{ old('publication_year', $book->publication_year) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        ISBN
                    </label>

                    <input
                        type="text"
                        name="isbn"
                        value="{{ old('isbn', $book->isbn) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        Kategori Buku
                    </label>

                    <select
                        name="category_id"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->category_name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div>

                    <label class="font-semibold">
                        Harga Buku Fisik
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="price_physical"
                        value="{{ old('price_physical', $book->price_physical) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        Harga Ebook
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="price_digital"
                        value="{{ old('price_digital', $book->price_digital) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        Stock
                    </label>

                    <input
                        type="number"
                        name="stock"
                        value="{{ old('stock', $book->stock) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        Berat
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="weight"
                        value="{{ old('weight', $book->weight) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        Jumlah Halaman
                    </label>

                    <input
                        type="number"
                        name="pages"
                        value="{{ old('pages', $book->pages) }}"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                </div>

                <div>

                    <label class="font-semibold">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                        <option
                            value="available"
                            {{ old('status', $book->status) == 'available' ? 'selected' : '' }}
                        >
                            Available
                        </option>

                        <option
                            value="out_of_stock"
                            {{ old('status', $book->status) == 'out_of_stock' ? 'selected' : '' }}
                        >
                            Out Of Stock
                        </option>

                        <option
                            value="hidden"
                            {{ old('status', $book->status) == 'hidden' ? 'selected' : '' }}
                        >
                            Hidden
                        </option>

                    </select>

                </div>

            </div>

            <div class="mt-6">

                <label class="font-semibold">
                    Synopsis
                </label>

                <textarea
                    name="synopsis"
                    rows="5"
                    class="w-full mt-2 p-4 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >{{ old('synopsis', $book->synopsis) }}</textarea>

            </div>

            <div class="grid grid-cols-2 gap-6 mt-6">

                <div>

                    <label class="font-semibold">
                        Cover Buku
                    </label>

                    <input
                        type="file"
                        name="cover_image"
                        class="w-full mt-2 p-4 border rounded-2xl bg-white"
                    >

                    @if($book->cover_image)

                        <img
                            src="{{ asset('books/' . $book->cover_image) }}"
                            class="w-32 h-44 object-cover rounded-2xl mt-4 border"
                        >

                    @endif

                </div>

                <div>

                    <label class="font-semibold">
                        File Ebook
                    </label>

                    <input
                        type="file"
                        name="ebook_file"
                        class="w-full mt-2 p-4 border rounded-2xl bg-white"
                    >

                    @if($book->ebook_file)

                        <a
                            href="{{ asset('ebooks/' . $book->ebook_file) }}"
                            target="_blank"
                            class="inline-block mt-4 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl"
                        >
                            Lihat Ebook
                        </a>

                    @endif

                </div>

            </div>

            <button
                type="submit"
                class="mt-8 px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-semibold transition"
            >
                Update Buku
            </button>

        </form>

    </div>

</div>

@endsection