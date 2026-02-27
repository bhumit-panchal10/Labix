<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\PushNotificationController;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Inquiry;
use App\Models\Testimonial;
use App\Models\TestMaster;
use App\Models\PackageMaster;
use App\Models\Specialty;
use App\Models\Habit;
use App\Models\Symptom;
use App\Models\Risk;
use App\Models\ContactUsInquiry;
use App\Models\PackageInquiry;
use App\Models\NewsLetters;

use Google\Service\Monitoring\Custom;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\BaseURL;

class FrontController extends Controller
{

    public function packageTestlist(Request $request)
    {
        try {

            $PackageMaster = PackageMaster::orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id'    => $item->id,
                    'name'  => $item->name,
                    'slugname'  => $item->slugname,

                ];
            });

            $TestMaster = TestMaster::orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id'    => $item->id,
                    'name'  => $item->name,
                ];
            });

            return response()->json([
                'message' => 'Data fetched successfully...',
                'success' => true,
                'data' => [
                    'Package' => $PackageMaster,
                    'Test'      => $TestMaster
                ]
            ], 200);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function RightHealthpackagelist(Request $request)
    {
        try {

            $specialties = Specialty::orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id'    => $item->id,
                    'name'  => $item->name,
                    'image' => $item->image ? asset('uploads/Specialty/' . $item->image) : null,
                ];
            });

            $habits = Habit::orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id'    => $item->id,
                    'name'  => $item->name,
                    'image' => $item->image ? asset('uploads/Habit/' . $item->image) : null,
                ];
            });

            $symptoms = Symptom::orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id'    => $item->id,
                    'name'  => $item->name,
                    'image' => $item->image ? asset('uploads/Symptom/' . $item->image) : null,
                ];
            });

            $risks = Risk::orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id'    => $item->id,
                    'name'  => $item->name,
                    'image' => $item->image ? asset('uploads/Risk/' . $item->image) : null,
                ];
            });

            return response()->json([
                'message' => 'Data fetched successfully...',
                'success' => true,
                'data' => [
                    'specialties' => $specialties,
                    'habits'      => $habits,
                    'symptoms'    => $symptoms,
                    'risks'       => $risks,
                ]
            ], 200);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function ContactUs_inquiry(Request $request)
    {

        try {
            $request->validate([
                'name' => 'required',
                'mobile' => 'required|digits:10',
                'department' => 'required',
                'email' => 'required',
                'message' => 'nullable',
            ]);
            $Customerdata = [
                'name' => $request->name,
                'mobile' => $request->mobile,
                'department' => $request->department,
                'email' => $request->email,
                'message' => $request->message ?? '',
                'created_at' => now(),
            ];

            $ContactUsInquiry = ContactUsInquiry::create($Customerdata);
            $sendEmailDetails = DB::table('sendemaildetails')->where(['id' => 4])->first();
            if (!$sendEmailDetails) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email configuration not found.'
                ], 404);
            }
            $msg = [
                'FromMail' => $sendEmailDetails->strFromMail,
                'Title' => $sendEmailDetails->strTitle,
                'ToEmail' => 'ai.dev.laravel10@gmail.com',
                'Subject' => $sendEmailDetails->strSubject ?? '',
            ];
            $data = [
                'name' => $request->name,
                'mobile' => $request->mobile,
                'department' => $request->department,
                'email' => $request->email,
                'message' => $request->message ?? '',
            ];
            Mail::send('emails.contactusmail', ['data' => $data], function ($message) use ($msg) {
                $message->from($msg['FromMail'], $msg['Title']);
                $message->to($msg['ToEmail'])->subject($msg['Subject']);
            });
            Mail::send('emails.patient_thankyou', ['data' => $data], function ($message) use ($data, $sendEmailDetails) {
                $message->from($sendEmailDetails->strFromMail, $sendEmailDetails->strTitle);
                $message->to($data['email'])->subject('Thank You For Contacting Us');
            });
            DB::commit();
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Inquiry Add Successfully.',
                ],
                200,
            );
        } catch (ValidationException $e) {
            DB::rollBack();
            // Format validation errors as a single string
            $errorMessage = implode(', ', Arr::flatten($e->errors()));

            return response()->json(
                [
                    'success' => false,
                    'message' => $errorMessage,
                ],
                422,
            );
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(
                [
                    'success' => false,
                    'error' => $th->getMessage(),
                ],
                500,
            );
        }
    }

    public function Package_Test_inquiry(Request $request)
    {

        try {
            $request->validate([
                'name' => 'required',
                'address' => 'required',
                'whatsapp_no' => 'required',
                'email' => 'required',
                'query' => 'nullable',
                'type' => 'nullable',
            ]);
            $PackageTestdata = [
                'name' => $request->input('name'),
                'address' => $request->input('address'),
                'whatsapp' => $request->input('whatsapp_no'),
                'email' => $request->input('email'),
                'query' => $request->input('query'),
                'type' => $request->input('type') ?? '',
                'created_at' => now(),
            ];
            $PackageInquiry = PackageInquiry::create($PackageTestdata);
            $sendEmailDetails = DB::table('sendemaildetails')->where(['id' => 4])->first();
            if (!$sendEmailDetails) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email configuration not found.'
                ], 404);
            }
            $msg = [
                'FromMail' => $sendEmailDetails->strFromMail,
                'Title' => $sendEmailDetails->strTitle,
                'ToEmail' => 'ai.dev.laravel10@gmail.com',
                'Subject' => $sendEmailDetails->strSubject ?? '',
            ];
            $data = [
                'name' => $request->input('name'),
                'address' => $request->input('address'),
                'whatsapp' => $request->input('whatsapp_no'),
                'email' => $request->input('email'),
                'query' => $request->input('query'),
                'type' => $request->input('type') ?? '',
            ];
            Mail::send('emails.PackageTestInquirymail', ['data' => $data], function ($message) use ($msg) {
                $message->from($msg['FromMail'], $msg['Title']);
                $message->to($msg['ToEmail'])->subject($msg['Subject']);
            });
            Mail::send('emails.Packagepatient_thankyou', ['data' => $data], function ($message) use ($data, $sendEmailDetails) {
                $message->from($sendEmailDetails->strFromMail, $sendEmailDetails->strTitle);
                $message->to($data['email'])->subject('Thank You For Contacting Us');
            });
            DB::commit();
            return response()->json(
                [
                    'success' => true,
                    'message' => 'Inquiry Add Successfully.',
                ],
                200,
            );
        } catch (ValidationException $e) {
            DB::rollBack();
            // Format validation errors as a single string
            $errorMessage = implode(', ', Arr::flatten($e->errors()));

            return response()->json(
                [
                    'success' => false,
                    'message' => $errorMessage,
                ],
                422,
            );
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(
                [
                    'success' => false,
                    'error' => $th->getMessage(),
                ],
                500,
            );
        }
    }

    public function faqlist(Request $request)
    {
        try {
            $Faqs = Faq::orderby('faqid', 'desc')->get();
            $data = [];
            foreach ($Faqs as $Faq) {
                $data[]  = array(
                    "faqid" => $Faq->faqid,
                    "question" => $Faq->question,
                    "answer" => $Faq->answer,
                );
            }

            return response()->json([
                'message' => 'successfully Faqs fetched...',
                'success' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            // If there's an error, rollback any database transactions and return an error response.
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function testimoniallist(Request $request)
    {
        try {
            $Testimonial = Testimonial::orderby('id', 'desc')->get();
            $data = [];
            foreach ($Testimonial as $Test) {
                $data[]  = array(
                    "id" => $Test->id,
                    "name" => $Test->name,
                    "designation" => $Test->designation,
                    "city" => $Test->city,
                    "Title" => $Test->title,
                    "photo" => asset('uploads/testimonial/' . $Test->photo)
                );
            }

            return response()->json([
                'message' => 'successfully Testimonial fetched...',
                'success' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function Newseventlist(Request $request)
    {
        try {
            $NewsLetters = NewsLetters::orderby('id', 'desc')->get();
            $data = [];
            foreach ($NewsLetters as $News) {
                $data[]  = array(
                    "id" => $News->id,
                    "date" => $News->date,
                    "Title" => $News->title,
                    "image" => asset('uploads/NewsLetters/' . $News->image)
                );
            }

            return response()->json([
                'message' => 'successfully News Events fetched...',
                'success' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function testlist(Request $request)
    {
        try {

            $TestMaster = TestMaster::orderby('id', 'desc')->get();
            $data = [];
            foreach ($TestMaster as $Test) {
                $data[]  = array(
                    "id" => $Test->id,
                    "name" => $Test->name,
                    "title" => $Test->title,
                    "amount" => $Test->amount

                );
            }

            return response()->json([
                'message' => 'successfully Test fetched...',
                'success' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function packagelist(Request $request)
    {
        try {
            $package = PackageMaster::orderBy('id', 'desc')->get();
            $data = [];
            foreach ($package as $pack) {
                $data[]  = array(
                    "id" => $pack->id,
                    "name" => $pack->name,
                    "title" => $pack->title,
                    "rate" => $pack->rate,
                    "slugname" => $pack->slugname,
                    "description" => $pack->description,
                    "image" => asset('uploads/Package/' . $pack->image)
                );
            }
            return response()->json([
                'message' => 'successfully package fetched...',
                'success' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            // If there's an error, rollback any database transactions and return an error response.
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
    public function blogs(Request $request)
    {
        try {
            $request->validate([
                'flag' => 'nullable',
            ]);
            if ($request->flag) {
                $blogs = Blog::orderBy('blogId', 'desc')->take(3)->get();
            } else {

                $blogs = Blog::orderBy('blogId', 'desc')->get();
            }

            $data = [];
            foreach ($blogs as $ourTeam) {
                $data[]  = array(
                    "blogId" => $ourTeam->blogId,
                    "blogTitle" => $ourTeam->strTitle,
                    "slugname" => $ourTeam->strSlug,
                    "blogDescription" => $ourTeam->strDescription,
                    "date" => $ourTeam->date,
                    "blogImage" => asset('uploads/Blog/' . $ourTeam->strPhoto)
                );
            }


            return response()->json([
                'message' => 'successfully blogs fetched...',
                'success' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            // If there's an error, rollback any database transactions and return an error response.
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function blog_details(Request $request)
    {
        try {

            $request->validate(
                [
                    'slugname' => 'required'
                ]
            );

            $blog = Blog::where(['isDelete' => 0, 'iStatus' => 1, 'strSlug' => $request->slugname])->first();

            $data = array(
                "blogId" => $blog->blogId,
                "blogTitle" => $blog->strTitle,
                "slugname" => $blog->strSlug,
                "blogDescription" => $blog->strDescription,
                "date" => $blog->date,
                "metaTitle" => $blog->metaTitle,
                "metaKeyword" => $blog->metaKeyword,
                "metaDescription" => $blog->metaDescription,
                "head" => $blog->head,
                "body" => $blog->body,
                "blogImage" => asset('uploads/Blog/' . $blog->strPhoto)
            );

            return response()->json([
                'message' => 'successfully blog detail fetched...',
                'success' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            // If there's an error, rollback any database transactions and return an error response.
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
}
