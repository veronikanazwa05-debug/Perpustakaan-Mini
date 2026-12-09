<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['book_id' => 'required|exists:books,id']);
        $book = Book::findOrFail($request->book_id);

        if ($book->stock < 1) {
            return back()->with('error', 'Stok habis');
        }

        $sudahPinjam = Loan::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->where('status', 'borrowed')
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Kamu masih meminjam buku ini');
        }

        $book->decrement('stock');

        Loan::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'loan_date' => now(),
            'due_date' => now()->addDays(7),
        ]);

        return redirect()->route('loans.mine')->with('success', 'Buku berhasil dipinjam');
    }

    public function myLoans()
    {
        $loans = auth()->user()->loans()->with('book')->latest()->get();
        return view('loans.mine', compact('loans'));
    }

    public function index()
    {
        $loans = Loan::with('user', 'book')->latest()->paginate(10);
        return view('loans.index', compact('loans'));
    }

    public function return(Loan $loan)
    {
        if ($loan->status === 'borrowed') {
            $loan->update(['status' => 'returned', 'returned_at' => now()]);
            $loan->book->increment('stock');
        }
        return back()->with('success', 'Buku ditandai sudah dikembalikan');
    }
}
