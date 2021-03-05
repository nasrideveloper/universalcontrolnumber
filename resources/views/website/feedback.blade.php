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
                    <h1 class="display-4 text-center text-md-left mb-3 text-white">
                    <span class="display-6 font-weight-light">Feedback </span>
                         
                    </h1>
                    <!-- Text -->
                    <h2 class="text-center text-md-left">
                    What is ShuleSoft ?
                    </h2>
                    <p class="lead text-center text-md-left text-secondary">
                    ShuleSoft is an extensible, scalable and easy to use school management system that simplifies school operations and interconnects parents, teachers, students and other school stakeholders
                    </p>
                    <!-- Buttons -->
                  
                </div>
      
               
            </div>
        </div>
    </section>
    <section class="slice slice-lg  bg-section-secondary text-center">
        <div class="container">
    <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-6">
                   
                    <h2 class=" mt-4">{{$status}}</h2>
                    
                </div>
            </div>
            </div>
    </section>
   
</main>

              



@endsection