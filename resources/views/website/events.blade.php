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
                <div class="row row-grid">
                    

                    <?php
                 
                    $events = DB::select('select  a.id,a.title, a.note, a.event_date,a.start_time,a.end_time, a.meeting_link, b.path as file_path, c.path as attachment_path from admin.events a left join admin.company_files b on b.id=a.file_id left join admin.company_files c on c.id=a.attach_id order by a.id desc');
              
                    if (!empty($events)) {
                        foreach ($events as $event) {
                            ?>
                            <div class="col-lg-4">
                                <a href="<?= url('readmore/' . $event->id) ?>">
                                    <div class="card shadow-sm shadow--hover">
                                        <img class="card-img-top" src="<?= isset($event->attachment_path) && strlen($event->attachment_path)>3 ? 'https://admin.shulesoft.com/'.$event->attachment_path : 'https://lh3.googleusercontent.com/IieoUaOkofqWzdteRsiaqBwElaAXLkqdEOfIrFacDVYwHc9fiMfjAAR69be9VR1xTA' ?>" alt="ShuleSoft image">
                                        <div class="card-body py-5 text-center">
                                        <h5 class="card-title my-3 font-weight-normal">{{ $event->title }}</h5>
                                        <h6 class="text-muted mt-4 mb-0">{{ date('d M, Y', strtotime($event->event_date)) }}</h6>
                                                </div>
                                            
                                            
                                            <p class="card-text text-center">{{ substr(strip_tags($event->note), 0, 30) }}....</p>
                                        </div>
                                        </a>
                                    </div>   
                                

                                    <?php
                        }
                    }
                    ?>
                        </div>
                    
                    
                    
               
               
            </div>
        </section>
   

</main>
@endsection