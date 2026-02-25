<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestMaster;
use App\Models\Specialty;
use App\Models\Habit;
use App\Models\Symptom;
use App\Models\Risk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TestMasterController extends Controller
{
    public function index(Request $request)
    {
        $TestMaster = TestMaster::orderBy('id', 'desc')->paginate(10);
        $Specialty =  Specialty::get();
        $Habit =  Habit::get();
        $Symptom =  Symptom::get();
        $Risk =  Risk::get();
        return view('admin.TestMaster.index', compact('TestMaster', 'Specialty', 'Habit', 'Symptom', 'Risk'));
    }

    public function create(Request $request)
    {

        $Data = array(
            'name' => $request->name,
            'title' => $request->title,
            'amount' => $request->amount,
            'Specialty_id'  => json_encode($request->specialty),
            'Habit_id'      => json_encode($request->Habit),
            'Symptom_id'    => json_encode($request->Symptom),
            'Risk_id'       => json_encode($request->Risk),
            'created_at' => date('Y-m-d H:i:s')
        );
        DB::table('Test_master')->insert($Data);

        return back()->with('success', 'Test Created Successfully.');
    }

    public function editview(Request $request, $id)
    {
        $data = TestMaster::where(['id' => $id])->first();
        $data->Specialty_id = json_decode($data->Specialty_id);
        $data->Habit_id     = json_decode($data->Habit_id);
        $data->Symptom_id   = json_decode($data->Symptom_id);
        $data->Risk_id      = json_decode($data->Risk_id);
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $updateData = [
            'name' => $request->name,
            'title' => $request->title,
            'amount' => $request->amount,
            'Specialty_id'  => json_encode($request->specialty),
            'Habit_id'      => json_encode($request->Habit),
            'Symptom_id'    => json_encode($request->Symptom),
            'Risk_id'       => json_encode($request->Risk),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        DB::table('Test_master')
            ->where('id', $request->testid)
            ->update($updateData);

        return back()->with('success', 'Test Updated Successfully.');
    }

    public function delete(Request $request)
    {
        DB::table('Test_master')->where(['id' => $request->testid])->delete();
        return back()->with('success', 'Test Deleted Successfully!.');
    }
}
