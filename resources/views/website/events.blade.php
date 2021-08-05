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
                                        <img class="card-img" src="<?= isset($event->attachment_path) && strlen($event->attachment_path)>3 ? $event->attachment_path : 'https://lh3.googleusercontent.com/IieoUaOkofqWzdteRsiaqBwElaAXLkqdEOfIrFacDVYwHc9fiMfjAAR69be9VR1xTA' ?>" alt="ShuleSoft image">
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