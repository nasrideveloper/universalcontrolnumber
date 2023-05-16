@extends('website.layout')
@section('content')

<link href="https://demo.shulesoft.africa/public/assets/custom_gante.css" rel="stylesheet">
<link rel="stylesheet" href="https://demo.shulesoft.africa/public/assets/css/signature-pad.css">

<main>
   <?php
      $id = request()->segment(2);
      $event = \App\Model\Events::where('id', $id)->first();

   ?>
    <section class="slice bg-gradient-primary pb-20">
        <div class="container pt-lg">
            <div class="row">
      
            <div class="col-md-12 order-md-1 pr-md-5">
                    <!-- Heading -->
                    <h3 class="text-center  mt-4 mb-3 text-white">
                      <span class=" font-weight-light">{{ $event->title }}</span>
                    </h3>
                </div>               
              </div>
          </div>
      </section>
    
    <section class="slice slice-lg">
    <div class="service-33">
    <div class="container">
        <div class="row wrap-service-33">
            <div class="col-lg-6 align-self-center"> <span class="badge badge-success rounded-pill px-3 py-1 font-weight-light">Interview</span>
                <h3 class="my-3 text-uppercase">{{ $event->title }}</h3>
                <p class="mt-3"><?=$event->note?></p>
                <a href="{{ $event->meeting_link }}" class="btn btn-danger buttn btn-circle btn-translate--hover btn-icon  d-xl-inline-block scroll-me mr-6" data-fancybox>
                            <span class="btn-inner--text">Play Now</span>
                            <span class="btn-inner--icon"> <i class="far fa-play"></i></span>
                            </a>
            </div>
            <div class="col-lg-6">
							<img src="<?= !empty($event->meeting_link) ? 'https://img.youtube.com/vi/'.$event->meeting_link.'/hqdefault.jpg' : 'https://img.youtube.com/vi/NDiqQeyl1UE/hqdefault.jpg' ?>" class="img-fluid"/>
						</div>
        </div>
    </div>
</div>


   
    </section>

  
    <section class="slice slice-lg  bg-section-secondary text-center">
        <div class="container">
    <div class="row mb-3 justify-content-center text-center">
                <div class="col-lg-6">
                   
                    <h2 class=" mt-4">More from Press</h2>
                    
                </div>
            </div>
            <div class="row mt-4">
            <?php 
          $events = \App\Model\Events::where('id', '<>', $id)->where('category', 'press')->orderBy('id', 'DESC')->limit(3)->get();
          if(count($events)){
          foreach($events as $event){ 
      ?>
      <!-- Column -->
      <div class="col-md-4 on-hover">
        <div class="card border-0 mb-4">
          <a href="#"><img class="card-img-top" src="<?= !empty($event->attach_id) && isset($event->attach->path) ? $event->attach->path : 'https://lh3.googleusercontent.com/IieoUaOkofqWzdteRsiaqBwElaAXLkqdEOfIrFacDVYwHc9fiMfjAAR69be9VR1xTA' ?>" alt="event image"></a>
          <div class="date-pos bg-gradient-primary p-2 d-inline-block text-center rounded text-white position-absolute">{{ date("M", strtotime($event->event_date)) }}<span class="d-block">{{ date("d", strtotime($event->event_date)) }}</span></div>
          <h5 class="font-weight-medium mt-3"><a href="<?=url('morepress/'.$event->id )?>" class="text-decoration-none link">{{ $event->title }}</a></h5>
          <p class="mt-3">{{ substr(strip_tags($event->note), 0, 150) }}</p>
          <a href="<?=url('morepress/'.$event->id )?>"> <span class="btn1 danger">Read More</span></a>
        </div>
      </div>
        <?php
             }
            }
              ?>
      
    </div>
  </div>
</div>
            </div>
            </div>
    </section>

  
    
   
   
</main>

              



@endsection