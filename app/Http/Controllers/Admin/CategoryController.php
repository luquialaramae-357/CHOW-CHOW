<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Helpers\LogHelper;
use App\Models\ActivityLog;
use App\Models\Admin;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload image
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/categories'), $imageName);

        // ✅ Create category and save in DB
        $category = Category::create([
            'title' => $request->title,
            'image' => $imageName,
        ]);

        // ✅ Double-check the category was created
        if ($category) {
            ActivityLog::create([
                'user_type'   => 'admin',
                'user_id'     => session('adm_id'),
                'action'      => 'Added Category',
                'description' => 'Admin added a new category named "' . $category->title . '".',
                'ip_address'  => request()->ip(),
            ]);
        }

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category created successfully.');
    }


    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
{
    $oldTitle = $category->title;
    $oldImage = $category->image;

    $request->validate([
        'title' => 'required|string|max:255|unique:categories,title,' . $category->c_id . ',c_id',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    $category->title = $request->title;

    $imageChanged = false;

    // ✅ Handle new image upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/categories'), $filename);
        $category->image = $filename;

        $imageChanged = true;

        // Delete old image if it exists
        if ($oldImage && file_exists(public_path('uploads/categories/' . $oldImage))) {
            unlink(public_path('uploads/categories/' . $oldImage));
        }
    }

    $category->save();

    // ✅ Get admin info
    $adminId = session('adm_id');
    $ipAddress = request()->ip();

    // ✅ Build log message
    if ($oldTitle !== $category->title && $imageChanged) {
        $description = "Admin updated category name from '{$oldTitle}' to '{$category->title}' and changed the image.";
    } elseif ($oldTitle !== $category->title) {
        $description = "Admin renamed category from '{$oldTitle}' to '{$category->title}'.";
    } elseif ($imageChanged) {
        $description = "Admin updated the image of category '{$category->title}'.";
    } else {
        $description = "Admin updated category '{$category->title}' without changing the image or title.";
    }

    // ✅ Log it
    ActivityLog::create([
        'user_type'   => 'admin',
        'user_id'     => $adminId,
        'action'      => 'Update Category',
        'description' => $description,
        'ip_address'  => $ipAddress,
    ]);

    return redirect()->route('admin.categories.index')
                     ->with('success', 'Category updated successfully!');
}


    public function destroy(Category $category)
    {

        // ✅ Define title before deleting
        $categoryTitle = $category->title;
        if ($category->image && File::exists(public_path('uploads/categories/'.$category->image))) {
            File::delete(public_path('uploads/categories/'.$category->image));
        }

        $category->delete();

        // ✅ Log delete action
        ActivityLog::create([
            'user_type'   => 'admin',
            'user_id'     => session('adm_id'),
            'action'      => 'Deleted Category',
            'description' => 'Admin deleted the category "' . $categoryTitle . '".',
            'ip_address'  => request()->ip(),
        ]);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category deleted successfully!');
    }
}

