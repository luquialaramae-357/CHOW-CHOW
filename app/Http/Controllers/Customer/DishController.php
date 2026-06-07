<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Dish;

class DishController extends Controller
{
    public function index(Request $request)
    {
        $query = Dish::query();

        // Search by name
        if ($request->filled('search')) {
            $query->where('title', 'LIKE', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by price range
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        }

        $dishes = $query->paginate(12); // paginated
        $categories = Category::all();

        return view('customer.dishes.index', compact('dishes', 'categories'));
    }

    // NEW METHOD
    public function show($id)
    {
        $dish = Dish::findOrFail($id);
        return view('customer.dishes.show', compact('dish'));
    }
}
