<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable',
        ]);
        Book::create($data);
        return redirect()->route('books.index')->with('success', 'Buku ditambahkan');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable',
        ]);
        $book->update($data);
        return redirect()->route('books.index')->with('success', 'Buku diperbarui');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back()->with('success', 'Buku dihapus');
    }
}
