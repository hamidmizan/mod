<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Borrowings;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function borrowedBooks()
    {
        $data = borrowings::with(['user', 'books'])
            ->where('status', 'borrowed')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function topBooks()
    {
        $data = borrowings::select('book_id', DB::raw('COUNT(*) as total'))
            ->with('books')
            ->groupBy('book_id')
            ->orderByDesc('total')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }
}