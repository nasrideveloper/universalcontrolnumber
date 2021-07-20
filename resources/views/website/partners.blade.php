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
   
        <div class="container pt-lg pb-xl-md">
            <div class="row">
      
            
                <div class="col-12 col-md-12 col-lg-12 order-md-1 pr-md-5">
                    <!-- Heading -->
                    <h1 class=" text-center  mb-3 text-white wufoo-letter">
                    <span class=" font-weight-light"> Partners </span>
                      
                    </h1>
                   <p class="text-center  mb-3 text-white">Let ShuleSoft provide your services to our entire school client list</p>
                    <!-- Text -->
                   
                </div>
      
               
            </div>
        </div>
    </section>
   
    <h3 class="text-center  mb-3 text-primary mt-3">Partner with us and deliver solutions to various schools</h3>

    <section class="slice slice-lg">

        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 order-lg-2">
                    <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/collaborate.svg" class="img-saturate lozad img-fluid" style="width: 400px;">
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <h5 class="h3">Intergrate With ShuleSoft</h5>
                       
                       <p>
                       As a ShuleSoft Partner you will get  access to the system . Have an excellent opportunity for ShuleSoft partners to expand your business with a quality, approved and trusted product. 
                       </p>
                    </div>
                </div>
            </div>
           
        </div>
    </section>

    <section class="slice slice-md bg-section-secondary">
        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 order-lg-2">
                    <h5 class="h3">Benefit From Us</h5>
                       
                       <p>
                       As a ShuleSoft partner will provide you a dedicated support and enjoy the benefits of ShuleSoft. We’ve brought together a strong technical team to make sure every intergration goes smoothly.
                       </p>
                   
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/system.svg" class="img-saturate lozad img-fluid" style="width: 400px;">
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
                    <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/dusk/svg/intergrate.svg" class="img-saturate lozad img-fluid" style="width: 400px;">
                    </div>
                    <div class="col-lg-6 order-lg-1">
                    <h5 class="h3">Connect with more schools</h5>
                       
                       <p>
                       By becoming a ShuleSoft partner you will be able to provide your services to our schools based on your products . We offer a great support and the first step for any interested partners is to contact us.
                       </p>
                    </div>
                </div>
            </div>
           
        </div>
    </section>
 

    <div class="container-fluid px-2 px-md-4 py-5 mx-auto">
    <div class="row d-flex justify-content-center">
        <div class="col-md-10 col-lg-9 col-xl-8">
            <div class="border-0 text-center">
                <h2 class="font-weight-bold mb-4">Our Partners</h2>
                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                   
                    <div class="carousel-inner">
                        <div class="carousel-item">
                            
                                <div class="text-center py-3 px-4"> <img src="template/assets/img/partner/nmb.png" class="img-fluid partner"> </div>
                               
                                
                            </div>
                       
                        <div class="carousel-item active">
                            
                            <div class="text-center py-3 px-4"> <img src="template/assets/img/partner/crdb.png" class="img-fluid partner"> </div>
                              
                            </div>
                        
                        
                    </div>
            
                </div>
            </div>
        </div>
    </div>
</div>
       
    <section class="slice slice-lg  bg-dark">
        <div class="container">
    <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-12">
                   
                    <h2 class="text-white mt-4 mb-4">Want to deliver solutions to our schools</h2>
                    <p  class="text-white mt-4 mb-4">Become a ShuleSoft   partner</p>
                   <div>
                   <a class="nav-link " href="{{url('contact-us')}}" >
                                <button class="btn btn-outline-white my-2 my-sm-0">Contact Us</button></a>
                   </div>
                    
                </div>
     
                    
           
            </div>
    </section>
</main>




@endsection