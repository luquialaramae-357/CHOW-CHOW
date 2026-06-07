<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Dish;

class CategoryController extends Controller
{
    // Show all categories
    public function index()
    {
        $categories = Category::all();
        return view('customer.categories.index', compact('categories'));
    }

    // Show dishes under a category
    public function show($id)
    {
        $category = Category::findOrFail($id);
        $dishes = Dish::where('c_id', $id)->get();
        return view('customer.categories.show', compact('category', 'dishes'));
    }
}
