    <?php

    namespace App\Http\Controllers;

    use DB;
    use Illuminate\Support\Facades\Log;
    use App\Jobs\SendEmailJob;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Support\Facades\App;
    class SupportController extends Controller {

        /**
         * Display a listing of the resource.
         *
         * @return \Illuminate\Http\Response
         */
        public function index() {
            return view('help.homepage.home');
        }

        /**
         * Display the specified resource.
         *
         * @param  int  $id
         * @return \Illuminate\Http\Response
         */
        public function show($folder, $folder2 = null, $file = null) {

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

        public function contact_us() {

            $allData = [];

            $allData['name'] = strip_tags(request('name'));
            $allData['email'] = strip_tags(request('email'));
            $allData['message'] = strip_tags(request('message'));
            $allData['phone'] = strip_tags(request('phone'));
            $allData['form-type'] = strip_tags(request('form-type'));
            $bad_url = ['sex', 'girls', 'dating', '$', 'Bitcoins', 'fuck', 'na6bi', 'tinyurl', 'casino', 'Cryptocurrency'];
            foreach ($bad_url as $value) {
                if (preg_match('/' . strtolower($value) . '/i', strtolower($allData['message']))) {
                    return 'Bad Words supplied';
                }
            }
            if (filter_var(request('email'), FILTER_VALIDATE_EMAIL)) {

                DB::table('admin.website_contact_us')->insert([
                    'name' => $allData['name'],
                    'phone' => $allData['phone'],
                    'email' => $allData['email'],
                    'message' => $allData['message']
                ]);
                DB::table('public.email')->insert([
                    'body' => request('message') . ' <br/> Message From: ' . request('name'),
                    'subject' => 'ShuleSoft Contact Us Request',
                    'email' => 'shulesoftafrica@gmail.com',
                    'table' => 'setting',
                    'user_id' => 1,
                    'status' => 0
                ]);
                DB::table('public.email')->insert([
                    'body' => request('message') . ' <br/> Message From: ' . request('name'),
                    'subject' => 'ShuleSoft Contact Us Request',
                    'email' => 'sales@shulesoft.com',
                    'table' => 'setting',
                    'user_id' => 1,
                    'status' => 0
                ]);

                DB::table('public.email')->insert([
                    'body' => 'Hello ' . ucwords(strtolower(request('name'))) . '. <br/>'
                    . 'We have received your message and would like to thank you for writing to us. If your inquiry is urgent, please use the telephone number listed below to talk to one of our staff members. Otherwise, we will reply by email as soon as possible. <br/> Talk to you soon.'
                    . '<br/>'
                    . 'ShuleSoft Team',
                    'subject' => 'ShuleSoft Contact Us Request',
                    'email' => request('email'),
                    'table' => 'setting',
                    'user_id' => 1,
                    'status' => 0
                ]);

                /* Log::info("Request Cycle with Queues Begins");
                $emailJob = (new SendEmailJob($allData))->delay(Carbon::now()->addSeconds(3));

                dispatch($emailJob);
                Log::info("Request Cycle with Queues Ends"); */
                return 'data';
            } else {
                return 'Wrong email address';
            }
        }

        public function demo_request() {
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

            /* Log::info("Request Cycle with Queues Begins");
            $emailJob = (new SendEmailJob($allData))->delay(Carbon::now()->addSeconds(3));

            dispatch($emailJob);
            Log::info("Request Cycle with Queues Ends"); */

            return 'data';
        }

        public function send_message($school, $body) {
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

            DB::table('public.sms')->insert([
                'body' => 'Hello ' . ucwords(strtolower(request('name'))) . '. '
                . 'We have received your request and we will call you soon to arrange a day/time to show you in fully how ShuleSoft works and steps on how to join and use it in your school. Kindly prepare your computer with a reliable internet connection during online presentation. If your inquiry is urgent, please call this number, Otherwise, we will call you as soon as possible. Karibu',
                'phone_number' => request('phone'),
                'type' => 0,
                'user_id' => 1,
                'sent_from' => 'whatsapp,phonesms',
                'status' => 0
            ]);
            $level = '';
            if(request('classlevel') != ''){
                $level = 'School Level - ';
                foreach(request('classlevel') as $schoollevel){
                    $level .= $schoollevel.' - ';
                }
            }
            $message =  'Contact Person Details'. chr(10) . 'Full Name:' . request('name'). chr(10) . 'Phone:' . request('phone'). chr(10) . 'Email:' . request('email') . chr(10) . 'Title:' . request('title') . chr(10) . $level;
            DB::table('public.sms')->insert([
                'body' => 'Hello, New Customer on Board Request from ShuleSoft Website: Customer Name: ' . request('name') . ', Title: ' . request('title') . ' School Name:' . $school->name . ' (' . $school->region . ')' . ', Phone: ' . request('phone') . ', Address: ' . request('address') . ' Call  or Confirm with this Client'.$message,
                'phone_number' => request('school_zone'),
                'type' => 0,
                'user_id' => 1,
                'sent_from' => 'whatsapp,phonesms',
                'status' => 0
            ]);
            DB::table('public.sms')->insert([
                'body' => 'Hello, New Customer on Board Request: Customer Name: ' . request('name') . ', Title: ' . request('title') . ' School Name:' . $school->name .', Phone: ' . request('phone') . ', Address: ' . request('address') . ' Call  or Confirm with this Client'.$message,
                'phone_number' => request('school_zone'),
                'type' => 0,
                'user_id' => 1,
                'sent_from' => 'whatsapp,phonesms',
                'status' => 0
            ]);

            DB::table('public.email')->insert([
                'body' => 'Hello, New Customer on Board : Customer Name: ' . request('name') . ', Title: ' . request('title') . ' School Name:' . $school->name . ' (' . $school->region . ')' . ', Phone: ' . request('phone') . ', Address: ' . request('address') . ' . Call  or Confirm with Sales Team',
                'subject' => 'ShuleSoft  Join Request',
                'email' => 'sales@shulesoft.com',
                'table' => 'setting',
                'user_id' => 1,
                'status' => 0
            ]);
        }

        public function join_now_request() {
            if (strlen(request('name')) < 1  || strlen(request('phone')) < 5) {
            
                echo json_encode(array(
                    'status' => 'warning',
                    'message' => 'Warning: Please submit all details'
                ));
            } else {

                if ((int) request('school_id') == 0 ) {
                    $school_id = DB::table('schools')->insertGetId(['name' => request('username')]);
                } else {
                    $school_id = request('school_id');
                }
                $school = \App\Model\School::where('id', $school_id)->first();
            //  dd($school->ward_id);
                DB::table('admin.website_join_shulesoft')->insert([
                    'school_id' => $school_id,
                    'school_name' => $school->name,
                    'school_address' => !empty($school) && !empty($school->ward) ?  $school->ward->name . ' ' . $school->ward->district->name . ' ' . $school->ward->district->region->name : 'Dar es Salaam',
                    'country_id' => request('country_id'),
                    'contact_name' => request('name'),
                    'contact_phone' => request('phone'),
                    'contact_email' => request('email'),
                    'signature' => str_replace(' ', '+', request('signature')),
                    'school_level' => json_encode(request('classlevel'))
                ]);
                
                $username = strlen(request('username')) > 3 ?
                        preg_replace('/[^a-z]/', null, strtolower(request('username'))) :
                        preg_replace('/[^a-z]/', null, strtolower($school->name));
                        $code = rand(343, 32323);
                if(empty(DB::table('clients')->where('username', $username)->first())){
                        DB::table('admin.clients')->insert([
                    'name' => $school->name,
                    'address' => !empty($school) && !empty($school->ward)  ?  $school->ward->name . ' ' . $school->ward->district->name . ' ' . $school->ward->district->region->name : 'Dar es Salaam',
                    'phone' => request('phone'),
                    'email' => request('email'),
                    'region_id'=>  !empty($school) && !empty($school->ward)  ?  $school->ward->district->region_id  : 2,
                    'status' => 3,
                    'code' => $code,
                    'email_verified' => 0,
                    'phone_verified' => 0,
                    'username' => $username
                ]);
            }

                $this->send_verification_code($code, $username);

                $body = '<h2>Join ShuleSoft Request:</h2>'
                        . ' <br/> School Name: ' . $school->name . '<br/>'
                        . 'School Address: '. !empty($school)  && !empty($school->ward) ?  $school->ward->name . ' ' . $school->ward->district->name . ' ' . $school->ward->district->region->name : request('phone'). '<br/>'
                        . 'School Level: ' . json_encode(request('classlevel')) . '<br/>'
                        . '<br/><h3>Contact Person Details</h3>'
                        . '<br/>Name:' . request('name')
                        . '<br/>Phone:' . request('phone')
                        . '<br/>Email:' . request('email');
                $user = DB::table('users')->where('status', 1)->first();
                DB::table('tasks')->insert(['activity' => $body, 'date' => 'now()', 'time' => 'now()', 'user_id' => $user->id, 'priority' => 1, 'action' => '', 'to_user_id' => $user->id, 'task_type_id' => 11]);

                $this->send_message($school, $body);

                /* Log::info("Request Cycle with Queues Begins");
                $emailJob = (new SendEmailJob($allData))->delay(Carbon::now()->addSeconds(3));

                dispatch($emailJob);
                Log::info("Request Cycle with Queues Ends"); */
                
                return redirect('success');

                return json_encode(array(
                    'status' => 'success',
                    'message' => 'Your message has been sent, will get back to you as soon as we receive it!'
                ));
            }
        }

        public function send_verification_code($code = null, $username = null) {
            DB::table('public.email')->insert([
                'body' => 'Hello <b>' . ucwords(strtolower(request('name'))) . '</b>. <br/>'
                . 'We have received your request. <br/>'
                . '<b>Your Verification Code is :  <strong style="font-size:19px">' . $code . '</strong></b>'
                . '<br/><b></b><br/>'
                . '<a href="https://' . $username . '.shulesoft.com/install/index?c=_r223j&code=' . sha1($code) . '">Click to Proceed with Installation</a> <br/> Regards.'
                . '<br/>'
                . 'ShuleSoft Team',
                'subject' => 'ShuleSoft : Verification Message',
                'email' => request('email'),
                'table' => 'setting',
                'user_id' => 1,
                'status' => 0
            ]);

            DB::table('public.sms')->insert([
                'body' => 'Hello ' . ucwords(strtolower(request('name'))) . '. '
                . 'ShuleSoft Verification code is ' . $code,
                'phone_number' => request('phone'),
                'type' => 1,
                'user_id' => 1,
                'status' => 0
            ]);
        }

        public function download_brochure() {

            return response()->download('shulesoft-brochure.pdf', 'ShuleSoft-Brochure.pdf');
            //ShuleSoft-Agreement-Form.docx
        }

        public function download_agreement_form() {

            return response()->download('ShuleSoft-Agreement-Form.pdf', 'ShuleSoft Agreement Form.pdf');
        }

        public function add_new_school() {
        
            $ward = request('location');
            $location = \App\Model\Ward::where('id', $ward)->first();
            if (strlen(request('school_name')) < 3 && strlen(request('registration_number')) < 3) {
                return 'Woops: School name or Registration Number must be valid';
            }
        //   dd($location);
            DB::table('admin.schools')->insert([
                'region' => $location->district->region->name,
                'district' => $location->district->name,
                'ward' => $location->name,
                'ward_id' => $location->id,
                'name' => request('school_name'),
                'ownership' => request('ownership'),
                'type' => request('level'),
                'registration_number' => request('registration_number'),
                'status' => 0
            ]);
        //    DB::statement('REFRESH MATERIALIZED VIEW admin.all_setting');
        
        }

        public function register() {
            $this->validate(request(), [
                'email' => 'required|unique:applicants,email',
                'phone' => 'required|unique:applicants,phone',
            ]);
            $applicant_id = DB::table('admin.applicants')->insertGetId(request()->except('_token'));
            $applicant = DB::table('admin.applicants')->where('id', $applicant_id)->first();
            $message = view('emails.associate');
            $patterns = array(
                '/#name/i', '/#link/i',
            );
            $url = 'https://admin.shulesoft.com/background/registerApplicant/' . encrypt($applicant_id);
            $replacements = array(
                $applicant->name, $url
            );
            //send sms
            $sms = preg_replace($patterns, $replacements, $message);
            $obj = array('body' => $sms, 'subject' => 'ShuleSoft Associate', 'email' => $applicant->email);
            DB::table('public.email')->insert($obj);
            $status['status'] = 'Thanks, email has been sent with more details.';
            return view('website.feedback', $status);
        }

    }
