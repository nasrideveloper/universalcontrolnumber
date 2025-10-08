<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\PdfController;  
use App\Http\Controllers\UniversalControlNumberController;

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

Route::prefix('help')->group(function () {
    Route::get('/', 'SupportController@index');
    Route::get('/{pg?}/{tag?}/{id?}', 'SupportController@show');
});

Route::get('/get-schools', function () {
    $schools = DB::table('admin.schools as a')
        ->leftJoin('admin.wards as b', 'a.ward_id', '=', 'b.id')
        ->join('admin.districts as c', 'c.id', '=', 'b.district_id')
        ->join('admin.regions as d', 'd.id', '=', 'c.region_id')
        ->select(DB::raw("a.id, CONCAT(UPPER(a.name), ' ', UPPER(a.type), ' - ', UPPER(d.name)) as name"))
        ->get();
    return response()->json(['schools' => $schools]);
})->name('get-schools');

Route::get('/get_username', function () {
    if ((int) request('school') > 0) {
        $school = DB::table('admin.schools')->where('id', request('school'))->first();
        if (!empty($school)) {
            echo preg_replace('/[^a-z]/', null, strtolower($school->name));
            exit;
        }
    }
});

Route::get('/check_school', function () {
    $school_id = request('school_id');
    $admins = DB::table('admin.schools')->where('id', $school_id)->first();
    if (!empty($admins)) {
        echo '<div class="alert alert-warning">'
            . 'This School is already using ShuleSoft'
            . '<br/>'
            . 'Kindly login to your account in <b><a href="https://' . $admins->schema_name . '.shulesoft.com"></b>' . $admins->schema_name . '.shulesoft.com </a>. For further assistance on how to use your ShuleSoft account  in your school, kindly contact your school number ' . $admins->phone . '  to register to teach you how to use ShuleSoft.'
            . ' Thanks</div>'
            . '<p><b><a href="https://' . $admins->schema_name . '.shulesoft.com">Click here to Login in ' . $admins->sname . ' ShuleSoft account </a></b></p>';
    }
});

Route::get('/get-locations', function () {
    $locations = DB::select("SELECT DISTINCT a.name||' - '||b.name||' - '||c.name AS location, a.id FROM admin.wards a, admin.districts b, admin.regions c WHERE a.district_id = b.id AND b.region_id = c.id");
    return response()->json(['locations' => $locations]);
})->name('get-locations');

Route::get('/get-countries', function () {
    $countries = DB::table('constant.refer_countries')->get();
    return response()->json(['countries' => $countries]);
})->name('get-countries');

Route::post('join-now', 'SupportController@add_new_school');
Route::post('join_now_request', 'SupportController@join_now_request');

Route::get('download-brochure', 'SupportController@download_brochure');
Route::get('agreement-form', 'SupportController@download_agreement_form');

Route::get('/', function () {
    return view('website.website');
});

Route::any('/rate/{any}', [SupportController::class, 'rate'])->middleware('base64.check')->name('rate');
Route::get('/short/{any}', [SupportController::class, 'short']);
Route::get('/connect_start', [SupportController::class, 'connect_start'])->name('connect_start');
Route::post('/getClient', [SupportController::class, 'getClient'])->name('getClient');
Route::post('/verifySchoolCode', [SupportController::class, 'verifySchoolCode'])->name('verifySchoolCode');
Route::post('/processRequest', [SupportController::class, 'processRequest'])->name('processRequest');
Route::post('/getRegions', [SupportController::class, 'getRegions'])->name('getRegions');
Route::get('/school_request/{token}', [SupportController::class, 'school_request'])->name('school_request');
Route::post('/processParentRequest', [SupportController::class, 'processParentRequest'])->name('processParentRequest');
Route::get('/searchSchool', [SupportController::class, 'searchSchool'])->name('searchSchool');

Route::get('/readmore/{any}', function ($data) {
    return view('website.readmore');
});

Route::get('/howto/{any}', function ($data) {
    return view('website.howto');
});

Route::resource('kids', KidController::class);

Route::post('contact-us', 'SupportController@contact_us');   
Route::post('universal', [UniversalControlNumberController::class, 'store'])->name('universal');
Route::post('ucn_firstpage', [UniversalControlNumberController::class, 'firstpage'])->name('ucn_firstpage');
Route::post('add_new_school', 'SupportController@add_new_school');
Route::post('demo-request', 'SupportController@demo_request');
Route::post('join_now_request', 'SupportController@join_now_request');
Route::post('register', 'SupportController@register');

// PDF Routes - Updated
Route::get('/download-ucn-agreement', [PdfController::class, 'downloadUcnAgreement'])->name('download.ucn.agreement');
Route::get('/view-ucn-agreement', [PdfController::class, 'viewUcnAgreement'])->name('view.ucn.agreement');
Route::post('/download-ucn-agreement-with-data', [PdfController::class, 'downloadUcnAgreementWithData'])->name('download.ucn.agreement.data');
Route::post('/generate-filled-pdf', [PdfController::class, 'generateFilledPdf'])->name('generate.filled.pdf');


// PDF Routes
Route::prefix('pdf')->group(function () {
    Route::get('/upload', [PdfController::class, 'create'])->name('pdf.create');
    Route::post('/upload', [PdfController::class, 'store'])->name('pdf.store');
    

    Route::get('/uploads', [PdfController::class, 'creates'])->name('pdf.creates');
    Route::post('/uploads', [PdfController::class, 'stores'])->name('pdf.stores');


    Route::get('/list', [PdfController::class, 'index'])->name('pdf.index');
    Route::get('/download', [PdfController::class, 'downloadUcnAgreement'])->name('pdf.download');
    Route::get('/view', [PdfController::class, 'viewUcnAgreement'])->name('pdf.view');
    Route::get('/download-original', [PdfController::class, 'downloadOriginalForm'])->name('download.ucn.agreement');
    Route::get('/check-availability', [PdfController::class, 'checkFormAvailability'])->name('pdf.check.availability');
    Route::delete('/delete/{id}', [PdfController::class, 'destroy'])->name('pdf.destroy');
    
    // Filled PDF routes
    Route::get('/download-filled', [PdfController::class, 'downloadUcnAgreementWithData'])->name('pdf.download.filled');
    Route::post('/generate-filled', [PdfController::class, 'generateFilledPdf'])->name('pdf.generate.filled');
});


Route::get('/{page?}', function ($data = '') {
    $view = $data != '' ? $data : 'website';
    return view('website.' . $view);
});