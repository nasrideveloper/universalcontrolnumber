@extends('website.layout')
@section('content')
    <main>

        <!-- <section class="slice bg-gradient-primary pb-50">
                <div class="container pt-lg">
                    <div class="row">
                    <div class="col-md-12 order-md-1 pr-md-5">
                            <h1 class="display-4 text-center  mt-4 mb-3 text-white wufoo-letter">
                            <span class="display-6 font-weight-light">Press</span></h1>
                            <h6 class="text-center  mt-4 mb-3 text-white">All the latest News</h6>
                        </div>
                    </div>
                </div>
            </section> -->

        <section class="slice slice-lg">
            <div class="blog-home2 py-5">
                <div class="container">


                    <div class="row mt-4">
                        <!-- Column -->
                        <?php
          $events = \App\Model\Events::where('category', 'press')->orderBy('id', 'DESC')->get();
          if(count($events)){
          foreach($events as $event){
      ?>
                        <div class="col-md-4 on-hover">
                            <div class="card border-0 mb-4">
                                <a href="#"><img class="card-img-top"
                                        src="<?= !empty($event->attach_id) && isset($event->attachment->path) ? $event->attachment->path : 'https://lh3.googleusercontent.com/IieoUaOkofqWzdteRsiaqBwElaAXLkqdEOfIrFacDVYwHc9fiMfjAAR69be9VR1xTA' ?>"
                                        alt="ShuleSoft System"></a>
                                <div
                                    class="date-pos bg-gradient-primary p-2 d-inline-block text-center rounded text-white position-absolute">
                                    <?= date('M', strtotime($event->event_date)) ?><span
                                        class="d-block"><?= date('d', strtotime($event->event_date)) ?></span></div>
                                <h5 class="font-weight-medium mt-3"><a href="<?= url('morepress/' . $event->id) ?>"
                                        class="text-decoration-none link">{{ $event->title }}</a></h5>
                                <p class="mt-3">{{ substr(strip_tags($event->note), 0, 150) }}</p>
                                <a href="<?= url('morepress/' . $event->id) ?>"> <span class="btn1 danger">Read
                                        More</span></a>
                            </div>
                        </div>
                        <?php
            }
          }
       ?>
                        <!-- Column -->

                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
