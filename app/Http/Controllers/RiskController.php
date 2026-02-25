<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Risk;
use Illuminate\Support\Facades\DB;


class RiskController extends Controller
{
    public function index()
    {
        $Risk = Risk::orderBy('id', 'desc')->paginate(10);
        return view('admin.Risk.index', compact('Risk'));
    }

    public function store(Request $request)
    {
        $data = $request->only(['name']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Risk'), $imageName);
            $data['image'] = $imageName;
        }

        Risk::create($data);

        return back()->with('success', 'Risk Added Successfully');
    }

    public function edit($id)
    {
        $Risk = Risk::find($id);

        if (!$Risk) {
            return response()->json([
                'status' => false,
                'message' => 'Risk not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $Risk
        ]);
    }

    public function update(Request $request)
    {
        $Risk = Risk::findOrFail($request->Riskid);

        $data = $request->only(['name']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Risk'), $imageName);
            $data['image'] = $imageName;
        }

        $Risk->update($data);

        return back()->with('success', 'Risk Updated Successfully');
    }

    public function delete(Request $request)
    {
        $ids = explode(',', $request->ids);

        Risk::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'Risk deleted successfully.');
    }
}
