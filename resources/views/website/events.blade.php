@extends('website.layout')
@section('content')

<link href="https://demo.shulesoft.africa/public/assets/custom_gante.css" rel="stylesheet">
<link rel="stylesheet" href="https://demo.shulesoft.africa/public/assets/css/signature-pad.css">


<main>
     
    <section class="slice bg-gradient-primary pb-50">
    <div class="bg-overlay position-absolute"></div>
    <div class="container pt-lg">
            <div class="row">
      
            
                <div class="col-12 col-md-7 col-lg-6 order-md-1 pr-md-5">
                <h1 class="mb-4 text-white font-weight-bold  "><strong>ShuleSoft Events</strong></h1>
                </div>
      
               
            </div>
        </div>
        
        </div>
    </section>
    <section class="slice slice-lg bg-secondary">
    
            <div class="container">
            <div class="row justify-content-center">
                    <!-- Column -->
                    <div class="col-md-8 text-center">
                        <h3 class="mb-3">Latest from ShuleSoft</h3>
                        <h6 class="subtitle font-weight-normal">See the latest events in ShuleSoft</h6>
                    </div>
                    <!-- Column -->
                </div>
                <div class="blog-home2 py-5">
  <div class="container">
    <!-- Row  -->
    
    <div class="row mt-4">
    <?php
                 
                 $events = \DB::select("select  a.id,a.title, a.note, a.event_date,a.start_time,a.end_time, a.meeting_link,a.category,
                 b.path as file_path, c.path as attachment_path from admin.events a left join admin.company_files b 
                 on b.id=a.file_id left join admin.company_files c on c.id=a.attach_id  where a.category = 'event' order by a.id desc");
           
                 if (!empty($events)) {
                     foreach ($events as $event) {
                         ?>
      <!-- Column -->
      <div class="col-md-4 on-hover">
        <div class="card border-0 mb-4">
          <a href="#"><img class="card-img-top" src="<?= isset($event->attachment_path) && strlen($event->attachment_path)>3 ? 'https://admin.shulesoft.africa/'.$event->attachment_path : 'https://lh3.googleusercontent.com/IieoUaOkofqWzdteRsiaqBwElaAXLkqdEOfIrFacDVYwHc9fiMfjAAR69be9VR1xTA' ?>" alt="ShuleSoft image"></a>
          <div class="date-pos bg-gradient-primary p-2 d-inline-block text-center rounded text-white position-absolute"><?= date('M', strtotime($event->event_date)) ?><span class="d-block"><?= date('d', strtotime($event->event_date)) ?></span></div>
          <h5 class="font-weight-medium mt-3"><a href="<?=url('readmore/'.$event->id )?>" class="text-decoration-none link">{{ $event->title }}</a></h5>
          <p class="mt-3">{{ substr(strip_tags($event->note), 0, 150) }}</p>
          <a href="<?= url('readmore/' . $event->id) ?>"> <span class="text-decoration-none linking text-themecolor mt-2">Read More</span></a>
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
        </section>
   

</main>
@endsection