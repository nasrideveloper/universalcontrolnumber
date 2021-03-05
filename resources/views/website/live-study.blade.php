@extends('website.layout')
@section('content')

<main>

    <!-- Spotlight -->
    <section class="slice slice-lg bg-gradient-primary">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="display-4 text-white">Live Study Session</h2>
                    <h5 class="mb-4 text-white">Helping the nation to combat CORVD-19 via Online Studies</h5>
                    <p  class="text-white"> If your school does not use ShuleSoft<a href="https://jifunze.shulesoft.com" class="btn btn-sm btn-warning btn-circle">Click here to Join Live Study</a></p>

                </div>
            </div>
        </div>
        <a href="#sct-faq" class="tongue tongue-bottom tongue-white scroll-me">
            <i class="far fa-angle-down"></i>
        </a>
    </section>

    <section class="slice slice-lg" id="sct-faq">
        <div class="container">
            <div class="row row-grid">
                <div class="col-lg-3">
                    <div class="card" data-toggle="sticky" data-sticky-offset="100">
                        <div class="card-header py-3">
                            <span class="h6">About Live Studies</span>
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <div>
                                    <i class="far fa-desktop mr-2"></i>
                                    <span>Introduction</span>
                                </div>
                                <div>
                                    <i class="far fa-angle-right"></i>
                                </div>
                            </a>
                            <a href="#section_2" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <div>
                                    <i class="far fa-lock-alt mr-2"></i>
                                    <span>How to Access</span>
                                </div>
                                <div>
                                    <i class="far fa-angle-right"></i>
                                </div>
                            </a>
                            <a href="#section_3" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <div>
                                    <i class="far fa-user-secret mr-2"></i>
                                    <span>How to Support this</span>
                                </div>
                                <div>
                                    <i class="far fa-angle-right"></i>
                                </div>
                            </a>
                            <!--<a href="#section_4" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <div>
                                    <i class="far fa-credit-card-blank mr-2"></i>
                                    <span>Pricing</span>
                                </div>
                                <div>
                                    <i class="far fa-angle-right"></i>
                                </div>
                            </a>-->
                            <a href="#section_5" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <div>
                                    <i class="far fa-at mr-2"></i>
                                    <span>Our Partners</span>
                                </div>
                                <div>
                                    <i class="far fa-angle-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 ml-lg-auto" id="section_1">
                    <div class="mb-md">
                        <h4 class="mb-4" >Introduction</h4>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Why do we start live studies?</h5>
                            <p class=" mb-0">All students now stays at home due to the outbreak of CORONA VIRUS. This highly affect nations in general and students also as they cannot engage with their fellow students and also witht their teachers. The need for alternative means is inevitable and thats why we have introduced Live Studies via ShuleSoft.  </p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: What Student can do via Live Studies?</h5>
                            <p class=" mb-0">Students can login in ShuleSoft account with their username and password and access live classes via their parents mobile phones, tablets or computers. All classes streamed live will also be recorded and available as normal video for students to download

                                <br/>
                            <p>
                            <p> <b>For All Schools that don't use ShuleSoft:</b> <a href="https://jifunze.shulesoft.com">https://jifunze.shulesoft.com</a></p>
                            <p> <b>For All Private Schools:</b> Kindly contact your school to register their account with ShuleSoft to enable all students to login and access materials: Private schools can be registered <a href="https://shulesoft.com/join-now">here,  https://shulesoft.com/join-now</a></p>
                            </p>

                            <p>
                                <b>Files:</b> Students can also access past papers, notes, books and other resources to help them study during this season
                            </p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Is there a support number?</h5>
                            <p class=" mb-0">ShuleSoft has different people answering all the calls that go through our main routing number; +255 655 406 004</p>
                        </div>
                        <div class="text-right py-4">
                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="text-dark text-sm font-weight-bold">Back to top<i class="far fa-long-arrow-alt-up ml-2"></i></a>
                        </div>
                    </div>
                    <div class="mb-md" id="section_2">
                        <h4 class="mb-4" >How to Access ShuleSoft</h4>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: How do teachers and parents access ShuleSoft?</h5>
                            <p class=" mb-0">Teachers and parents will also have an account where they will be able to login and do specific tasks. Registered teachers will be able to provide lectures, notes and training to all students connected online. Parents will also be able to login and access their student performance</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Is it possible to teach students only in my school?</h5>
                            <p class=" mb-0">Yes, its possible for a teacher to interact with students on his/her class only. ShuleSoft has been designed a way to allow videos and contents to be shared either per class, or per school or with all students who are using ShuleSoft in all schools </p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Why each user needs to have a password and username?</h5>
                            <p class=" mb-0">To protect privacy and offer content relevant to specific group, each user must be registered first and validated in order to access ShuleSoft. For private school, school head teacher or owners must first approve to allow students to use ShuleSoft. For schools that does not use ShuleSoft, students can easily register themselves via https://jifunze.shulesoft.com</p>
                        </div>
                        <div class="text-right py-4">
                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="text-dark text-sm font-weight-bold">Back to top<i class="far fa-long-arrow-alt-up ml-2"></i></a>
                        </div>
                    </div>
                    <div class="mb-md" id="section_3">
                        <h4 class="mb-4" >HOW to support this program</h4>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: is any charges or price for this service ?</h5>
                            <p class=" mb-0">No, this service is offered for FREE during this season. Students or parents do not have to pay anything to access this service</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: If I want to support this, what to do?</h5>
                            <p class=" mb-0">Yes, to run this operations successfully and support all students in Tanzania and maybe in other countries, as a company we incur high cost. You can support this program to be successfully in number of ways as follows
                            <ul>
                                <li>
                                    You can donate any amount to support this program <br/>
                                    <b>M-pesa: 0754406004</b><br/>
                                    <b>NMB ACCOUNT NUMBER: 22510028669, NAME: INETS CO LTD</b><br/>
                                    <b>CRDB ACCOUNT NUMBER: 0150265526500, NAME: INETS CO LTD</b>
                                </li>
                                <li>You can support teachers who volunteer to train these students</li>
                                <li>You can help us with ideas on how to improve service delivery</li>
                                <li>You can donate books, notes or past papers to be shared in electronic way</li>
                                <li>You can sponsor any online session</li>
                            </ul>
                            </p>
                        </div>
                        <!--                        <div class="py-4 border-bottom">
                                                    <h5 class="mb-3">Q: Is privacy completely assured?</h5>
                                                    <p class=" mb-0"><ul><li>We will not sell or give away your name, mail address, phone number, email address, credit card number or any other information to anyone.</li>
                                                        <li>We will use state-of-the-art security measures to protect your information from unauthorized users.</li></ul></p>
                                                </div>-->
                        <div class="text-right py-4">
                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="text-dark text-sm font-weight-bold">Back to top<i class="far fa-long-arrow-alt-up ml-2"></i></a>
                        </div>
                    </div>
                    <!--<div class="mb-md" id="section_4">
                        <h4 class="mb-4" >Pricing</h4>
                        <p class=" mb-0"><ul><li>When you decide to use ShuleSoft, we will give you a month of free trial where you will get to see how the system works practically</li>
                            <li>Below are our standard prices. You can either choose a year off payment or pay per term</li></ul></p>
                        <div class="py-4 border-bottom">
                            <section>
                                <div class="container pt-lg-md mb--150 position-relative" style="z-index: 10;">

                                    <div class="pricing card-group flex-column flex-md-row mb-3">

                                        <div class="card card-pricing box-shadow-1 text-center px-3 mb-4">
                                            <div class="card-header py-5">
                                                <h4 class="mb-4">Yearly</h4>

                                                <h1 class="display-4 text-primary text-center" data-pricing-value="50">10,000<span class="price">Tsh</span></h1>
                                                <span class="h6 text-muted">per student/year</span>
                                            </div>
                                            <div class="card-body">
                                                <ul class="list-unstyled mb-4">
                                                    <li>Unlimited users</li>
                                                    <li>24/7 and ongoing support</li>
                                                    <li>Regular updates</li>
                                                    <li>Training</li>
                                                    <li>Data backup</li>
                                                    <li>SMS sending</li>
                                                    <li>System maintenance</li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="card card-pricing box-shadow-1 text-center px-3 mb-4">
                                            <div class="card-header py-5">
                                                <h4 class="mb-4">Monthly</h4>

                                                <h1 class="display-4 text-primary text-center" data-pricing-value="150">1,000<span class="price">Tsh</span></h1>
                                                <span class="h6 text-muted">per student/month</span>
                                            </div>
                                            <div class="card-body">
                                                <ul class="list-unstyled mb-4">
                                                    <li>Unlimited users</li>
                                                    <li>24/7 and ongoing support</li>
                                                    <li>Regular updates</li>
                                                    <li>Training</li>
                                                    <li>Data backup</li>
                                                    <li>SMS sending</li>
                                                    <li>System maintenance</li>
                                                    <li></li>
                                                </ul>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </section>
                        </div>
                        <div class="text-right py-4">
                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="text-dark text-sm font-weight-bold">Back to top<i class="far fa-long-arrow-alt-up ml-2"></i></a>
                        </div>
                    </div>-->
                    <div class="mb-md" id="section_5">
                        <h4 class="mb-4" >Our Partners</h4>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Do you wish to partner with us?</h5>
                            <p class=" mb-0"> If yes, call us or write an email to us so we can work together to bring success
                            <ul>
                                <li>Office : +255655406004 or +255754406004</li>
                                <li>Director : +255714825469</li>
                                <li>Email : support@shulesoft.com</li>
                            </ul></p>
                        </div>
                        <!--                        <div class="py-4 border-bottom">
                                                    <h5 class="mb-3">Q: Is there a system that tracks my requests?</h5>
                                                    <p class=" mb-0">Yes, ShuleSoft uses a ticket support system that tracks all your requests, click <a href="https://support.shulesoft.com/open.php">here</a> to open a new ticket</p>
                                                </div>-->

                        <div class="text-right py-4">
                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="text-dark text-sm font-weight-bold">Back to top<i class="far fa-long-arrow-alt-up ml-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



</main>

@endsection