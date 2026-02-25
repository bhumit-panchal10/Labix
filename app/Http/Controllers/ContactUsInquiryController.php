<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactUsInquiry;
use Illuminate\Support\Facades\DB;
use App\Exports\ContactUsInquiryExport;
use Maatwebsite\Excel\Facades\Excel;

class ContactUsInquiryController extends Controller
{
    public function index()
    {
        $ContactUsInquiry = ContactUsInquiry::orderBy('id', 'desc')->paginate(10);
        return view('admin.ContactUsInquiry.index', compact('ContactUsInquiry'));
    }

    public function delete(Request $request)
    {

        $ids = explode(',', $request->ids);

        ContactUsInquiry::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'Contact Us Inquiry deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new ContactUsInquiryExport, 'contact_us_inquiry.xlsx');
    }
}
