<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PackageDescription;
use App\Models\PackageMaster;

class PackageDescriptionController extends Controller
{
    public function create($id)
    {
        $package = PackageMaster::findOrFail($id);
        $description = PackageDescription::where('Package_id', $id)->first();

        return view('admin.PackageDescription.form', compact('package', 'description'));
    }

    public function store(Request $request)
    {
        PackageDescription::updateOrCreate(
            ['Package_id' => $request->Package_id],
            [
                'Who_should_consider_it' => $request->Who_should_consider_it,
                'What_it_helps_with' => $request->What_it_helps_with,
                'How_often_to_repeat' => $request->How_often_to_repeat,
            ]
        );

        return redirect()->route('PackageMaster.index')
            ->with('success', 'Package Description Saved Successfully');
    }
}
