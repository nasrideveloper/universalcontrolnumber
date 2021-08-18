@extends('website.layout')
@section('content')

<link href="https://demo.shulesoft.com/public/assets/custom_gante.css" rel="stylesheet">
<link rel="stylesheet" href="https://demo.shulesoft.com/public/assets/css/signature-pad.css">

<main>
   <?php
      $id = request()->segment(2);
      $event = \collect(DB::select('select  a.id,a.title, a.note, a.event_date,a.start_time,a.end_time, a.meeting_link, b.path as file_path, c.path as attachment_path from admin.events a left join admin.company_files b on b.id=a.file_id left join admin.company_files c on c.id=a.attach_id where a.id='.$id.' order by a.id desc'))->first();
              
   ?>   
    <section class="slice bg-gradient-primary pb-50">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-md-12 order-md-1 pr-md-5">
                    <h6 class="text-center  mt-4 mb-3 text-white">{{ $event->title  }}</h6>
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
      <img class="d-block w-100" src="<?= isset($event->attachment_path) ? 'https://admin.shulesoft.com/'.$event->attachment_path : 'https://lh3.googleusercontent.com/IieoUaOkofqWzdteRsiaqBwElaAXLkqdEOfIrFacDVYwHc9fiMfjAAR69be9VR1xTA' ?>" alt="ShuleSoft System"> 
    </div>
    <!-- <div class="carousel-item">
      <img class="d-block w-100" src="https://www.wrappixel.com/demos/ui-kit/wrapkit/assets/images/blog/blog-home/img2.jpg" alt="Second slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="https://www.wrappixel.com/demos/ui-kit/wrapkit/assets/images/blog/blog-home/img1.jpg" alt="Third slide">
    </div> -->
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

<h5 class="font-weight-medium mt-3"><a href="#" class="text-decoration-none link">{{ $event->title  }}</a></h5>
          <p class="mt-3"><?= $event->note  ?></p>
      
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
    <?php
          $events =  DB::select('select  a.id,a.title, a.note, a.event_date,a.start_time,a.end_time, a.meeting_link, b.path as file_path, c.path as attachment_path from admin.events a left join admin.company_files b on b.id=a.file_id left join admin.company_files c on c.id=a.attach_id order by a.id desc');
              
          if(!empty($events)){
          foreach($events as $event){
      ?>
      <div class="col-md-4">
          <a href="<?=url('readmore/'.$event->id )?>">
          <div class="card b-h-box position-relative font-14 border-0 mb-4">
          <img class="card-img" src="<?= isset($event->attachment_path) ? 'https://admin.shulesoft.com/'.$event->attachment_path : 'https://lh3.googleusercontent.com/IieoUaOkofqWzdteRsiaqBwElaAXLkqdEOfIrFacDVYwHc9fiMfjAAR69be9VR1xTA' ?>" alt="ShuleSoft System">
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
      <?php } } ?>

    </div>
  </div>
</div>
    </section>

    
   
   
</main>

              



@endsection