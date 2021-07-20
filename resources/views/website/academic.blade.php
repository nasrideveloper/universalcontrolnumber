@extends('website.layout')
@section('content')
<!--<script>
    var BASE_URL = '{{url('')}}';</script>
<style>.hide{display: none;}</style>
<script  src="<?= url('public') ?>/intlTelInput/js/intlTelInput.js"></script>
<script  src="<?= url('public') ?>/intlTelInput/js/customTelInput.js"></script>-->
<!--<link rel="stylesheet" href="{{url('public/intlTelInput/css/intlTelInput.css')}}" async>-->
<link href="https://demo.shulesoft.com/public/assets/custom_gante.css" rel="stylesheet">
<link rel="stylesheet" href="https://demo.shulesoft.com/public/assets/css/signature-pad.css">


<main>
    <section class="slice pb-50 bg-gradient-primary">

        <div class="container  pt-lg">
            <div class="col-lg-6">


                <h5 class="h3 display-5 text-white">Academic Management</h5>

            </div>
        </div>
    </section>


    <section class="slice slice-lg">
        <div class="container">
            <h3 class="w-500 text-center">Feature Overview Academic Management</h3>
            <div class="py-6">
                <div class="row row-grid justify-content-between">

                    <div class="col-lg-6">

                   
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Exam Management</h5>
                            <li>
                                Create exams according to your school with variety of properties,time and venue.
                            </li>
                            <li>
                                Add,Edit, Delete exam schedule and notify parents & staffs responsible.
                            </li>
                            <li>
                                Flexible for teachers to enter marks for each student, as well as through import procedures from an excel file.
                            </li>
                            <li>
                                Records and stores exam results with inbuilt reports you can preview and publish them too.
                            </li>

                        </ul>

                    </div>
                    <div class="col-lg-6">
                 
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon report.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Generate Detailed Reports</h5>
                            <li>
                                Single and Combined exam report.
                            </li>
                            <li>
                                Continuous assessment report.
                            </li>
                            <li>
                            Customized student report cards.
                            </li>
 <li>
 Performance evaluation graphs, statistical analysis and much more.
                            </li>
                            <li>
                                Instantly send exam result alerts & notifications to parents.
                            </li>
                          

                        </ul>

                    </div>

                </div>
                <div class="row row-grid justify-content-between">

                    <div class="col-lg-6">

                   
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon attendance.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Attendance Management</h5>
                            <li>
                            Enable school to know and track attendance and get statistics in a specified period of time.
                            </li>
                            <li>
                                Add and view student & employee attendance.
                            </li>
                            <li>
                                Add and view exam attendance
                            </li>
                            <li>
                                Assign teacher on duty and notify them.
                            </li>
                   

                        </ul>

                    </div>
                    <div class="col-lg-6">
                 
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon calendar.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Timetable Management</h5>
                            <li>
                            Each student will be able to know at what time on what day he/she supposed to study what.
                            </li>
                            <li>
                               Easily manage classroom allocations.
                            </li>
                            <li>
                            Effortlessly allocate subject to the teacher.
                            </li>

                            <li>
                                Instantly send timetable alerts & notifications to parents.
                            </li>
                          

                        </ul>

                    </div>

                </div>
            </div>

        </div>
    </section>


    <section class="slice slice-lg  bg-dark">
        <div class="container">
            <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-6">

                    <h2 class="text-white mt-4 mb-4">Want to see the modules in action?</h2>
                    <div>
                        <a class="btn  btn-outline-warning mt-3" href="join-now">Join ShuleSoft Now</a>
                    </div>

                </div>



            </div>
    </section>
</main>





@endsection