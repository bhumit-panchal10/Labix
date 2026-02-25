<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Habit;
use Illuminate\Support\Facades\DB;


class HabitController extends Controller
{
    public function index()
    {
        $Habit = Habit::orderBy('id', 'desc')->paginate(10);
        return view('admin.Habit.index', compact('Habit'));
    }

    public function store(Request $request)
    {
        $data = $request->only(['name']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Habit'), $imageName);
            $data['image'] = $imageName;
        }

        Habit::create($data);

        return back()->with('success', 'Habit Added Successfully');
    }

    public function edit($id)
    {
        $Habit = Habit::find($id);

        if (!$Habit) {
            return response()->json([
                'status' => false,
                'message' => 'Habit not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $Habit
        ]);
    }

    public function update(Request $request)
    {
        $Habit = Habit::findOrFail($request->Habitid);

        $data = $request->only(['name']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Habit'), $imageName);
            $data['image'] = $imageName;
        }

        $Habit->update($data);

        return back()->with('success', 'Habit Updated Successfully');
    }

    public function delete(Request $request)
    {
        $ids = explode(',', $request->ids);

        Habit::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'Habit deleted successfully.');
    }
}
