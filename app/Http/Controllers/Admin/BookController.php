<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')
            ->latest()
            ->get();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([

            'category_id' => 'required',
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'required',

            'publication_year' =>
                'required|digits:4|integer|min:1900|max:' . date('Y'),

            'isbn' => 'required',
            'price_physical' => 'required',
            'price_digital' => 'required',
            'stock' => 'required',
            'weight' => 'required',
            'pages' => 'required',
            'synopsis' => 'required',

            'cover_image' => 'required|image',

            'ebook_file' =>
                'nullable|mimes:pdf',

            'status' =>
                'required|in:available,out_of_stock,hidden'

        ]);

        $coverName = null;
        $ebookName = null;

        if ($request->hasFile('cover_image')) {

            $coverName =
                time() .
                '_cover.' .
                $request->cover_image->extension();

            $request->cover_image->move(
                public_path('books'),
                $coverName
            );
        }

        if ($request->hasFile('ebook_file')) {

            $ebookName =
                time() .
                '_ebook.' .
                $request->ebook_file->extension();

            $request->ebook_file->move(
                public_path('ebooks'),
                $ebookName
            );
        }

        Book::create([

            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'author' => $request->author,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'isbn' => $request->isbn,
            'price_physical' => $request->price_physical,
            'price_digital' => $request->price_digital,
            'stock' => $request->stock,
            'weight' => $request->weight,
            'pages' => $request->pages,
            'cover_image' => $coverName,
            'ebook_file' => $ebookName,
            'synopsis' => $request->synopsis,
            'average_rating' => 0,
            'status' => $request->status

        ]);

        return redirect('/admin/books')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);

        $categories = Category::all();

        return view(
            'admin.books.edit',
            compact('book', 'categories')
        );
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([

            'category_id' => 'required',
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'required',

            'publication_year' =>
                'required|digits:4|integer|min:1900|max:' . date('Y'),

            'isbn' => 'required',
            'price_physical' => 'required',
            'price_digital' => 'required',
            'stock' => 'required',
            'weight' => 'required',
            'pages' => 'required',
            'synopsis' => 'required',

            'status' =>
                'required|in:available,out_of_stock,hidden'

        ]);

        $coverName = $book->cover_image;
        $ebookName = $book->ebook_file;

        if ($request->hasFile('cover_image')) {

            if (
                $book->cover_image &&
                file_exists(
                    public_path('books/' . $book->cover_image)
                )
            ) {

                unlink(
                    public_path('books/' . $book->cover_image)
                );

            }

            $coverName =
                time() .
                '_cover.' .
                $request->cover_image->extension();

            $request->cover_image->move(
                public_path('books'),
                $coverName
            );
        }

        if ($request->hasFile('ebook_file')) {

            if (
                $book->ebook_file &&
                file_exists(
                    public_path('ebooks/' . $book->ebook_file)
                )
            ) {

                unlink(
                    public_path('ebooks/' . $book->ebook_file)
                );

            }

            $ebookName =
                time() .
                '_ebook.' .
                $request->ebook_file->extension();

            $request->ebook_file->move(
                public_path('ebooks'),
                $ebookName
            );
        }

        $book->update([

            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'author' => $request->author,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'isbn' => $request->isbn,
            'price_physical' => $request->price_physical,
            'price_digital' => $request->price_digital,
            'stock' => $request->stock,
            'weight' => $request->weight,
            'pages' => $request->pages,
            'cover_image' => $coverName,
            'ebook_file' => $ebookName,
            'synopsis' => $request->synopsis,
            'status' => $request->status

        ]);

        return redirect('/admin/books')
            ->with('success', 'Buku berhasil diupdate');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if (
            $book->cover_image &&
            file_exists(
                public_path('books/' . $book->cover_image)
            )
        ) {

            unlink(
                public_path('books/' . $book->cover_image)
            );

        }

        if (
            $book->ebook_file &&
            file_exists(
                public_path('ebooks/' . $book->ebook_file)
            )
        ) {

            unlink(
                public_path('ebooks/' . $book->ebook_file)
            );

        }

        $book->delete();

        return redirect('/admin/books')
            ->with('success', 'Buku berhasil dihapus');
    }
}