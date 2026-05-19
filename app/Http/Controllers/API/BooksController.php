<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Books;

class BooksController extends Controller
{
    public function index()
    {
        $books=Books::with('categories')->get();
        return response()->json([
            'status'=>'success',
            'data'=>$books,
        ]);
    }
     public function show($id)
    {
        $books = Books::with('categories')->find($id);

        if (!$books) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $books
        ]);
    }
     public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required',
            'category_id' => 'required',
            'stock' => 'required'
        ]);

        $books = Books::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Book added',
            'data' => $books
        ]);
    }
     public function update(Request $request, $id)
    {
        $books = Books::find($id);

        if (!$books) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found'
            ], 404);
        }

        $books->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Book updated',
            'data' => $books
        ]);
    }
     public function destroy($id)
    {
         $books = Books::find($id);

        if (!$books) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found'
            ], 404);
        }

        $books->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Book deleted'
        ]);
    }
}
