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
      
            <div class="col-12 col-md-5 col-lg-6 order-md-2 text-center">
                    <!-- Image -->
                    <figure class="w-100">
                        <img alt="Image placeholder" src="{{url('public/images/shulesoft_pattern.svg')}}" class="img-fluid mw-md-120" style="opacity:0.8">
                    </figure>
                </div>
                <div class="col-12 col-md-7 col-lg-6 order-md-1 pr-md-5">
                    <!-- Heading -->
                    <h1 class="display-4 text-center text-md-left  mb-3 text-white wufoo-letter">
                    <span class="display-6 font-weight-light">ShuleSoft Events</span>
                         
                    </h1>
               
                   
                   
                </div>
      
               
            </div>
        </div>
    </section>
    
    <section class="slice slice-lg">
        <div class="container">
            <div class="py-6">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-6 order-lg-2">
                        <h1 style="font-size: 70px;font-weight:500; color:#0f9aa8">Coming Soon</h1>
          <p  style="font-size:30px;">We are working on something Amazing</p>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="card mb-0 mr-lg-5">
                            <div class="card-body p-2">
                                <img alt="Image placeholder" src="{{url('public/images/thinking.svg')}}" class="img-fluid shadow rounded">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </section>

    </section>
   
   
   
</main>

              



@endsection