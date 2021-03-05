

@extends('website.layout')
@section('content')


    <?php
    use App\Model\All_setting;
    //use Illuminate\Support\Facades\DB;


  //  $schools_details = All_setting::with(['all_logs'])->orderBy('schema_name','ASC')
//        ->paginate(16);
    $schools_details = All_setting::
    whereNotIn("schema_name",['accounts','public','admin'])->where('payment_status',1)
        ->select('sname','photo','schema_name','address')
        ->paginate(16);

    $total_schools=DB::table('admin.all_classlevel')->count();
            //Query for schools with logs, sort them in descending order
    //$schools_details = DB::select('select  count(b.*), a."schema_name",a.photo,a.schema_name,a.sname,a.address from admin.all_setting a join admin.all_log b on a."schema_name"=b."schema_name" where a."schema_name" not in (\'accounts\',\'public\',\'admin\') and a."payment_status"=1 group by a."schema_name",a.photo,a.schema_name,a.sname,a.address order by count desc;');


//    $schools_details = All_setting::
//        join('admin.all_log','all_setting.schema_name','=','all_log.schema_name')
//        ->select('count(b.*)','all_setting.schema_name','all_setting.photo','all_setting.sname','all_setting.address')
//        ->groupBy('all_setting.schema_name','all_setting.photo','all_setting.schema_name','all_setting.sname','all_setting.address')
//        ->orderByDesc('count')
//        ->paginate(16);

     function get_gradient($num, $min = 0, $max = 100, $reverse = true) {
        if($reverse==true)
            $num = $max-$num;

        $middle = ( $min + $max ) / 2;
        $scale = 255 / ( $middle - $min );


        if ($num <= $min)
            return "FF0000";    # lower boundary
        if ($num >= $max)
            return "00FF00";    # upper boundary

        if ( $num < $middle ) {
            return sprintf("FF%02X00", ( $num - $min ) * $scale );
        }
        else {
            return sprintf("%02XFF00", 255 - ( ( $num - $middle ) * $scale ) );
        }
    }
    ?>
    <main>
    <section class="section-rotate">
        <div class="section-inner bg-gradient-primary"></div>
        <!--Illustration -->
        <div class="pt-5 position-absolute middle right-0 col-lg-6 col-xl-6 d-none d-lg-block">
            <img alt="ShuleSoft School Management System, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/svg/landing.svg" class="img-fluid lozad">
           
        </div>
        <!-- SVG shapes background -->
        <div class="bg-absolute-cover bg-size--contain d-flex align-items-center">
            <figure class="w-100">

                <svg preserveAspectRatio="none" x="0px" y="0px" viewBox="0 0 1506.3 578.7" xmlns="http://www.w3.org/2000/svg">
                    <path class="shape-fill-purple" d="M 147.269 295.566 C 147.914 293.9 149.399 292.705 151.164 292.431 L 167.694 289.863 C 169.459 289.588 171.236 290.277 172.356 291.668 L 182.845 304.699 C 183.965 306.091 184.258 307.974 183.613 309.64 L 177.572 325.239 C 176.927 326.905 175.442 328.1 173.677 328.375 L 157.147 330.943 C 155.382 331.217 153.605 330.529 152.485 329.137 L 141.996 316.106 C 140.876 314.714 140.583 312.831 141.228 311.165 L 147.269 295.566 Z"
                    />
                    <path class="shape-fill-green" d="M 92.927 474.881 C 93.309 473.896 94.187 473.19 95.23 473.028 L 105.002 471.51 C 106.045 471.347 107.096 471.754 107.758 472.577 L 113.959 480.28 C 114.621 481.103 114.794 482.216 114.413 483.201 L 110.841 492.423 C 110.46 493.408 109.582 494.114 108.539 494.277 L 98.767 495.795 C 97.723 495.957 96.673 495.55 96.011 494.727 L 89.81 487.024 C 89.148 486.201 88.975 485.088 89.356 484.103 L 92.927 474.881 Z"
                    />
                    <path class="shape-fill-teal" d="M 34.176 36.897 C 34.821 35.231 36.306 34.036 38.071 33.762 L 54.601 31.194 C 56.366 30.919 58.143 31.608 59.263 32.999 L 69.752 46.03 C 70.872 47.422 71.165 49.305 70.52 50.971 L 64.479 66.57 C 63.834 68.236 62.349 69.431 60.584 69.706 L 44.054 72.274 C 42.289 72.548 40.512 71.86 39.392 70.468 L 28.903 57.437 C 27.783 56.045 27.49 54.162 28.135 52.496 L 34.176 36.897 Z"
                    />
                    <path class="shape-fill-blue" d="M 975.636 9.762 C 976.101 8.561 977.171 7.7 978.443 7.502 L 990.354 5.652 C 991.626 5.454 992.907 5.95 993.714 6.953 L 1001.272 16.343 C 1002.079 17.346 1002.29 18.703 1001.826 19.903 L 997.472 31.144 C 997.008 32.344 995.938 33.205 994.666 33.403 L 982.754 35.254 C 981.483 35.451 980.202 34.956 979.395 33.953 L 971.837 24.563 C 971.03 23.559 970.818 22.203 971.283 21.002 L 975.636 9.762 Z"
                    />
                    <path class="shape-fill-gray-dark" d="M 1417.759 409.863 C 1418.404 408.197 1419.889 407.002 1421.654 406.728 L 1438.184 404.16 C 1439.949 403.885 1441.726 404.574 1442.846 405.965 L 1453.335 418.996 C 1454.455 420.388 1454.748 422.271 1454.103 423.937 L 1448.062 439.536 C 1447.417 441.202 1445.932 442.397 1444.167 442.672 L 1427.637 445.24 C 1425.872 445.514 1424.095 444.826 1422.975 443.434 L 1412.486 430.403 C 1411.366 429.011 1411.073 427.128 1411.718 425.462 L 1417.759 409.863 Z"
                    />
                    <path class="shape-fill-orange" d="M 1313.903 202.809 C 1314.266 201.873 1315.1 201.201 1316.092 201.047 L 1325.381 199.604 C 1326.373 199.449 1327.372 199.837 1328.001 200.618 L 1333.895 207.941 C 1334.525 208.723 1334.689 209.782 1334.327 210.718 L 1330.932 219.484 C 1330.57 220.42 1329.735 221.092 1328.743 221.246 L 1319.454 222.689 C 1318.462 222.843 1317.464 222.457 1316.834 221.674 L 1310.94 214.351 C 1310.31 213.569 1310.146 212.511 1310.508 211.575 L 1313.903 202.809 Z"
                    />
                    <path class="shape-fill-red" d="M 1084.395 506.137 C 1084.908 504.812 1086.09 503.861 1087.494 503.643 L 1100.645 501.6 C 1102.049 501.381 1103.463 501.929 1104.354 503.036 L 1112.699 513.403 C 1113.59 514.51 1113.823 516.009 1113.31 517.334 L 1108.504 529.744 C 1107.99 531.07 1106.809 532.02 1105.405 532.239 L 1092.254 534.282 C 1090.85 534.5 1089.436 533.953 1088.545 532.845 L 1080.2 522.478 C 1079.309 521.371 1079.076 519.873 1079.589 518.547 L 1084.395 506.137 Z"
                    />
                </svg>

            </figure>
        </div>
        <!-- Hero container -->
        <div class="container pt-lg pb-xl-md position-relative zindex-100">
            <div class="row">
                <div class="col-lg-5 text-center text-lg-left">
                    <!--<a href="#" class="alert alert-news" data-toggle="tooltip" data-original-title="Learn more">
                        <span class="badge badge-pill badge-warning">New</span>
                        <span class="alert-content">Automatic reconciliation</span>
                        <i class="far fa-angle-right"></i>
                    </a>-->
                    <div class="">
                        <h2 class="text-white my-4">
                            <span class="display-4 font-weight-light">A Real Solution to Real Problems</span>
                            <span class="d-block">ShuleSoft <strong class="font-weight-light">School Management System</strong></span>
                        </h2>
                        <p class="lead text-white">ShuleSoft is an extensible, scalable and easy to use school management system that  simplifies school operations and interconnects parents, teachers, students and other school stakeholders</p>
                        <div class="mt-5">
                            
                            <!-- <a href="#ss_features" class="btn btn-outline-white btn-circle btn-translate--hover btn-icon d-none d-xl-inline-block scroll-me mr-4">
                                <span class="btn-inner--icon"><i class="fas fa-file-alt"></i></span>
                                <span class="btn-inner--text">Explore Features</span>
                            </a> -->
                            <a href="https://youtu.be/NDiqQeyl1UE" class="btn btn-white buttn btn-circle btn-translate--hover btn-icon  d-xl-inline-block scroll-me mr-6" data-fancybox>
                            <span class="btn-inner--text">Watch Now</span>
                            <span class="btn-inner--icon"> <i class="far fa-play"></i></span>
                            </a>

                           
                        </div>
                       
       

                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="container">
  <div class="row">
    <div class="col-sm">
    <div class="text-center">
                                <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/ux-design.svg" class="img-saturate lozad img-fluid" style="width: 100px;">
                            </div>
                            <div class="px-4 pb-5 text-center">
                                <p class="btn btn-sm btn-secondary btn-circle">Intuitive User Experience</p>
                                <p class=" mt-4">ShuleSoft is easy to use and simple to learn, consistent and clearly organized. You will always find what you're looking for</p>
                            </div>
    </div>
    <div class="col-sm">
    <div class=" text-center">
                                <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/deadline.svg" class="img-saturate lozad img-fluid" style="width: 100px;">
                            </div>
                            <div class="px-4 pb-5 text-center">
                                <p  class="btn btn-sm btn-secondary btn-circle">Low Load Time</p>
                                <p class="mt-4">ShuleSoft is backed by powerful and high performing servers that makes it run very fast</p>
                            </div>
    </div>
    <div class="col-sm">
    <div class=" text-center">
                                <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/discussion.svg" class="img-saturate lozad img-fluid" style="width: 100px;">
                            </div>
                            <div class="px-4 pb-5 text-center">
                                <p class="btn btn-sm btn-secondary btn-circle">24/7 Support</p>
                                <p class="mt-4">With multiple means of support (tickets, SMS, calls and on site), we support schools, parents and partners that use ShuleSoft </p>
                            </div>
    </div>
  </div>
  <div class="text-center mt-5">
  <h2>Eliminate the Paperwork from your Organisation</h2>
  <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/system.svg" class="img-saturate lozad py-5 img-fluid" style="width: 300px;">
                <p><strong class="text-primary">*!</strong> Our clients and users enjoy the system that minimize their expenses , If you want your school to start using ShuleSoft<br> <a class="btn  btn-outline-warning mt-3" href="join-now">Start your journey today!</a> </p>
            </div>
</div>
    <!-- <section id="how" class="slice">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <div data-animate-hover="1" data-toggle="hidden">
                        <div class="card shadow animate-this border-0">
                            <div class="py-5 text-center">
                                <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/ux-design.svg" class="img-saturate lozad" style="width: 100px;">
                            </div>
                            <div class="px-4 pb-5 text-center">
                                <p class="btn btn-sm btn-secondary btn-circle">Intuitive User Experience</p>
                                <p class=" mt-4">ShuleSoft is easy to use and simple to learn, consistent and clearly organized. You will always find what you're looking for</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <div data-animate-hover="1" data-toggle="hidden">
                        <div class="card shadow animate-this border-0">
                            <div class="py-5 text-center">
                                <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/deadline.svg" class="img-saturate lozad" style="width: 100px;">
                            </div>
                            <div class="px-4 pb-5 text-center">
                                <p  class="btn btn-sm btn-secondary btn-circle">Low Load Time</p>
                                <p class="mt-4">ShuleSoft is backed by powerful and high performing servers that makes it run very fast</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <div data-animate-hover="1" data-toggle="hidden">
                        <div class="card shadow border-0 animate-this bg-gradient-primary">
                            <div class="py-5 text-center">
                                <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/discussion.svg" class="img-saturate lozad" style="width: 100px;">
                            </div>
                            <div class="px-4 pb-5 text-center">
                                <p class="btn btn-sm btn-secondary btn-circle">24/7 Support</p>
                                <p class="mt-4 text-white">With multiple means of support (tickets, SMS, calls and on site), we support schools, parents and partners that use ShuleSoft </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="fluid-paragraph text-center mt-5">
                <p><strong class="text-primary">*!</strong> Our clients and users enjoy the flexibility to send us any recommendations and suggestions of new features to improve ShuleSoft and their overall experience within the system<br> If you want your school to start using ShuleSoft, please <a class="btn btn-sm btn-outline-warning" href="join-now">click here</a> </p>
            </div>
        </div>
    </section> -->



   
<!-- 
        <section class="slice slice-lg pb-200 bg-cover bg-size--cover" style="background-image: url('template/assets/img/backgrounds/shulesoft_back.jpg');">
            <span class="mask bg-dark opacity-8"></span>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="pt-lg-xl pb-lg-md text-center">
                            <h2 class="heading display-4 text-white mb-2">ShuleSoft Overview</h2>
                            <div class="row justify-content-center">
                                <div class="col-lg-6">
                                    <p class="lead text-white lh-180">Understand how ShuleSoft works, its benefits and why schools are choosing to use it</p>
                                    <a href="https://youtu.be/NDiqQeyl1UE" class="btn btn-white btn-icon-only btn-zoom--hover rounded-circle mt-4" data-fancybox>
                                        <span class="btn-inner--icon"><i class="far fa-play"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
    <section class="slice bg-gradient-primary overflow-hidden">
        

        <div class="container">
  <div class="row justify-content-md-center">
  <div class="col col-lg-4 ">
  <div class="mb-md text-left text-white">
                <span class="badge badge-lg badge-success badge-pill">Why ShuleSoft?</span>
                <h3 class="mt-4 text-white">The benefits <strong class="font-weight-700">of using ShuleSoft</strong></h3>
                <div class="text-left mt-4 text-white">
                    <p class="lead lh-180">ShuleSoft has a number of benefits to the school using it that in turn leads to growth, improved performance and attaining school goals and objectives</p>
                </div>
            </div>
  </div>
    <div class="col col-lg-4">
    <div class="card shadow border-0 mb-4 mr-2" style="height:300px;">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-green rounded-circle">
                                    <i class="fa fa-address-book"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Organization of school information</h5>
                                </div>
                            </div>
                            <p class="mt-4">With ShuleSoft, all of your school information is organized into one place where you can easily access it, analyze and make a quick decision</p>
                        </div>
                    </div>
    </div>
    <div class="col-md-4">
    <div class="card shadow border-0 mb-4" style="height:300px;">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-orange rounded-circle">
                                    <i class="fa fa-building"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Effective Financial Management</h5>
                                </div>
                            </div>
                            <p class="mt-4">ShuleSoft automates school fees collection, allow easily creation of fee structure, generate school invoices, record revenue/expenses and easily generate financial statements</p>
                        </div>
                    </div>
    </div>
   
  </div>
  <div class="container">
  <div class="row">
  <div class="col-md-4">
    <div class="card shadow border-0 mb-4"style="height:300px;">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-green rounded-circle">
                                    <i class="fa fa-book-reader"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Streamline Communication</h5>
                                </div>
                            </div>
                            <p class="mt-4">All School information can reach parents and other stakeholders easily via inbuilt SMS/Email communication, web portal, and mobile app where each user can login</p>
                        </div>
                    </div>
                </div>

    <div class="col-md-4">
    <div class="card shadow border-0 mb-4" style="height:300px;">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-green rounded-circle">
                                    <i class="fa fa-school"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Improvement of school's academic performance</h5>
                                </div>
                            </div>
                            <p class="mt-4" style="font-size:13px;">With Few clicks, ShuleSoft generates academic reports including student report cards, consolidated reports, performance evaluation graphs, statistical analysis and much more, once you enter student marks. We save teachers time, helping them focus more on teaching</p>
                        </div>
                    </div>
    </div>
    <div class="col-md-4">
    <div class="card shadow border-0 mb-4" style="height:300px;">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-green rounded-circle">
                                    <i class="fa fa-folder-open"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Improved Accountability and Transparency</h5>
                                </div>
                            </div>
                            <p class="mt-4">ShuleSoft provides a transparent working processes. All reports and statistics are easily generated that leads to efficient and accountable staff.</p>
                        </div>
                    </div>
    </div>
   
   </div>
  </div>
</div>
</section>
        <!-- <div class="container position-relative zindex-100">
            <div class="mb-md text-center">
                <span class="badge badge-lg badge-success badge-pill">Why ShuleSoft?</span>
                <h3 class="mt-4">The benefits <strong class="font-weight-700">of using ShuleSoft</strong></h3>
                <div class="fluid-paragraph text-center mt-4">
                    <p class="lead lh-180">ShuleSoft has a number of benefits to the school using it that in turn leads to growth, improved performance and attaining school goals and objectives</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="card shadow border-0 mb-4">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-green rounded-circle">
                                    <i class="fa fa-address-book"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Organization of school information</h5>
                                </div>
                            </div>
                            <p class="mt-4">With ShuleSoft, all of your school information is organized into one place where you can easily access it, analyze and make a quick decision</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow border-0 mb-4">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-orange rounded-circle">
                                    <i class="fa fa-building"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Effective Financial Management</h5>
                                </div>
                            </div>
                            <p class="mt-4">ShuleSoft automates school fees collection, allow easily creation of fee structure, generate school invoices, record revenue/expenses and easily generate financial statements</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow border-0 mb-4">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-green rounded-circle">
                                    <i class="fa fa-book-reader"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Streamline Communication</h5>
                                </div>
                            </div>
                            <p class="mt-4">All School information can reach parents and other stakeholders easily via inbuilt SMS/Email communication, web portal, and mobile app where each user can login</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="card shadow border-0 mb-4">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-green rounded-circle">
                                    <i class="fa fa-school"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Improvement of school's academic performance</h5>
                                </div>
                            </div>
                            <p class="mt-4">With Few clicks, ShuleSoft generates academic reports including student report cards, consolidated reports, performance evaluation graphs, statistical analysis and much more, once teachers entered student marks. We save teachers time, helping them focus more on teaching</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow border-0 mb-4">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-green rounded-circle">
                                    <i class="fa fa-folder-open"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Improved Accountability and Transparency</h5>
                                </div>
                            </div>
                            <p class="mt-4">ShuleSoft provides a transparent working processes. All reports and statistics are easily generated that leads to efficient and accountable staff.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow border-0 mb-4">
                        <div class="card-body py-5">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-green rounded-circle">
                                    <i class="fa fa-question-circle"></i>
                                </div>
                                <div class="icon-text pl-4">
                                    <h5 class="font-weight-bold">Making Informed Decisions</h5>
                                </div>
                            </div>
                            <p class="mt-4">With ShuleSoft, all stored data helps the school get different statistics that help them make very informed decisions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

        <section class="slice pb-4 bg-gradient-dark ">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="text-white strong-600">We address every school's challenges</h1>
                    <div class="row justify-content-center mt-4">

                    </div>
                </div>
            </div>
           
            <div class="container">
                <div class="row row-grid justify-content-around">
                    <div class="col-lg-5 order-lg-2 align-self-center">
                        <div class="pr-md-4 text-center text-lg-left blockquote-border-left pl-4 blockquote-reverse">
                            <h3 class="text-white">Where <b>ShuleSoft</b> meets real problems</h3>
                            <p class="lead text-white my-4 ">
                            Our approach is on <b>listening</b> to our clients, gathering challenges and all inconveniences then address them in an <b>easy to use</b> and understand interface that clearly meets their needs
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1 align-self-end">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" src="template/assets/img/prv/img-6-1-800x600.jpg" class="img-center img-fluid">
                    </div>
                </div>
            </div>
        </section>

        <section class="slice slice-lg">
        <div class="container">
            
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 ">
                    <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/svg/payment.svg" class="img-saturate lozad img-fluid" style="width: 500px;">
                    </div>
                    <div class="col-lg-6">
                    <h5 class="h3">Accept Banks and Mobile Money Payments</h5>
                        <p class="lead my-4">
                        It's even easier now with ShuleSoft, pay for fees wherever you are. Get an instant notification of your payment. If you're a school, check payment reports to see real time payments of fees
                        </p>
                        <p class="lead my-4">
                        ShuleSoft works so well and maximizes savings.If you want your school to start using ShuleSoft<br> <a class="btn  btn-outline-warning mt-3" href="join-now">Start your journey today!</a>
                        </p>
                        
                           
                            
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- <section class="slice slice-lg pt-md-xl bg-secondary">
        <div class="container">
            <div class="mb-md text-center">
                <h3 class="h3">Accept Banks and Mobile Money Payments</h3>
                <div class="fluid-paragraph text-center mt-4">
                    <p class="lead lh-180">It's even easier now with ShuleSoft, pay for fees wherever you are. Get an instant notification of your payment. If you're a school, check payment reports to see real time payments of fees</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-2">
                </div>
                <div class="col-lg-8">
                    <a href="images/How-to-pay-in-ShuleSoft.jpg" data-fancybox="" data-caption="Online Payment">
                    <img alt="How to pay for school fees, ShuleSoft School Management System, Dar es Salaam, Tanzania, Africa Education Software" data-fancybox data-caption="How to pay for school fees" data-src="images/How-to-pay-in-ShuleSoft.jpg" class="img-center img-fluid rounded shadow fancybox lozad">
                    </a>
                </div>
                <div class="col-lg-2">
                </div>
                <!--<div class="col-lg-4">
                    <a href="template/assets/img/mno/airtel_money.jpg" data-fancybox data-caption="Airtel Money Payment">
                    <img alt="Image placeholder" data-fancybox data-caption="My caption" data-src="template/assets/img/mno/airtel_money.jpg" class="img-center img-fluid rounded ">
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="template/assets/img/mno/tigopesa.jpg" data-fancybox data-caption="TIGOPESA Payment">
                        <img alt="Image placeholder" data-fancybox data-caption="My caption" data-src="template/assets/img/mno/tigopesa.jpg" class="img-center img-fluid rounded ">
                    </a>

                </div>-->

            </div>
        </div>
    </section>
    <section class="slice slice-lg">
        <div class="container">
            
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5">
                        <h5 class="h3">Managing school life has never been easier</h5>
                        <p class="lead my-4">
                        ShuleSoft is tailored to your specific needs as a school. With more than 17 modules, ShuleSoft covers a wide range of features that help schools improve their performance
                        </p>
                        <p class="lead my-4">
                        ShuleSoft works so well because it was designed for schools. It brings your entire school community together, wherever they are.
                        </p>
                        
                                <a class="btn  btn-outline-warning mt-3 " href="{{url('modules')}}" >
                                View the modules</a>
                           
                    </div>
                    <div class="col-lg-6">
                        
                            <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/svg/landing.svg" class="img-saturate lozad img-fluid" style="width: 600px;">
                            
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- <section class="slice slice-lg" id="ss_features">
        <a href="#ss_features" class="tongue tongue-up tongue-secondary scroll-me"><i class="fas fa-angle-up"></i></a>
        <div class="container">
            <div class="mb-md text-center">
                <h3 class="h3">ShuleSoft Features</h3>
                <div class="fluid-paragraph text-center mt-4">
                    <p class="lead lh-180">ShuleSoft is tailored to your specific needs as a school. With more than 17 modules, ShuleSoft covers a wide range of features that help schools improve their performance</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-5">
                    <div class="d-flex align-items-start">
                        <div class="icon icon-lg icon-shape icon-green rounded-circle">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <div class="icon-text pl-4">
                            <h5>Professional Accounting</h5>
                            <p class="mb-0"><ul>
                                <li>Invoice & Receipts</li>
                                <li>Financial Statements<ul><li>balance sheets</li><li>income statements</li><li>cash flow statements</li></ul></li>
                                <li>Fee Structure Management</li>
                                <li>Know how much you need to collect</li>
                                <li>Get daily, weekly or monthly collection reports</li>
                            </ul></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-5">
                    <div class="d-flex align-items-start">
                        <div class="icon icon-lg icon-shape icon-green rounded-circle">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div class="icon-text pl-4">
                            <h5>Seamless Exam Reports <small>(all types)</small></h5>
                            <p class="mb-0">
                            <ul>
                                <li>Single exam reports</li>
                                <li>Continuous assessment reports</li>
                                <li>Consolidated sheets</li>
                                <li>Position, average, ranks and division</li>
                                <li>Print class and streams reports at a button click</li>
                            </ul>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-5">
                    <div class="d-flex align-items-start">
                        <div class="icon icon-lg icon-shape icon-green rounded-circle">
                            <i class="fas fa-envelope-open"></i>
                        </div>
                        <div class="icon-text pl-4">
                            <h5>Free SMS and Emails Communication</h5>
                            <p class="mb-0">
                            <ul>
                                <li>Send SMS to normal phones</li>
                                <li>Read SMS replies in the system</li>
                                <li>Send reminders on fees balance to parents</li>
                                <li>Send unlimited customized SMSs</li>
                            </ul>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-5">
                    <div class="d-flex align-items-start">
                        <div class="icon icon-lg icon-shape icon-green rounded-circle">
                            <i class="far fa-user-friends"></i>
                        </div>
                        <div class="icon-text pl-4">
                            <h5 class="font-weight-bold">Users Management <small>(Database)</small></h5>
                            <p class="mb-0">
                                <ul>
                                    <li>Parents</li>
                                    <li>Teachers</li>
                                    <li>Students</li>
                                    <li>Secretaries</li>
                                    <li>Drivers</li>
                                    <li>Other Staff members</li>
                                </ul>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-5">
                    <div class="d-flex align-items-start">
                        <div class="icon icon-lg icon-shape icon-green rounded-circle">
                            <i class="far fa-bus-school"></i>
                        </div>
                        <div class="icon-text pl-4">
                            <h5 class="font-weight-bold">Transport Routes Management</h5>
                            <p class="mb-0">
                            <ul>
                                <li>Add different routes with their fair</li>
                                <li>Add students to specific routes</li>
                                <li>Modify routes/Remove students from routes</li>
                            </ul>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-5">
                    <div class="d-flex align-items-start">
                        <div class="icon icon-lg icon-shape icon-green rounded-circle">
                            <i class="far fa-book"></i>
                        </div>
                        <div class="icon-text pl-4">
                            <h5 class="font-weight-bold">Subjects Management</h5>
                            <p class="mb-0">
                            <ul>
                                <li>Add and modify subjects</li>
                                <li>Specify grading system</li>
                                <li>Manage syllabus</li>
                                <li>Allocate teachers to subjects</li>
                            </ul>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
        <section class="slice bg-gradient-secondary overflow-hidden text-center" id="our-clients">
            <a href="#sct_call_to_action" class="tongue tongue-up tongue-secondary scroll-me"><i class="far fa-angle-up"></i></a>
            <div class="mb-md text-center">
                <!--You minus to give you a corres answer of more than-->
                <h3 class="h3">More than <b><?=$total_schools-1?>+</b>  schools are Loyal clients to ShuleSoft</h3>
                <div class="fluid-paragraph text-center mt-4">
                    <p class="lead lh-180">Our clients are a huge part of what we do, we remain loyal to them, supporting every of their step, this makes them truly loyal to our system and services. </p>
                </div>

            </div>
            <div class="container-fluid px-2 px-md-4 py-5 mx-auto">
    <div class="row d-flex justify-content-center">
        <div class="col-md-10 col-lg-9 col-xl-8">
            <div class="border-0 text-center">
                <h5 class="font-weight-bold mb-4">Why Schools Love ShuleSoft  System?</h5>
                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#carouselExampleIndicators" data-slide-to="0"></li>
                        <li data-target="#carouselExampleIndicators" data-slide-to="1" class="active"></li>
                        <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        <div class="carousel-item">
                            <div class="card border-0 card-0">
                                <div class="text-center py-3 px-4"> <img src="template/assets/img/schools/stfrancis.png" class="img-fluid profile-pic"> </div>
                                <h6>Madam Mecry</h6> <small>St.Francis Girls Secondary School</small>
                               
                                <p class="content mb-0 justify-content-around"> <span class="fas fa-quote-left p-2"></span>ShuleSoft is an all in one school management software. You have got everything in it. It manages accounts, Exams, fees collection,Attendances and so much more. <span class="fas fa-quote-right p-2"></span> </p> 
                               
                                
                            </div>
                        </div>
                        <div class="carousel-item active">
                            <div class="card border-0 card-0">
                            <div class="text-center py-3 px-4"> <img src="template/assets/img/schools/canossa.png" class="img-fluid profile-pic"> </div>
                                <h6>Sister Irene</h6> <small>Cannossa Secondary School</small>
                             
                                <p class="content mb-0 justify-content-center">   <span class="fas fa-quote-left p-2"></span> ShuleSoft has simplified our academic procedures  and communication between the school community thereby saving our valuable time as well as paper <span class="fas fa-quote-right p-2"></span> </p> 
                                    
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="card border-0 card-0">
                            <div class="text-center py-3 px-4"> <img src="template/assets/img/schools/atlasschools.png" class="img-fluid profile-pic"> </div>
                                <h6>Sir Efatha</h6> <small>Atlas Secondary School</small>
                              
                                <p class="content mb-0 justify-content-center">  <span class="fas fa-quote-left p-2"></span>This system is a great success for us. Thank you Team ShuleSoft for making us successful! <span class="fas fa-quote-right p-2"></span> </p> 
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
            <div class="container border-left border-right ">
                <div class="row">
                    <?php
                        $selection = ['badge-info','badge-warning','badge-primary'];
                        $i=0;
                    ?>
<!--                    @foreach($schools_details as $school_details)

                    <div class="col-lg-3 mb-5 mb-lg-2">
                        <div data-animate-hover="1" data-toggle="hidden">
                            <div class="card shadow animate-this border-0">
                                <div class="py-5 text-center">
                                    <img alt="{{$school_details->sname}}, School Management System, Dar es salaam Tanzania" data-src="{{'https://demo.shulesoft.com/storage/uploads/images/'.$school_details->photo}}" class="img-saturate lozad" style="width: 100px;">
                                </div>
                                <div class="px-4 pb-5 text-center">
                                    <a href="http://{{$school_details->schema_name.'.shulesoft.com'}}" target="_blank">{{$school_details->sname}}</a>
                                </div>
                                <div class="px-4 pb-5 text-center">
                                    <p>{{$school_details->address}}</p>
                                    <p class="text-black-50" style="background-color: {{'#'.get_gradient($i)}};">Hits: <strong>{{$school_details->count}}</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>
<?php $i=+60;?>

                    @endforeach-->


                </div>
<!--                <div class=" row text-center">
                    <div class="col-lg-4"></div>
                    <div class="col-lg-4">
                        {{$schools_details->fragment('our-clients')->links()}}
                    </div>
                    <div class="col-lg-4"></div>

                </div>-->
                <div class="fluid-paragraph text-center mt-5">
                    <p> Start using ShuleSoft now, <a class="btn btn-sm btn-outline-warning" href="{{url('join-now')}}">click here</a> </p>
                    <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fshulesoft%2F&tabs=timeline&width=340&height=70&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=true&appId=163562817176856" width="380" height="70" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true"></iframe>
                </div>
            </div>
        </section>
@endsection



