<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2|max:50'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Kategorija pridėta!');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategorija ištrinta!');
    }
}
