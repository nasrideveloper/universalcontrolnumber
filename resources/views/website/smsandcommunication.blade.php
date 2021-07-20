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
    <section class="slice pb-50 bg-gradient-primary">

        <div class="container  pt-lg">
            <div class="col-lg-6">


                <h5 class="h3 display-5 text-white">Free SMS and Emails Communication</h5>

            </div>
        </div>
    </section>


    <section class="slice slice-lg">
        <div class="container">
            <h3 class="w-500 text-center">Feature Overview Communication</h3>
            <div class="py-6">
                <div class="row row-grid justify-content-between">

                    <div class="col-lg-6">

                   
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon text.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">SMS & Email Communication</h5>
                            <li>
                            A module to send targeted messages to students, parents, teachers and associated contacts from one centrally managed platform.
                            </li>
                            <li>
                                Send payment reminders and various upcoming events notifications.
                            </li>
                            <li>
                               View sms summary as sent , received and send sms replies.
                            </li>
                            <li>
                            Send unlimited customized SMS
                            </li>

                        </ul>

                    </div>
                    <div class="col-lg-6">
                 
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon whatsapp.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Various Channel Communication</h5>
                            <li>
                                Send through WhatsApp and telegram users
                            </li>
                            <li>
                                Share various reports and documents to users on WhatsApp and telegram
                            </li>
                            
                          

                        </ul>

                    </div>

                </div>
           
            </div>

        </div>
    </section>


    <section class="slice slice-lg  bg-dark">
        <div class="container">
            <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-6">

                    <h2 class="text-white mt-4 mb-4">Want to see the modules in action?</h2>
                    <div>
                        <a class="btn  btn-outline-warning mt-3" href="join-now">Join ShuleSoft Now</a>
                    </div>

                </div>



            </div>
    </section>
</main>





@endsection