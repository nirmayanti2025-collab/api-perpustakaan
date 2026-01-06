<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        return response()->json(Loan::with(['member','book'])->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required',
            'book_id' => 'required'
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stock < 1) {
            return response()->json(['message' => 'Stok buku habis'], 400);
        }

        $loan = Loan::create([
            'member_id' => $request->member_id,
            'book_id' => $request->book_id,
            'loan_date' => now()
        ]);

        $book->decrement('stock');

        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Peminjaman buku'
        ]);

        return response()->json($loan, 201);
    }

    public function update(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update([
            'status' => 'kembali',
            'return_date' => now()
        ]);

        Book::where('id', $loan->book_id)->increment('stock');

        return response()->json(['message' => 'Buku dikembalikan']);
    }
}
