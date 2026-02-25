<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Symptom;
use Illuminate\Support\Facades\DB;


class SymptomController extends Controller
{
    public function index()
    {
        $Symptom = Symptom::orderBy('id', 'desc')->paginate(10);
        return view('admin.Symptom.index', compact('Symptom'));
    }

    public function store(Request $request)
    {
        $data = $request->only(['name']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Symptom'), $imageName);
            $data['image'] = $imageName;
        }

        Symptom::create($data);

        return back()->with('success', 'Symptom Added Successfully');
    }

    public function edit($id)
    {
        $Symptom = Symptom::find($id);

        if (!$Symptom) {
            return response()->json([
                'status' => false,
                'message' => 'Symptom not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $Symptom
        ]);
    }

    public function update(Request $request)
    {
        $Symptom = Symptom::findOrFail($request->Symptomid);

        $data = $request->only(['name']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Symptom'), $imageName);
            $data['image'] = $imageName;
        }

        $Symptom->update($data);

        return back()->with('success', 'Symptom Updated Successfully');
    }

    public function delete(Request $request)
    {
        $ids = explode(',', $request->ids);

        Symptom::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'Symptom deleted successfully.');
    }
}
