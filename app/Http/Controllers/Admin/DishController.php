<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\File;

class DishController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('admin.dishes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'slogan' => 'nullable|string|max:500',
            'price'  => 'required|numeric|min:0',
            'img'    => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'c_id'   => 'required|exists:categories,c_id',
        ], [
            'c_id.required' => 'Please select a category.',
            'c_id.exists'   => 'Selected category does not exist.',
        ]);

        $imageName = null;
        if ($request->hasFile('img')) {
            $imageName = uniqid().'.'.$request->img->extension();
            $request->img->move(public_path('uploads/dishes'), $imageName);
        }

        // ✅ Create the dish first
        $dish = Dish::create([
            'title'  => $validated['title'],
            'slogan' => $validated['slogan'] ?? null,
            'price'  => $validated['price'],
            'img'    => $imageName,
            'c_id'   => $validated['c_id'],
        ]);

        // ✅ Log dish creation
        ActivityLog::create([
            'user_type'   => 'admin',
            'user_id'     => session('adm_id'),
            'action'      => 'Added Dish',
            'description' => 'Admin added a new dish "' . $dish->title . '" under category "' . $dish->category->title . '".',
            'ip_address'  => request()->ip(),
        ]);

        return redirect()->route('admin.dishes.create')->with('success', 'Dish added successfully!');
    }

    public function index()
    {
        $dishes = Dish::with('category')->orderBy('d_id', 'desc')->get();
        return view('admin.dishes.index', compact('dishes'));
    }

    public function edit($id)
    {
        $dish = Dish::findOrFail($id);
        $categories = Category::all();

        return view('admin.dishes.edit', compact('dish', 'categories'));
    }

    public function update(Request $request, $id)
{
    $dish = Dish::findOrFail($id);

    $validated = $request->validate([
        'title'  => 'required|string|max:255',
        'slogan' => 'nullable|string|max:500',
        'price'  => 'required|numeric|min:0',
        'img'    => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'c_id'   => 'required|exists:categories,c_id',
    ]);

    $oldTitle     = $dish->title;
    $oldSlogan    = $dish->slogan;
    $oldPrice     = $dish->price;
    $oldImg       = $dish->img;
    $oldCategory  = $dish->category ? $dish->category->title : 'Uncategorized';

    // Apply updates
    $dish->title  = $validated['title'];
    $dish->slogan = $validated['slogan'] ?? null;
    $dish->price  = $validated['price'];
    $dish->c_id   = $validated['c_id'];

    $changedFields = [];

    if ($oldTitle !== $dish->title) {
        $changedFields[] = "title from \"$oldTitle\" to \"{$dish->title}\"";
    }
    if ($oldSlogan !== $dish->slogan) {
        $changedFields[] = "slogan from \"$oldSlogan\" to \"{$dish->slogan}\"";
    }
    if ($oldPrice != $dish->price) {
        $changedFields[] = "price from ₱{$oldPrice} to ₱{$dish->price}\"";
    }

    // Detect category change
    if ($validated['c_id'] != $dish->getOriginal('c_id')) {
        $newCategory = \App\Models\Category::find($validated['c_id'])->title ?? 'Unknown';
        $changedFields[] = "category from \"$oldCategory\" to \"$newCategory\"";
    }

    // image upload
    $imageChanged = false;
    if ($request->hasFile('img')) {
        if ($dish->img && file_exists(public_path('uploads/dishes/'.$dish->img))) {
            unlink(public_path('uploads/dishes/'.$dish->img));
        }

        $imageName = uniqid().'.'.$request->img->extension();
        $request->img->move(public_path('uploads/dishes'), $imageName);
        $dish->img = $imageName;
        $imageChanged = true;
    }

    $dish->save();

    // activity log
    if (!empty($changedFields) || $imageChanged) {
        $logMessage = "Admin updated dish \"{$oldTitle}\"";
        if (!empty($changedFields)) {
            $logMessage .= ' (' . implode(', ', $changedFields) . ')';
        }
        if ($imageChanged) {
            $logMessage .= ' and changed image';
        }

        ActivityLog::create([
            'user_type'   => 'admin',
            'user_id'     => session('adm_id'),
            'action'      => 'Updated Dish',
            'description' => $logMessage,
            'ip_address'  => request()->ip(),
        ]);
    }

    return redirect()->route('admin.dishes.index')->with('success', 'Dish updated successfully!');
}


    public function destroy($id)
    {
        $dish = Dish::findOrFail($id);
        $dishTitle = $dish->title;

        if ($dish->img && file_exists(public_path('uploads/dishes/'.$dish->img))) {
            unlink(public_path('uploads/dishes/'.$dish->img));
        }

        $dish->delete();

        // ✅ Log deletion
        ActivityLog::create([
            'user_type'   => 'admin',
            'user_id'     => session('adm_id'),
            'action'      => 'Deleted Dish',
            'description' => 'Admin deleted dish "' . $dishTitle . '".',
            'ip_address'  => request()->ip(),
        ]);

        return redirect()->route('admin.dishes.index')->with('success', 'Dish deleted successfully!');
    }
}
