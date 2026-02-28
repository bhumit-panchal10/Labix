<?php

use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\FaqController;
use App\Http\Controllers\TestimonialController;

use App\Http\Controllers\SettingController;
use App\Http\Controllers\MetaDataController;
use App\Http\Controllers\BlogController;

use App\Http\Controllers\PackageMasterController;
use App\Http\Controllers\TestMasterController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\NewsLetterController;

use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\SymptomController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\ContactUsInquiryController;
use App\Http\Controllers\PackageInquiryController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\PackageDescriptionController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\YearController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::fallback(function () {
//     return view('errors.404'); // Make sure the view path matches your custom 404 page
// });

Route::get('login', fn() => redirect()->route('admin.login'))->name('login');

Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/login', [AdminLoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/admin-login', [AdminLoginController::class, 'adminLogin'])->name('admin.login.post');
    Route::get('/admin-logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
});
// Route::get('/login', function () {
//     return redirect()->route('login');
// });

// Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    return 'Cache is cleared';
});

// Profile Routes
Route::prefix('profile')->name('profile.')->middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'getProfile'])->name('detail');
    Route::get('/edit', [HomeController::class, 'EditProfile'])->name('EditProfile');
    Route::post('/update', [HomeController::class, 'updateProfile'])->name('update');
    Route::post('/change-password', [HomeController::class, 'changePassword'])->name('change-password');
});

Route::get('logout', [LoginController::class, 'logout'])->name('logout');

// Roles
Route::resource('roles', App\Http\Controllers\RolesController::class);

//Faq Master
Route::prefix('admin')->name('faq.')->middleware('auth')->group(function () {
    Route::get('/faq/index', [FaqController::class, 'index'])->name('index');
    Route::post('/faq/store', [FaqController::class, 'create'])->name('store');
    Route::get('/faq/edit/{id?}', [FaqController::class, 'editview'])->name('edit');
    Route::post('/faq/update', [FaqController::class, 'update'])->name('update');
    Route::delete('/faq/delete', [FaqController::class, 'delete'])->name('delete');
});

Route::prefix('admin')->name('Specialty.')->middleware('auth')->group(function () {
    Route::get('specialty', [SpecialtyController::class, 'index'])->name('index');
    Route::post('specialty/store', [SpecialtyController::class, 'store'])->name('store');
    Route::get('specialty/edit/{id}', [SpecialtyController::class, 'edit'])->name('edit');

    Route::post('specialty/update', [SpecialtyController::class, 'update'])->name('update');
    Route::delete('specialty/delete', [SpecialtyController::class, 'delete'])->name('delete');
});

Route::prefix('admin')->name('Risk.')->middleware('auth')->group(function () {
    Route::get('Risk', [RiskController::class, 'index'])->name('index');
    Route::post('Risk/store', [RiskController::class, 'store'])->name('store');
    Route::get('Risk/edit/{id}', [RiskController::class, 'edit'])->name('edit');

    Route::post('Risk/update', [RiskController::class, 'update'])->name('update');
    Route::delete('Risk/delete', [RiskController::class, 'delete'])->name('delete');
});

Route::prefix('admin')->name('NewsLetter.')->middleware('auth')->group(function () {
    Route::get('NewsLetter', [NewsLetterController::class, 'index'])->name('index');
    Route::post('NewsLetter/store', [NewsLetterController::class, 'store'])->name('store');
    Route::get('NewsLetter/edit/{id}', [NewsLetterController::class, 'edit'])->name('edit');

    Route::post('NewsLetter/update', [NewsLetterController::class, 'update'])->name('update');
    Route::delete('NewsLetter/delete', [NewsLetterController::class, 'delete'])->name('delete');
});

Route::prefix('admin')->name('Symptom.')->middleware('auth')->group(function () {
    Route::get('Symptom', [SymptomController::class, 'index'])->name('index');
    Route::post('Symptom/store', [SymptomController::class, 'store'])->name('store');
    Route::get('Symptom/edit/{id}', [SymptomController::class, 'edit'])->name('edit');

    Route::post('Symptom/update', [SymptomController::class, 'update'])->name('update');
    Route::delete('Symptom/delete', [SymptomController::class, 'delete'])->name('delete');
});

Route::prefix('admin')->name('Habit.')->middleware('auth')->group(function () {
    Route::get('Habit', [HabitController::class, 'index'])->name('index');
    Route::post('Habit/store', [HabitController::class, 'store'])->name('store');
    Route::get('Habit/edit/{id}', [HabitController::class, 'edit'])->name('edit');

    Route::post('Habit/update', [HabitController::class, 'update'])->name('update');
    Route::delete('Habit/delete', [HabitController::class, 'delete'])->name('delete');
});

Route::prefix('admin')->name('ContactUsInquiry.')->middleware('auth')->group(function () {
    Route::get('/ContactUsInquiry/index', [ContactUsInquiryController::class, 'index'])->name('index');
    Route::delete('ContactUsInquiry/delete', [ContactUsInquiryController::class, 'delete'])->name('delete');
    Route::get('ContactUsInquiry/export', [ContactUsInquiryController::class, 'export'])->name('export');
});

Route::prefix('admin')->name('PackageInquiry.')->middleware('auth')->group(function () {
    Route::get('/PackageInquiry/index', [PackageInquiryController::class, 'index'])->name('index');
    Route::delete('PackageInquiry/delete', [PackageInquiryController::class, 'delete'])->name('delete');
    Route::get('PackageInquiry/export', [PackageInquiryController::class, 'export'])->name('export');
});

//Sub Category Master
Route::get('sub-category', [SubCategoryController::class, 'index'])->name('SubCategory.index');
Route::post('sub-category-store', [SubCategoryController::class, 'store'])->name('SubCategory.store');
Route::get('sub-category-edit/{id}', [SubCategoryController::class, 'edit'])->name('SubCategory.edit');
Route::post('sub-category-update', [SubCategoryController::class, 'update'])->name('SubCategory.update');
Route::delete('sub-category-delete', [SubCategoryController::class, 'destroy'])->name('SubCategory.delete');

//Package Master
Route::prefix('admin')->name('PackageMaster.')->middleware('auth')->group(function () {
    Route::get('/PackageMaster/index', [PackageMasterController::class, 'index'])->name('index');
    Route::get('/PackageMaster/create', [PackageMasterController::class, 'createPage'])->name('create');

    Route::post('/PackageMaster/store', [PackageMasterController::class, 'create'])->name('store');
    Route::get('/PackageMaster/edit/{id?}', [PackageMasterController::class, 'editview'])->name('edit');
    Route::post('/PackageMaster/update', [PackageMasterController::class, 'update'])->name('update');
    Route::delete('/PackageMaster/delete', [PackageMasterController::class, 'delete'])->name('delete');
});

Route::get('/package-description/{id}', [PackageDescriptionController::class, 'create'])
    ->name('PackageDescription.create');

Route::post('/package-description/store', [PackageDescriptionController::class, 'store'])
    ->name('PackageDescription.store');

Route::get('/package-description/edit/{id}', [PackageDescriptionController::class, 'edit'])
    ->name('PackageDescription.edit');

Route::post('/package-description/update', [PackageDescriptionController::class, 'update'])
    ->name('PackageDescription.update');

//Test Master
Route::prefix('admin')->name('TestMaster.')->middleware('auth')->group(function () {
    Route::get('/TestMaster/index', [TestMasterController::class, 'index'])->name('index');
    Route::post('/TestMaster/store', [TestMasterController::class, 'create'])->name('store');
    Route::get('/TestMaster/edit/{id?}', [TestMasterController::class, 'editview'])->name('edit');
    Route::post('/TestMaster/update', [TestMasterController::class, 'update'])->name('update');
    Route::delete('/TestMaster/delete', [TestMasterController::class, 'delete'])->name('delete');
});

//Testimonial Master
Route::prefix('admin')->name('testimonial.')->middleware('auth')->group(function () {
    Route::get('/testimonial/index', [TestimonialController::class, 'index'])->name('index');
    Route::post('/testimonial/store', [TestimonialController::class, 'create'])->name('store');
    Route::get('/testimonial/edit/{id?}', [TestimonialController::class, 'editview'])->name('edit');
    Route::post('/testimonial/update', [TestimonialController::class, 'update'])->name('update');
    Route::delete('/testimonial/delete', [TestimonialController::class, 'delete'])->name('delete');
});

Route::prefix('admin')->name('metaData.')->middleware('auth')->group(function () {
    Route::get('/seo/index', [MetaDataController::class, 'index'])->name('index');
    Route::get('seo/{id}/edit', [MetaDataController::class, 'edit'])->name('edit');
    Route::put('seo/{id}', [MetaDataController::class, 'update'])->name('update');
});

Route::prefix('admin')->name('cms.')->middleware('auth')->group(function () {
    Route::get('/cms/index', [CmsController::class, 'index'])->name('index');
    Route::get('cms/{id}/edit', [CmsController::class, 'edit'])->name('edit');
    Route::put('cms/{id}', [CmsController::class, 'update'])->name('update');
});

//Setting
Route::prefix('admin')->name('setting.')->middleware('auth')->group(function () {
    Route::get('/setting/index', [SettingController::class, 'index'])->name('index');
    Route::post('/setting/store', [SettingController::class, 'create'])->name('store');
    Route::get('/setting/edit/{id?}', [SettingController::class, 'editview'])->name('edit');
    Route::post('/setting/update', [SettingController::class, 'update'])->name('update');
    Route::delete('/setting/delete', [SettingController::class, 'delete'])->name('delete');
});


//Blog Master
Route::prefix('admin')->name('blog.')->middleware('auth')->group(function () {
    Route::any('/blog/index', [BlogController::class, 'index'])->name('index');
    Route::get('/blog/create', [BlogController::class, 'createview'])->name('create');
    Route::post('/blog/store', [BlogController::class, 'store'])->name('store');
    Route::get('/blog/edit/{id?}', [BlogController::class, 'editview'])->name('edit');
    Route::post('/blog/update/{id?}', [BlogController::class, 'update'])->name('update');
    Route::delete('/blog/delete', [BlogController::class, 'delete'])->name('delete');
});

//Testimonial Master
Route::prefix('admin')->name('testimonial.')->middleware('auth')->group(function () {
    Route::get('/testimonial/index', [TestimonialController::class, 'index'])->name('index');
    Route::get('/testimonial/create', [TestimonialController::class, 'create'])->name('create');
    Route::post('/testimonial/store', [TestimonialController::class, 'store'])->name('store');
    Route::get('/testimonial/edit/{id?}', [TestimonialController::class, 'editview'])->name('edit');
    Route::post('/testimonial/update', [TestimonialController::class, 'update'])->name('update');
    Route::delete('/testimonial/delete', [TestimonialController::class, 'delete'])->name('delete');
});
