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
    <section class="slice pb-50 bg-gradient-primary" >
   
        <div class="container  pt-lg pb-xl-md">
            <div class="row">
            <div class="container position-relative zindex-100">
                <div class="row row-grid justify-content-around align-items-center">
                    <div class="col-lg-12">
                        <div class="pt-lg-md text-center">
                            <h2 class="heading display-3 font-weight-500 text-white text-uppercase mb-2"><span class="text-white font-weight-500" id="type_1" data-type-this="ShuleSoft Features, ShuleSoft Modules "></span></h2>
                           
                        </div>
                    </div>
                </div>
            </div>
            
               
      
               
            </div>
        </div>
    </section>
   

    <section class="slice slice-lg mt-4">
        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 order-lg-2">
                    <ul class="list-unstyled mb-0">
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-white">
                                            <i class="fas fa-file-invoice"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0">Single exam reports</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-success">
                                            <i class="far fa-chart-bar"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Continuous assessment reports</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-warning">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Consolidated sheets</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-success">
                                            <i class="far fa-users"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Position, average, ranks and division</span>
                                    </div>
                                </div>
                            </li>
                        </ul>     
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <h5 class="h3 text-success">Academics</h5>
                       
                       <p>
                       A complete set of modules to support the foundation of your school academics, right from managing exams, the school reporting through to timetable management. Giving your staff the right tools to efficiently do their job and give them more time to focus on students.
                       </p>
                       <a class="btn  btn-outline-warning mt-3 " href="academic" >
                                Learn More</a>
                    </div>
                </div>
            </div>
           
        </div>
    </section>

    <section class="slice slice-lg bg-section-secondary">
        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 order-lg-2">
                    <h5 class="h3 text-warning">Professional Accounting</h5>
                       
                       <p>
                       Every schools’ accountants require comprehensive systems to support the practice of effectively managing money and budgets to support the schools’ long-term financial strategy. Our account modules support these important financial tasks, giving your accountant the best tools to align with the school’s strategic plan to help you minimize your expense and gain more revenue.
                       </p>
                       <a class="btn  btn-outline-warning mt-3 " href="account management" >
                                Learn More</a>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <ul class="list-unstyled mb-0">
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-white">
                                            <i class="fas fa-file-invoice"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0">Invoice & Receipts</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-success">
                                            <i class="far fa-file-pdf"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0">Financial Statements<ul class="list-group list-unstyled"><li>balance sheets</li><li>income statements</li><li>cash flow statements</li></ul></span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-warning">
                                            <i class="fas fa-coins"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Fees Management</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-primary">
                                            <i class="fab fa-amazon-pay"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Payroll</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-white">
                                            <i class="fas fa-store"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Inventory</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-success">
                                            <i class="fas fa-hand-holding-usd"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Get daily, weekly or monthly collection reports</span>
                                    </div>
                                </div>
                            </li>
                        </ul>     
                    </div>
                </div>
            </div>
           
        </div>
    </section>
    <section class="slice slice-lg">
        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 order-lg-2">
                    <ul class="list-unstyled mb-0">
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-white">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0">Send SMS to normal phones</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-primary">
                                            <i class="fas fa-envelope-open"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Read SMS replies in the system</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-warning">
                                            <i class="far fa-bell"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Send reminders on fees balance to parents</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-success">
                                            <i class="far fa-envelope"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0">Send unlimited customized SMS</span>
                                    </div>
                                </div>
                            </li>
                        </ul>     
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <h5 class="h3 text-primary">Free SMS and Emails Communication</h5>
                       
                       <p>
                       Any great school wants successful implementation of the right communication channels to inform students, parents and teachers. ShuleSoft gives your entire school community the right information at the right time.
                       </p>
                       <a class="btn  btn-outline-warning mt-3 " href="smsandcommunication" >
                                Learn More</a>
                    </div>
                </div>
            </div>
           
        </div>
    </section>
   
    <section class="slice slice-lg bg-section-secondary">
        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 order-lg-2">
                    <h5 class="h3 text-warning">User Management</h5>
                       
                       <p>
                       Find and store information on users in seconds using the intuitive designs and lightning-fast response time of ShuleSoft.Every User tend to access the system according to their roles and group defined in the system. 
                       </p>
                       <a class="btn  btn-outline-warning mt-3 " href="user" >
                                Learn More</a>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <ul class="list-unstyled mb-0">
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-success">
                                            <i class="far fa-users"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0">Parents</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-white">
                                            <i class="far fa-user"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0">Teachers</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-warning">
                                            <i class="fas fa-users"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Staff</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-white">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Non-Staff</span>
                                    </div>
                                </div>
                            </li>
                        </ul>     
                    </div>
                </div>
            </div>
           
        </div>
    </section>


    <section class="slice slice-lg">
        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 order-lg-2">
                    <ul class="list-unstyled mb-0">
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-white">
                                            <i class="fas fa-bus"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0">Add different routes with their fair</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-success">
                                            <i class="fas fa-book"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Enter new books & record books borrowed by the members</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-warning">
                                            <i class="fas fa-home"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Enter members within your hostels with their respective fee</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-md icon-shape bg-dark rounded-circle mr-3 text-warning">
                                            <i class="far fa-user"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Attendance Management keeps track of your employee and students hours</span>
                                    </div>
                                </div>
                            </li>
                           
                           
                        </ul>     
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <h5 class="h3">Operations Management</h5>
                       
                       <p>
                       Any school wants to successfully manage their Attendance, hostel, library, transport their student as the implementation of the right system to drivers, librarians, students, and parents.ShuleSoft gives you the right tools to manage your school operations.
                       </p>
                       <a class="btn  btn-outline-warning mt-3 " href="transport" >
                                Learn More</a>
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