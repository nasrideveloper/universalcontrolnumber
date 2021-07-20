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


                <h5 class="h3 display-5 text-white">User Management</h5>

            </div>
        </div>
    </section>


    <section class="slice slice-lg">
        <div class="container">
            <h3 class="w-500 text-center">Feature Overview User Management</h3>
            <div class="py-6">
                <div class="row row-grid justify-content-between">

                    <div class="col-lg-6">

                   
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon users.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">User Management</h5>
                            <li>
                            Administrators can manage all  users using this module.
                            </li>
                            <li>
                                Add,Edit, Delete various users and according to your need.
                            </li>
                            <li>
                               Every user can access the system according to the privilege given to by the Administrators.
                            </li>
                            <li>
                            A student’s record holds family information, admissions  and has other handy sections for academic records,payment records. You can also keep detailed individual health records, insurance and much more.
                            </li>

                        </ul>

                    </div>
                    <div class="col-lg-6">
                 
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon staff.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Staff and Non-Staff</h5>
                            <li>
                                Employees attendance can be recorded into the system.
                            </li>
                            <li>
                            Teachers can do subject mark entry and publish results.
                            </li>
                            <li>
                            Employees can request for cash and get approval from Administrator.
                            </li>
 <li>
 Check the employee's profile for details, contact information, subject allocated, attendance, etc
                            </li>
                            
                          

                        </ul>

                    </div>

                </div>
                <div class="row row-grid justify-content-between">

                    <div class="col-lg-6">

                   
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon certificate.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Users Benefit</h5>
                            <li>
                            ID cards can be generated in bulk or individually for each user in ID card size.
                            </li>
                            <li>
                            Certificates can be generated in bulk or individually for selected students also with award certificate for best students.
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