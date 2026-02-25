<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subcategories = SubCategory::with('category')
            ->orderBy('id', 'desc')
            ->paginate(10);

        $categories = Category::orderBy('name')->get();

        return view('admin.Subcategory.index', compact('subcategories', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->only(['category_id']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/subcategory'), $imageName);
            $data['image'] = $imageName;
        }

        SubCategory::create($data);

        return back()->with('success', 'Sub Category Added Successfully');
    }

    public function edit($id)
    {
        $subcategory = SubCategory::find($id);

        if (!$subcategory) {
            return response()->json([
                'status' => false,
                'message' => 'Sub Category not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $subcategory
        ]);
    }

    public function update(Request $request)
    {
        $subcategory = SubCategory::findOrFail($request->subcategoryid);

        $data = $request->only(['category_id']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/subcategory'), $imageName);
            $data['image'] = $imageName;
        }

        $subcategory->update($data);

        return back()->with('success', 'Sub Category Updated Successfully');
    }

    public function destroy(Request $request)
    {
        DB::table('sub_category')
            ->where('id', $request->subcategoryid)
            ->delete();

        return back()->with('success', 'Sub Category Deleted Successfully');
    }
}
