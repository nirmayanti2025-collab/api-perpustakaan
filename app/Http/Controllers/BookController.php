<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return response()->json(Book::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|unique:books',
            'title' => 'required',
            'author' => 'required',
            'stock' => 'required|integer'
        ]);

        $book = Book::create($request->all());

        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Menambahkan buku'
        ]);

        return response()->json([
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book
        ], 201);
    }

    public function show($id)
    {
        return response()->json(Book::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $book->update($request->all());

        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Update data buku'
        ]);

        return response()->json([
            'message' => 'Buku berhasil diupdate',
            'data' => $book
        ]);
    }

    public function destroy($id)
    {
        Book::destroy($id);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Hapus data buku'
        ]);

        return response()->json(['message' => 'Buku dihapus']);
    }
}
