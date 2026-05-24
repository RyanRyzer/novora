@extends('admin.layouts.app')

@section('content')

<div class="p-8">

    <div class="flex items-center justify-between mb-8">

        <div>

            <h1 class="text-4xl font-bold text-slate-800">
                Tambah Buku
            </h1>

            <p class="text-slate-500 mt-1">
                Tambahkan data buku baru ke sistem NOVORA
            </p>

        </div>

        <a
            href="/admin/books"
            class="px-6 py-3 bg-slate-200 hover:bg-slate-300 rounded-2xl font-semibold transition-all"
        >
            Kembali
        </a>

    </div>

    @if ($errors->any())

    <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-2xl mb-6">

        <ul class="list-disc pl-5">

            @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif

    <form
        action="/admin/books/store"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white rounded-3xl shadow-lg p-8"
    >

        @csrf

        <div class="grid grid-cols-2 gap-6">

            <div>

                <label class="font-bold">
                    Judul Buku
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

            <div>

                <label class="font-bold">
                    Penulis
                </label>

                <input
                    type="text"
                    name="author"
                    value="{{ old('author') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

            <div>

                <label class="font-bold">
                    Publisher
                </label>

                <input
                    type="text"
                    name="publisher"
                    value="{{ old('publisher') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

            <div>

                <label class="font-bold">
                    Tahun Terbit
                </label>

                <input
                    type="number"
                    name="publication_year"
                    value="{{ old('publication_year') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

            <div>

                <label class="font-bold">
                    ISBN
                </label>

                <input
                    type="text"
                    name="isbn"
                    value="{{ old('isbn') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

            <div>

                <label class="font-bold">
                    Kategori Buku
                </label>

                <div class="relative mt-2">

                    <input
                        type="text"
                        id="categorySearch"
                        autocomplete="off"
                        placeholder="Klik atau cari kategori..."
                        class="w-full p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                    <input
                        type="hidden"
                        name="category_id"
                        id="category_id"
                        value="{{ old('category_id') }}"
                        required
                    >

                    <button
                        type="button"
                        id="toggleDropdown"
                        class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-500"
                    >
                        ▼
                    </button>

                    <div
                        id="categoryDropdown"
                        class="absolute z-50 w-full bg-white border border-slate-200 rounded-2xl mt-2 shadow-xl max-h-64 overflow-y-auto hidden"
                    >

                        @foreach($categories as $category)

                        <div
                            class="category-item px-5 py-4 hover:bg-blue-50 cursor-pointer transition-all"
                            data-id="{{ $category->id }}"
                            data-name="{{ $category->category_name }}"
                        >
                            {{ $category->category_name }}
                        </div>

                        @endforeach

                    </div>

                </div>

            </div>

            <div>

                <label class="font-bold">
                    Harga Buku Fisik
                </label>

                <input
                    type="number"
                    name="price_physical"
                    value="{{ old('price_physical') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

            <div>

                <label class="font-bold">
                    Harga Ebook
                </label>

                <input
                    type="number"
                    name="price_digital"
                    value="{{ old('price_digital') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

            <div>

                <label class="font-bold">
                    Stock
                </label>

                <input
                    type="number"
                    name="stock"
                    value="{{ old('stock') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

            <div>

                <label class="font-bold">
                    Berat
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="weight"
                    value="{{ old('weight') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

            <div>

                <label class="font-bold">
                    Jumlah Halaman
                </label>

                <input
                    type="number"
                    name="pages"
                    value="{{ old('pages') }}"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>

        </div>

        <div class="mt-6">

            <label class="font-bold">
                Synopsis
            </label>

            <textarea
                name="synopsis"
                rows="6"
                required
                class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >{{ old('synopsis') }}</textarea>

        </div>

        <div class="grid grid-cols-2 gap-6 mt-6">

            <div>

                <label class="font-bold">
                    Cover Buku
                </label>

                <input
                    type="file"
                    name="cover_image"
                    required
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300"
                >

            </div>

            <div>

                <label class="font-bold">
                    File Ebook
                </label>

                <input
                    type="file"
                    name="ebook_file"
                    class="w-full mt-2 p-4 rounded-2xl border border-slate-300"
                >

            </div>

        </div>

        <div class="mt-6">

            <label class="font-bold">
                Status
            </label>

            <select
                name="status"
                required
                class="w-full mt-2 p-4 rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

                <option
                    value="available"
                    {{ old('status') == 'available' ? 'selected' : '' }}
                >
                    Available
                </option>

                <option
                    value="out_of_stock"
                    {{ old('status') == 'out_of_stock' ? 'selected' : '' }}
                >
                    Out Of Stock
                </option>

                <option
                    value="hidden"
                    {{ old('status') == 'hidden' ? 'selected' : '' }}
                >
                    Hidden
                </option>

            </select>

        </div>

        <button
            type="submit"
            class="w-full mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl transition-all"
        >
            Simpan Buku
        </button>

    </form>

</div>

<script>

const categorySearch =
document.getElementById('categorySearch');

const categoryDropdown =
document.getElementById('categoryDropdown');

const categoryId =
document.getElementById('category_id');

const categoryItems =
document.querySelectorAll('.category-item');

const toggleDropdown =
document.getElementById('toggleDropdown');

function showDropdown() {

    categoryDropdown.classList.remove('hidden');

}

function hideDropdown() {

    categoryDropdown.classList.add('hidden');

}

categorySearch.addEventListener('focus', () => {

    showDropdown();

});

toggleDropdown.addEventListener('click', () => {

    categoryDropdown.classList.toggle('hidden');

});

categorySearch.addEventListener('keyup', () => {

    let keyword =
    categorySearch.value.toLowerCase();

    showDropdown();

    categoryItems.forEach(item => {

        let text =
        item.dataset.name.toLowerCase();

        if (text.includes(keyword)) {

            item.style.display = 'block';

        } else {

            item.style.display = 'none';

        }

    });

});

categoryItems.forEach(item => {

    item.addEventListener('click', () => {

        categorySearch.value =
        item.dataset.name;

        categoryId.value =
        item.dataset.id;

        hideDropdown();

    });

});

document.addEventListener('click', (e) => {

    if (
        !categorySearch.contains(e.target)
        &&
        !categoryDropdown.contains(e.target)
        &&
        !toggleDropdown.contains(e.target)
    ) {

        hideDropdown();

    }

});

window.addEventListener('load', () => {

    let oldCategoryId =
    "{{ old('category_id') }}";

    if (oldCategoryId !== '') {

        categoryItems.forEach(item => {

            if (item.dataset.id == oldCategoryId) {

                categorySearch.value =
                item.dataset.name;

                categoryId.value =
                item.dataset.id;

            }

        });

    }

});

</script>

@endsection