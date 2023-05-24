@extends('website.layout')
@section('content')




<main>
     <!-- Spotlight -->
     <section class="slice slice-lg pb-0 bg-gradient-primary">
    <div class="spotlight-holder ">
        <div class="container d-flex align-items-end ">
            <div class="col ">
                <div class="row row-grid ">
                    <div class="col-lg-5 align-self-center ">
                        <div class="text-center text-lg-left pb-lg ">
                            <h2 class="heading h2 text-white mb-4 ">Experience Your Child's Education<span class="text-underline text-info " id="type_1 " data-type-this="routine, thinking, motivation, inspiration " style="font-family: 'Shadows Into Light', cursive; "></span>.</h2>
                            <p class="lead lh-180 text-white ">With ShuleSoft Parent Experience App get to view your child's report,exams,routine,attendance,make payments,see whats happening on school, never miss anything </p>
                            <div class="mt-5 row">
                              <div class="mt-5 ">
                                <a href="https://play.google.com/store/apps/details?id=africa.shulesoft.parentexperience" class="btn btn-app-store btn-translate--hover mr-4">
                                    <i class="fab fa-google-play "></i> 
                                    <span class="btn-inner--text ">Download on the</span> 
                                    <span class="btn-inner--brand ">Play Store</span>
                                </a>
                                  </div>
                                <div class="mt-5 ">
                                <a href="https://apps.apple.com/app/shulesoft-parents-experience/id6449182599" class="btn btn-app-store btn-translate--hover ">
                                    <i class="fab fa-apple "></i> 
                                    <span class="btn-inner--text ">Get it on</span> 
                                    <span class="btn-inner--brand ">Apple Store</span>
                                </a>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 ml-lg-  d-none d-lg-block">
                        <div class="position-relative " style="z-index: 10; ">
                            <img alt="Image placeholder " src="{{url('template/assets/img/mobile/header.png')}}" class="img-fluid img-center lozad" width="200px" height="200px">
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
                    <h5 class="h3 text-warning">Real-Time Experience</h5>
                       
                       <p>
                       With ShuleSoft app, Parents can now monitor all their children from different schools via a single portal, this includes children 's results, class time tables,school calender, routine , announcements notifications and other important school details.
                       </p>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <div class="position-relative " style="z-index: 10; ">
                            <img alt="Image placeholder" src="{{url('template/assets/img/mobile/2.png')}}" class="img-fluid img-center lozad" width="250px" height="250px">
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </section>

    <section class="slice slice-lg bg-gradient-primary ">
    <div class="container ">
        <div class="mb-md text-center ">
            <h3 class="h2 text-white ">Powerful features</h3>
            <div class="fluid-paragraph mt-3 ">
                <p class="lead text-white ">Follow up on whats going on in school without being there.</p>
            </div>
        </div>
        <div class="row row-grid align-items-center ">
            <div class="col-lg-4 ">
                <div class="d-flex align-items-start mb-5 ">
                    <div class="pr-4 ">
                        <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle ">
                            <i class="far fa-expand "></i>
                        </div>
                    </div>
                    <div class="icon-text ">
                        <h5 class="h5 text-white ">Examinations</h5>
                        
                    </div>
                </div>
                <div class="d-flex align-items-start mb-5 ">
                    <div class="pr-4 ">
                        <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle ">
                            <i class="far fa-box-open "></i>
                        </div>
                    </div>
                    <div class="icon-text ">
                        <h5 class="text-white ">Class Timetable</h5>
                        
                    </div>
                </div>
                <div class="d-flex align-items-start ">
                    <div class="pr-4 ">
                        <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle ">
                            <i class="far fa-coins "></i>
                        </div>
                    </div>
                    <div class="icon-text ">
                        <h5 class="text-white ">Fee Schedule and Payments</h5>
                       
                    </div>
                </div>
            </div>
            <div class="col-lg-4 ">
                <div class="position-relative " style="z-index: 10; ">
                    <img alt="Image placeholder " src="{{url('template/assets/img/mobile/3.png')}}" class="img-center img-fluid ">
                </div>
            </div>
            <div class="col-lg-4 ">
                <div class="d-flex align-items-start mb-5 ">
                    <div class="pr-4 ">
                        <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle ">
                            <i class="far fa-file-archive "></i>
                        </div>
                    </div>
                    <div class="icon-text ">
                        <h5 class="text-white ">Results and Reports</h5>
                        
                    </div>
                </div>
                <div class="d-flex align-items-start mb-5 ">
                    <div class="pr-4 ">
                        <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle ">
                            <i class="far fa-smile "></i>
                        </div>
                    </div>
                    <div class="icon-text ">
                        <h5 class="text-white ">School Events</h5>
                        
                    </div>
                </div>
                <div class="d-flex align-items-start ">
                    <div class="pr-4 ">
                        <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle ">
                            <i class="far fa-user "></i>
                        </div>
                    </div>
                    <div class="icon-text ">
                        <h5 class="text-white ">Attendance</h5>
                       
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
                    <h5 class="h3 text-warning">Easy Payments</h5>
                       
                       <p>
                       ShuleSoft Parent Experience includes features that allow parents to pay fees directly to your bank account by using their mobile phones. This means that parents can pay school fees wherever they are. 
                       </p>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <div class="position-relative " style="z-index: 10; ">
                            <img alt="Image placeholder"  src="{{url('template/assets/img/mobile/4.png')}}"  class="img-fluid img-center lozad" width="250px" height="250px">
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </section>

    <section class="slice slice-lg  bg-dark">
        <div class="container">
    <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-6">
                   
                    <h2 class="text-white mt-4 mb-4">Available for mobile users</h2>
                    <p>Parents can download the ShuleSoft Parent experience mobile application and never miss anything happening at school</p>
                   <div>
                   <a href="https://play.google.com/store/apps/details?id=africa.shulesoft.parentexperience" class="btn btn-app-store btn-translate--hover mr-4">
                                    <i class="fab fa-google-play "></i> 
                                    <span class="btn-inner--text ">Download on the</span> 
                                    <span class="btn-inner--brand ">Play Store</span>
                                </a>
                                <a href="https://apps.apple.com/app/shulesoft-parents-experience/id6449182599" class="btn btn-app-store btn-translate--hover ">
                                    <i class="fab fa-apple "></i> 
                                    <span class="btn-inner--text ">Get it on</span> 
                                    <span class="btn-inner--brand ">Apple Store</span>
                                </a>
                   </div>
                    
                </div>
     
                    
           
            </div>
    </section>
</main>

              



@endsection