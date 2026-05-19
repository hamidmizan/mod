<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrowings;
use App\Models\Books;

class BorrowingsController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 10;

        $borrowings = Borrowings::with(['user', 'books'])
            ->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $borrowings
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required',
            'borrow_date' => 'required|date'
        ]);

        $books = Books::find($request->book_id);

        if (!$books) {
            return response()->json([
                'status' => 'error',
                'message' => 'books not found'
            ], 404);
        }

        if ($books->stock <= 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'books stock empty'
            ], 400);
        }

        $borrowings = Borrowings::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->borrow_date,
            'status' => 'borrowed'
        ]);

        $books->decrement('stock');

        return response()->json([
            'status' => 'success',
            'message' => 'books borrowed successfully',
            'data' => $borrowings
        ]);
    }   
    public function returnBook(Request $request, $id)
{
    $borrowing = Borrowings::find($id);

    if (!$borrowing) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data peminjaman tidak ditemukan'
        ], 404);
    }

    if ($borrowing->status === 'returned') {
        return response()->json([
            'status' => 'error',
            'message' => 'Buku ini sudah dikembalikan sebelumnya'
        ], 400);
    }

    $borrowing->update([
        'return_date' => now()->format('Y-m-d'), // Tanggal hari ini
        'status' => 'returned'
    ]);

    $book = Books::find($borrowing->book_id);
    if ($book) {
        $book->increment('stock');
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Buku berhasil dikembalikan',
        'data' => $borrowing
    ]);
}
    
}
