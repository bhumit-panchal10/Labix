<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PackageMaster;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PackageMasterController extends Controller
{
    public function index(Request $request)
    {
        $PackageMaster = PackageMaster::orderBy('id', 'desc')->paginate(10);

        return view('admin.PackageMaster.index', compact('PackageMaster'));
    }

    public function createPage()
    {
        $tests = DB::table('Test_master')->get();
        return view('admin.PackageMaster.add', compact('tests'));
    }

    public function create(Request $request)
    {
        $img = "";
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Package'), $imageName);
            $img = $imageName;
        }
        $id = DB::table('Package_master')->insertGetId([
            'name' => $request->name,
            'title' => $request->title,
            'rate' => $request->rate,
            'description' => $request->description,
            'Preparation' => $request->Preparation,
            'turnaround_time' => $request->TurnaroundTime,
            'meta_title' => $request->metaTitle,
            'meta_keyword' => $request->metaKeyword,
            'meta_desc' => $request->metaDescription,
            'head' => $request->head,
            'body' => $request->body,
            'slugname' => Str::slug($request->name),
            'image' => $img,
            'created_at' => now()
        ]);

        // Multiple test save (comma separated)
        if ($request->tests) {
            DB::table('package_tests')->insert([
                'package_id' => $id,
                'test_ids' => implode(',', $request->tests),
                'created_at' => now()
            ]);
        }

        return redirect()->route('PackageMaster.index')->with('success', 'Package Created Successfully');
    }


    public function editview($id)
    {
        $package = PackageMaster::find($id);
        $tests = DB::table('Test_master')->get();
        $selectedTests = DB::table('package_tests')
            ->where('package_id', $id)
            ->value('test_ids');

        $selectedTests = $selectedTests ? explode(',', $selectedTests) : [];

        return view('admin.PackageMaster.edit', compact('package', 'tests', 'selectedTests'));
    }

    public function update(Request $request)
    {

        $updateData = [
            'name' => $request->name,
            'title' => $request->title,
            'rate' => $request->rate,
            'meta_title' => $request->metaTitle,
            'meta_keyword' => $request->metaKeyword,
            'meta_desc' => $request->metaDescription,
            'head' => $request->head,
            'body' => $request->body,
            'slugname' => Str::slug($request->name),
            'description' => $request->description,
            'Preparation' => $request->Preparation,
            'TurnaroundTime' => $request->TurnaroundTime,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Only if new image uploaded
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(FolderPath('/uploads/Package'), $imageName);

            $updateData['image'] = $imageName;
        }

        DB::table('Package_master')
            ->where('id', $request->packageid)
            ->update($updateData);

        DB::table('package_tests')->updateOrInsert(
            ['package_id' => $request->packageid],
            ['test_ids' => implode(',', $request->tests ?? [])]
        );

        return redirect()->route('PackageMaster.index')
            ->with('success', 'Package Updated Successfully');
    }


    public function delete(Request $request)
    {
        DB::table('Package_master')->where(['id' => $request->Packageid])->delete();
        return back()->with('success', 'Faq Deleted Successfully!.');
    }
}
