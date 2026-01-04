<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $posts = $category->posts()
            ->with('category')
            ->where('status', 'published')
            ->latest()
            ->paginate(9);

        return view('categories.show', compact('category', 'posts'));
    }
}
