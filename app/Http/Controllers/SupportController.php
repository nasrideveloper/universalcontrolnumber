<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Model\Link;
use App\Model\Parentrequest;
use App\Rules\ReCaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use App\Notifications\ContactUsConfirmation;
use Illuminate\Support\Facades\Notification;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Hash;

use function PHPSTORM_META\type;

class SupportController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * 
     */
    public $data = [];
    public function index()
    {
        return view('help.homepage.home');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($folder, $folder2 = null, $file = null)
    {

        $help = 'help.';
        if ($folder2 == null && $file == null) {
            $view = $help . $folder;
        } elseif ($folder2 != null && $file == null) {

            $view = $help . $folder . '.' . $folder2;
        } else {
            $view = $help . $folder . '.' . $folder2 . '.' . $file;
        }
        if (view()->exists($view)) {
            return view($view);
        } else {
            $this->data['page'] = $view;
            return view('errors.404', $this->data);
        }
    }

    public function contact_us()
    {
        $rules = [
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email:rfc,strict,dns,spoof,filter,filter_unicode',
            'message' => 'required',
        ];

        $validator = Validator::make(request()->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $recaptcha_response = request()->input('g-recaptcha-response');

        if (is_null($recaptcha_response)) {
            return redirect()->back()->with('status', 'Please Complete the Recaptcha to proceed');
        }

        $url = "https://www.google.com/recaptcha/api/siteverify";

        $body = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha_response,
        ];
        $response = Http::asForm()->post($url, $body);

        $result = json_decode($response);

        if (!$response->successful() && $result->success != true) {

            return redirect()->back()->with('status', 'Please Complete the Recaptcha Again to proceed');
        }

        if ($validator->passes()) {

            $contact = DB::table('admin.website_contact_us')->insert([
                'name' => request('name'),
                'phone' => request('phone'),
                'email' => request('email'),
                'message' => request('message')
            ]);
            DB::table('shulesoft.email')->insert([
                'body' => request('message') . ' <br/> Message From: ' . request('name'),
                'subject' => 'ShuleSoft Contact Us Request',
                'email' => 'shulesoftafrica@gmail.com',
                'table' => 'setting',
                'user_id' => 1,
                'status' => 0,
                'schema_name' => ' '
            ]);
            DB::table('shulesoft.email')->insert([
                'body' => request('message') . ' <br/> Message From: ' . request('name'),
                'subject' => 'ShuleSoft Contact Us Request',
                'email' => 'sales@shulesoft.com',
                'table' => 'setting',
                'user_id' => 1,
                'status' => 0,
                'schema_name' => ' '

            ]);

            DB::table('shulesoft.email')->insert([
                'body' => 'Hello ' . ucwords(strtolower(request('name'))) . '. <br/>'
                    . 'We have received your message and would like to thank you for writing to us. If your inquiry is urgent, please use the telephone number listed below to talk to one of our staff members. Otherwise, we will reply by email as soon as possible. <br/> Talk to you soon.'
                    . '<br/>'
                    . 'ShuleSoft Team.',
                'subject' => 'ShuleSoft Contact Us Request',
                'email' => request('email'),
                'table' => 'setting',
                'user_id' => 1,
                'status' => 0,
                'schema_name' => ' '

            ]);

            $name = ucwords(strtolower(request('name')));

            Mail::send('emails.contact_us_thank', ['userName' => $name], function ($message) {
                $message->to(request('email'))
                    ->subject('Thank You for Contacting ShuleSoft');
            });


            Mail::send('emails.contact_notification', [
                'note' => request('message'),
                'name' => request('name'),
                'email' => request('email'),
                'phone' => request('phone'),
            ], function ($message) {
                $message->to('admin@shulesoft.africa')->subject('ShuleSoft Contact Us Request Notification');
            });

            if ($contact) {
                return redirect()->back()->with('success', 'Thank you for contacting us!.');
            } else {
                return redirect()->back()->with('error', 'Something went wrong. Please try again!');
            }
        } else {
            return redirect()->back()->with('error', 'Some Inputs are not filled well.');
        }
    }

    public function demo_request()
    {
        $allData = [];
        $allData['name'] = strip_tags(request('name'));
        $allData['email'] = strip_tags(request('email'));
        $allData['message'] = strip_tags(request('message'));
        $allData['phone'] = strip_tags(request('phone'));
        $allData['form-type'] = strip_tags(request('form-type'));
        if ((int) request('school_id') == 0) {
            $school_id = DB::table('schools')->insertGetId(['name' => request('username'), 'country_id' => request('school_id')]);
        } else {
            $school_id = request('school_id');
        }
        $school = DB::table('schools')->where('id', $school_id)->first();
        DB::table('admin.website_demo_requests')->insert([
            'school_id' => $school_id,
            'school_name' => $school->name,
            'school_location' => $school->ward . ' ' . $school->district . ' ' . $school->region,
            'country_id' => request('country_id'),
            'message' => $allData['message'],
            'contact_name' => $allData['name'],
            'contact_phone' => $allData['phone'],
            'contact_email' => $allData['phone']
        ]);

        $body = '<h2>Demo Request:</h2>'
            . ' <br/> School Name: ' . $school->name . '<br/>'
            . 'School Address: ' . $school->ward . ' - ' . $school->district . ' - ' . $school->region . '<br/>'
            . 'School Registration Number: ' . request('school_reg_number') . '<br/>'
            . '<br/>Message: ' . request('message')
            . '<br/><h3>Contact Person Details</h3>'
            . '<br/>Name:' . request('name')
            . '<br/>Phone:' . request('phone')
            . '<br/>Email:' . request('email');

        $user = DB::table('admin.users')->where('status', 1)->where('role_id', 3)->inRandomOrder()->first();
        DB::table('admin.tasks')->insert(['activity' => $body, 'date' => 'now()', 'time' => 'now()', 'user_id' => $user->id, 'priority' => 1, 'action' => '', 'to_user_id' => $user->id, 'task_type_id' => 11]);
        DB::table('admin.prospects')->insert(['school_id' => $school->id, 'user_id' => 7, 'title' => request('title'), 'email' => request('email'), 'phone_number' => request('phone'), 'user_id' => $user->id]);
        $this->send_message($school, $body);
        return 'data';
    }

    private function whatsappMessage($phone, $message)
    {
        $phone_ = \collect(DB::select("select * from admin.whatsapp_phone('" . $phone . "')"))->first();
        return DB::table('admin.whatsapp_messages')->insert(
            [
                'message' => $message,
                'phone' => $phone_->whatsapp_phone
            ]
        );
    }

    public function send_message($school, $body)
    {
        DB::table('public.email')->insert([
            'body' => $body,
            'subject' => 'ShuleSoft Demo Request',
            'email' => 'shulesoftafrica@gmail.com',
            'table' => 'setting',
            'user_id' => 1,
            'status' => 0
        ]);

        DB::table('public.email')->insert([
            'body' => 'Hello <b>' . ucwords(strtolower(request('name'))) . '</b>. <br/>'
                . 'We have received your request. We will call you to confirm about your request and arrange a day and time to show in fully how ShuleSoft works and how it will help your school. Kindly prepare your computer with a reliable internet connection during online presentation. We will either use <br/>'
                . '<b>Google Hangout</b><br/><b>Skype</b><br/>'
                . 'If your inquiry is urgent, please use the telephone number listed below to talk to one of our sales team. Otherwise, we will call you as soon as possible. <br/> Regards.'
                . '<br/>'
                . 'ShuleSoft Sales Team',
            'subject' => 'ShuleSoft  Demo Request',
            'email' => request('email'),
            'table' => 'setting',
            'user_id' => 1,
            'status' => 0
        ]);

        $customer_message = 'Hello ' . ucwords(strtolower(request('name'))) . '. '
            . 'We have received your request and we will call you soon to arrange a day/time to show you in fully how ShuleSoft works and steps on how to join and use it in your school. Kindly prepare your computer with a reliable internet connection during online presentation. If your inquiry is urgent, please call this number, Otherwise, we will call you as soon as possible. Karibu';
        DB::table('public.sms')->insert([
            'body' => $customer_message,
            'phone_number' => request('phone'),
            'type' => 0,
            'user_id' => 1,
            'sent_from' => 'whatsapp,phonesms',
            'status' => 0
        ]);
        $this->whatsappMessage(request('phone'), $customer_message);
        $level = '';
        if (request('classlevel') != '') {
            $level = 'School Level - ';
            foreach (request('classlevel') as $schoollevel) {
                $level .= $schoollevel . ' - ';
            }
        }
        $message = 'Contact Person Details' . chr(10) . 'Full Name:' . request('name') . chr(10) . 'Phone:' . request('phone') . chr(10) . 'Email:' . request('email') . chr(10) . 'Title:' . request('title') . chr(10) . $level;
        $full_message = 'Hello, New Customer on Board Request from ShuleSoft Website: Customer Name: ' . request('name') . ', Title: ' . request('title') . ' School Name:' . $school->name . ' (' . $school->region . ')' . ', Phone: ' . request('phone') . ', Address: ' . request('address') . ' Call  or Confirm with this Client' . $message;
        DB::table('public.sms')->insert([
            'body' => $full_message,
            'phone_number' => '+255714825469',
            'type' => 0,
            'user_id' => 1,
            'sent_from' => 'whatsapp,phonesms',
            'status' => 0
        ]);
        DB::table('public.sms')->insert([
            'body' => $full_message,
            'phone_number' => '+255714825469',
            'type' => 0,
            'user_id' => 1,
            'sent_from' => 'whatsapp,phonesms',
            'status' => 0
        ]);
        $this->whatsappMessage('+255714825469', $full_message);
        DB::table('public.email')->insert([
            'body' => $full_message,
            'subject' => 'ShuleSoft  Join Request',
            'email' => 'sales@shulesoft.africa',
            'table' => 'setting',
            'user_id' => 1,
            'status' => 0
        ]);
    }

    public function join_now_request()
    {
        $recaptcha_response = request()->input('g-recaptcha-response');

        if (is_null($recaptcha_response)) {
            return redirect()->back()->with('status', 'Please Complete the Recaptcha to proceed');
        }

        $url = "https://www.google.com/recaptcha/api/siteverify";

        $body = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha_response,
        ];
        $response = Http::asForm()->post($url, $body);

        $result = json_decode($response);

        if (!$response->successful() && $result->success != true) {

            return redirect()->back()->with('status', 'Please Complete the Recaptcha Again to proceed');
        }

        $school_ids = request('school_id');
        $foreign_school = request('foreign_school');
        $school_reg = implode(" ", request('registration_number'));
        $students = request('estimated_students');
        $email = request('email');
        $code = rand(343, 32323);
        $school = \App\Model\School::where('id', $school_ids[0])->first();
        $username = strlen(request('username')) > 3 ?
            preg_replace('/[^a-z]/', '', strtolower(request('username'))) :
            preg_replace('/[^a-z]/', '', strtolower($school->name));


        if (request('country_id') == 1) {
            if (empty(DB::table('clients')->where(DB::raw('lower(name)'), trim(strtolower($school->name)))->first())) {
                $website_request = [
                    'school_id' => $school_ids[0],
                    'school_name' => $school->name,
                    'school_registration_number' => $school_reg,
                    'country_id' => request('country_id'),
                    'contact_name' => request('name'),
                    'contact_phone' => request('phone'),
                    'contact_email' => json_encode(request('email')),
                    'signature' => str_replace(' ', '+', request('signature')),
                ];

                $clientID = DB::table('admin.website_join_shulesoft')->insertGetId($website_request);

                // if (empty(DB::table('clients')->where(DB::raw('lower(username)'), trim(strtolower($username)))->first())) {
                //     DB::table('admin.clients')->insert([
                //         'name' => $school->name,
                //         'phone' => request('phone'),
                //         'email' => $email[0],
                //         'status' => 3,
                //         'region_id' => 2,
                //         'code' => $code,
                //         'email_verified' => 0,
                //         'phone_verified' => 0,
                //         'username' => $username,
                //         'note' => request('note'),
                //         'estimated_students' => $students[0],
                //         'account_name' => json_encode(request('bank_accounts')),
                //         'registration_number' => $school_reg,
                //         'internet_banking' => request('internet_banking'),

                //     ]);
                // } else {
                //     return redirect('error');
                // }
                // $client = DB::table('clients')->where(DB::raw('lower(name)'), trim(strtolower($school->name)))->first();

                $modules = DB::table('admin.client_modules')->get();
                foreach ($modules as $module) {
                    $val = request($module->name);
                    $array = explode(',', $val);
                    if (isset($array[0], $array[1])) {
                        $module_id = $array[1];
                        $package_id = $array[0];

                        $client_plan = [
                            'client_id' => $clientID,
                            'package_id' => $package_id,
                            'module_id' => $module_id,
                        ];
                    }
                    DB::table('admin.client_plans')->insert($client_plan);
                }

                // foreach (request('school_id') as $school_id) {
                //     DB::table('admin.client_schools')->insert([
                //         'client_id' => $client->id,
                //         'school_id' => $school_id
                //     ]);
                // }

                $message = 'Contact Person Details' . chr(10) . 'Full Name: ' . request('name') . chr(10) . 'Phone: ' . request('phone') . chr(10) . 'Email: ' . $email[0] . chr(10) . 'Title: ' . request('title') . chr(10);
                $full_message = 'Hello, there is a new customer on board request from the ShuleSoft website. School Name: ' . strtoupper($school->name) . ' ' . strtoupper($school->type)  . ', Address: ' . strtoupper($school->ward) . ', ' . strtoupper($school->region) .  '. Please call or confirm with this client.' . chr(10) . $message;
                DB::table('shulesoft.sms')->insert([
                    'body' => $full_message,
                    'phone_number' => '+255714825469',
                    'type' => 0,
                    'user_id' => 1,
                    'sent_from' => 'phone-sms',
                    'status' => 0,
                    'schema_name' => 'public',
                    'priority' => 1
                ]);

                $customer_message = 'Hello ' . ucwords(strtolower(request('name'))) . '. '
                    . 'We have received your request and we will call you soon to arrange a day/time to show you in fully how ShuleSoft works and steps on how to join and use it in your school. Kindly prepare your computer with a reliable internet connection during online presentation. If your inquiry is urgent, please call this number, Otherwise, we will call you as soon as possible. Karibu';
                DB::table('shulesoft.sms')->insert([
                    'body' => $customer_message,
                    'phone_number' => request('phone'),
                    'type' => 0,
                    'user_id' => 1,
                    'sent_from' => 'phone-sms',
                    'status' => 0,
                    'schema_name' => 'public',
                    'priority' => 1
                ]);

                return redirect('success');
            } else {
                return redirect('error');
            }
        } else {

            if (empty(DB::table('clients')->where('name', $foreign_school[0])->first())) {

                $foreign_country = [
                    'school_name' => $foreign_school[0],
                    'school_registration_number' => $school_reg,
                    'country_id' => request('country_id'),
                    'contact_name' => request('name'),
                    'contact_phone' => request('phone'),
                    'contact_email' => $email[0],
                    'signature' => str_replace(' ', '+', request('signature')),

                ];

                $clientID = DB::table('admin.website_join_shulesoft')->insert($foreign_country);

                // if (empty(DB::table('clients')->where('username', $username)->first())) {
                //     $client_id = DB::table('admin.clients')->insert([
                //         'name' => $foreign_school[0],
                //         'phone' => request('phone'),
                //         'email' => $email[0],
                //         'status' => 3,
                //         'code' => $code,
                //         'region_id' => 0,
                //         'email_verified' => 0,
                //         'phone_verified' => 0,
                //         'username' => $username,
                //         'note' => request('note'),
                //         'estimated_students' => $students[0],
                //         'account_name' => json_encode(request('foreign_bank_accounts')),
                //         'registration_number' => json_encode(request('registration_number')),
                //         'internet_banking' => request('internet_banking'),

                //     ]);
                // } else {
                //     return redirect('error');
                // }
                // $client = DB::table('clients')->where('id', $client_id)->first();
                $modules = DB::table('admin.client_modules')->get();
                foreach ($modules as $module) {
                    $val = request($module->name);
                    $array = explode(',', $val);
                    if (isset($array[0], $array[1])) {
                        $module_id = $array[1];
                        $package_id = $array[0];

                        $client_plan = [
                            'client_id' => $clientID,
                            'package_id' => $package_id,
                            'module_id' => $module_id,
                        ];
                    }
                    DB::table('admin.client_plans')->insert($client_plan);
                }

                return redirect('success');
            } else {
                return redirect('error');
            }
        }
    }

    public function download_brochure()
    {

        return response()->download('shulesoft-brochure.pdf', 'ShuleSoft-Brochure.pdf');
        //ShuleSoft-Agreement-Form.docx
    }

    public function download_agreement_form()
    {

        return response()->download('ShuleSoft-Agreement-Form.pdf', 'ShuleSoft Agreement Form.pdf');
    }

    public function add_new_school()
    {
        $recaptcha_response = request()->input('g-recaptcha-response');

        if (is_null($recaptcha_response)) {
            return redirect()->back()->with('status', 'Please Complete the Recaptcha to proceed');
        }

        $url = "https://www.google.com/recaptcha/api/siteverify";

        $body = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha_response,
        ];
        $response = Http::asForm()->post($url, $body);

        $result = json_decode($response);

        if (!$response->successful() && $result->success != true) {

            return redirect()->back()->with('status', 'Please Complete the Recaptcha Again to proceed');
        }

        $ward = request('location');
        $type = request('level');
        $code = rand(343, 32323);
        $location = \App\Model\Ward::where('id', $ward)->first();
        //   dd($location);
        if (empty(DB::table('clients')->where(DB::raw('lower(name)'), trim(strtolower(request('school_name'))))->first())) {

            $school = DB::table('admin.schools')->insertGetId([
                'region' => $location->district->region->name,
                'district' => $location->district->name,
                'ward' => $location->name,
                'ward_id' => $location->id,
                'name' => strtoupper(request('school_name')),
                'ownership' => request('ownership'),
                'type' => $type[0],
                'registered' => request('registration_number'),
                'status' => 0
            ]);

            $school_details = \App\Model\School::where('id', $school)->first();

            $website_request = [
                'school_id' => $school_details->id,
                'school_name' => strtoupper($school_details->name),
                'school_registration_number' => request('registration_number'),
                'country_id' => request('country_id'),
                'contact_name' => request('name'),
                'contact_phone' => request('phone'),
                'contact_email' => request('email'),
                'signature' => str_replace(' ', '+', request('signature')),
            ];

            $clientID = DB::table('admin.website_join_shulesoft')->insert($website_request);

            // $client_id = DB::table('admin.clients')->insertGetId([
            //     'name' => strtoupper($school_details->name),
            //     'phone' => request('phone'),
            //     'status' => 3,
            //     'region_id' => 2,
            //     'code' => $code,
            //     'email_verified' => 0,
            //     'phone_verified' => 0,
            //     'username' => request('username'),
            //     'note' => request('note'),
            //     'estimated_students' => request('estimated_students'),
            //     'account_name' => json_encode(request('bank_accounts')),
            //     'registration_number' => request('registration_number'),
            //     'internet_banking' => request('internet_banking'),

            // ]);

            // $client = DB::table('clients')->where('id', $client_id)->first();
            $modules = DB::table('admin.client_modules')->get();
            foreach ($modules as $module) {
                $val = request($module->name);
                $array = explode(',', $val);
                if (isset($array[0], $array[1])) {
                    $module_id = $array[1];
                    $package_id = $array[0];

                    $client_plan = [
                        'client_id' => $clientID,
                        'package_id' => $package_id,
                        'module_id' => $module_id,
                    ];
                }
                DB::table('admin.client_plans')->insert($client_plan);
            }

            $message = 'Contact Person Details' . chr(10) . 'Full Name: ' . request('name') . chr(10) . 'Phone: ' . request('phone') . chr(10) . 'Email: ' . request('email') . chr(10) . 'Title: ' . request('title') . chr(10);
            $full_message = 'Hello, there is a new customer on board request from the ShuleSoft website. School Name: ' . strtoupper($school_details->name) . ' ' . strtoupper($school_details->type)  . ', Address: ' . strtoupper($school_details->ward) . ', ' . strtoupper($school_details->region) .  '. Please call or confirm with this client.' . chr(10) . $message;
            DB::table('shulesoft.sms')->insert([
                'body' => $full_message,
                'phone_number' => '+255714825469',
                'type' => 0,
                'user_id' => 1,
                'sent_from' => 'phone-sms',
                'status' => 0,
                'schema_name' => 'public',
                'priority' => 1
            ]);

            $customer_message = 'Hello ' . ucwords(strtolower(request('name'))) . '. '
                . 'We have received your request and we will call you soon to arrange a day/time to show you in fully how ShuleSoft works and steps on how to join and use it in your school. Kindly prepare your computer with a reliable internet connection during online presentation. If your inquiry is urgent, please call this number, Otherwise, we will call you as soon as possible. Karibu';
            DB::table('shulesoft.sms')->insert([
                'body' => $customer_message,
                'phone_number' => request('phone'),
                'type' => 0,
                'user_id' => 1,
                'sent_from' => 'phone-sms',
                'status' => 0,
                'schema_name' => 'public',
                'priority' => 1
            ]);

            return redirect('success');
        } else {
            return redirect('error');
        }
    }

    public function register()
    {
        $rules = [
            'name' => 'required|max:120',
            'email' => 'required|email:rfc,strict,dns,spoof,filter,filter_unicode',
            'phone' => 'required',
            'country_id' => 'required',
            'partner_areas' => 'required|max:120',
        ];

        $validator = Validator::make(request()->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $recaptcha_response = request()->input('g-recaptcha-response');

        if (is_null($recaptcha_response)) {
            return redirect()->back()->with('status', 'Please Complete the Recaptcha to proceed');
        }

        $url = "https://www.google.com/recaptcha/api/siteverify";

        $body = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha_response,
        ];
        $response = Http::asForm()->post($url, $body);

        $result = json_decode($response);

        if (!$response->successful() && $result->success != true) {

            return redirect()->back()->with('status', 'Please Complete the Recaptcha Again to proceed');
        }

        if ($validator->passes()) {
            DB::table('admin.partners')->insert([
                'name' => request('name'),
                'phone_number' => request('phone'),
                'email' => request('email'),
                'webstite' => request('webstite'),
                'country_id' => request('country_id'),
                'note' => request('partner_areas'),
                'status' => 0
            ]);

            $name = ucwords(strtolower(request('name')));

            Mail::send('emails.associate', ['userName' => $name], function ($message) {
                $message->to(request('email'))
                    ->subject('Thank you for applying a partnership at ShuleSoft');
            });


            Mail::send('emails.associate_notification', [
                'phone_number' => request('phone'),
                'name' => request('name'),
                'email' => request('email'),
                'webstite' => request('webstite'),
                'note' => request('partner_areas'),
            ], function ($message) {
                $message->to('admin@shulesoft.africa')->subject('ShuleSoft Partnership Request Notification');
            });

            return redirect('success');
        }
    }
    public function rate(Request $request)
    {
        if ($_POST) {

            $rules = [
                'comment' => 'string',
                'rating_input' => 'required|integer|between:1,5'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return redirect()->back()->with('error', 'It looks like your review is missing some details. Please try again.');
            }
            $encrypted = base64_decode(request()->segment(2));
            $decrypted = $this->decrypting($encrypted);
            if ($decrypted) {
                $object = json_decode($decrypted);
                $data = [
                    'comment' => $request->comment,
                    'user_table' => $object->user_table,
                    'user_id' => $object->user_id,
                    'usertype' => $object->user_type,
                    'rate' => $request->rating_input,
                    'status' => 1,
                    'schema_name' => $object->schema_name,
                    'task_id' => $object->task_id,
                    'customer_phone' => $object->phone,
                    'customer_id' => $object->customer_id
                ];
                $rate = DB::table('admin.rating')->where('customer_id', $data['customer_id'])->first();
                if ($rate) {
                    if ($object->customer_id == $rate->customer_id) {
                        return redirect()->back()->with('info', 'Thank you for taking the time to provide your feedback. We have already received your rating for this task.');
                    }
                }
                $rating = DB::table('admin.rating')->insert($data);
                if ($rating) {
                    return view('website.confirm');
                } else {
                    return redirect()->back()->with('error', 'Oh snap! Something went wrong. Please try again');
                }
            } else {
                return redirect()->back()->with('error', 'Oh snap! Something went wrong. Please try again');
            }
        } else {
            return view('website.rate-review');
        }
    }

    public function decrypting($data)
    {
        $decodedData = base64_decode($data);
        $iv_len = 12;
        $iv = substr($decodedData, 0, $iv_len);
        $salt_len = 16;
        $salt = substr($decodedData, $iv_len, $salt_len);
        $tag_len = 16;
        $ciphertext = substr($decodedData, $iv_len + $salt_len, -16);
        $tag = substr($decodedData, -$tag_len);
        $key = hash_pbkdf2('sha256', 'WXCdzJWEJNse', $salt, 65536, 32, true);

        $decrypted = openssl_decrypt(
            $ciphertext,
            "aes-256-gcm",
            $key,
            OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING,
            $iv,
            $tag
        );
        return $decrypted;
    }

    public function short()
    {
        $short_url = request()->segment(2);
        $original_url = Link::getOriginalUrl($short_url);

        if (is_null($original_url)) {
            return redirect("https://shulesoft.africa/");
        }

        return redirect($original_url);
    }
    public function connect_start()
    {
        $this->data['schools'] = DB::table('admin.clients')
            ->whereIn('status', [1, 2])
            ->where('type', 2)
            ->select('*')
            ->orderBy('name', 'asc')
            ->get();
        $this->data['countries'] = DB::table('constant.refer_countries')->orderBy('country', 'asc')->get();
        return view('website.connect_start', $this->data);
    }
    public function getClient()
    {
        $id = request('school_id');
        $clients = DB::table('admin.clients')->where('id', $id)->first();
        return response()->json($clients);
    }
    public function verifySchoolCode()
    {
        $username = request('username');
        $code = request('code');
        $school = DB::table('shulesoft.setting')->where('schema_name', $username)->where('institution_code', $code)->first();
        if (empty($school)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid Code']);
        } else {
            return response()->json(['status' => 'success', 'message' => 'Code Verified']);
        }
    }
    public function processRequest()
    {
        try {
            $rules = [
                'name' => 'required',
                'phone' => 'required',
                'email' => 'required|email:rfc,strict,dns,spoof,filter,filter_unicode',
                'address' => 'required',
                'schools' => 'required|array|min:2',
            ];


            $validator = Validator::make(request()->all(), $rules);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'message' => implode(",", $validator->errors()->all())]);
            }
            $username = strtolower(str_replace(' ', '', preg_replace('/[^a-zA-Z0-9_]/', '', request('name'))));
            $data = [
                "name" => request('name'),
                "email" => request('email'),
                "phone" => request('phone'),
                "address" => request('address'),
                "country_id" => request('country_id'),
                "region_id" => request('region_id'),
                "username" => $username,
            ];

            $schools = request('schools');

            //validate school codes
            if (!empty($schools) && count($schools) > 1) {
                $unique_schools = array_unique(array_column($schools, 'username'));
                if (count($unique_schools) !== count($schools)) {
                    return response()->json(['status' => 'error', 'message' => 'Duplicate schools selected. Please select unique schools.']);
                }
                foreach ($schools as $school) {
                    $isvalidSchool = DB::table('shulesoft.setting')->where('schema_name', $school['username'])->where('institution_code', $school['code'])->first();
                    if (empty($isvalidSchool)) {
                        return response()->json(['status' => 'error', 'message' => 'Invalid Code for ' . $school['username']]);
                    }
                }
            } else {
                return response()->json(['status' => 'error', 'message' => 'Please select at least two schools']);
            }

            DB::beginTransaction();
            try {
                // create organization
                $school_data = [];
                $organization_id = DB::table('admin.connect_organisations')->insertGetId($data);
                foreach ($schools as $school) {
                    $school_data[] = [
                        'connect_organization_id' => $organization_id,
                        'client_id' => $school['school_id'],
                        'status' => 1,
                        'created_at' => DB::raw('CURRENT_TIMESTAMP'),
                    ];
                }
                DB::table('admin.connect_clients')->insert($school_data);
                //create setting
                DB::table('shulesoft.setting')->insert([
                    "sname" => request('name'),
                    "name" => request('name'),
                    "phone" => request('phone'),
                    "address" => request('address'),
                    "email" => request('email'),
                    "currency_code" => 'TZS',
                    "currency_symbol" => ' TZS',
                    "username" => $username,
                    "password" => Hash::make($username),
                    "usertype" => 'Admin',
                    "schema_name" => $username,
                ]);
                DB::table('admin.connect_users')->insert([
                    "name" => request('name'),
                    "dob" => date('Y-m-d'),
                    "sex" => ' Male',
                    "jod" => date('Y-m-d'),
                    "username" => $username,
                    "password" => Hash::make($username),
                    "usertype" => 'Admin',
                    "role_id" => 1,
                    "created_at" => now(),
                    "schema_name" => $username,
                    "table" => 'connect_users',
                ]);
                //create email
                DB::table('public.email')->insert([
                    'body' => 'Hello ' . request('name') . ',<br><br>' .
                        'Your request to connect your schools has been received and is currently being processed. Below are your login credentials:<br><br>' .
                        'Username: ' . $username . '<br>' .
                        'Password: ' . $username . '<br><br>' .
                        'You can access the system using the following link:' .
                        '👉 https://' . $username . '.shulesoft.group<br><br>' .
                        'Please remember to change your password after logging in for the first time.<br><br>' .
                        'Thank you,<br>' .
                        'ShuleSoft Team.',
                    'subject' => 'ShuleSoft Connect Request Received',
                    'created_at' => now(),
                    'email' => request('email'),
                    'table' => 'connect_organisations',
                    'user_id' => 1,
                    'status' => 0,
                ]);
                DB::commit();
                return response()->json(['status' => 'success', 'message' => 'Request Submitted Successfully. Please open your email to get your login details.']);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['status' => 'error', 'message' => 'Error occurred while processing your request. Please try again later.' . $e->getMessage()]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Error occured. Please contact shulesoft']);
        }
    }
    public function getRegions()
    {
        $country_id = request('country_id');
        $regions = DB::table('constant.refer_regions')->where('country_id', $country_id)->orderBy('name', 'asc')->get();
        $select = '<option> select region ..</option>';
        if (!$regions->isEmpty()) {
            foreach ($regions as $region) {
                $select .= '<option value="' . $region->id . '"> ' . $region->name . '</option>';
            }
        }
        echo $select;
    }
    public function school_request()
    {
        $encrypted = base64_decode(request()->segment(2));
        $decrypted = $this->decrypting($encrypted);
        if (!$decrypted) {
            return redirect('/')->with('error', 'Invalid URL/link. Please make sure to use the valid link that was sent to your phone.');
        }
        $this->data['phone'] = json_decode($decrypted)->phone;
        $this->data['schools'] = [];
        return view('website.school_request', $this->data);
    }
    public function processParentRequest(Request $request)
    {
        $rules = [
            'parent_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'request_phone' => 'required|string|max:15',
            'alternative_phone' => 'nullable|string|max:15|different:phone',
            'student_name' => 'required|string|max:255',
            'student_class' => 'required|string|max:50',
            'relation' => 'required|in:Father,Mother,Sister,Brother,Aunt,Uncle,Guardian,Others',
            'comments' => 'nullable|string|max:500'
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', $validator->errors()->first());
        }
        if ($request->selected_school && !is_null($request->selected_school) && !is_int($request->selected_school)) {
            // get school data from 
            $client = DB::table('admin.clients')->where('id', $request->selected_school)->first();
            if (!empty($client)) {
                //get setting data
                $school = DB::table('shulesoft.setting')->where('schema_name', $client->username)->first();
                if (!empty($school)) {
                    $schoolData = [
                        'school_name' => $school->sname,
                        'school_phone' => $school->phone,
                        'school_email' => $school->email,
                        'schema_name' => $school->schema_name,
                        'status' => 1
                    ];
                } else {
                    $schoolData = [
                        'school_name' => $client->name,
                        'school_phone' => $client->phone,
                        'school_email' => $client->email,
                        'schema_name' => $client->username,
                        'status' => 2
                    ];
                }
            } else {
                return redirect()->back()->with('error', 'We are unable to find the datails of the school you selected');
            }
        } else {
            $rules = [
                'school_name' => 'required|string|max:255',
                'school_phone' => 'required|string|max:15',
                'school_email' => 'nullable|email'
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', $validator->errors()->first());
            }
            $schoolData = [
                'school_name' => $request->school_name,
                'school_phone' => $request->school_phone,
                'school_email' => $request->school_email,
                'schema_name' => '',
                'status' => 0
            ];
        }

        // Check if  phone already sent a request
        $alternativePhoneExists = DB::table('admin.parent_requests')
            ->where('phone', $request->phone)
            ->orWhere('alternative_phone', $request->alternative_phone)
            ->exists();

        if ($request->phone !== $request->request_phone) {
            return redirect()->back()->with('error', 'Oh snap! No request with the number you submitted .' . $request->phone);
        }
        if ($alternativePhoneExists) {
            return redirect()->back()->with('error', 'Oh snap! You have already send the request. We will update for progress');
        }

        try {
            $data = [
                'parent_name' => $request->parent_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'alternative_phone' => $request->alternative_phone,
                'student_name' => $request->student_name,
                'student_class' => $request->student_class,
                'relation' => $request->relation,
                'comments' => $request->comments,
                'created_at' => now()
            ];
            $data = $data + $schoolData;

            Parentrequest::create($data);
            if ($schoolData['status'] == 1) {
                $this->sendRegisteredNotification($schoolData['schema_name'], $request);
            } else {
                $this->sendUnRegisteredNotification($schoolData, $request);
            }
            return redirect('/')->with('success', 'Thanks!! Your request submitted successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error submitting request. Please try again later.');
        }
    }
    public function sendRegisteredNotification($schema_name, $request): bool
    {
        try {
            // Get school admins or all users with permission to add students/parents
            $admins = DB::table('shulesoft.users')
                ->select('name', 'email', 'phone', 'schema_name', 'sid', 'table')
                ->distinct()
                ->where(function ($query) use ($schema_name) {
                    $query->whereIn('role_id', function ($subquery) use ($schema_name) {
                        $subquery->select('role_id')
                            ->from('shulesoft.role_permission')
                            ->where('schema_name', $schema_name)
                            ->where('permission_id', 2);
                    })
                        ->orWhere('usertype', 'ilike', 'admin%');
                })
                ->where('schema_name', $schema_name)
                ->get();
            if ($admins->isEmpty()) {
                Log::error('No admins found with required permissions in schema: ' . $schema_name);
                return false;
            }

            $email_content = [];
            $sms_content = [];
            foreach ($admins as $key => $admin) {

                $emailSubject = 'New Parent Awaits Access - Action Required';

                $emailBody = "Dear {$admin->name},\n\n"
                    . "A parent, {$request->parent_name}, has attempted to access ShuleSoft using the phone number {$request->phone}, "
                    . "but their details are not yet registered in your school's system.\n\n"
                    . "Parent Details:\n"
                    . "Student: {$request->student_name}\n"
                    . "Class: {$request->student_class}\n"
                    . "Alternative Contact: {$request->alternative_phone}\n\n"
                    . "Required Action:\n"
                    . "Please register this parent in ShuleSoft within 48 hours to ensure they can track their child's progress.\n\n"
                    . "Register Parent Now\n\n"
                    . "Note: Delays may lead to parent frustration and missed engagement opportunities.\n\n"
                    . "Best regards,\n"
                    . "ShuleSoft Team.";


                $smsBody = "Dear {$admin->name}, Parent {$request->parent_name} "
                    . "(Phone: {$request->phone}) tried accessing ShuleSoft but isn't registered. "
                    . "Student: {$request->student_name}, Class {$request->student_class}. "
                    . "Register now: https://{$schema_name}.shulesoft.africa/parents/add";
                $email_content[] = [
                    'body' => $emailBody,
                    'subject' => $emailSubject,
                    'user_id' => $admin->sid,
                    'table' => $admin->table,
                    'status' => 0,
                    'email' => $admin->email
                ];
                $sms_content[] = [
                    'body' => $smsBody,
                    'phone_number' => $admin->phone,
                    'type' => 1,
                    'user_sid' => $admin->sid,
                    'sent_from' => 'quick-sms',
                    'status' => 0,
                    'schema_name' => 'public',
                    'priority' => 1
                ];
            }
            DB::table('shulesoft.sms')->insert($sms_content);
            DB::table('public.email')->insert($email_content);
            return true;
        } catch (\Exception $e) {
            Log::error('Error sending parent request notification: ' . $e->getMessage());
            return false;
        }
    }
    public function sendUnRegisteredNotification($schoolData, $request): bool
    {
        try {
            $emailSubject = 'Request FROM your Parents - Can Your School Meet Their Needs?';

            $emailBody = "Dear School Admin,\n\n"
                . "We recently received a request from a parent at {$schoolData['school_name']} seeking access to their child's academic updates via ShuleSoft. "
                . "Unfortunately, your school is not yet onboarded.\n\n"
                . "Parent Demand Evidence:\n"
                . "Parent: {$request->parent_name}\n"
                . "Student: {$request->student_name}, {$request->student_class}\n"
                . "Contact: {$request->phone} or " . ($request->email ? " / {$request->email}" : "") . "\n"
                . ($request->comments ? "Message: \"{$request->comments}\"\n\n" : "\n")
                . "Why This Matters:\n"
                . "1. Parents expect digital access to grades and teacher feedback and an easy option to pay for their school fee via ShuleSoft.\n"
                . "2. Competitor schools using ShuleSoft report 30% higher parent satisfaction.\n"
                . "3. Free trial available - No risk to test the platform. We can offer you a free trial to see how ShuleSoft works\n\n"
                . "Next Steps:\n"
                . "Schedule a Demo Now to see how ShuleSoft works and Join Reply \"YES\" to receive our onboarding guide.\n\n"
                . "Don't ignore your customer, Act now!, we are here to assist\n\n"
                . "ShuleSoft Team.\n"
                . "Making Effectiveness Possible.";

            $smsBody = "Dear {$schoolData['school_name']}, your customer (parent) {$request->parent_name} "
                . "of phone ({$request->phone}) wants to access student {$request->student_name} "
                . "of Class {$request->student_class} in ShuleSoft. Give your parents the Freedom to Experience "
                . "their student academics via the ShuleSoft App. Join hundreds of schools using ShuleSoft! "
                . "Click here to Register your school: https://shulesoft.africa/join-now. Or Reply YES for more info.";
            $email = [
                'body' => $emailBody,
                'subject' => $emailSubject,
                'email' => $schoolData['school_email'],
                'table' => '',
                'user_id' => 1,
                'status' => 0
            ];
            $sms = [
                'body' => $smsBody,
                'phone_number' => $schoolData['school_phone'],
                'type' => 1,
                'sent_from' => 'quick-sms',
                'status' => 0,
                'schema_name' => 'public',
                'priority' => 1
            ];

            DB::table('public.email')->insert($email);

            DB::table('shulesoft.sms')->insert($sms);

            return true;
        } catch (\Exception $e) {
            Log::error('Error sending unregistered school notification: ' . $e->getMessage());
            return false;
        }
        return false;
    }

    public function searchSchool()
    {
        $search = request('search');
        $clients = DB::table('admin.clients')->where('name', 'ilike', '%' . $search . '%')->orWhere('username', 'ilike', '%' . $search . '%')->get();
        return response()->json($clients);
    }
}
