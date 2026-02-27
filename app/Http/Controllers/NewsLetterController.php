<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsLetters;
use Illuminate\Support\Facades\DB;

class NewsLetterController extends Controller
{
    public function index()
    {
        $NewsLetters = NewsLetters::orderBy('id', 'desc')->paginate(10);
        return view('admin.NewsLetters.index', compact('NewsLetters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        $data = $request->only(['title', 'date']);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/NewsLetters'), $imageName);
            $data['image'] = $imageName;
        }

        NewsLetters::create($data);

        return back()->with('success', 'NewsLetters Added Successfully');
    }

    public function edit($id)
    {
        $NewsLetters = NewsLetters::find($id);

        if (!$NewsLetters) {
            return response()->json([
                'status' => false,
                'message' => 'NewsLetters not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $NewsLetters
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'date'  => 'required|date',
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        $NewsLetters = NewsLetters::findOrFail($request->NewsLetterid);

        $data = $request->only(['date', 'title']);


        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/NewsLetters'), $imageName);
            $data['image'] = $imageName;
        }

        $NewsLetters->update($data);

        return back()->with('success', 'NewsLetters Updated Successfully');
    }

    public function delete(Request $request)
    {
        $ids = explode(',', $request->ids);

        NewsLetters::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'NewsLetters deleted successfully.');
    }
}
