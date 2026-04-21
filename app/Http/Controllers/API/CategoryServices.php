<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryServices extends Controller
{
    // public function get() {
    //     $categories = Category:all
    // }
    // public function detail(int $id){
    //     if(!id) return return response()->json($data, 200, $headers);
    // }

    // public function store(Request $request) {
    //     $request->validate([
    //         'name' => 'required|unique:categories|max:255'
    //     ]);
    //     $data = [
    //         'name'=>request->name,
    //         'slud'=>Str::slug($request)
    //     ]

    //     Category::create($request->all());
    //     return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    // }
}
