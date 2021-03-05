@extends('website.layout')
@section('content')

<main>

    <!-- Spotlight -->
    <section class="slice slice-lg bg-gradient-primary">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="display-4 text-white">Faq</h2>
                    <h5 class="mb-4 text-white">Frequently Asked Questions</h5>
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
                            <span class="h6">Faq</span>
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <div>
                                    <i class="far fa-desktop mr-2"></i>
                                    <span>Where do I start</span>
                                </div>
                                <div>
                                    <i class="far fa-angle-right"></i>
                                </div>
                            </a>
                            <a href="#section_2" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <div>
                                    <i class="far fa-lock-alt mr-2"></i>
                                    <span>Data Security</span>
                                </div>
                                <div>
                                    <i class="far fa-angle-right"></i>
                                </div>
                            </a>
                            <a href="#section_3" data-scroll-to data-scroll-to-offset="100" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <div>
                                    <i class="far fa-user-secret mr-2"></i>
                                    <span>Data Privacy</span>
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
                                    <span>Support</span>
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
                        <h4 class="mb-4" >Where do I start</h4>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: How to get started with ShuleSoft?</h5>
                            <p class=" mb-0">Please head over to fill in your school's information  <a class="btn-sm btn-outline-warning " href="join-now">Start your journey today!</a> and we will validate the information you provide, send you the agreement forms, once this is all done then your portal will be activated </p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Does ShuleSoft offers support and training to clients?</h5>
                            <p class=" mb-0">ShuleSoft offers support in your time of need. You can connect with ShuleSoft experts any time through the call, email, chat and physically . To help you in every way.</p>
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
                        <h4 class="mb-4" >Data Security</h4>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: How do you protect my data from breaches?</h5>
                            <p class=" mb-0">ShuleSoft makes use of SSL Certificates which encrypt information between server and client, the data stored in our servers are encrypted</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Do you use any encryption?</h5>
                            <p class=" mb-0">Yes, We do implement bcrypt, symmetric and asymmetric encryption for connection, data transfer and data storage</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: What about the passwords used?</h5>
                            <p class=" mb-0">Passwords used are encrypted first, then stored as encrypted values</p>
                        </div>
                        <div class="text-right py-4">
                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="text-dark text-sm font-weight-bold">Back to top<i class="far fa-long-arrow-alt-up ml-2"></i></a>
                        </div>
                    </div>
                    <div class="mb-md" id="section_3">
                        <h4 class="mb-4" >Data Privacy</h4>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Who has access to my data?</h5>
                            <p class=" mb-0">No one except you and the person you give your password</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Who do you share my personal information with?</h5>
                            <p class=" mb-0">We take strong precautions to protect your data from loss, misuse, unauthorized access or disclosure, alteration, or destruction. Your personal information is never shared outside the company without your permission</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Is privacy completely assured?</h5>
                            <p class=" mb-0"><ul><li>We will not sell or give away your name, mail address, phone number, email address, credit card number or any other information to anyone.</li>
                                <li>We will use state-of-the-art security measures to protect your information from unauthorized users.</li></ul></p>
                        </div>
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
                        <h4 class="mb-4" >Support</h4>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: When should I call the support number?</h5>
                            <p class=" mb-0">Call us or school specific support number whenever you need assistance</p>
                        </div>
                        <div class="py-4 border-bottom">
                            <h5 class="mb-3">Q: Is there a system that tracks my requests?</h5>
                            <p class=" mb-0">Yes, ShuleSoft uses a ticket support system that tracks all your requests, click <a href="https://support.shulesoft.com/open.php">here</a> to open a new ticket</p>
                        </div>

                        <div class="text-right py-4">
                            <a href="#section_1" data-scroll-to data-scroll-to-offset="100" class="text-dark text-sm font-weight-bold">Back to top<i class="far fa-long-arrow-alt-up ml-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="slice slice-lg  bg-dark">
        <div class="container">
    <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-12">
                   
                    <h2 class="text-white mt-4 mb-4">Get Started Today</h2>
                    <p class="text-white">Join several schools who have shared that ShuleSoft provides best of Customer Support Satisfaction</p>
                   <div> <a class="btn btn-outline-warning  " href="join-now">Start your journey today!</a>
                  
                   </div>
                    
                </div>
     
                    
           
            </div>
    </section>

</main>

    @endsection