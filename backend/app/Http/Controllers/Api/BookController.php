<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BookController extends Controller
{
    // Menampilkan semua buku
    public function index()
    {
        $books = Book::all();
        return response()->json($books, Response::HTTP_OK);
    }

    // Menyimpan data buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Judul' => 'required|string|max:255',
            'Pengarang' => 'required|string|max:255',
            'Penerbit' => 'required|string|max:255',
            'Tahun_terbit' => 'required|digits:4|integer',
            'Jumlah_halaman' => 'required|integer|min:1',
            'Kategori' => 'required|string|max:50',
            'ISBN' => 'required|string|unique:books,ISBN',
            'Status' => 'required|in:Tersedia,Dipinjam',
        ]);

        $book = Book::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book
        ], Response::HTTP_CREATED);
    }

    // Menampilkan detail buku berdasarkan id
    public function show($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan'
            ], Response::HTTP_NOT_FOUND);
        }
        return response()->json($book, Response::HTTP_OK);
    }

    // Update data buku berdasarkan id
    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan'
            ], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'Judul' => 'sometimes|string|max:255',
            'Pengarang' => 'sometimes|string|max:255',
            'Penerbit' => 'sometimes|string|max:255',
            'Tahun_terbit' => 'sometimes|digits:4|integer',
            'Jumlah_halaman' => 'sometimes|integer|min:1',
            'Kategori' => 'sometimes|string|max:50',
            'ISBN' => 'sometimes|string|unique:books,ISBN,' . $book->id,
            'Status' => 'sometimes|in:Tersedia,Dipinjam',
        ]);

        $book->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil diupdate',
            'data' => $book
        ], Response::HTTP_OK);
    }

    // Menghapus buku berdasarkan id
    public function destroy($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan'
            ], Response::HTTP_NOT_FOUND);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus'
        ], Response::HTTP_OK);
    }
}
