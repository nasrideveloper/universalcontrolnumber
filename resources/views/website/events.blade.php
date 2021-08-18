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
        <div class="container position-relative zindex-1 pt-3 pb-3">
          <div class="row  text-center align-content-center justify-content-between ">
          <div class="pt-5 position-absolute middle right-0 col-lg-6 col-xl-6 d-none d-lg-block">
            <!-- <img alt="ShuleSoft School Management System, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/svg/landing.svg" class="img-fluid lozad">
            -->
            <div class="frame-laptop swiper-js-container">
                                <img alt="Image placeholder" src="template/assets/img/spotlight/macbook.svg" class="img-fluid">
                                <div class="frame-inner">
                                    <div class="swiper-container h-100">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <div class="bg-img-holder top-0 right-0 col-12" data-bg-size="cover">
                                                    <img alt="Image placeholder" src="template/assets/img/backgrounds/webinar.png">
                                                </div>
                                            </div>
                                           
                                          
                                        </div>
                                    </div>
                                </div>
                            </div>
        </div>  
          <div class="col-12 col-md-7 pr-md-5 text-left align-self-center "> 
              <h1 class="mb-4 text-white font-weight-bold  "><strong>Sustain your school academic 
and financial growth 
amidst covid-19</strong></h1>
             
              <p class="lead text-white" style="font-size: 20px;" ><i class="fa fa-calendar"></i> 18th August 2021</p>
              <div class="mt-5">
                            
                        
                            <a href="https://us02web.zoom.us/j/85178832151?pwd=VlZpck1WQmVQelVRWEM5b1R3UUd0QT09" class="btn btn-white buttn btn-circle btn-translate--hover btn-icon  d-xl-inline-block scroll-me mr-6">
                            <span class="btn-inner--text">Join Us Now</span>
                            <span class="btn-inner--icon"> <i class="far fa-edit"></i></span>
                            </a>

                           
                        </div>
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
                        <h6 class="subtitle font-weight-normal">See the latest events in ShuleSoft</h6>
                    </div>
                    <!-- Column -->
                </div>
                <!-- Row  -->
                <div class="row mt-4">
                    <!-- Column -->
                    <?php
                 
                    $events = DB::select('select  a.id,a.title, a.note, a.event_date,a.start_time,a.end_time, a.meeting_link, b.path as file_path, c.path as attachment_path from admin.events a left join admin.company_files b on b.id=a.file_id left join admin.company_files c on c.id=a.attach_id order by a.id desc');
              
                    if (!empty($events)) {
                        foreach ($events as $event) {
                            ?>
                            <div class="col-md-4">
                                <a href="<?= url('readmore/' . $event->id) ?>">
                                    <div class="card b-h-box position-relative font-14 border-0 mb-4">
                                        <img class="card-img" src="<?= isset($event->attachment_path) && strlen($event->attachment_path)>3 ? 'https://admin.shulesoft.com/'.$event->attachment_path : 'https://lh3.googleusercontent.com/IieoUaOkofqWzdteRsiaqBwElaAXLkqdEOfIrFacDVYwHc9fiMfjAAR69be9VR1xTA' ?>" alt="ShuleSoft image">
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