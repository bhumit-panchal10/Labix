<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CmsMaster;
use Illuminate\Support\Facades\DB;

class CmsController extends Controller
{
    public function index()
    {

        $data = CmsMaster::get();
        return view('admin.cms.index', compact('data'));
    }

    public function edit($id)
    {

        $data = CmsMaster::whereId($id)->get();

        return view('admin.cms.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $updateData = array(
            'strTitle' => $request->strTitle,
            'strDescription' => $request->strDescription,
        );
        CmsMaster::whereId($id)->update($updateData);
        $data = CmsMaster::whereId($id)->get();

        return redirect()->route('cms.index')->with('success', 'Data Updated Successfully');
    }
}
