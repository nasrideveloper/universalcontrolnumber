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

<style>


</style>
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
    <div class="blog-home5 py-5">
  <div class="container">
    <!-- Row  -->
    <div class="row justify-content-center">
      <!-- Column -->
      <div class="col-md-8 text-center">
        <h3 class="mb-3">Latest from ShuleSoft</h3>
        <h6 class="subtitle font-weight-normal">You can relay on our amazing features list and also our customer services will be great experience for you without doubt</h6>
      </div>
      <!-- Column -->
    </div>
    <!-- Row  -->
    <div class="row mt-4">
      <!-- Column -->
      <?php
          $events = \App\Model\Events::where('category', 'event')->orderBy('id', 'DESC')->get();
          if(count($events)){
          foreach($events as $event){
      ?>
      <div class="col-md-4">
      <a href="<?=url('readmore/'.$event->id )?>">
          <div class="card b-h-box position-relative font-14 border-0 mb-4">
          <img class="card-img" src="<?= !empty($event->attach_id) ? $event->attach->path : 'https://lh3.googleusercontent.com/IieoUaOkofqWzdteRsiaqBwElaAXLkqdEOfIrFacDVYwHc9fiMfjAAR69be9VR1xTA' ?>" alt="ShuleSoft image">
          <div class="card-img-overlay overflow-hidden">
            <div class="d-flex align-items-center">
								<span class="bg-danger-gradiant badge overflow-hidden text-white px-3 py-1 font-weight-normal">Accounts Webinar</span>
                <div class="ml-2">
									<span class="ml-2">{{ date('d M, Y', strtotime($event->event_date)) }}</span>
								</div>
						</div>
            <h5 class="card-title my-3 font-weight-normal">{{ $event->title }}</h5>
            <p class="card-text">{{ substr(strip_tags($event->note), 0, 100) }}</p>
          </div>
        </div>   
          </a>
      </div>
      <!-- Column -->

      <?php
       } 
    }
    ?>
 
    </div>
  </div>
</div>
    </section>

</main>

              



@endsection