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
    <section class="slice bg-gradient-primary pb-50">
        <div class="container pt-lg">
            <div class="row">
      
            <div class="col-12 col-md-5 col-lg-6 order-md-2 text-center">
                    <!-- Image -->
                    <figure class="w-100 opacity-4">
                        <img alt="Image placeholder" src="{{url('public/images/shulesoft_pattern.svg')}}" class="img-fluid mw-md-120" style="opacity:0.8">
                    </figure>
                </div>
                <div class="col-12 col-md-7 col-lg-6 order-md-1 pr-md-5">
                    <!-- Heading -->
                    <h1 class="display-4 text-center text-md-left mb-3 text-white wufoo-letter">
                    <span class="display-6 font-weight-light">Certified Associates</span>
                         
                    </h1>
                    <!-- Text -->
                    <h2 class="text-center text-md-left">
                    Become a certified Shulesoft Associate
                    </h2>
                   
                    <!-- Buttons -->
                    <div class="text-center text-md-left mt-5">
                        <a href="register">
                            <span class="btn1 danger">Join The Program</span>
                         
                        </a>
                       
                    </div>
                </div>
      
               
            </div>
        </div>
    </section>
    <section class="slice slice-lg  bg-section-secondary text-center">
        <div class="container">
    <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-6">
                   
                    <h2 class=" mt-4">How can you benefit from being a Shulesoft Associate?</h2>
                    
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-4 services-column">
                <div class="card" style="height:300px;">
                        <div class="card-body pb-5">
                        <span class="fas fa-users icon"></span>
                            <h5 class="h4 lh-130 mb-3">Handle Clients of all size</h5>
                            <p class="text-muted mb-5 text-justify">
Work with businesses of any size. Shulesoft System in helping you manage clients from the smallest of startups to the largest of enterprises</p>
                        </div>
                        </div>
                        </div>
                        
                <div class="col-md-4 services-column">
                <div class="card" style="height:300px;">
                        <div class="card-body pb-5">
                        <span class="fas fa-tasks icon"></span>
                            <h5 class="h4 lh-130 mb-3">Work from anywhere</h5>
                            <p class="text-muted mb-5 text-justify">Go paperless and mobile. Keep your data safe in the cloud with top-notch security and timely backups</p>
                        </div>
                        </div>
                        </div>
                        
                <div class="col-md-4 services-column">
                
                <div class="card" style="height:300px;">
                        <div class="card-body pb-5">
                        <span class="fas fa-building icon"></span>
                            <h5 class="h4 lh-130 mb-3">Help businesses of any type</h5>
                            <p class="text-muted mb-5">Shulesoft System  flexibility helps provide effective assistance to businesses from all sectors and fields.</p>
                      </div>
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
                        <h5 class="h3">Reap the rewards of working with Shulesoft</h5>
                       
                        <ul class="list-unstyled mb-0">
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-shape bg-primary text-white icon-sm rounded-circle mr-3">
                                            <i class="fas fa-file-invoice"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0">Get listed in Shulesoft's Associates Directory and featured to potential clients..</span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-shape bg-primary text-white icon-sm rounded-circle mr-3">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"> Receive a percentage of the revenue share for each new client you refer through the Associates program.</span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="card mb-0 mr-lg-5">
                            <div class="card-body p-2">
                                <img alt="Image placeholder" src="{{url('public/images/happy.svg')}}" class="img-fluid shadow rounded">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </section>

    </section>
    <section class="slice slice-lg  bg-section-secondary text-center">
        <div class="container">
    <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-6">
                   
                    <h2 class=" mt-4">Shulesoft Support</h2>
                    <p class="lead">Shulesoft's expert support is available whenever and wherever you need it</p>
                    
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-4 services-column">
                
                <span class="fas fa-file-alt icon"></span>
                            <h5 class="h4 lh-130 mb-3">Get trained for free</h5>
                            <p class="text-muted mb-5 ">
                            Cover the fine details of the system with an enriching academy and comprehensive support documents</p>
                        </div>
                       
                        
                <div class="col-md-4 services-column" >
               
                <span class="fas fa-envelope icon"></span>
                            <h5 class="h4 lh-130 mb-3">We're always here to assist</h5>
                            <p class="text-muted mb-5">Questions? Feel free to drop an email to <strong class="text-dark">support@shulesoft.com </strong></p>
                        </div>
                        
                        
                <div class="col-md-4 services-column">
             
               <span class="fas fa-users icon"></span>
               
                            
                            <h5 class="h4 lh-130 mb-3">Get one-on-one attention</h5>
                            <p class="text-muted mb-5">We'll assign a dedicated personnel for you,for free</p>
                     
                </div>
            </div>
            </div>
    </section>
    <section class="slice slice-lg  bg-dark">
        <div class="container">
    <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-6">
                   
                    <h2 class="text-white mt-4 mb-4">Become a Shulesoft Associate Now</h2>
                   <div><a href="register">
                            <span class="btn1 danger mb-5" >Join The Program</span>
                         
                        </a></div>
                    
                </div>
     
                    
           
            </div>
    </section>
   
   
</main>

              



@endsection