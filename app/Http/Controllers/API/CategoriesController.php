<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categories;

class CategoriesController extends Controller
{
    public function index()
    {
        return response()->json([
            'status'=>'success',
            'data'=>Categories::all()
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $categories = Categories::create([
            'name' => $request->name
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Category added',
            'data' => $categories
        ]);
    }
}
