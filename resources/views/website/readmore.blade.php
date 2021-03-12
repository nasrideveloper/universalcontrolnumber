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
      
            <div class="col-md-12 order-md-1 pr-md-5">
                    <!-- Heading -->
                    <h1 class="display-4 text-center  mt-4 mb-3 text-white wufoo-letter">
                    <span class="display-6 font-weight-light">ShuleSoft Events</span>
                         
                    </h1>
               
                    <h6 class="text-center  mt-4 mb-3 text-white">Browse for our latest and upcoming events in the community</h6>
                   
                </div>
      
               
            </div>
        </div>
    </section>
    
    <section class="slice slice-lg">
    <div class="blog-home2 py-5">
  <div class="container">
   
  
    <div class="row mt-4">
      <!-- Column -->
      <div class="col-md-8 on-hover">
       
      <!-- Column -->
      <div id="carousel1_indicator" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carousel1_indicator" data-slide-to="0" class="active"></li>
    <li data-target="#carousel1_indicator" data-slide-to="1"></li>
    <li data-target="#carousel1_indicator" data-slide-to="2"></li>
  </ol>  
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100" src="https://www.wrappixel.com/demos/ui-kit/wrapkit/assets/images/blog/blog-home/img3.jpg" alt="First slide"> 
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="https://www.wrappixel.com/demos/ui-kit/wrapkit/assets/images/blog/blog-home/img2.jpg" alt="Second slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="https://www.wrappixel.com/demos/ui-kit/wrapkit/assets/images/blog/blog-home/img1.jpg" alt="Third slide">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carousel1_indicator" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carousel1_indicator" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>

<h5 class="font-weight-medium mt-3"><a href="#" class="text-decoration-none link">Televesion Media Visit HQ</a></h5>
          <p class="mt-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Numquam id quis, vel necessitatibus saepe iste doloremque aut quia dolor, dolore, magni voluptatem. Optio quas nam rerum voluptate. Ex, nesciunt id.</p>
      
    </div>
  </div>

    </section>

    <section class="slice slice-lg">
    <div class="blog-home5 py-5">
  <div class="container">
    <!-- Row  -->
    <div class="row justify-content-center">
      <!-- Column -->
      <div class="col-md-8 text-center">
        <h3 class="mb-3">More Latest Events</h3>
        
      </div>
      <!-- Column -->
    </div>
    <!-- Row  -->
    <div class="row mt-4">
      <!-- Column -->
      <div class="col-md-4">
          <a href="readmore">
          <div class="card b-h-box position-relative font-14 border-0 mb-4">
          <img class="card-img" src="https://www.wrappixel.com/demos/ui-kit/wrapkit/assets/images/blog/blog-home/img9.jpg" alt="Card image">
          <div class="card-img-overlay overflow-hidden">
						<div class="d-flex align-items-center">
								<span class="bg-danger-gradiant badge overflow-hidden text-white px-3 py-1 font-weight-normal">NMB HQ Training</span>
								<div class="ml-2">
									<span class="ml-2">Feb 18, 2018</span>
								</div>
						</div>
            <h5 class="card-title my-3 font-weight-normal">ShuleSoft Experts Training with NMB </h5>
            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</p>
          </div>
        </div>
          </a>
       
      </div>
      <!-- Column -->
      <!-- Column -->
      <div class="col-md-4">
          <a href="readmore">
          <div class="card b-h-box position-relative font-14 border-0 mb-4">
          <img class="card-img" src="https://www.wrappixel.com/demos/ui-kit/wrapkit/assets/images/blog/blog-home/img10.jpg" alt="Card image">
          <div class="card-img-overlay overflow-hidden">
            <div class="d-flex align-items-center">
								<span class="bg-danger-gradiant badge overflow-hidden text-white px-3 py-1 font-weight-normal">Accounts Webinar</span>
								<div class="ml-2">
									<span class="ml-2">Feb 18, 2018</span>
								</div>
						</div>
            <h5 class="card-title my-3 font-weight-normal">Are you an accountant don't miss it</h5>
            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</p>
          </div>
        </div>   
          </a>
        
      </div>
      <!-- Column -->
      <!-- Column -->
      <div class="col-md-4">
          <a href="readmore">
          <div class="card b-h-box position-relative font-14 border-0 mb-4">
          <img class="card-img" src="https://www.wrappixel.com/demos/ui-kit/wrapkit/assets/images/blog/blog-home/img11.jpg" alt="Card image">
          <div class="card-img-overlay overflow-hidden">
            <div class="d-flex align-items-center">
								<span class="bg-danger-gradiant badge overflow-hidden text-white px-3 py-1 font-weight-normal">ShuleSoft in Arusha</span>
								<div class="ml-2">
									<span class="ml-2">Feb 18, 2018</span>
								</div>
						</div>
            <h5 class="card-title my-3 font-weight-normal">We will be at Arusha</h5>
            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</p>
          </div>
        </div>
          </a>
      
      </div>
      <!-- Column -->
    </div>
  </div>
</div>
    </section>

    
   
   
</main>

              



@endsection