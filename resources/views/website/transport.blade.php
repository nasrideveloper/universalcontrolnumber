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


                <h5 class="h3 display-5 text-white">Operations Management</h5>

            </div>
        </div>
    </section>


    <section class="slice slice-lg">
        <div class="container">
            <h3 class="w-500 text-center">Feature Overview Operations Management</h3>
            <div class="py-6">
                <div class="row row-grid justify-content-between">

                    <div class="col-lg-6">

                   
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon transport.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Transport Management</h5>
                            <li>
                            Create and manage your entire transport system.
                            </li>
                            <li>
                                Add,Edit, Delete various vehicles and drivers according to your need.
                            </li>
                            <li>
                            Define vehicle routes with different pickup/drop routes for every student.
                            </li>
                            <li>
                            Maintain vehicle information such as routes, student allocation, fees details, and transport members.
                            </li>
                            <li>
                            Easily create invoices based on student transport route.
                            </li>
                            <li>
                            Instantly send notification to parents on change of route.
                            </li>

                        </ul>

                    </div>
                    <div class="col-lg-6">
                 
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon library.svg" class="img-saturate lozad" style="width: 100px;">
                        <h5 class="mt-4">Attendance Management</h5>
                            <li>
                            Attendance Management keeps track of your employee and student hours
                            </li>
                            <li>
                            Get records of your exams attendee
                            </li>
                            <li>
                                Get your attendance statistics and various report
                            </li>
                            <li>
                                Ability to integrate with various solutions such as biometric,fingerprint, online,face recognition and much more
                            </li>
 
                            
                          

                        </ul>

                    </div>

                </div>
                <div class="row row-grid justify-content-between">

<div class="col-lg-6">


    <ul class="list-display mt-4">
    <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon reading.svg" class="img-saturate lozad" style="width: 100px;">

        <h5 class="mt-4">Library Management</h5>
        <li>
        Add New Books and Members.
        </li>
        <li>
            Keep records and borrow books to any library member.
        </li>
        <li>
        Issue fine for every delay of book submission.
        </li>
        <li>
        Each book will have a unique identification number and other details including a rack number which will help to physically locate the book.
        </li>

    </ul>

</div>
<div class="col-lg-6">

    <ul class="list-display mt-4">
    <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon hostel.svg" class="img-saturate lozad" style="width: 100px;">
    <h5 class="mt-4">Hostel Management</h5>
        <li>
        Allocate your students to respective dormitory.
        </li>
        <li>
        Get to know your hostel members status,attendance.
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