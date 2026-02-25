<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PackageInquiry;
use Illuminate\Support\Facades\DB;
use App\Exports\PackageInquiryExport;
use Maatwebsite\Excel\Facades\Excel;

class PackageInquiryController extends Controller
{
    public function index()
    {
        $PackageInquiry = PackageInquiry::orderBy('id', 'desc')->paginate(10);
        return view('admin.PackageInquiry.index', compact('PackageInquiry'));
    }

    public function delete(Request $request)
    {

        $ids = explode(',', $request->ids);

        PackageInquiry::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'PackageInquiry Inquiry deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new PackageInquiryExport, 'package_inquiry.xlsx');
    }
}
