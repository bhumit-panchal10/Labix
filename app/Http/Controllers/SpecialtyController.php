<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Specialty;
use Illuminate\Support\Facades\DB;


class SpecialtyController extends Controller
{
    public function index()
    {
        $Specialty = Specialty::orderBy('id', 'desc')->paginate(10);
        return view('admin.Specialty.index', compact('Specialty'));
    }

    public function store(Request $request)
    {
        $data = $request->only(['name']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Specialty'), $imageName);
            $data['image'] = $imageName;
        }

        Specialty::create($data);

        return back()->with('success', 'Specialty Added Successfully');
    }

    public function edit($id)
    {
        $Specialty = Specialty::find($id);

        if (!$Specialty) {
            return response()->json([
                'status' => false,
                'message' => 'Specialty not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $Specialty
        ]);
    }

    public function update(Request $request)
    {
        $Specialty = Specialty::findOrFail($request->Specialtyid);

        $data = $request->only(['name']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Specialty'), $imageName);
            $data['image'] = $imageName;
        }

        $Specialty->update($data);

        return back()->with('success', 'Specialty Updated Successfully');
    }

    public function delete(Request $request)
    {
        $ids = explode(',', $request->ids);

        Specialty::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'Specialty deleted successfully.');
    }
}
