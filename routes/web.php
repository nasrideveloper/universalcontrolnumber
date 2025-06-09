<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupportController;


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

// Route::get('/get_school_lists', function () {
//     if (strlen(request('term')) > 1) {
//         $sql = "SELECT a.id,upper(a.name)|| ' '||upper(a.type)||' - '||upper(d.name) as name FROM admin.schools a
//         left join admin.wards b on a.ward_id=b.id join admin.districts c on c.id=b.district_id join admin.regions d
//         on d.id=c.region_id WHERE lower(a.name) LIKE '%" . str_replace("'", null, strtolower(request('term'))) . "%' LIMIT 10";
//         die(json_encode(DB::select($sql)));
//     }
// });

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

// Route::get('connect_start', 'SupportController@contact_us');

//

Route::get('/morepress/{any}', function ($data) {
    return view('website.morepress');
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
Route::get('/', function () {
    return view('website.website');
});
Route::post('contact-us', 'SupportController@contact_us');
Route::post('add_new_school', 'SupportController@add_new_school');
Route::post('demo-request', 'SupportController@demo_request');
Route::post('join_now_request', 'SupportController@join_now_request');
Route::post('register', 'SupportController@register');

Route::get('/{page?}', function ($data = '') {
    $view = $data != '' ? $data : 'website';
    return view('website.' . $view);
});